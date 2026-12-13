<?php

declare(strict_types=1);

return [
    'description' => 'Tempest, which requires the HTTP client and HTTP factory registries itself, at the newest and the first release of each major.',
    'suite' => ['http-client', 'http-factory'],
    'php' => ['8.4', null],
    'app' => 'apps/tempest.php',
    'expect' => [
        'httpClient' => 'GuzzleHttp\Client',
        'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
    ],
    'listed' => [
        'httpClients' => ['guzzlehttp/guzzle', 'tempest/http-client', 'tempest/framework'],
        'httpFactories' => ['guzzlehttp/psr7', 'laminas/laminas-diactoros'],
    ],
    'versions' => [
        '1' => ['require' => ['tempest/framework' => '^1.0']],
        '1-first' => ['require' => ['tempest/framework' => '1.0.0']],
        '2' => ['require' => ['tempest/framework' => '^2.0']],
        '2-first' => ['require' => ['tempest/framework' => '2.0.0']],
        '3' => [
            'php' => ['8.5', '8.5'],
            'require' => ['tempest/framework' => '^3.0'],
        ],
        '3-first' => [
            'php' => ['8.5', '8.5'],
            'require' => ['tempest/framework' => '3.0.0'],
        ],
    ],
];
