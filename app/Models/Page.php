<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['slug', 'title', 'subtitle', 'intro', 'body', 'header_image', 'meta_description', 'show_in_footer', 'is_published'];

    protected $casts = ['show_in_footer' => 'boolean', 'is_published' => 'boolean', 'is_system' => 'boolean'];
}
