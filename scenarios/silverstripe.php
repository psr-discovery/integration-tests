<?php

declare(strict_types=1);

return [
    'description' => 'The Silverstripe framework.',
    'bootstrap' => 'apps/silverstripe.php',
    'expect' => [
        'container' => 'SilverStripe\Core\Injector\Injector',
        'eventDispatcher' => 'Symfony\Component\EventDispatcher\EventDispatcher',
        'httpClient' => 'GuzzleHttp\Client',
        'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
    ],
    'listed' => [
        'caches' => ['symfony/cache'],
        'containers' => ['silverstripe/framework'],
        'eventDispatchers' => ['symfony/event-dispatcher'],
        'httpClients' => ['guzzlehttp/guzzle'],
        'httpFactories' => ['guzzlehttp/psr7'],
        'logs' => ['monolog/monolog'],
        'simpleCaches' => ['symfony/cache'],
    ],
    'versions' => [
        '4' => [
            'require' => ['silverstripe/framework' => '^4.0'],
            'expect' => ['eventDispatcher' => null],
            'listed' => ['eventDispatchers' => []],
        ],
        '5' => ['require' => ['silverstripe/framework' => '^5.0']],
        '6' => [
            'php' => ['8.3', null],
            'require' => ['silverstripe/framework' => '^6.0'],
            'listed' => ['logs' => ['monolog/monolog', 'symfony/console']],
        ],
    ],
];
