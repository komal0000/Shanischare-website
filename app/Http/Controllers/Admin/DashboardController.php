<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Setting;
use App\Support\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = collect(config('admin.resources'))->except('users')->map(
            fn ($r) => $r['model']::query()->where($r['where'] ?? [])->count()
        );

        return view('admin.dashboard', [
            'counts' => $counts,
            'inquiries' => Inquiry::latest()->limit(6)->get(),
            'unread' => Inquiry::where('is_read', false)->count(),
        ]);
    }

    public function settings()
    {
        return view('admin.settings', ['groups' => config('admin.settings'), 'values' => Setting::cached()]);
    }

    public function saveSettings(Request $request)
    {
        $fields = collect(config('admin.settings'))->collapse();
        $request->validate($fields->map(fn ($f) => $f['type'] === 'image' ? 'nullable|image|max:5120' : 'nullable|string|max:5000')->all());

        $rows = [];
        foreach ($fields as $key => $field) {
            if ($field['type'] === 'image') {
                if ($request->boolean("remove_{$key}")) {
                    Upload::delete(setting($key));
                    $rows[] = ['key' => $key, 'value' => null];
                } elseif ($request->hasFile($key)) {
                    Upload::delete(setting($key));
                    $rows[] = ['key' => $key, 'value' => Upload::store($request->file($key), 'settings')];
                }

                continue;
            }
            $rows[] = ['key' => $key, 'value' => $request->input($key)];
        }
        Setting::upsert($rows, ['key'], ['value']);
        Cache::memo()->flush(); // upsert skips model events

        return back()->with('ok', 'Settings saved.');
    }

    public function clearCache()
    {
        Cache::memo()->flush();

        return back()->with('ok', 'Cache cleared. The website now shows the latest data.');
    }
}
