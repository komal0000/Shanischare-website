@props(['post'])
<a href="{{ $post->link() }}" class="group flex gap-4 rounded-2xl p-3 transition hover:bg-forest-50">
    <x-date-chip :date="$post->published_at"/>
    <span class="min-w-0 self-center">
        <span class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            @if ($post->category)<span class="text-forest-700">{{ $post->category }}</span>@endif
            @if ($post->is_pinned)<span class="rounded-full bg-gold-100 px-2 py-0.5 text-[0.7rem] text-gold-500 ring-1 ring-gold-500/30">Pinned</span>@endif
            @if ($post->isNew())<span class="rounded-full bg-red-600 px-2 py-0.5 text-[0.7rem] text-white">New</span>@endif
            @if ($post->attachment)<span class="inline-flex items-center gap-1 text-ink/50"><x-icon name="document" class="size-3.5"/>{{ strtoupper(pathinfo($post->attachment, PATHINFO_EXTENSION)) }}</span>@endif
        </span>
        <span class="mt-1 line-clamp-2 block font-medium leading-snug text-ink group-hover:text-forest-700">{{ $post->title }}</span>
    </span>
</a>
