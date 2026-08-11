<?php

namespace App\Providers;

use App\Models\GardenPlanting;
use App\Policies\PlantingPolicy;
use App\Providers\PlantHealth\FakePlantHealthProvider;
use App\Providers\PlantHealth\PlantHealthProviderInterface;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // FakePlantHealthProvider is the only provider wired up by default —
        // see App\Providers\PlantHealth\ExampleExternalPlantHealthProvider
        // for how a real provider would be bound here instead, reading its
        // URL/key from config('services.plant_health').
        $this->app->bind(PlantHealthProviderInterface::class, FakePlantHealthProvider::class);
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
