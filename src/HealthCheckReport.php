<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck;

use JaviDev\HealthCheck\Checks\HealthCheckResult;

final class HealthCheckReport
{
    /**
     * @param  array<int, HealthCheckResult>  $results
     */
    public function __construct(
        private readonly array $results,
    ) {}

    /**
     * @return array<int, HealthCheckResult>
     */
    public function results(): array
    {
        return $this->results;
    }

    public function ok(): bool
    {
        foreach ($this->results as $result) {
            if (! $result->ok()) {
                return false;
            }
        }

        return true;
    }

    public function passedCount(): int
    {
        return count(array_filter(
            $this->results,
            static fn (HealthCheckResult $result): bool => $result->ok(),
        ));
    }

    public function totalCount(): int
    {
        return count($this->results);
    }

    /**
     * @return list<array{name: string, ok: bool, status: string, message: string, duration_ms: float}>
     */
    public function toArray(): array
    {
        return array_map(
            static fn (HealthCheckResult $result): array => $result->toArray(),
            $this->results,
        );
    }
}
