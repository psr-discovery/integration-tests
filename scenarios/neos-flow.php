<?php

declare(strict_types=1);

return [
    'description' => 'Neos Flow.',
    'expect' => ['httpFactories' => 'GuzzleHttp\Psr7\HttpFactory'],
    'listed' => [
        'caches' => ['neos/cache'],
        'httpFactories' => ['guzzlehttp/psr7'],
        'logs' => ['neos/flow-log', 'symfony/console'],
    ],
    'versions' => [
        '7' => [
            'require' => ['neos/flow' => '^7.0'],
            'expect' => ['httpFactories' => null],
            'listed' => ['httpFactories' => []],
        ],
        '8' => ['require' => ['neos/flow' => '^8.0']],
        '9' => ['require' => ['neos/flow' => '^9.0']],
    ],
];
