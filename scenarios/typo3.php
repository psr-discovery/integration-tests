<?php

declare(strict_types=1);

return [
    'description' => 'The TYPO3 core.',
    'expect' => [
        'clock' => 'Symfony\Component\Clock\Clock',
        'container' => 'Symfony\Component\DependencyInjection\Container',
        'eventDispatcher' => 'Symfony\Component\EventDispatcher\EventDispatcher',
        'httpClient' => 'GuzzleHttp\Client',
        'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
    ],
    'listed' => [
        'caches' => ['symfony/cache'],
        'clocks' => ['symfony/clock'],
        'containers' => ['symfony/dependency-injection'],
        'eventDispatchers' => ['symfony/event-dispatcher', 'typo3/cms-core'],
        'httpClients' => ['guzzlehttp/guzzle'],
        'httpFactories' => ['guzzlehttp/psr7', 'typo3/cms-core'],
        'httpRequestFactories' => ['guzzlehttp/psr7'],
        'logs' => ['symfony/console', 'typo3/cms-core'],
        'simpleCaches' => ['symfony/cache'],
    ],
    'versions' => [
        '11' => [
            'require' => ['typo3/cms-core' => '^11.0'],
            'expect' => ['clock' => null],
            'listed' => [
                'clocks' => [],
                'httpRequestFactories' => ['guzzlehttp/psr7', 'typo3/cms-core'],
            ],
        ],
        '12' => ['require' => ['typo3/cms-core' => '^12.0']],
        '13' => ['require' => ['typo3/cms-core' => '^13.0']],
        '14' => ['require' => ['typo3/cms-core' => '^14.0']],
    ],
];
