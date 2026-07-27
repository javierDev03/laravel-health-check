<?php

declare(strict_types=1);
use JaviDev\HealthCheck\Checks\CacheCheck;
use JaviDev\HealthCheck\Checks\DatabaseCheck;
use JaviDev\HealthCheck\Checks\QueueCheck;
use JaviDev\HealthCheck\Checks\StorageCheck;

return [

    /*
    |--------------------------------------------------------------------------
    | Active checks
    |--------------------------------------------------------------------------
    |
    | List of classes that implement JaviDev\HealthCheck\Checks\HealthCheck.
    | Remove any you don't need, or add your own via AbstractCheck.
    |
    | You can also register pre-configured instances programmatically:
    |
    |   DatabaseCheck::new()->connection('mysql')
    |
    */

    'checks' => [
        DatabaseCheck::class,
        CacheCheck::class,
        QueueCheck::class,
        StorageCheck::class,
    ],

];
