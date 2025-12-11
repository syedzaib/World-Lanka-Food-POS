<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Scheduling\Schedule;
use Filament\Facades\Filament;
use App\Filament\Widgets\TotalProducts;
use App\Filament\Widgets\LowStockProducts;
use App\Filament\Widgets\RecentSales;
use App\Filament\Widgets\FastMovingProducts;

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
        // Schedule the low-stock check to run every hour
        $this->app->booted(function () {
            $schedule = $this->app->make(Schedule::class);
            $schedule->command('inventory:check-low-stock')
                ->hourly()
                ->withoutOverlapping()
                ->onFailure(function () {
                    \Illuminate\Support\Facades\Log::error('Low stock check command failed.');
                });
        });

        // Register Filament dashboard widgets
        if (class_exists(Filament::class)) {
            Filament::registerWidgets([
                TotalProducts::class,
                LowStockProducts::class,
                RecentSales::class,
                FastMovingProducts::class,
            ]);
        }
    }
}

