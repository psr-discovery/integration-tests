<?php

declare(strict_types=1);

return [
    'description' => 'The Drupal core.',
    'expect' => [
        'container' => 'Symfony\Component\DependencyInjection\Container',
        'eventDispatcher' => 'Symfony\Component\EventDispatcher\EventDispatcher',
        'httpClient' => 'GuzzleHttp\Client',
        'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
    ],
    'listed' => [
        'containers' => ['symfony/dependency-injection'],
        'eventDispatchers' => ['symfony/event-dispatcher'],
        'httpClients' => ['guzzlehttp/guzzle'],
        'httpFactories' => ['guzzlehttp/psr7'],
        'logs' => ['symfony/http-kernel', 'symfony/console'],
    ],
    'versions' => [
        '9' => [
            'php' => ['8.2', '8.3'],
            'require' => ['drupal/core' => '^9.0'],
            'listed' => ['httpFactories' => ['guzzlehttp/psr7', 'laminas/laminas-diactoros']],
        ],
        '10' => ['require' => ['drupal/core' => '^10.0']],
        '11' => [
            'php' => ['8.3', null],
            'require' => ['drupal/core' => '^11.0'],
            'listed' => ['logs' => ['symfony/http-kernel', 'symfony/console', 'drupal/core']],
        ],
        '12' => [
            'php' => ['8.5', null],
            'require' => ['drupal/core' => '^12.0'],
            'listed' => ['logs' => ['symfony/http-kernel', 'symfony/console', 'drupal/core']],
        ],
    ],
];
