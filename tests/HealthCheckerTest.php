<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Tests;

use InvalidArgumentException;
use JaviDev\HealthCheck\Checks\CacheCheck;
use JaviDev\HealthCheck\Checks\DatabaseCheck;
use JaviDev\HealthCheck\Checks\QueueCheck;
use JaviDev\HealthCheck\Checks\StorageCheck;
use JaviDev\HealthCheck\HealthChecker;
use PHPUnit\Framework\Attributes\Test;
use stdClass;

final class HealthCheckerTest extends TestCase
{
    #[Test]
    public function it_runs_all_configured_checks(): void
    {
        $report = $this->app->make(HealthChecker::class)->run();

        $this->assertTrue($report->ok());
        $this->assertSame(4, $report->totalCount());
        $this->assertSame(4, $report->passedCount());
    }

    #[Test]
    public function it_accepts_preconfigured_check_instances(): void
    {
        $report = $this->app->make(HealthChecker::class)->run([
            DatabaseCheck::new()->connection('sqlite'),
            CacheCheck::new(),
            QueueCheck::new()->connection('sync'),
            StorageCheck::new()->disk('local'),
        ]);

        $this->assertTrue($report->ok());
        $this->assertSame(4, $report->totalCount());
    }

    #[Test]
    public function it_rejects_classes_that_do_not_implement_health_check(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->app->make(HealthChecker::class)->run([
            stdClass::class,
        ]);
    }

    #[Test]
    public function it_serializes_to_array(): void
    {
        $report = $this->app->make(HealthChecker::class)->run([
            DatabaseCheck::new(),
        ]);

        $payload = $report->toArray();

        $this->assertSame('Database', $payload[0]['name']);
        $this->assertTrue($payload[0]['ok']);
        $this->assertSame('ok', $payload[0]['status']);
        $this->assertArrayHasKey('duration_ms', $payload[0]);
        $this->assertArrayHasKey('message', $payload[0]);
    }
}
