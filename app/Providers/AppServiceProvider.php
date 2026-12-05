<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        date_default_timezone_set(config('shop.timezone'));
        Paginator::defaultView('partials.pagination');
    }
}
