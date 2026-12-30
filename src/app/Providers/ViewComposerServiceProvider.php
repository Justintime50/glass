<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ViewComposerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        view()->composer('*', 'App\Http\ViewComposers\SettingsComposer');
    }
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }
}
