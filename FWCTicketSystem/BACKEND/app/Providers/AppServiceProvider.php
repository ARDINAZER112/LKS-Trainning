<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        config(['database.connections.mysql.timezone' => '+00:00']);
    }

    public function boot(): void
    {
        //
    }
}
