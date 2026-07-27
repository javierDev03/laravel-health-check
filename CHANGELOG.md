# Changelog

All notable changes to `laravel-health-check` will be documented in this file.

## 1.1.0 - 2026-07-27

### Added
- `AbstractCheck` base class with shared timing via `hrtime`
- `HealthChecker` service and `HealthCheckReport` value object
- `CheckStatus` enum (`ok` / `failed`)
- Fluent builders: `DatabaseCheck::new()->connection()`, `CacheCheck::new()->store()`, `QueueCheck::new()->connection()`, `StorageCheck::new()->disk()`
- Laravel Pint + PHPStan + GitHub Actions CI

### Changed
- Command is now a thin UI layer over `HealthChecker`
- Cache and Storage checks always clean up probe keys/files (`try/finally`)
- Classes marked `final` where inheritance is not intended
- `declare(strict_types=1)` across the package

## 1.0.0 - 2026-07-27

- Initial release
- Database, Cache, Queue, and Storage checks
- `app:health` Artisan command
- `--json` and `--fail-on-error` options
- Publishable configuration
- Laravel 10, 11, and 12 support
