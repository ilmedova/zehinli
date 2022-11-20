<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class LogUserActivityForBackpackServiceProvider extends ServiceProvider
{
    /**
     * Perform post-registration booting of services.
     *
     * @return void
     */
    public function boot(): void
    {
        // use the vendor configuration file as fallback
        $this->mergeConfigFrom(
            base_path('config/log-user-activity.php'),
            'backpack.log-user-activity'
        );
        $this->loadViewsFrom(base_path('resources/views'), 'log-user');
        $this->loadRoutesFrom(base_path('routes/backpack/custom.php'));
        Paginator::defaultView('log-user::vendor.pagination.bootstrap-4');
        Paginator::defaultSimpleView('log-user::vendor.pagination.bootstrap-4');

        if ($this->app->runningInConsole()) {
            $this->bootForConsole();
        }
    }

    /**
     * Register any package services.
     *
     * @return void
     */
    public function register(): void
    {
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        // return ['log-user-activity-for-backpack'];
    }

    /**
     * Console-specific booting.
     *
     * @return void
     */
    protected function bootForConsole(): void
    {
        // Publishing the views.
        $this->publishes([
            base_path('resources/views/vendor/backpack') => base_path('resources/views/vendor/backpack'),
        ], 'views');

        // Publish config file
        $this->publishes([
            base_path('config/custom.php') => config_path('backpack/custom.php'),
        ], 'config');
    }
}
