<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Dump database disimpan dalam UTC. Paksa session MySQL ke UTC supaya
        // kolom TIMESTAMP selalu terbaca konsisten, apa pun timezone server MySQL.
        config(['database.connections.mysql.timezone' => '+00:00']);
    }

    public function boot(): void
    {
        //
    }
}
