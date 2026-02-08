<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {

    }
    protected $namespace='App\\Http\\Controllers';
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
