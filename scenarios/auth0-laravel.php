<?php

declare(strict_types=1);

return [
    'description' => 'A Laravel application that authorizes requests with the Auth0 SDK.',
    'php' => ['8.2', '8.5'],
    'require' => ['auth0/login' => '^7.0'],
    'app' => 'apps/auth0-laravel.php',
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
        'logs' => ['monolog/monolog', 'symfony/http-kernel', 'symfony/console', 'illuminate/log'],
        'simpleCaches' => ['laravel/framework', 'illuminate/cache'],
    ],
    'versions' => [
        '11' => ['require' => ['laravel/framework' => '^11.0']],
        '12' => ['require' => ['laravel/framework' => '^12.0']],
        '13' => [
            'php' => ['8.3', null],
            'require' => ['laravel/framework' => '^13.0'],
        ],
    ],
];
