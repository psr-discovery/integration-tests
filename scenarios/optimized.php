<?php

declare(strict_types=1);

return [
    'description' => 'Laravel installed the way a deployment does, without development packages and with an authoritative class map.',
    'require' => ['laravel/framework' => '^12.0'],
    'composer' => ['--no-dev', '--classmap-authoritative'],
    'expect' => [
        'container' => 'Illuminate\Container\Container',
        'eventDispatcher' => 'Symfony\Component\EventDispatcher\EventDispatcher',
        'httpClient' => 'GuzzleHttp\Client',
        'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
    ],
    'listed' => [
        'containers' => ['laravel/framework', 'illuminate/container'],
        'eventDispatchers' => ['symfony/event-dispatcher'],
        'httpClients' => ['guzzlehttp/guzzle'],
        'httpFactories' => ['guzzlehttp/psr7'],
        'logs' => ['monolog/monolog', 'symfony/http-kernel', 'symfony/console', 'illuminate/log'],
    ],
];
