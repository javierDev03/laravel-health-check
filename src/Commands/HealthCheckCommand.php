<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Commands;

use Illuminate\Console\Command;
use JaviDev\HealthCheck\Checks\HealthCheckResult;
use JaviDev\HealthCheck\HealthChecker;
use JaviDev\HealthCheck\HealthCheckReport;

final class HealthCheckCommand extends Command
{
    protected $signature = 'app:health
                            {--json : Output the result as JSON}
                            {--fail-on-error : Exit with code 1 if any check fails}';

    protected $description = 'Check app health: database, cache, queue and storage.';

    public function handle(HealthChecker $checker): int
    {
        $report = $checker->run();

        if ($this->option('json')) {
            $this->line(json_encode(
                $report->toArray(),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
            ));
        } else {
            $this->renderTable($report);
        }

        if (! $report->ok() && $this->option('fail-on-error')) {
            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function renderTable(HealthCheckReport $report): void
    {
        $this->newLine();
        $this->line('  <fg=cyan;options=bold>Health Check</>');
        $this->newLine();

        $rows = array_map(static function (HealthCheckResult $result): array {
            $status = $result->ok()
                ? '<fg=green;options=bold>✔ OK</>'
                : '<fg=red;options=bold>✘ FAIL</>';

            return [
                $result->name,
                $status,
                $result->message,
                round($result->durationMs, 1).' ms',
            ];
        }, $report->results());

        $this->table(['Service', 'Status', 'Detail', 'Time'], $rows);

        $passed = $report->passedCount();
        $total = $report->totalCount();

        $this->newLine();

        if ($report->ok()) {
            $this->line("  <fg=green;options=bold>All good ({$passed}/{$total})</>");
        } else {
            $this->line("  <fg=red;options=bold>Warning: {$passed}/{$total} services OK</>");
        }

        $this->newLine();
    }
}
