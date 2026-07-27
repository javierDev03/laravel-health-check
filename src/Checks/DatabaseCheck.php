<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Checks;

use Illuminate\Support\Facades\DB;

final class DatabaseCheck extends AbstractCheck
{
    private ?string $connection = null;

    public function connection(?string $connection): self
    {
        $this->connection = $connection;

        return $this;
    }

    public function name(): string
    {
        return 'Database';
    }

    protected function check(): HealthCheckResult
    {
        $connection = DB::connection($this->connection);
        $connection->getPdo();
        $connection->select('select 1');

        return $this->pass('Connection OK ('.$connection->getName().')');
    }
}
