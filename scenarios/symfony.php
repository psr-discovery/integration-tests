<?php

declare(strict_types=1);

return [
    'description' => 'The Symfony monolith, with the PSR-17 factories its HTTP client documentation recommends.',
    'require' => ['nyholm/psr7' => '^1.0'],
    'expect' => [
        'clock' => 'Symfony\Component\Clock\Clock',
        'container' => 'Symfony\Component\DependencyInjection\Container',
        'eventDispatcher' => 'Symfony\Component\EventDispatcher\EventDispatcher',
        'httpClient' => 'Symfony\Component\HttpClient\Psr18Client',
        'httpFactories' => 'Nyholm\Psr7\Factory\Psr17Factory',
    ],
    'listed' => [
        'caches' => ['symfony/cache', 'symfony/symfony'],
        'clocks' => ['symfony/clock', 'symfony/symfony'],
        'containers' => ['symfony/symfony', 'symfony/dependency-injection'],
        'eventDispatchers' => ['symfony/event-dispatcher'],
        'httpClients' => ['symfony/http-client'],
        'httpFactories' => ['nyholm/psr7'],
        'logs' => ['symfony/http-kernel', 'symfony/console'],
        'simpleCaches' => ['symfony/cache', 'symfony/symfony'],
    ],
    'versions' => [
        '3' => [
            'require' => ['symfony/symfony' => '^3.4'],
            'expect' => [
                'clock' => null,
                'eventDispatcher' => null,
                'httpClient' => null,
            ],
            'listed' => [
                'clocks' => [],
                'eventDispatchers' => [],
                'httpClients' => [],
            ],
        ],
        '4' => [
            'require' => ['symfony/symfony' => '^4.4'],
            'expect' => ['clock' => null],
            'listed' => ['clocks' => []],
        ],
        '5' => [
            'require' => ['symfony/symfony' => '^5.4'],
            'expect' => ['clock' => null],
            'listed' => ['clocks' => []],
        ],
        '6' => ['require' => ['symfony/symfony' => '^6.4']],
        '7' => ['require' => ['symfony/symfony' => '^7.0']],
        '8' => [
            'php' => ['8.4', null],
            'require' => ['symfony/symfony' => '^8.0'],
        ],
    ],
];
