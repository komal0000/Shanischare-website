<x-admin.layout :title="($item->exists ? 'Edit ' : 'New ').Str::singular(strtolower($config['label']))">
    <form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.resource.update', [$resource, $item->getKey()]) : route('admin.resource.store', $resource) }}" class="max-w-4xl">
        @csrf
        @if ($item->exists) @method('PUT') @endif
        <div class="space-y-6 rounded-xl bg-white p-6 ring-1 ring-slate-200">
            @foreach ($config['fields'] as $name => $field)
                @include('admin.field', ['value' => old($name, $item->{$name} ?? ($item->exists ? null : ($field['default'] ?? null)))])
            @endforeach
        </div>
        <div class="sticky bottom-0 mt-4 flex items-center gap-3 border-t border-slate-200 bg-slate-50/95 py-4 backdrop-blur">
            <button class="btn-primary"><x-icon name="check" class="size-4"/>Save</button>
            <a href="{{ route('admin.resource.index', $resource) }}" class="btn-ghost">Cancel</a>
            @if ($item->exists && method_exists($item, 'link'))
                <a href="{{ $item->link() }}" target="_blank" class="btn-ghost ml-auto"><x-icon name="eye" class="size-4"/>View on site</a>
            @endif
        </div>
    </form>
</x-admin.layout>
