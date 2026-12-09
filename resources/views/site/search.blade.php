<x-layouts.site title="Search">
    <x-page-header title="Search" :crumbs="['Search' => route('search')]">
        <form action="{{ route('search') }}" class="mt-8 flex max-w-2xl gap-2" role="search">
            <input name="q" value="{{ $q }}" type="search" autofocus placeholder="Notices, programs, forms…" aria-label="Search" class="min-w-0 flex-1 rounded-full bg-white px-4 py-3.5 sm:px-6 text-ink focus:ring-4 focus:ring-gold-500/40 focus:outline-none">
            <button class="shrink-0 rounded-full bg-gold-500 px-5 py-3.5 sm:px-6 font-semibold text-forest-950 hover:bg-gold-400">Search</button>
        </form>
    </x-page-header>
    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
        @if (mb_strlen($q) >= 2)
            <p class="mb-6 text-ink/60">{{ $results->count() }} {{ Str::plural('result', $results->count()) }} for “{{ $q }}”</p>
            <div class="divide-y divide-forest-900/10 overflow-hidden rounded-3xl bg-white ring-1 ring-forest-900/10">
                @forelse ($results as $r)
                    <a href="{{ $r['url'] }}" class="flex items-center gap-4 p-5 hover:bg-forest-50">
                        <span class="w-24 shrink-0 text-xs font-semibold text-forest-700">{{ $r['type'] }}</span>
                        <span class="flex-1 font-medium">{{ $r['title'] }}</span>
                        @if ($r['date'])<span class="text-sm text-ink/50">{{ bs_date($r['date']) }}</span>@endif
                    </a>
                @empty
                    <p class="p-10 text-center text-ink/60">Nothing found. Try another word.</p>
                @endforelse
            </div>
        @else
            <p class="text-ink/60">Type at least 2 letters.</p>
        @endif
    </div>
</x-layouts.site>
