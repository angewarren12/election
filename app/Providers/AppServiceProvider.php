<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Election;
use App\Observers\ElectionObserver;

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
        // Enregistrer l'observer pour les élections
        Election::observe(ElectionObserver::class);
    }
}
