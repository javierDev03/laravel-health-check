<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Checks;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

final class CacheCheck extends AbstractCheck
{
    private ?string $store = null;

    public function store(?string $store): self
    {
        $this->store = $store;

        return $this;
    }

    public function name(): string
    {
        return 'Cache';
    }

    protected function check(): HealthCheckResult
    {
        $store = Cache::store($this->store);
        $driver = $this->store ?? (string) config('cache.default');
        $key = 'health-check:probe:'.Str::uuid()->toString();
        $value = 'ok-'.Str::random(16);

        try {
            $store->put($key, $value, 10);
            $read = $store->get($key);

            if ($read !== $value) {
                return $this->fail('Read value does not match what was written');
            }

            return $this->pass("Write/read OK (driver: {$driver})");
        } finally {
            try {
                $store->forget($key);
            } catch (\Throwable) {
                // Best-effort cleanup — the check result already reflects the real outcome.
            }
        }
    }
}
