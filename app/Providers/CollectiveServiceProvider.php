<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class CollectiveServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(CollectiveService::class, function ($app) {
            return new CollectiveService();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
