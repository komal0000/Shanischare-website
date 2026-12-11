@props(['title' => null, 'description' => null, 'image' => null])
@use('App\Models\Content')
@use('App\Models\Setting')
@php
    $nav = Cache::remember('nav', 600, fn () => [
        'pages' => App\Models\Page::whereNotNull('menu')->where('is_published', true)->orderBy('menu')->orderBy('sort')->get(['title', 'slug', 'menu']),
        'programs' => App\Models\Program::orderBy('sort')->get(['name', 'short_name', 'slug']),
    ]);
    $departments = $nav['pages']->where('menu', 'departments');
    $onDepartment = request()->routeIs('page') && $departments->contains('slug', request()->route('slug'));
    $name = setting('site_name', config('app.name'));
    $phones = array_values(array_filter(array_map('trim', [setting('phone'), ...explode(',', (string) setting('phone_2'))])));
    $logo = Content::url(setting('logo'));
    $tel = fn ($p) => 'tel:'.preg_replace('/[^0-9+]/', '', $p);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' | '.$name : $name.', '.setting('tagline') }}</title>
    <meta name="description" content="{{ $description ?? setting('hero_text') }}">
    <meta property="og:title" content="{{ $title ?? $name }}">
    <meta property="og:description" content="{{ $description ?? setting('hero_text') }}">
    @if ($ogImage = $image ?? Content::url(setting('hero_image')))
        <meta property="og:image" content="{{ url($ogImage) }}">
    @endif
    @if ($logo)<link rel="icon" href="{{ $logo }}">@endif
    <script>document.documentElement.classList.add('js')</script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-sand focus:p-3">Skip to content</a>

