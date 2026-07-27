<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Checks;

final class HealthCheckResult
{
    public function __construct(
        public readonly string $name,
        public readonly CheckStatus $status,
        public readonly string $message,
        public readonly float $durationMs = 0.0,
    ) {}

    public static function pass(string $name, string $message, float $durationMs = 0.0): self
    {
        return new self($name, CheckStatus::Ok, $message, $durationMs);
    }

    public static function fail(string $name, string $message, float $durationMs = 0.0): self
    {
        return new self($name, CheckStatus::Failed, $message, $durationMs);
    }

    public function ok(): bool
    {
        return $this->status->isOk();
    }

    public function withDuration(float $durationMs): self
    {
        return new self($this->name, $this->status, $this->message, $durationMs);
    }

    /**
     * @return array{name: string, ok: bool, status: string, message: string, duration_ms: float}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'ok' => $this->ok(),
            'status' => $this->status->value,
            'message' => $this->message,
            'duration_ms' => round($this->durationMs, 2),
        ];
    }
}
