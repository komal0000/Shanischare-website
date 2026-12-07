<?php

namespace App\Models;

class Person extends Content
{
    public const GROUPS = [
        'committee' => 'Campus Management Committee',
        'admin' => 'Administration',
        'teaching' => 'Teaching Staff',
        'non_teaching' => 'Non-teaching Staff',
    ];

    protected $table = 'people';
}
