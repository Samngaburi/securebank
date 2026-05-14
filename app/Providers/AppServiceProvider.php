<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public const USER_HOME = '/user/dashboard';
    public const ADMIN_HOME = '/admin/dashboard';
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. Force HTTPS in production (Crucial for banking apps)
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // 2. Eloquent Strict Mode
        // This prevents lazy loading, prevents silent mass assignment errors,
        // and prevents accessing missing attributes.
        Model::shouldBeStrict(! $this->app->isProduction());

        // 3. Use Tailwind for Pagination (Standard for Breeze/Filament)
        Paginator::useTailwind();
    }
}