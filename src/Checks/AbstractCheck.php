<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Checks;

use Throwable;

/**
 * @phpstan-consistent-constructor
 */
abstract class AbstractCheck implements HealthCheck
{
    public function __construct() {}

    public static function new(): static
    {
        return new static;
    }

    abstract public function name(): string;

    /**
     * Perform the actual check. Throw or return a fail result on errors.
     * Duration is measured by {@see run()} — do not time inside this method.
     */
    abstract protected function check(): HealthCheckResult;

    final public function run(): HealthCheckResult
    {
        $start = hrtime(true);

        try {
            return $this->check()->withDuration($this->elapsedMs($start));
        } catch (Throwable $e) {
            return HealthCheckResult::fail(
                $this->name(),
                $e->getMessage(),
                $this->elapsedMs($start),
            );
        }
    }

    protected function pass(string $message): HealthCheckResult
    {
        return HealthCheckResult::pass($this->name(), $message);
    }

    protected function fail(string $message): HealthCheckResult
    {
        return HealthCheckResult::fail($this->name(), $message);
    }

    private function elapsedMs(int $start): float
    {
        return (hrtime(true) - $start) / 1_000_000;
    }
}
