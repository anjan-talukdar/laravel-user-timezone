<?php

namespace AnjanTalukdar\UserTimezone;

use Illuminate\Support\ServiceProvider;

class UserTimezoneServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/user-timezone.php',
            'user-timezone'
        );

        if (file_exists(__DIR__ . '/helpers.php')) {
            require_once __DIR__ . '/helpers.php';
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/user-timezone.php' => config_path('user-timezone.php'),
            ], 'user-timezone-config');

            $this->publishes([
                __DIR__ . '/../database/migrations/' => database_path('migrations'),
            ], 'user-timezone-migrations');

            $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        }
    }
}
