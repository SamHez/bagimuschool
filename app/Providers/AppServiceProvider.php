<?php

namespace App\Providers;

use App\Support\StaffAssetManager;
use Filament\Support\Assets\AssetManager;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(AssetManager::class, StaffAssetManager::class);
    }
}
