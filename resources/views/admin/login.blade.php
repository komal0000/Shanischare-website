<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Staff login · {{ setting('site_name', config('app.name')) }}</title>
    @fonts
    @vite(['resources/css/admin.css'])
</head>
<body class="grid min-h-screen place-items-center bg-forest-950 p-4">
<form method="POST" action="{{ route('admin.login') }}" class="w-full max-w-sm rounded-2xl bg-white p-8 shadow-2xl">
    @csrf
    <p class="text-sm font-semibold tracking-widest text-gold-500 uppercase">Staff login</p>
    <h1 class="mt-1 text-2xl font-semibold text-slate-900">{{ setting('site_name', config('app.name')) }}</h1>
    @error('email')<p class="mt-4 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">{{ $message }}</p>@enderror
    <label class="mt-6 block font-medium">Email
        <input name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="field">
    </label>
    <label class="mt-4 block font-medium">Password
        <input name="password" type="password" required autocomplete="current-password" class="field">
    </label>
    <label class="mt-4 flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="size-4 accent-forest-800"> Keep me logged in</label>
    <button class="btn-primary mt-6 w-full justify-center">Log in</button>
    <a href="{{ route('home') }}" class="mt-4 block text-center text-sm text-slate-500 hover:text-slate-800">← Back to website</a>
</form>
</body>
</html>
