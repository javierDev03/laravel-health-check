<?php

declare(strict_types=1);

namespace JaviDev\HealthCheck\Checks;

enum CheckStatus: string
{
    case Ok = 'ok';
    case Failed = 'failed';

    public function isOk(): bool
    {
        return $this === self::Ok;
    }
}
