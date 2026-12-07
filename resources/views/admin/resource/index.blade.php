<x-admin.layout :title="$config['label']">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        @if (isset($config['search']))
            <form class="flex gap-2" role="search">
                <input name="q" value="{{ request('q') }}" type="search" placeholder="Search {{ strtolower($config['label']) }}…" aria-label="Search" class="field !mt-0 w-64">
                <button class="btn-ghost">Search</button>
            </form>
        @else
            <span></span>
        @endif
        @if ($config['create'] ?? true)
            <a href="{{ route('admin.resource.create', $resource) }}" class="btn-primary"><x-icon name="plus" class="size-4"/>Add new</a>
        @endif
    </div>
    <div class="overflow-x-auto rounded-xl bg-white ring-1 ring-slate-200">
        <table class="w-full text-left">
            <thead class="border-b border-slate-200 bg-slate-50 text-sm text-slate-500">
                <tr>
                    @foreach ($config['columns'] as $label)<th class="px-4 py-3 font-semibold">{{ $label }}</th>@endforeach
                    <th class="px-4 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($items as $item)
                    <tr class="hover:bg-slate-50">
                        @foreach ($config['columns'] as $column => $label)
                            @php($value = $item->{$column})
                            <td @class(['px-4 py-3', 'font-medium text-slate-900' => $loop->first])>
                                @if ($value instanceof Carbon\CarbonInterface)
                                    {{ bs_date($value) }} <span class="text-xs text-slate-400">{{ $value->format('j M Y') }}</span>
                                    @if ($value->isFuture())<span class="ml-1 rounded bg-amber-100 px-1.5 text-xs text-amber-800">Scheduled</span>@endif
                                @elseif (is_bool($value))
                                    <span @class(['rounded-full px-2 py-0.5 text-xs font-semibold', 'bg-forest-50 text-forest-800' => $value, 'bg-slate-100 text-slate-500' => ! $value])>{{ $value ? 'Yes' : 'No' }}</span>
                                @elseif ($column === 'group')
                                    {{ App\Models\Person::GROUPS[$value] ?? $value }}
                                @else
                                    {{ Str::limit((string) $value, 80) }}
                                    @if ($loop->first && ($item->is_pinned ?? false))<span class="ml-1 rounded bg-gold-500/20 px-1.5 text-xs">Pinned</span>@endif
                                    @if ($loop->first && ($item->is_popup ?? false))<span class="ml-1 rounded bg-forest-100 px-1.5 text-xs">Popup</span>@endif
                                @endif
                            </td>
                        @endforeach
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.resource.edit', [$resource, $item->getKey()]) }}" class="btn-ghost !px-3 !py-1.5 text-sm"><x-icon name="pencil" class="size-4"/>{{ ($config['create'] ?? true) ? 'Edit' : 'Open' }}</a>
                                <form method="POST" action="{{ route('admin.resource.destroy', [$resource, $item->getKey()]) }}" data-confirm="Delete this for good?">
                                    @csrf @method('DELETE')
                                    <button class="btn !px-3 !py-1.5 text-sm text-red-700 ring-1 ring-red-200 hover:bg-red-50" aria-label="Delete"><x-icon name="trash" class="size-4"/></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($config['columns']) + 1 }}" class="px-4 py-12 text-center text-slate-500">Nothing here yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</x-admin.layout>
