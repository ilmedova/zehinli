<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {

            Route::group([
                'prefix' => 'api',
            ], function () {

                Route::middleware(['api','localization', 'version'])
                ->prefix('auth')
                ->namespace($this->namespace)
                ->group(base_path('routes/auth.php'));

                Route::middleware(['api','localization', 'auth:sanctum', 'device', 'version'])
                ->prefix('account')
                ->namespace($this->namespace)
                ->group(base_path('routes/account.php'));

                Route::middleware(['api','localization', 'auth:sanctum', 'device', 'version'])
                ->prefix('game')
                ->namespace($this->namespace)
                ->group(base_path('routes/game.php'));

                Route::middleware(['api','localization', 'auth:sanctum', 'device', 'version'])
                    ->prefix('coins')
                    ->namespace($this->namespace)
                    ->group(base_path('routes/coins.php'));

                Route::middleware(['api','localization', 'auth:sanctum', 'device', 'version'])
                ->prefix('billing')
                ->namespace($this->namespace)
                ->group(base_path('routes/billing.php'));

                Route::middleware(['api','localization', 'auth:sanctum', 'device', 'version'])
                ->prefix('specialists')
                ->namespace($this->namespace)
                ->group(base_path('routes/specialists.php'));

                Route::middleware(['api','localization', 'auth:sanctum', 'device', 'version'])
                ->prefix('missions')
                ->namespace($this->namespace)
                ->group(base_path('routes/missions.php'));

                Route::middleware(['api','localization', 'auth:sanctum', 'device', 'version'])
                ->prefix('books')
                ->namespace($this->namespace)
                ->group(base_path('routes/books.php'));

                Route::middleware(['api','localization', 'auth:sanctum', 'device', 'version'])
                ->prefix('notifications')
                ->namespace($this->namespace)
                ->group(base_path('routes/notifications.php'));

            });


            Route::middleware(['api','localization', 'device'])
                ->prefix('api')
                ->group(base_path('routes/api.php'));



            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
