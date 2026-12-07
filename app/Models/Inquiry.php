<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Not Content: a visitor's message must not clear the site cache.
class Inquiry extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_read' => 'boolean'];
}
