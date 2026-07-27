<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck;

use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;
use JaviDev\HealthCheck\Checks\HealthCheck;

final class HealthChecker
{
    public function __construct(
        private readonly Container $container,
    ) {}

    /**
     * @param  array<int, mixed>|null  $checks
     */
    public function run(?array $checks = null): HealthCheckReport
    {
        $checks ??= config('health-check.checks', []);

        if (! is_array($checks)) {
            throw new InvalidArgumentException('Health check configuration must be an array of check classes.');
        }

        $results = [];

        foreach ($checks as $check) {
            $results[] = $this->resolve($check)->run();
        }

        return new HealthCheckReport($results);
    }

    private function resolve(mixed $check): HealthCheck
    {
        if ($check instanceof HealthCheck) {
            return $check;
        }

        if (! is_string($check) || $check === '') {
            throw new InvalidArgumentException(
                'Each health check must be a class-string or an instance of '.HealthCheck::class
            );
        }

        $instance = $this->container->make($check);

        if (! $instance instanceof HealthCheck) {
            throw new InvalidArgumentException(
                sprintf('[%s] must implement %s', $check, HealthCheck::class)
            );
        }

        return $instance;
    }
}
