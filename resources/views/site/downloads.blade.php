<x-layouts.site title="Downloads">
    <x-page-header title="Downloads" subtitle="Forms, syllabus, results, reports and QAA documents." :crumbs="['Downloads' => route('downloads')]"/>
    <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6">
        <nav class="mb-8 flex flex-wrap gap-2" aria-label="Filter by category">
            <a href="{{ route('downloads') }}" @class(['inline-flex min-h-10 items-center rounded-full px-4 text-sm font-semibold ring-1', 'bg-forest-800 text-white ring-forest-800' => ! $category, 'bg-white ring-forest-900/10 hover:bg-forest-50' => $category])>All</a>
            @foreach ($categories as $c)
                <a href="?category={{ urlencode($c) }}" @class(['inline-flex min-h-10 items-center rounded-full px-4 text-sm font-semibold ring-1', 'bg-forest-800 text-white ring-forest-800' => $category === $c, 'bg-white ring-forest-900/10 hover:bg-forest-50' => $category !== $c])>{{ $c }}</a>
            @endforeach
        </nav>
        <div class="divide-y divide-forest-900/10 overflow-hidden rounded-3xl bg-white ring-1 ring-forest-900/10">
            @forelse ($downloads as $download)
                <div class="flex flex-wrap items-center gap-4 p-5 sm:flex-nowrap">
                    <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-forest-50 text-xs font-bold text-forest-800">{{ $download->extension() }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-forest-900">{{ $download->title }}</p>
                        <p class="text-sm text-ink/60">{{ $download->category }} · {{ bs_date($download->published_at) }} BS</p>
                    </div>
                    <a href="{{ App\Models\Content::url($download->file) }}" target="_blank" class="inline-flex items-center gap-2 rounded-full px-4 py-2 font-semibold text-forest-800 ring-1 ring-forest-900/15 hover:bg-forest-800 hover:text-white"><x-icon name="download" class="size-4"/> Open</a>
                </div>
            @empty
                <p class="p-10 text-center text-ink/60">No files here yet.</p>
            @endforelse
        </div>
    </div>
</x-layouts.site>
