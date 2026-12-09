{{-- Sidebar for content pages: the pages of the same menu plus a contact card. --}}
@props(['menu' => 'about'])
@php($menu ??= 'about')
@php($pages = Cache::remember("nav.side.$menu", 600, fn () => App\Models\Page::where('is_published', true)->where('menu', $menu)->orderBy('sort')->get(['title', 'slug'])))
<aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
    <nav class="rounded-3xl border border-forest-900/10 bg-white p-3" aria-label="{{ App\Models\Page::MENUS[$menu] ?? 'About' }}">
        @foreach ($pages as $p)
            <a href="{{ route('page', $p->slug) }}" @class(['block rounded-xl px-4 py-2.5 font-medium hover:bg-forest-50', 'bg-forest-800 text-white hover:!bg-forest-800' => request()->is('about/'.$p->slug), 'text-ink/80' => ! request()->is('about/'.$p->slug)])>{{ $p->title }}</a>
        @endforeach
        @if ($menu === 'about')
            <a href="{{ route('team') }}" class="block rounded-xl px-4 py-2.5 font-medium text-ink/80 hover:bg-forest-50">Team & Committee</a>
        @endif
    </nav>
    <div class="rounded-3xl bg-forest-900 p-6 text-white">
        <p class="font-display text-xl font-semibold">Have a question?</p>
        <p class="mt-2 text-white/70">Call the campus office or send us a message.</p>
        @if (setting('phone'))<a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('phone')) }}" class="mt-4 flex items-center gap-2 font-semibold text-gold-400"><x-icon name="phone" class="size-5"/>{{ setting('phone') }}</a>@endif
        <a href="{{ route('contact') }}#inquiry" class="mt-4 block rounded-full bg-gold-500 px-5 py-2.5 text-center font-semibold text-forest-950 hover:bg-gold-400">Send inquiry</a>
    </div>
</aside>