<header class="sticky top-0 z-40 bg-sand">
    <div class="wrap flex items-center justify-between gap-3 py-3 sm:gap-6">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2 sm:gap-3">
            @if ($logo)<img src="{{ $logo }}" alt="" width="48" height="48" class="size-11 shrink-0 sm:size-12">@endif
            {{-- Screens under 320 px show only the logo; the name stays for screen readers --}}
            <span @class(['min-w-0 leading-tight', 'max-[320px]:sr-only' => $logo])>
                <span class="block text-small font-semibold break-words sm:text-body">{{ $name }}</span>
                <span class="hidden text-small sm:block">{{ setting('site_name_np') }}</span>
                @if (setting('affiliation'))<span class="hidden text-[0.7rem] font-semibold tracking-wide uppercase opacity-75 min-[480px]:block">{{ setting('affiliation') }}</span>@endif
            </span>
        </a>
        {{-- Hovering one dropdown hides the other, even when that one still has keyboard focus --}}
        <nav class="hidden items-center gap-7 xl:flex [&:has(.group:hover)_.group:not(:hover)>div]:hidden" aria-label="Main">
            <a href="{{ route('home') }}" @class(['link-ink', 'underline' => request()->routeIs('home')])>Home</a>
            <a href="{{ route('notices.index') }}" @class(['link-ink', 'underline' => request()->routeIs('notices.*')])>Notices</a>
            {{-- Opens on hover and on keyboard focus, so it needs no JavaScript --}}
            <div class="group relative">
                <a href="{{ route('programs.index') }}" aria-haspopup="true" class="inline-flex items-center gap-1.5 no-underline"><span @class(['link-ink', 'underline' => request()->routeIs('programs.*')])>Programs</span><svg aria-hidden="true" viewBox="0 0 20 20" class="size-4 transition group-hover:rotate-180 group-focus-within:rotate-180"><path fill="none" stroke="currentColor" stroke-width="2" d="m5 8 5 5 5-5"/></svg></a>
                <div class="invisible absolute left-1/2 top-full z-50 w-80 -translate-x-1/2 pt-3 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                    <ul class="space-y-1.5 bg-slip p-5 shadow-lg">
                        @foreach ($nav['programs'] as $p)<li><a class="link-ink" href="{{ route('programs.show', $p->slug) }}">{{ $p->name }} ({{ $p->short_name }})</a></li>@endforeach
                    </ul>
                </div>
            </div>
            @if ($departments->isNotEmpty())
                <div class="group relative">
                    <button type="button" aria-haspopup="true" class="inline-flex cursor-pointer items-center gap-1.5"><span @class(['link-ink', 'underline' => $onDepartment])>Departments</span><svg aria-hidden="true" viewBox="0 0 20 20" class="size-4 transition group-hover:rotate-180 group-focus-within:rotate-180"><path fill="none" stroke="currentColor" stroke-width="2" d="m5 8 5 5 5-5"/></svg></button>
                    <div class="invisible absolute left-1/2 top-full z-50 w-72 -translate-x-1/2 pt-3 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                        <ul class="space-y-1.5 bg-slip p-5 shadow-lg">
                            @foreach ($departments as $p)<li><a class="link-ink" href="{{ route('page', $p->slug) }}">{{ $p->title }}</a></li>@endforeach
                        </ul>
                    </div>
                </div>
            @endif
            <a href="{{ route('page', 'introduction') }}" @class(['link-ink', 'underline' => request()->routeIs('page') && ! $onDepartment])>About</a>
            <a href="{{ route('gallery') }}" @class(['link-ink', 'underline' => request()->routeIs('gallery', 'album')])>Gallery</a>
            <a href="{{ route('contact') }}" @class(['link-ink', 'underline' => request()->routeIs('contact')])>Contact</a>
        </nav>
        <div class="flex shrink-0 items-center gap-1 sm:gap-2">
            {{-- Everything else lives in one native disclosure, so it works without JavaScript --}}
            <details class="group">
                <summary class="cursor-pointer list-none px-2 py-2 font-semibold sm:px-3 [&::-webkit-details-marker]:hidden">Menu</summary>
                <div class="absolute inset-x-0 top-full hidden max-h-[80vh] overflow-y-auto bg-slip group-open:block">
                    <div class="wrap grid gap-8 py-8 sm:grid-cols-2 lg:grid-cols-4">
                        <a class="link-ink justify-self-start font-semibold sm:col-span-full xl:hidden" href="{{ route('home') }}">Home</a>
                        <div>
                            <p class="font-semibold">About</p>
                            <ul class="mt-3 space-y-2">
                                @foreach ($nav['pages']->where('menu', 'about') as $p)<li><a class="link-ink" href="{{ route('page', $p->slug) }}">{{ $p->title }}</a></li>@endforeach
                                <li><a class="link-ink" href="{{ route('team') }}">Team and committee</a></li>
                            </ul>
                        </div>
                        <div>
                            <p class="font-semibold">Study</p>
                            <ul class="mt-3 space-y-2">
                                @foreach ($nav['programs'] as $p)<li><a class="link-ink" href="{{ route('programs.show', $p->slug) }}">{{ $p->name }} ({{ $p->short_name }})</a></li>@endforeach
                                @foreach ($nav['pages']->where('menu', 'academics') as $p)<li><a class="link-ink" href="{{ route('page', $p->slug) }}">{{ $p->title }}</a></li>@endforeach
                                <li><a class="link-ink" href="{{ route('downloads') }}">Downloads</a></li>
                            </ul>
                        </div>
                        <div>
                            <p class="font-semibold">Departments</p>
                            <ul class="mt-3 space-y-2">
                                @foreach ($departments as $p)<li><a class="link-ink" href="{{ route('page', $p->slug) }}">{{ $p->title }}</a></li>@endforeach
                            </ul>
                        </div>
                        <div>
                            <p class="font-semibold">Students</p>
                            <ul class="mt-3 space-y-2">
                                @foreach ($nav['pages']->where('menu', 'students') as $p)<li><a class="link-ink" href="{{ route('page', $p->slug) }}">{{ $p->title }}</a></li>@endforeach
                            </ul>
                        </div>
                        <div>
                            <p class="font-semibold">Transparency</p>
                            <ul class="mt-3 space-y-2">
                                @foreach ($nav['pages']->where('menu', 'transparency') as $p)<li><a class="link-ink" href="{{ route('page', $p->slug) }}">{{ $p->title }}</a></li>@endforeach
                            </ul>
                        </div>
                        <div>
                            <p class="font-semibold">News</p>
                            <ul class="mt-3 space-y-2">
                                <li><a class="link-ink" href="{{ route('notices.index') }}">Notices</a></li>
                                <li><a class="link-ink" href="{{ route('news.index') }}">News</a></li>
                                <li><a class="link-ink" href="{{ route('events.index') }}">Events</a></li>
                                <li><a class="link-ink" href="{{ route('gallery') }}">Photo gallery</a></li>
                            </ul>
                        </div>
                        <form action="{{ route('search') }}" role="search">
                            <label for="menu-search" class="font-semibold">Search the website</label>
                            <input id="menu-search" name="q" type="search" placeholder="Notices, programs, forms" class="mt-3 w-full bg-sand px-4 py-3 focus:outline-2 focus:outline-ink">
                        </form>
                    </div>
                </div>
            </details>
            <a href="{{ route('home') }}#apply" class="btn !px-4 !py-2.5 sm:!px-5">Apply</a>
        </div>
    </div>
