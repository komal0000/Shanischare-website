@props(['date', 'dark' => false])
{{-- Bikram Sambat day and month, with the AD date as a tooltip. --}}
<time datetime="{{ $date->toDateString() }}" title="{{ $date->format('j F Y') }} AD" @class([
    'flex w-16 shrink-0 flex-col items-center rounded-xl py-1.5 leading-none',
    'bg-forest-50 text-forest-900 ring-1 ring-forest-900/10' => ! $dark,
    'bg-white/10 text-white ring-1 ring-white/15' => $dark,
])>
    <span class="font-display text-2xl font-semibold">{{ bs_date($date, 'd') }}</span>
    <span class="mt-1 text-[0.68rem] font-semibold opacity-70">{{ bs_date($date, 'F') }}</span>
</time>
