@php($subjects = array_filter(array_map('trim', preg_split('/\R/', (string) $program->subjects))))
<x-layouts.site :title="$program->name.' ('.$program->short_name.')'" :description="$program->summary" :image="App\Models\Content::url($program->image)">
    <x-page-header :title="$program->name" :subtitle="$program->summary" :crumbs="['Programs' => route('programs.index'), $program->short_name => route('programs.show', $program->slug)]">
        <dl class="mt-8 flex flex-wrap gap-3">
            @foreach (['Faculty' => $program->faculty, 'Duration' => $program->duration, 'Seats' => $program->seats, 'Affiliation' => 'Tribhuvan University'] as $label => $value)
                @if ($value)
                    <div class="rounded-2xl bg-white/10 px-5 py-3 ring-1 ring-white/15">
                        <dt class="text-xs text-white/60">{{ $label }}</dt>
                        <dd class="font-semibold">{{ $value }}</dd>
                    </div>
                @endif
            @endforeach
        </dl>
    </x-page-header>
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_22rem]">
        <article>
            @if ($program->image)<img src="{{ App\Models\Content::url($program->image) }}" alt="" class="mb-10 w-full rounded-3xl object-cover">@endif
            <div class="prose-campus max-w-3xl">{!! $program->body !!}</div>
        </article>
        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            @if ($subjects)
                <div class="rounded-3xl border border-forest-900/10 bg-white p-7">
                    <h2 class="text-xl font-semibold text-forest-900">Subjects</h2>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($subjects as $subject)
                            <li class="flex gap-3"><x-icon name="check" class="mt-1 size-4 shrink-0 text-gold-500"/>{{ $subject }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @if ($program->eligibility)
                <div class="rounded-3xl bg-forest-50 p-7 ring-1 ring-forest-900/5">
                    <h2 class="text-xl font-semibold text-forest-900">Who can apply</h2>
                    <p class="mt-3 leading-relaxed text-ink/75">{{ $program->eligibility }}</p>
                </div>
            @endif
            <a href="{{ route('contact', ['program' => $program->short_name]) }}#inquiry" class="flex items-center justify-center gap-2 rounded-full bg-gold-500 px-6 py-3.5 font-semibold text-forest-950 hover:bg-gold-400">Ask about {{ $program->short_name }} admission <x-icon name="arrow" class="size-4"/></a>
        </aside>
    </div>
</x-layouts.site>
