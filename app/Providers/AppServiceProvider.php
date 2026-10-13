<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // AR / camera features and secure cookies require HTTPS.
        if ($this->app->isProduction()) {
            URL::forceHttps();
        }

        // Surface N+1 queries, silently discarded attributes and missing
        // attributes during development; never break production.
        Model::shouldBeStrict(! $this->app->isProduction());
    }
}
