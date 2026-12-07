<?php

namespace App\Models;

class Page extends Content
{
    protected ?string $slugFrom = 'title';

    protected $casts = ['is_published' => 'boolean'];
}
