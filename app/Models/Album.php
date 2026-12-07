<?php

namespace App\Models;

class Album extends Content
{
    protected ?string $slugFrom = 'title';

    protected $casts = ['images' => 'array', 'album_date' => 'date'];

    public function cover(): ?string
    {
        return static::url($this->images[0] ?? null);
    }
}
