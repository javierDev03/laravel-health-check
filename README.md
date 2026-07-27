# Laravel Health Check

[![Latest Version on Packagist](https://img.shields.io/packagist/v/javidev/laravel-health-check.svg?style=flat-square)](https://packagist.org/packages/javidev/laravel-health-check)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/javidev/laravel-health-check/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/javidev/laravel-health-check/actions?query=workflow%3Arun-tests+branch%3Amain)
[![Total Downloads](https://img.shields.io/packagist/dt/javidev/laravel-health-check.svg?style=flat-square)](https://packagist.org/packages/javidev/laravel-health-check)
[![License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)

Check the health of your Laravel application — database, cache, queue, and storage — with a single Artisan command.

```bash
php artisan app:health
```

```
  Health Check

+----------+--------+----------------------------------------+--------+
| Service  | Status | Detail                                 | Time   |
+----------+--------+----------------------------------------+--------+
| Database | ✔ OK   | Connection OK (mysql)                  | 4.2 ms |
| Cache    | ✔ OK   | Write/read OK (driver: redis)          | 1.1 ms |
| Queue    | ✔ OK   | Connection 'redis' OK (0 pending jobs) | 2.8 ms |
| Storage  | ✔ OK   | Write/read OK (disk: local)            | 0.9 ms |
+----------+--------+----------------------------------------+--------+

  All good (4/4)
```

## Support us

If this package saves you time, consider starring the repo. It helps others discover it.

## Requirements

- PHP **8.1+**
- Laravel **10**, **11**, or **12**

## Installation

You can install the package via Composer:

```bash
composer require javidev/laravel-health-check
```

Laravel will auto-discover the service provider. No manual registration required.

### Publish the config (optional)

```bash
php artisan vendor:publish --tag=health-check-config
```

This will publish `config/health-check.php`, where you can enable, disable, or reorder checks.

### Local / path development

If you are developing the package locally, add a path repository to your application's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../laravel-health-check"
        }
    ],
    "require": {
        "javidev/laravel-health-check": "*"
    }
}
```

Then run:

```bash
composer update javidev/laravel-health-check
```

## Usage

### Run a health check

```bash
php artisan app:health
```

Each registered check runs in sequence. The command prints a table with the service name, status, detail message, and duration.

### JSON output

Useful for uptime monitors, dashboards, or piping into other tools:

```bash
php artisan app:health --json
```

```json
[
    {
        "name": "Database",
        "ok": true,
        "status": "ok",
        "message": "Connection OK (mysql)",
        "duration_ms": 4.21
    }
]
```

### Fail on error

Exit with code `1` when any check fails — ideal for CI, cron, and container healthchecks:

```bash
php artisan app:health --fail-on-error
```

| Situation        | Exit code |
|------------------|-----------|
| All checks pass  | `0`       |
| One or more fail | `1`       |

Without `--fail-on-error`, the command always exits `0` so you can still inspect the report.

## Configuration

The published config file looks like this:

```php
// config/health-check.php

return [
    'checks' => [
        \JaviDev\HealthCheck\Checks\DatabaseCheck::class,
        \JaviDev\HealthCheck\Checks\CacheCheck::class,
        \JaviDev\HealthCheck\Checks\QueueCheck::class,
        \JaviDev\HealthCheck\Checks\StorageCheck::class,
    ],
];
```

Remove any check you do not need. Add your own classes that extend `AbstractCheck` (or implement `HealthCheck`).

## Available checks

| Check | What it does | Fluent options |
|-------|--------------|----------------|
| **Database** | Opens a connection and runs `select 1` | `->connection('mysql')` |
| **Cache** | Writes, reads, and deletes a probe key | `->store('redis')` |
| **Queue** | Resolves the queue connection and reports size | `->connection('redis')` |
| **Storage** | Writes, reads, and deletes a probe file | `->disk('s3')` |

Checks use your application's existing Laravel configuration by default. Probe keys/files are always cleaned up, even when a check fails.

## Programmatic usage

Run checks from anywhere in your app:

```php
use JaviDev\HealthCheck\HealthChecker;
use JaviDev\HealthCheck\Checks\DatabaseCheck;
use JaviDev\HealthCheck\Checks\CacheCheck;

$report = app(HealthChecker::class)->run([
    DatabaseCheck::new()->connection('mysql'),
    CacheCheck::new()->store('redis'),
]);

if (! $report->ok()) {
    // notify, abort, etc.
}

$report->toArray(); // ready for JSON APIs
```

## Writing custom checks

Extend `AbstractCheck` — timing and exception handling are free:

```php
<?php

declare(strict_types=1);

namespace App\HealthChecks;

use JaviDev\HealthCheck\Checks\AbstractCheck;
use JaviDev\HealthCheck\Checks\HealthCheckResult;
use Illuminate\Support\Facades\Http;

final class MeilisearchCheck extends AbstractCheck
{
    public function name(): string
    {
        return 'Meilisearch';
    }

    protected function check(): HealthCheckResult
    {
        $response = Http::timeout(3)
            ->get(config('scout.meilisearch.host').'/health');

        if (! $response->successful()) {
            return $this->fail('Unexpected status: '.$response->status());
        }

        return $this->pass('Cluster is healthy');
    }
}
```

Register it in `config/health-check.php`:

```php
'checks' => [
    \JaviDev\HealthCheck\Checks\DatabaseCheck::class,
    \App\HealthChecks\MeilisearchCheck::class,
],
```

## Architecture

```
app:health (Command)
    └── HealthChecker          // resolves & runs checks
            └── HealthCheckReport
                    └── HealthCheckResult[]
                            └── CheckStatus enum
```

- **Command** — presentation only (table / JSON / exit codes)
- **HealthChecker** — orchestration and validation
- **AbstractCheck** — shared timing via `hrtime`, catch-all safety net
- **Checks** — one responsibility each, `final`, fluent where useful

## Scheduling

In Laravel 11+ (`routes/console.php`):

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('app:health --fail-on-error')->everyFiveMinutes();
```

In Laravel 10 (`app/Console/Kernel.php`):

```php
protected function schedule(Schedule $schedule): void
{
    $schedule->command('app:health --fail-on-error')->everyFiveMinutes();
}
```

## Continuous integration

```yaml
- name: Health check
  run: php artisan app:health --fail-on-error
```

## Docker / Kubernetes

```dockerfile
HEALTHCHECK --interval=30s --timeout=5s --retries=3 \
  CMD php artisan app:health --fail-on-error || exit 1
```

```yaml
healthcheck:
  test: ["CMD", "php", "artisan", "app:health", "--fail-on-error"]
  interval: 30s
  timeout: 5s
  retries: 3
```

## Testing

```bash
composer test        # PHPUnit
composer lint        # Pint
composer analyse     # PHPStan
composer check       # all of the above
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

If you discover any security-related issues, please open a private GitHub security advisory instead of using the issue tracker.

## Credits

- [JaviDev](https://github.com/javidev)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
