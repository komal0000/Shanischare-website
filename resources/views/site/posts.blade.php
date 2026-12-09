@php($label = App\Models\Post::TYPES[$type])
<x-layouts.site :title="$label">
    <x-page-header :title="$label" :subtitle="['notice' => 'Official notices from the campus office. Newest first.', 'news' => 'Stories from the campus.', 'event' => 'Programs, camps and contests at the campus.'][$type]" :crumbs="[$label => request()->url()]"/>
    <div class="wrap py-12">
        @if ($categories)
            <nav class="mb-8 flex flex-wrap gap-2" aria-label="Filter by category">
                <a href="{{ request()->url() }}" @class(['inline-flex min-h-10 items-center rounded-full px-4 text-sm font-semibold ring-1', 'bg-forest-800 text-white ring-forest-800' => ! $category, 'bg-white ring-forest-900/10 hover:bg-forest-50' => $category])>All</a>
                @foreach ($categories as $c)
                    <a href="?category={{ urlencode($c) }}" @class(['inline-flex min-h-10 items-center rounded-full px-4 text-sm font-semibold ring-1', 'bg-forest-800 text-white ring-forest-800' => $category === $c, 'bg-white ring-forest-900/10 hover:bg-forest-50' => $category !== $c])>{{ $c }}</a>
                @endforeach
            </nav>
        @endif

        @if ($posts->isEmpty())
            <p class="rounded-3xl bg-white p-10 text-center text-ink/60 ring-1 ring-forest-900/10">Nothing here yet. Please check back soon.</p>
        @elseif ($type === 'notice')
            <div class="grid gap-x-6 rounded-3xl bg-white p-3 ring-1 ring-forest-900/10 md:grid-cols-2">
                @foreach ($posts as $post)
                    <x-notice-row :post="$post"/>
                @endforeach
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post"/>
                @endforeach
            </div>
        @endif
        <div class="mt-10">{{ $posts->links() }}</div>
    </div>
</x-layouts.site>
