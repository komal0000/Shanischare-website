<?php

use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

function setting(string $key, ?string $default = null): ?string
{
    return Setting::cached()[$key] ?? $default;
}

/** Bikram Sambat date, e.g. "Mangsir 19, 2083" (or Nepali digits with $locale = 'np'). */
function bs_date(?Carbon $date, string $format = 'F d, Y', string $locale = 'en'): string
{
    if (! $date) {
        return '';
    }
    $day = $date->toDateString();

    // The converter takes about 10 ms per call, so keep each answer.
    return Cache::memo()->rememberForever("bs:$day:$format:$locale", fn () => toNepaliDate($day, $format, $locale));
}
