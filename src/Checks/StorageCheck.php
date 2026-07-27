<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Checks;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

final class StorageCheck extends AbstractCheck
{
    private ?string $disk = null;

    public function disk(?string $disk): self
    {
        $this->disk = $disk;

        return $this;
    }

    public function name(): string
    {
        return 'Storage';
    }

    protected function check(): HealthCheckResult
    {
        $disk = $this->disk ?? (string) config('filesystems.default');
        $path = 'health-check/probe-'.Str::uuid()->toString().'.txt';
        $content = 'ok-'.Str::random(16);
        $filesystem = Storage::disk($disk);
        $wrote = false;

        try {
            $filesystem->put($path, $content);
            $wrote = true;

            $read = $filesystem->get($path);

            if ($read !== $content) {
                return $this->fail("Content read from disk '{$disk}' does not match");
            }

            return $this->pass("Write/read OK (disk: {$disk})");
        } finally {
            if ($wrote) {
                try {
                    $filesystem->delete($path);
                } catch (Throwable) {
                    // Best-effort cleanup so probes never litter the disk.
                }
            }
        }
    }
}
