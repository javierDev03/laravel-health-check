<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Tests;

use JaviDev\HealthCheck\Checks\DatabaseCheck;
use PHPUnit\Framework\Attributes\Test;

final class HealthCheckCommandTest extends TestCase
{
    #[Test]
    public function it_runs_the_command_successfully(): void
    {
        $this->artisan('app:health')
            ->expectsOutputToContain('Health Check')
            ->expectsOutputToContain('All good')
            ->assertSuccessful();
    }

    #[Test]
    public function it_supports_json_output(): void
    {
        $this->artisan('app:health', ['--json' => true])
            ->assertSuccessful();
    }

    #[Test]
    public function it_fails_with_exit_code_when_fail_on_error_and_check_fails(): void
    {
        $this->app['config']->set('health-check.checks', [
            DatabaseCheck::class,
        ]);

        $this->app['config']->set('database.default', 'sqlite');
        $this->app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => '/path/that/does/not/exist/health-check.sqlite',
            'prefix' => '',
        ]);

        $this->artisan('app:health', ['--fail-on-error' => true])
            ->assertFailed();
    }

    #[Test]
    public function it_exits_successfully_on_failure_without_fail_on_error(): void
    {
        $this->app['config']->set('health-check.checks', [
            DatabaseCheck::class,
        ]);

        $this->app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => '/path/that/does/not/exist/health-check.sqlite',
            'prefix' => '',
        ]);

        $this->artisan('app:health')
            ->expectsOutputToContain('Warning')
            ->assertSuccessful();
    }
}
