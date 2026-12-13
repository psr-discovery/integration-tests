<?php

declare(strict_types=1);

return [
    'description' => 'Neos Flow.',
    'expect' => ['httpFactories' => 'GuzzleHttp\Psr7\HttpFactory'],
    'listed' => [
        'caches' => ['neos/cache'],
        'httpFactories' => ['guzzlehttp/psr7', 'neos/http-factories'],
        'logs' => ['neos/flow-log', 'symfony/console'],
        'simpleCaches' => ['neos/cache'],
    ],
    'versions' => [
        '7' => [
            'require' => ['neos/flow' => '^7.0'],
            'expect' => [
                'httpRequestFactory' => 'Neos\Http\Factories\RequestFactory',
                'httpResponseFactory' => 'Neos\Http\Factories\ResponseFactory',
                'httpServerRequestFactory' => null,
                'httpStreamFactory' => 'Neos\Http\Factories\StreamFactory',
                'httpUploadedFileFactory' => 'Neos\Http\Factories\UploadedFileFactory',
                'httpUriFactory' => 'Neos\Http\Factories\UriFactory',
            ],
            'listed' => ['httpFactories' => ['neos/http-factories']],
        ],
        '8' => ['require' => ['neos/flow' => '^8.0']],
        '9' => ['require' => ['neos/flow' => '^9.0']],
    ],
];
