<?php

namespace App\Models;

class Page extends Content
{
    /** Header menu groups a page can sit under. */
    public const MENUS = ['about' => 'About', 'academics' => 'Academics', 'departments' => 'Departments', 'students' => 'Students', 'transparency' => 'Transparency'];

    protected ?string $slugFrom = 'title';

    protected $casts = ['is_published' => 'boolean'];
}
