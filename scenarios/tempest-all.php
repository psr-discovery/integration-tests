<?php

declare(strict_types=1);

return [
    'description' => 'Tempest next to the whole suite: what an application built on it gets from every method.',
    'php' => ['8.4', null],
    'app' => 'apps/tempest.php',
    'expect' => [
        'clock' => 'Tempest\Clock\PsrClock',
        'eventDispatcher' => 'Symfony\Component\EventDispatcher\EventDispatcher',
        'httpClient' => 'GuzzleHttp\Client',
        'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
    ],
    'listed' => [
        'caches' => ['symfony/cache'],
        'clocks' => ['tempest/clock', 'tempest/framework'],
        'eventDispatchers' => ['symfony/event-dispatcher'],
        'httpClients' => ['guzzlehttp/guzzle', 'tempest/http-client', 'tempest/framework'],
        'httpFactories' => ['guzzlehttp/psr7', 'laminas/laminas-diactoros'],
        'logs' => ['monolog/monolog', 'tempest/log', 'tempest/framework'],
        'simpleCaches' => ['symfony/cache'],
    ],
    'versions' => [
        '1' => ['require' => ['tempest/framework' => '^1.0']],
        '2' => ['require' => ['tempest/framework' => '^2.0']],
        '3' => [
            'php' => ['8.5', '8.5'],
            'require' => ['tempest/framework' => '^3.0'],
            'listed' => ['containers' => ['tempest/framework', 'tempest/container']],
        ],
    ],
];