</header>

<main id="main" class="flex-1">
    {{ $slot }}
</main>

<footer class="bg-forest-950 text-sand">
    <div class="wrap grid gap-12 py-16 sm:grid-cols-2 sm:py-20 lg:grid-cols-[1.5fr_1fr_1fr_1.4fr]">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if ($logo)<img src="{{ $logo }}" alt="" width="56" height="56" class="size-14 shrink-0 rounded-full bg-sand p-0.5">@endif
                <span class="leading-tight">
                    <span class="block text-lead font-semibold">{{ $name }}</span>
                    <span class="block">{{ setting('site_name_np') }}</span>
                </span>
            </a>
            <p class="mt-6 max-w-sm">A community campus at Shanischare Bazar, Arjundhara-7, Jhapa. {{ setting('affiliation') }}, since 2064 BS.</p>
            @if (setting('facebook'))
                <a href="{{ setting('facebook') }}" target="_blank" rel="noopener" class="mt-6 inline-flex items-center px-5 py-2.5 font-semibold border-2 border-sand transition hover:bg-sand hover:text-ink">Follow us on Facebook</a>
            @endif
        </div>
        <nav aria-label="Footer">
            <h2 class="text-lead font-semibold">Quick links</h2>
            <ul class="mt-5 [&_a]:inline-flex [&_a]:min-h-10 [&_a]:items-center">
                <li><a href="{{ route('page', 'introduction') }}" class="link-ink">About the campus</a></li>
                <li><a href="{{ route('programs.index') }}" class="link-ink">Programs</a></li>
                <li><a href="{{ route('notices.index') }}" class="link-ink">Notices</a></li>
                <li><a href="{{ route('news.index') }}" class="link-ink">News</a></li>
                <li><a href="{{ route('gallery') }}" class="link-ink">Gallery</a></li>
                <li><a href="{{ route('downloads') }}" class="link-ink">Downloads</a></li>
                <li><a href="{{ route('team') }}" class="link-ink">Team and committee</a></li>
            </ul>
        </nav>
        <div>
            <h2 class="text-lead font-semibold">Useful links</h2>
            <ul class="mt-5 [&_a]:inline-flex [&_a]:min-h-10 [&_a]:items-center">
                @foreach (Setting::rows(setting('important_links')) as [$label, $url])
                    <li><a href="{{ $url ?? '#' }}" target="_blank" rel="noopener" class="link-ink">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2 class="text-lead font-semibold">Contact us</h2>
            <ul class="mt-5 [&_a]:inline-flex [&_a]:min-h-10 [&_a]:items-center">
                <li><a href="{{ route('contact') }}" class="link-ink">{{ setting('address') }}</a></li>
                @foreach ($phones as $phone)<li><a href="{{ $tel($phone) }}" class="link-ink">{{ $phone }}</a></li>@endforeach
                @if (setting('email'))<li><a href="mailto:{{ setting('email') }}" class="link-ink break-all">{{ setting('email') }}</a></li>@endif
                @if (setting('office_hours'))<li>{{ setting('office_hours') }}</li>@endif
            </ul>
        </div>
    </div>
    <div class="bg-black/20">
        <div class="wrap flex flex-wrap items-center justify-between gap-3 py-5 text-small">
            <p>© {{ now()->year }} {{ $name }}. All rights reserved.</p>
            <a href="{{ route('admin.login') }}" class="link-ink inline-flex min-h-10 items-center">Staff login</a>
        </div>
    </div>
</footer>
</body>
</html>
