<?php

namespace App\Providers;

use App\Models\Intercanvi;
use App\Models\Servei;
use App\Policies\IntercanviPolicy;
use App\Policies\ServeiPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(Intercanvi::class, IntercanviPolicy::class);
        Gate::policy(Servei::class, ServeiPolicy::class);
    }
}
