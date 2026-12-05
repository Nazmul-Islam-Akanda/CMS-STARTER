<?php

namespace App\Providers;

use App\Models\BusinessSettings;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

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
        // 1. Force HTTPS in Production
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // 2. Database query logging
        if (config('app.debug')) {
            DB::listen(function($query) {
                Log::info(
                    $query->sql,
                    $query->bindings,
                    $query->time
                );
            });
        }

        // 3. Share global business settings
        if (!app()->runningInConsole()) {
            try {
                $settings = Cache::rememberForever('business_settings:first', function () {
                    return BusinessSettings::first();
                });
                View::share('settings', $settings);
            } catch (\Exception $e) {
                // If the table doesn't exist yet (e.g., fresh migrate), fail gracefully without breaking the app
                View::share('settings', null);
            }
        }

        // 4. Blade directives
        Blade::directive('hasPermission', function ($permission) {
            return "<?php if (checkAdminPermission($permission)) : ?>";
        });

        Blade::directive('endHasPermission', function () {
            return "<?php endif; ?>";
        });
    }

}
