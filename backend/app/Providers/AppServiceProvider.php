<?php

namespace App\Providers;

use App\Models\GardenPlanting;
use App\Policies\PlantingPolicy;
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
        // Explicit binding rather than relying on the GardenPlanting ->
        // GardenPlantingPolicy naming convention, since this policy is
        // deliberately named after the domain concept (Planting) it
        // authorizes, not the Eloquent model's table-derived class name.
        Gate::policy(GardenPlanting::class, PlantingPolicy::class);
    }
}
