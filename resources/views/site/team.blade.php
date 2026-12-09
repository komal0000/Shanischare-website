<x-layouts.site title="Team & Committee">
    <x-page-header title="Team & Committee" subtitle="The people who run, teach and serve at the campus." :crumbs="['Team & Committee' => route('team')]">
        @if ($groups->count() > 1)
            <nav class="mt-8 flex flex-wrap gap-2" aria-label="Jump to group">
                @foreach (App\Models\Person::GROUPS as $key => $label)
                    @if ($groups->has($key))<a href="#{{ $key }}" class="inline-flex min-h-10 items-center rounded-full bg-white/10 px-4 text-sm font-semibold ring-1 ring-white/15 hover:bg-white/20">{{ $label }}</a>@endif
                @endforeach
            </nav>
        @endif
    </x-page-header>
    <div class="mx-auto max-w-7xl space-y-16 px-4 py-14 sm:px-6">
        @foreach (App\Models\Person::GROUPS as $key => $label)
            @if ($groups->has($key))
                <section id="{{ $key }}" class="scroll-mt-28">
                    <h2 class="text-2xl font-semibold text-forest-900 sm:text-3xl">{{ $label }}</h2>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($groups[$key] as $person)
                            <x-person-card :person="$person"/>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
        @if ($groups->isEmpty())
            <p class="rounded-3xl bg-white p-10 text-center text-ink/60 ring-1 ring-forest-900/10">The team list will be published soon.</p>
        @endif
    </div>
</x-layouts.site>
