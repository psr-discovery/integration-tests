<?php

declare(strict_types=1);

return [
    'description' => 'The Auth0 SDK, which takes its HTTP client and factories from discovery, on a different client in each version.',
    'app' => 'apps/auth0-php.php',
    'versions' => [
        '8' => [
            'require' => [
                'auth0/auth0-php' => '^8.0',
                'symfony/http-client' => '*',
                'nyholm/psr7' => '^1.0',
            ],
            'expect' => [
                'httpClient' => 'Symfony\Component\HttpClient\Psr18Client',
                'httpFactories' => 'Nyholm\Psr7\Factory\Psr17Factory',
            ],
            'listed' => [
                'httpClients' => ['symfony/http-client'],
                'httpFactories' => ['nyholm/psr7'],
            ],
        ],
        '9' => [
            'require' => [
                'auth0/auth0-php' => '^9.0',
                'guzzlehttp/guzzle' => '^7.0 || ^8.0',
            ],
            'expect' => [
                'httpClient' => 'GuzzleHttp\Client',
                'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
            ],
            'listed' => [
                'httpClients' => ['guzzlehttp/guzzle'],
                'httpFactories' => ['guzzlehttp/psr7'],
            ],
        ],
    ],
];
