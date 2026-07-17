<?php

namespace OneDigi\Affiliate;

use Illuminate\Support\ServiceProvider;
use OneDigi\Affiliate\Services\CommissionCalculator;

class AffiliateServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/affiliate.php', 'affiliate');

        $this->app->singleton(CommissionCalculator::class, function (): CommissionCalculator {
            return new CommissionCalculator((int) config('affiliate.money_precision', 2));
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'affiliate');

        $this->publishes([
            __DIR__ . '/../config/affiliate.php' => config_path('affiliate.php'),
        ], 'affiliate-config');

        $this->publishes([
            __DIR__ . '/../public' => public_path('vendor/affiliate'),
        ], 'affiliate-assets');
    }
}
