<x-admin.layout title="Dashboard">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($counts as $key => $count)
            @php($r = config("admin.resources.$key"))
            <a href="{{ route('admin.resource.index', $key) }}" class="flex items-center gap-4 rounded-xl bg-white p-5 ring-1 ring-slate-200 hover:ring-forest-700">
                <span class="grid size-11 place-items-center rounded-lg bg-forest-50 text-forest-800"><x-icon :name="$r['icon']" class="size-6"/></span>
                <span><span class="block text-2xl font-semibold text-slate-900">{{ $count }}</span><span class="text-sm text-slate-500">{{ $r['label'] }}</span></span>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="rounded-xl bg-white ring-1 ring-slate-200 xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="font-semibold text-slate-900">New inquiries @if($unread)<span class="ml-1 rounded-full bg-gold-500 px-2 text-xs font-bold text-forest-950">{{ $unread }} new</span>@endif</h2>
                <a href="{{ route('admin.resource.index', 'inquiries') }}" class="text-sm font-semibold text-forest-700">See all</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($inquiries as $inquiry)
                    <a href="{{ route('admin.resource.edit', ['inquiries', $inquiry->id]) }}" class="flex gap-4 px-5 py-3 hover:bg-slate-50">
                        <span @class(['mt-2 size-2 shrink-0 rounded-full', 'bg-gold-500' => ! $inquiry->is_read, 'bg-slate-200' => $inquiry->is_read])></span>
                        <span class="min-w-0 flex-1">
                            <span class="font-semibold text-slate-900">{{ $inquiry->name }}</span> <span class="text-sm text-slate-500">{{ $inquiry->phone }} {{ $inquiry->program ? '· '.$inquiry->program : '' }}</span>
                            <span class="block truncate text-sm text-slate-600">{{ $inquiry->message }}</span>
                        </span>
                        <span class="shrink-0 text-xs text-slate-400">{{ $inquiry->created_at->diffForHumans() }}</span>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-slate-500">No inquiries yet.</p>
                @endforelse
            </div>
        </section>
        <section class="space-y-4">
            <div class="rounded-xl bg-white p-5 ring-1 ring-slate-200">
                <h2 class="font-semibold text-slate-900">Quick add</h2>
                <div class="mt-3 grid gap-2">
                    <a href="{{ route('admin.resource.create', 'notices') }}" class="btn-primary justify-center"><x-icon name="plus" class="size-4"/>New notice</a>
                    <a href="{{ route('admin.resource.create', 'news') }}" class="btn-ghost justify-center"><x-icon name="plus" class="size-4"/>New news</a>
                    <a href="{{ route('admin.resource.create', 'events') }}" class="btn-ghost justify-center"><x-icon name="plus" class="size-4"/>New event</a>
                    <a href="{{ route('admin.resource.create', 'albums') }}" class="btn-ghost justify-center"><x-icon name="plus" class="size-4"/>New photo album</a>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.cache') }}" class="rounded-xl bg-white p-5 ring-1 ring-slate-200">
                @csrf
                <h2 class="font-semibold text-slate-900">Website speed cache</h2>
                <p class="mt-1 text-sm text-slate-600">The website keeps pages in a cache, so it loads fast. Every save clears it for you. Use this button only if something looks old.</p>
                <button class="btn-ghost mt-3"><x-icon name="refresh" class="size-4"/>Clear cache</button>
            </form>
        </section>
    </div>
</x-admin.layout>
