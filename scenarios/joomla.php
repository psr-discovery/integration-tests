<?php

declare(strict_types=1);

return [
    'description' => 'The Joomla Framework packages an application is built from.',
    'expect' => [
        'container' => 'Joomla\DI\Container',
        'httpClient' => 'Joomla\Http\Http',
        'httpRequestFactory' => 'Laminas\Diactoros\RequestFactory',
        'httpResponseFactory' => 'Laminas\Diactoros\ResponseFactory',
        'httpServerRequestFactory' => 'Laminas\Diactoros\ServerRequestFactory',
        'httpStreamFactory' => 'Laminas\Diactoros\StreamFactory',
        'httpUploadedFileFactory' => 'Laminas\Diactoros\UploadedFileFactory',
        'httpUriFactory' => 'Laminas\Diactoros\UriFactory',
    ],
    'listed' => [
        'containers' => ['joomla/di'],
        'httpClients' => ['joomla/http'],
        'httpFactories' => ['laminas/laminas-diactoros'],
    ],
    'versions' => [
        '3' => [
            'php' => ['8.2', '8.3'],
            'require' => [
                'joomla/application' => '^3.0',
                'joomla/di' => '^3.0',
                'joomla/http' => '^3.0',
            ],
        ],
        '4' => [
            'php' => ['8.3', null],
            'require' => [
                'joomla/application' => '^4.0',
                'joomla/di' => '^4.0',
                'joomla/http' => '^4.0',
            ],
        ],
    ],
];
