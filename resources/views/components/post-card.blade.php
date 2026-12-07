@props(['post'])
<article class="group flex flex-col overflow-hidden rounded-3xl border border-forest-900/10 bg-white transition hover:-translate-y-1">
    <a href="{{ $post->link() }}" class="relative block aspect-[16/10] overflow-hidden bg-forest-800" tabindex="-1" aria-hidden="true">
        @if ($post->image)
            <img src="{{ App\Models\Content::url($post->image) }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <x-icon :name="$post->type === 'event' ? 'calendar' : 'newspaper'" class="absolute inset-0 m-auto size-16 text-gold-400/60"/>
        @endif
        <span class="absolute top-4 left-4 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-forest-900">{{ $post->type === 'event' ? 'Event' : 'News' }}</span>
    </a>
    <div class="flex flex-1 flex-col p-6">
        <p class="text-sm text-ink/55">
            @if ($post->event_date)
                <x-icon name="calendar" class="-mt-0.5 inline size-4"/> {{ bs_date($post->event_date) }} · {{ $post->event_date->format('g:i A') }}
                @if ($post->venue) · {{ $post->venue }} @endif
            @else
                {{ bs_date($post->published_at) }} BS
            @endif
        </p>
        <h3 class="mt-2 text-xl font-semibold leading-snug text-forest-900"><a href="{{ $post->link() }}" class="hover:underline decoration-gold-500 underline-offset-4">{{ $post->title }}</a></h3>
        <p class="mt-3 line-clamp-3 text-ink/70">{{ $post->excerpt ?: Str::limit(strip_tags($post->body), 160) }}</p>
    </div>
</article>
