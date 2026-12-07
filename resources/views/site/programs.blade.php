<x-layouts.site title="Programs">
    <x-page-header title="Programs" subtitle="Four-year bachelor degrees of Tribhuvan University, taught close to home." :crumbs="['Programs' => route('programs.index')]"/>
    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-14 sm:px-6">
        @foreach ($programs as $program)
            <a href="{{ route('programs.show', $program->slug) }}" class="group grid gap-8 border border-forest-900/10 bg-white p-8 transition hover:border-forest-700 sm:p-10 lg:grid-cols-[14rem_1fr_auto] lg:items-center">
                <span class="font-display text-6xl font-bold text-forest-800">{{ $program->short_name }}</span>
                <span>
                    <span class="block text-sm font-semibold text-forest-700">{{ $program->faculty }}</span>
                    <span class="mt-2 block font-display text-3xl font-semibold text-forest-900">{{ $program->name }}</span>
                    <span class="mt-3 block max-w-2xl text-ink/70">{{ $program->summary }}</span>
                    <span class="mt-4 flex flex-wrap gap-2 text-sm font-medium">
                        @if ($program->duration)<span class="rounded-full bg-forest-100 px-3 py-1">{{ $program->duration }}</span>@endif
                        @if ($program->seats)<span class="rounded-full bg-forest-100 px-3 py-1">{{ $program->seats }} seats</span>@endif
                    </span>
                </span>
                <span class="inline-flex items-center gap-2 font-semibold text-forest-800">Details <x-icon name="arrow" class="size-4 transition group-hover:translate-x-1"/></span>
            </a>
        @endforeach
    </div>
</x-layouts.site>
