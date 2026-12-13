<?php

declare(strict_types=1);

return [
    'description' => 'Laravel, with the HTTP client its application skeleton asks for.',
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
        '7' => [
            'require' => [
                'laravel/framework' => '^7.0',
                'guzzlehttp/guzzle' => '^7.0',
            ],
            'listed' => ['clocks' => ['nesbot/carbon']],
        ],
        '8' => [
            'require' => [
                'laravel/framework' => '^8.0',
                'guzzlehttp/guzzle' => '^7.0',
            ],
            'listed' => ['clocks' => ['nesbot/carbon']],
        ],
        '9' => [
            'require' => [
                'laravel/framework' => '^9.0',
                'guzzlehttp/guzzle' => '^7.0',
            ],
            'listed' => ['clocks' => ['nesbot/carbon']],
        ],
        '10' => [
            'require' => [
                'laravel/framework' => '^10.0',
                'guzzlehttp/guzzle' => '^7.0',
            ],
            'listed' => ['clocks' => ['nesbot/carbon']],
        ],
        '11' => ['require' => ['laravel/framework' => '^11.0']],
        '12' => ['require' => ['laravel/framework' => '^12.0']],
        '13' => [
            'php' => ['8.3', null],
            'require' => ['laravel/framework' => '^13.0'],
        ],
    ],
];
