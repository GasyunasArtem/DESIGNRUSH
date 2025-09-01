<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use App\Models\Provider;
use App\Policies\ProviderPolicy;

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
        Gate::policy(Provider::class, ProviderPolicy::class);
        
        Route::bind('provider', function ($value) {
            $provider = Provider::where('slug', $value)->first();
            if (!$provider) {
                abort(404);
            }
            return $provider;
        });
    }
}
