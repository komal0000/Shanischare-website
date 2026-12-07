<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Upload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** One controller for every admin section; config/admin.php describes each. */
class ResourceController extends Controller
{
    private const FILE_TYPES = ['image', 'file', 'password'];

    public function index(Request $request, string $resource)
    {
        $config = $this->config($resource);
        [$column, $direction] = $config['order'] ?? ['id', 'desc'];

        $items = $this->query($config)
            ->when($request->filled('q') && isset($config['search']), function ($query) use ($request, $config) {
                $query->where(function ($q) use ($request, $config) {
                    foreach ($config['search'] as $field) {
                        $q->orWhere($field, 'like', '%'.$request->input('q').'%');
                    }
                });
            })
            ->orderBy($column, $direction)->orderByDesc('id')
            ->paginate(20)->withQueryString();

        return view('admin.resource.index', compact('resource', 'config', 'items'));
    }

    public function create(string $resource)
    {
        $config = $this->config($resource);
        abort_if(($config['create'] ?? true) === false, 404);

        return view('admin.resource.form', ['resource' => $resource, 'config' => $config, 'item' => new $config['model']]);
    }

    public function store(Request $request, string $resource)
    {
        $config = $this->config($resource);
        abort_if(($config['create'] ?? true) === false, 404);
        $item = new $config['model']($config['where'] ?? []);
        $this->save($request, $config, $item);

        return redirect()->route('admin.resource.index', $resource)->with('ok', 'Saved.');
    }

    public function edit(string $resource, int $id)
    {
        $config = $this->config($resource);

        return view('admin.resource.form', ['resource' => $resource, 'config' => $config, 'item' => $this->query($config)->findOrFail($id)]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $config = $this->config($resource);
        $this->save($request, $config, $this->query($config)->findOrFail($id));

        return redirect()->route('admin.resource.index', $resource)->with('ok', 'Saved.');
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $config = $this->config($resource);
        $item = $this->query($config)->findOrFail($id);
        abort_if($item->is($request->user()), 422, 'You cannot delete your own account.');

        $item->delete();
        foreach ($config['fields'] as $name => $field) {
            match ($field['type']) {
                'image', 'file' => Upload::delete($item->{$name}),
                'images' => array_map([Upload::class, 'delete'], $item->{$name} ?? []),
                default => null,
            };
        }

        return back()->with('ok', 'Deleted.');
    }

    private function save(Request $request, array $config, Model $item): void
    {
        $fields = $config['fields'];
        $rules = [];
        foreach ($fields as $name => $field) {
            $rule = str_replace('{id}', (string) ($item->getKey() ?? 'NULL'), $field['rules'] ?? 'nullable');
            // An existing file or password may stay as it is.
            if ($item->exists && in_array($field['type'], self::FILE_TYPES)) {
                $rule = str_replace('required', 'nullable', $rule);
            }
            $rules[$name] = $rule;
            if ($field['type'] === 'images') {
                $rules["{$name}.*"] = 'image|max:5120';
            }
        }
        $data = $request->validate($rules);

        foreach ($fields as $name => $field) {
            $dir = Str::plural(class_basename($item));
            match ($field['type']) {
                'checkbox' => $item->{$name} = $request->boolean($name),
                'password' => filled($data[$name] ?? null) ? $item->{$name} = $data[$name] : null,
                'image', 'file' => $this->replaceFile($request, $item, $name, $dir),
                'images' => $this->replaceImages($request, $item, $name, $dir),
                default => $item->{$name} = $data[$name] ?? null,
            };
        }
        $item->save();
    }

    private function replaceFile(Request $request, Model $item, string $name, string $dir): void
    {
        if ($request->hasFile($name)) {
            Upload::delete($item->{$name});
            $item->{$name} = Upload::store($request->file($name), $dir);
        } elseif ($request->boolean("remove_{$name}")) {
            Upload::delete($item->{$name});
            $item->{$name} = null;
        }
    }

    private function replaceImages(Request $request, Model $item, string $name, string $dir): void
    {
        $current = $item->{$name} ?? [];
        // Only paths this item owns may be removed.
        $removed = array_intersect($current, (array) $request->input("remove_{$name}", []));
        array_map([Upload::class, 'delete'], $removed);

        $added = array_map(fn ($file) => Upload::store($file, $dir), $request->file($name, []));
        $item->{$name} = array_values(array_merge(array_diff($current, $removed), $added));
    }

    private function config(string $resource): array
    {
        return config("admin.resources.{$resource}") ?? abort(404);
    }

    private function query(array $config)
    {
        return $config['model']::query()->where($config['where'] ?? []);
    }
}
