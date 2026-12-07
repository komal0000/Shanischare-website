<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Base for every model the admin edits: any change clears the site cache. */
abstract class Content extends Model
{
    protected $guarded = ['id'];

    /** Column the slug is made from; null when the model has no slug. */
    protected ?string $slugFrom = null;

    protected static function booted(): void
    {
        static::saving(function (Content $model) {
            if ($model->slugFrom && blank($model->slug)) {
                $model->slug = $model->uniqueSlug($model->{$model->slugFrom});
            }
        });
        // shortcut: flushes the whole cache on any edit; fine for one small site, use tags if the cache is shared.
        static::saved(fn () => Cache::memo()->flush());
        static::deleted(fn () => Cache::memo()->flush());
    }

    public function getRouteKeyName(): string
    {
        return $this->slugFrom ? 'slug' : 'id';
    }

    public static function url(?string $path): ?string
    {
        return $path ? Storage::url($path) : null;
    }

    private function uniqueSlug(string $text): string
    {
        // Nepali titles slug to nothing, so fall back to a short random word.
        $base = Str::slug($text) ?: Str::lower(Str::random(8));
        $base = Str::limit($base, 80, '');
        $slug = $base;
        for ($i = 2; static::where('slug', $slug)->whereKeyNot($this->getKey())->exists(); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }
}
