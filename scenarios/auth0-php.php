<?php

declare(strict_types=1);

return [
    'description' => 'The Auth0 SDK, which takes its HTTP client and factories from discovery.',
    'app' => 'apps/auth0-php.php',
    'expect' => [
        'httpClient' => 'GuzzleHttp\Client',
        'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
    ],
    'listed' => [
        'httpClients' => ['guzzlehttp/guzzle'],
        'httpFactories' => ['guzzlehttp/psr7'],
    ],
    'versions' => [
        '8' => [
            'require' => [
                'auth0/auth0-php' => '^8.0',
                'guzzlehttp/guzzle' => '^7.0',
            ],
        ],
        '9' => [
            'require' => [
                'auth0/auth0-php' => '^9.0',
                'guzzlehttp/guzzle' => '^7.0',
            ],
        ],
    ],
];
