<?php

declare(strict_types=1);

return [
    'description' => 'Laravel: what an application built on the framework gets from every method.',
    'expect' => [
        'clock' => 'Carbon\FactoryImmutable',
        'container' => 'Illuminate\Container\Container',
        'eventDispatcher' => 'Symfony\Component\EventDispatcher\EventDispatcher',
        'httpClient' => 'GuzzleHttp\Client',
        'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
    ],
    'listed' => [
        'clocks' => ['nesbot/carbon', 'symfony/clock'],
        'containers' => ['laravel/framework', 'illuminate/container'],
        'eventDispatchers' => ['symfony/event-dispatcher'],
        'httpClients' => ['guzzlehttp/guzzle'],
        'httpFactories' => ['guzzlehttp/psr7'],
        'httpUriFactories' => ['guzzlehttp/psr7', 'league/uri'],
        'logs' => ['monolog/monolog', 'symfony/http-kernel', 'symfony/console', 'illuminate/log'],
        'simpleCaches' => ['laravel/framework', 'illuminate/cache'],
    ],
    'versions' => [
        '12' => ['require' => ['laravel/framework' => '^12.0']],
        '13' => [
            'php' => ['8.3', null],
            'require' => ['laravel/framework' => '^13.0'],
        ],
    ],
];
