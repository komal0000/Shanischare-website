<?php

namespace App\Models;

use Illuminate\Support\Facades\Cache;

class Setting extends Content
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    /** All settings as key => value, cached until the next edit. */
    public static function cached(): array
    {
        return Cache::memo()->rememberForever('settings', fn () => static::pluck('value', 'key')->all());
    }

    /** Lines of "A | B" text split into rows of trimmed parts. */
    public static function rows(?string $text): array
    {
        return collect(preg_split('/\R/', (string) $text))
            ->map(fn ($line) => array_map('trim', explode('|', $line)))
            ->filter(fn ($parts) => $parts[0] !== '')
            ->values()->all();
    }
}
