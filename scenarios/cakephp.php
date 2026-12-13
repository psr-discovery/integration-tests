<?php

declare(strict_types=1);

return [
    'description' => 'CakePHP.',
    'expect' => [
        'container' => 'League\Container\Container',
        'httpClient' => 'Cake\Http\Client',
        'httpRequestFactory' => 'Laminas\Diactoros\RequestFactory',
        'httpResponseFactory' => 'Laminas\Diactoros\ResponseFactory',
        'httpServerRequestFactory' => 'Laminas\Diactoros\ServerRequestFactory',
        'httpStreamFactory' => 'Laminas\Diactoros\StreamFactory',
        'httpUploadedFileFactory' => 'Laminas\Diactoros\UploadedFileFactory',
        'httpUriFactory' => 'Laminas\Diactoros\UriFactory',
    ],
    'listed' => [
        'containers' => ['league/container'],
        'httpClients' => ['cakephp/http'],
        'httpFactories' => ['laminas/laminas-diactoros'],
        'logs' => ['cakephp/log'],
        'simpleCaches' => ['cakephp/cakephp', 'cakephp/cache'],
    ],
    'versions' => [
        '4' => [
            'php' => ['8.2', '8.3'],
            'require' => ['cakephp/cakephp' => '^4.0'],
        ],
        '5' => [
            'require' => ['cakephp/cakephp' => '^5.0'],
            'expect' => ['clock' => 'Cake\Chronos\ClockFactory'],
            'listed' => ['clocks' => ['cakephp/chronos']],
        ],
    ],
];
