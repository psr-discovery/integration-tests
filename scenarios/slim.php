<?php

declare(strict_types=1);

return [
    'description' => 'Slim, with the packages its application skeleton asks for.',
    'versions' => [
        '3' => [
            'require' => ['slim/slim' => '^3.0'],
            'listed' => ['containers' => ['pimple/pimple']],
        ],
        '4' => [
            'require' => [
                'slim/slim' => '^4.0',
                'slim/psr7' => '^1.0',
                'php-di/php-di' => '^6.0 || ^7.0',
                'monolog/monolog' => '^2.0 || ^3.0',
            ],
            'expect' => [
                'container' => 'DI\Container',
                'httpRequestFactory' => 'Slim\Psr7\Factory\RequestFactory',
                'httpResponseFactory' => 'Slim\Psr7\Factory\ResponseFactory',
                'httpServerRequestFactory' => 'Slim\Psr7\Factory\ServerRequestFactory',
                'httpStreamFactory' => 'Slim\Psr7\Factory\StreamFactory',
                'httpUploadedFileFactory' => 'Slim\Psr7\Factory\UploadedFileFactory',
                'httpUriFactory' => 'Slim\Psr7\Factory\UriFactory',
            ],
            'listed' => [
                'containers' => ['php-di/php-di'],
                'httpFactories' => ['slim/psr7'],
                'logs' => ['monolog/monolog'],
            ],
        ],
    ],
];
