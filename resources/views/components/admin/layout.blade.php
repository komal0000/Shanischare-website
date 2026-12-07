@props(['title'])
@php($unread = App\Models\Inquiry::where('is_read', false)->count())
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} · Admin · {{ setting('site_name', config('app.name')) }}</title>
    @fonts
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="lg:flex">
<aside class="bg-forest-950 text-white/75 lg:fixed lg:inset-y-0 lg:w-64 lg:overflow-y-auto">
    <div class="flex items-center justify-between px-5 py-5">
        <a href="{{ route('admin.dashboard') }}" class="font-semibold text-white">{{ Str::limit(setting('site_name', 'Campus'), 28) }}<span class="block text-xs font-normal text-white/50">Admin panel</span></a>
        <a href="{{ route('home') }}" target="_blank" class="rounded-lg bg-white/10 px-2.5 py-1.5 text-xs font-semibold hover:bg-white/20">View site</a>
    </div>
    <nav class="flex gap-1 overflow-x-auto px-3 pb-4 lg:flex-col [&_a]:flex [&_a]:shrink-0 [&_a]:items-center [&_a]:gap-3 [&_a]:rounded-lg [&_a]:px-3 [&_a]:py-2 [&_a:hover]:bg-white/10 [&_a:hover]:text-white">
        <a href="{{ route('admin.dashboard') }}" @class(['bg-white/10 text-white' => request()->routeIs('admin.dashboard')])><x-icon name="home" class="size-5"/>Dashboard</a>
        @foreach (config('admin.resources') as $key => $r)
            <a href="{{ route('admin.resource.index', $key) }}" @class(['bg-white/10 text-white' => request()->route('resource') === $key])>
                <x-icon :name="$r['icon']" class="size-5"/>{{ $r['label'] }}
                @if ($key === 'inquiries' && $unread)<span class="ml-auto rounded-full bg-gold-500 px-2 text-xs font-bold text-forest-950">{{ $unread }}</span>@endif
            </a>
        @endforeach
        <a href="{{ route('admin.settings') }}" @class(['bg-white/10 text-white' => request()->routeIs('admin.settings')])><x-icon name="cog" class="size-5"/>Site settings</a>
    </nav>
</aside>
<div class="min-w-0 flex-1 lg:pl-64">
    <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-6 py-4">
        <h1 class="text-xl font-semibold text-slate-900">{{ $title }}</h1>
        <div class="flex items-center gap-3 text-sm">
            <span class="hidden text-slate-500 sm:inline">{{ bs_date(now(), 'd F Y') }} · {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn-ghost !py-1.5"><x-icon name="logout" class="size-4"/>Log out</button></form>
        </div>
    </header>
    <main class="p-4 sm:p-6">
        @if (session('ok'))
            <p class="mb-5 flex items-center gap-2 rounded-lg bg-forest-50 px-4 py-3 font-medium text-forest-900 ring-1 ring-forest-700/20" role="status"><x-icon name="check" class="size-5"/>{{ session('ok') }}</p>
        @endif
        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-red-800 ring-1 ring-red-200" role="alert">
                <p class="font-semibold">Please fix these:</p>
                <ul class="mt-1 list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        {{ $slot }}
    </main>
</div>
</body>
</html>
