<?php

namespace App\Models;

class Download extends Content
{
    protected $casts = ['published_at' => 'datetime'];

    public function extension(): string
    {
        return strtoupper(pathinfo($this->file, PATHINFO_EXTENSION));
    }
}
