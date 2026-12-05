<?php

namespace App\Http\Controllers;

use App\Models\Page;

abstract class Controller
{
    /** Header content (title, subtitle, image) for a built-in page, editable in admin. */
    protected function page(string $slug, string $title): Page
    {
        return Page::where('slug', $slug)->first() ?? new Page(['slug' => $slug, 'title' => $title]);
    }
}
