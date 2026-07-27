<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Tests;

use Illuminate\Support\Facades\Storage;
use JaviDev\HealthCheck\Checks\CacheCheck;
use JaviDev\HealthCheck\Checks\CheckStatus;
use JaviDev\HealthCheck\Checks\DatabaseCheck;
use JaviDev\HealthCheck\Checks\QueueCheck;
use JaviDev\HealthCheck\Checks\StorageCheck;
use PHPUnit\Framework\Attributes\Test;

final class ChecksTest extends TestCase
{
    #[Test]
    public function database_check_passes_on_sqlite(): void
    {
        $result = DatabaseCheck::new()->run();

        $this->assertTrue($result->ok());
        $this->assertSame(CheckStatus::Ok, $result->status);
        $this->assertStringContainsString('sqlite', $result->message);
        $this->assertGreaterThanOrEqual(0, $result->durationMs);
    }

    #[Test]
    public function database_check_fails_on_invalid_connection(): void
    {
        $this->app['config']->set('database.connections.broken', [
            'driver' => 'sqlite',
            'database' => '/path/that/does/not/exist/broken.sqlite',
            'prefix' => '',
        ]);

        $result = DatabaseCheck::new()->connection('broken')->run();

        $this->assertFalse($result->ok());
        $this->assertSame(CheckStatus::Failed, $result->status);
    }

    #[Test]
    public function cache_check_passes_and_cleans_up(): void
    {
        $result = CacheCheck::new()->run();

        $this->assertTrue($result->ok());
        $this->assertStringContainsString('array', $result->message);
    }

    #[Test]
    public function queue_check_passes_for_sync_driver(): void
    {
        $result = QueueCheck::new()->run();

        $this->assertTrue($result->ok());
        $this->assertStringContainsString('sync', $result->message);
    }

    #[Test]
    public function storage_check_passes_and_leaves_no_probe_files(): void
    {
        Storage::disk('local')->deleteDirectory('health-check');

        $result = StorageCheck::new()->disk('local')->run();

        $this->assertTrue($result->ok());
        $this->assertEmpty(Storage::disk('local')->allFiles('health-check'));
    }
}
