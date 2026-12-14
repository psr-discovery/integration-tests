<?php

declare(strict_types=1);

return [
    'description' => 'The PSR-17 factories http-interop wrote for guzzlehttp/psr7 1, which has none of its own.',
    'require' => [
        'http-interop/http-factory-guzzle' => '^1.0',
        'guzzlehttp/psr7' => '^1.7',
    ],
    'expect' => [
        'httpRequestFactory' => 'Http\Factory\Guzzle\RequestFactory',
        'httpResponseFactory' => 'Http\Factory\Guzzle\ResponseFactory',
        'httpServerRequestFactory' => 'Http\Factory\Guzzle\ServerRequestFactory',
        'httpStreamFactory' => 'Http\Factory\Guzzle\StreamFactory',
        'httpUploadedFileFactory' => 'Http\Factory\Guzzle\UploadedFileFactory',
        'httpUriFactory' => 'Http\Factory\Guzzle\UriFactory',
    ],
    'listed' => [
        'httpFactories' => ['http-interop/http-factory-guzzle'],
    ],
];
