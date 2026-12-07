<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Post extends Content
{
    public const TYPES = ['notice' => 'Notices', 'news' => 'News', 'event' => 'Events'];

    /** URL segment for each type. */
    public const URLS = ['notice' => 'notices', 'news' => 'news', 'event' => 'events'];

    protected ?string $slugFrom = 'title';

    protected $casts = [
        'published_at' => 'datetime',
        'event_date' => 'datetime',
        'is_pinned' => 'boolean',
        'is_popup' => 'boolean',
    ];

    public function scopeLive(Builder $query, ?string $type = null): Builder
    {
        return $query->when($type, fn ($q) => $q->where('type', $type))
            ->where('published_at', '<=', now())
            ->orderByDesc('is_pinned')->orderByDesc('published_at');
    }

    public function link(): string
    {
        return route(self::URLS[$this->type].'.show', $this->slug);
    }

    public function isNew(): bool
    {
        return $this->published_at->gt(now()->subDays(7));
    }
}
