<?php

declare(strict_types=1);

return [
    'description' => 'Laravel installed with the flags of a deployment. What it holds is discovery under an authoritative class map.',
    'require' => ['laravel/framework' => '^12.0'],
    'composer' => ['--no-dev', '--classmap-authoritative'],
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
];
