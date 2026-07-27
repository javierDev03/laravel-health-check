<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck;

use Illuminate\Support\ServiceProvider;
use JaviDev\HealthCheck\Commands\HealthCheckCommand;

final class HealthCheckServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/health-check.php', 'health-check');

        $this->app->singleton(HealthChecker::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                HealthCheckCommand::class,
            ]);

            $this->publishes([
                __DIR__.'/../config/health-check.php' => config_path('health-check.php'),
            ], 'health-check-config');
        }
    }
}
