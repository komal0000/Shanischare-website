@props(['person'])
<div class="flex flex-col items-center rounded-3xl border border-forest-900/10 bg-white p-6 text-center">
    @if ($person->photo)
        <img src="{{ App\Models\Content::url($person->photo) }}" alt="{{ $person->name }}" loading="lazy" class="size-28 rounded-full object-cover ring-4 ring-forest-50">
    @else
        <span class="grid size-28 place-items-center rounded-full bg-forest-800 font-display text-3xl text-gold-400 ring-4 ring-forest-50">{{ Str::of($person->name)->explode(' ')->map(fn ($w) => mb_substr($w, 0, 1))->take(2)->implode('') }}</span>
    @endif
    <p class="mt-4 text-lg font-semibold text-forest-900">{{ $person->name }}</p>
    <p class="text-forest-700">{{ $person->designation }}</p>
    @if ($person->department || $person->qualification)
        <p class="mt-1 text-sm text-ink/60">{{ collect([$person->department, $person->qualification])->filter()->implode(' · ') }}</p>
    @endif
    @if ($person->phone || $person->email)
        <div class="mt-3 flex flex-wrap justify-center gap-x-4 text-sm">
            @if ($person->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $person->phone) }}" class="text-ink/70 hover:text-forest-700">{{ $person->phone }}</a>@endif
            @if ($person->email)<a href="mailto:{{ $person->email }}" class="text-ink/70 hover:text-forest-700">{{ $person->email }}</a>@endif
        </div>
    @endif
    @if ($person->message)
        <a href="{{ route('message', $person) }}" class="mt-4 inline-flex min-h-10 items-center text-sm font-semibold text-forest-700 hover:underline">Read message</a>
    @endif
</div>
