<x-layouts.site title="Page not found">
    <section class="mx-auto max-w-2xl px-4 py-24 text-center">
        <p class="font-display text-8xl font-bold text-forest-800">404</p>
        <h1 class="mt-4 text-3xl font-semibold text-forest-900">This page is not here.</h1>
        <p class="mt-3 text-ink/70">It may have moved, or the link may be wrong.</p>
        <div class="mt-8 flex justify-center gap-3">
            <a href="{{ route('home') }}" class="rounded-full bg-forest-800 px-6 py-3 font-semibold text-white hover:bg-forest-700">Go home</a>
            <a href="{{ route('notices.index') }}" class="rounded-full px-6 py-3 font-semibold text-forest-900 ring-1 ring-forest-900/15 hover:bg-forest-50">See notices</a>
        </div>
    </section>
</x-layouts.site>
