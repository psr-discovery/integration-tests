<?php

declare(strict_types=1);

return [
    'description' => 'The HTTP client of Tempest without the framework, on the Symfony HTTP client: the component requires no PSR-18 client itself.',
    'suite' => ['http-client', 'http-factory'],
    'php' => ['8.4', null],
    'app' => 'apps/tempest.php',
    'expect' => [
        'httpClient' => 'Symfony\Component\HttpClient\Psr18Client',
        'httpRequestFactory' => 'Laminas\Diactoros\RequestFactory',
        'httpResponseFactory' => 'Laminas\Diactoros\ResponseFactory',
        'httpServerRequestFactory' => 'Laminas\Diactoros\ServerRequestFactory',
        'httpStreamFactory' => 'Laminas\Diactoros\StreamFactory',
        'httpUploadedFileFactory' => 'Laminas\Diactoros\UploadedFileFactory',
        'httpUriFactory' => 'Laminas\Diactoros\UriFactory',
    ],
    'listed' => [
        'httpClients' => ['symfony/http-client', 'tempest/http-client'],
        'httpFactories' => ['laminas/laminas-diactoros'],
    ],
    'versions' => [
        '1' => ['require' => ['tempest/http-client' => '^1.0', 'symfony/http-client' => '*']],
        '2' => ['require' => ['tempest/http-client' => '^2.0', 'symfony/http-client' => '*']],
        '3' => [
            'php' => ['8.5', null],
            'require' => ['tempest/http-client' => '^3.0', 'symfony/http-client' => '*'],
        ],
    ],
];
