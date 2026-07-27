<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Checks;

interface HealthCheck
{
    /**
     * Human-readable check name, e.g. "Database", "Cache".
     */
    public function name(): string;

    /**
     * Run the check and return a HealthCheckResult.
     */
    public function run(): HealthCheckResult;
}
