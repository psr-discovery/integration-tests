<?php

declare(strict_types=1);

return [
    'description' => 'The PSR mocks next to Guzzle, as in the test suite of a library. The mocks come first wherever they offer an implementation.',
    'require' => [
        'psr-mock/http' => '^1.0',
        'guzzlehttp/guzzle' => '^7.0 || ^8.0',
    ],
    'skip' => ['psr-mock/http-client-implementation' => 'A mock answers from a queue and sends nothing.'],
    'expect' => [
        'httpClient' => 'PsrMock\Psr18\Client',
        'httpRequestFactory' => 'PsrMock\Psr17\RequestFactory',
        'httpResponseFactory' => 'PsrMock\Psr17\ResponseFactory',
        'httpServerRequestFactory' => 'GuzzleHttp\Psr7\HttpFactory',
        'httpStreamFactory' => 'PsrMock\Psr17\StreamFactory',
        'httpUploadedFileFactory' => 'GuzzleHttp\Psr7\HttpFactory',
        'httpUriFactory' => 'GuzzleHttp\Psr7\HttpFactory',
    ],
    'listed' => [
        'httpClients' => ['psr-mock/http-client-implementation', 'guzzlehttp/guzzle'],
        'httpRequestFactories' => ['psr-mock/http-factory-implementation', 'guzzlehttp/psr7'],
        'httpResponseFactories' => ['psr-mock/http-factory-implementation', 'guzzlehttp/psr7'],
        'httpServerRequestFactories' => ['guzzlehttp/psr7'],
        'httpStreamFactories' => ['psr-mock/http-factory-implementation', 'guzzlehttp/psr7'],
        'httpUploadedFileFactories' => ['guzzlehttp/psr7'],
        'httpUriFactories' => ['guzzlehttp/psr7'],
    ],
];
