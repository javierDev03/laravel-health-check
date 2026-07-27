<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Checks;

use Illuminate\Support\Facades\Queue;

final class QueueCheck extends AbstractCheck
{
    private ?string $connection = null;

    public function connection(?string $connection): self
    {
        $this->connection = $connection;

        return $this;
    }

    public function name(): string
    {
        return 'Queue';
    }

    protected function check(): HealthCheckResult
    {
        $connectionName = $this->connection ?? (string) config('queue.default');
        $size = Queue::connection($connectionName)->size();

        return $this->pass("Connection '{$connectionName}' OK ({$size} pending jobs)");
    }
}
