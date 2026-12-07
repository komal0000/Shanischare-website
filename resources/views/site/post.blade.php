@php($label = App\Models\Post::TYPES[$type])
@php($ext = strtolower(pathinfo((string) $post->attachment, PATHINFO_EXTENSION)))
<x-layouts.site :title="$post->title" :description="$post->excerpt ?: Str::limit(strip_tags($post->body), 160)" :image="App\Models\Content::url($post->image)">
    <x-page-header :title="$post->title" :crumbs="[$label => route(App\Models\Post::URLS[$type].'.index')]">
        <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 text-white/75">
            <span class="flex items-center gap-2"><x-icon name="calendar" class="size-5 text-gold-400"/> {{ bs_date($post->published_at) }} BS <span class="text-white/50">({{ $post->published_at->format('j M Y') }})</span></span>
            @if ($post->category)<span class="rounded-full bg-white/10 px-3 py-1 text-sm">{{ $post->category }}</span>@endif
            @if ($post->event_date)<span class="flex items-center gap-2"><x-icon name="clock" class="size-5 text-gold-400"/> Event: {{ bs_date($post->event_date) }}, {{ $post->event_date->format('g:i A') }}</span>@endif
            @if ($post->venue)<span class="flex items-center gap-2"><x-icon name="pin" class="size-5 text-gold-400"/> {{ $post->venue }}</span>@endif
        </div>
    </x-page-header>
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_22rem]">
        <article class="min-w-0">
            @if ($post->image)
                <a href="{{ App\Models\Content::url($post->image) }}" target="_blank"><img src="{{ App\Models\Content::url($post->image) }}" alt="{{ $post->title }}" class="mb-10 w-full rounded-3xl bg-white object-contain ring-1 ring-forest-900/10"></a>
            @endif
            <div class="prose-campus max-w-3xl">{!! $post->body !!}</div>
            @if ($post->attachment)
                <div class="mt-10 overflow-hidden rounded-3xl border border-forest-900/10 bg-white">
                    <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                        <span class="flex items-center gap-3 font-semibold"><span class="grid size-11 place-items-center rounded-xl bg-red-50 text-xs font-bold text-red-700">{{ strtoupper($ext) }}</span> Attached file</span>
                        <a href="{{ App\Models\Content::url($post->attachment) }}" download class="inline-flex items-center gap-2 rounded-full bg-forest-800 px-5 py-2.5 font-semibold text-white hover:bg-forest-700"><x-icon name="download" class="size-4"/> Download</a>
                    </div>
                    @if ($ext === 'pdf')
                        <iframe src="{{ App\Models\Content::url($post->attachment) }}" title="Attached PDF" class="h-[80vh] w-full border-t border-forest-900/10" loading="lazy"></iframe>
                    @elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
                        <img src="{{ App\Models\Content::url($post->attachment) }}" alt="" class="w-full border-t border-forest-900/10" loading="lazy">
                    @endif
                </div>
            @endif
        </article>
        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="rounded-3xl border border-forest-900/10 bg-white p-3">
                <h2 class="px-3 pt-2 pb-1 text-lg font-semibold text-forest-900">Latest {{ strtolower($label) }}</h2>
                @foreach ($recent->where('id', '!=', $post->id)->take(5) as $item)
                    <x-notice-row :post="$item"/>
                @endforeach
            </div>
        </aside>
    </div>
</x-layouts.site>
