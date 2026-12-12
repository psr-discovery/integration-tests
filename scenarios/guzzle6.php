<?php

declare(strict_types=1);

return [
    'description' => 'Guzzle 6 behind its PSR-18 adapter, with the PSR-17 factories http-interop wrote for its PSR-7 classes.',
    'require' => [
        'php-http/guzzle6-adapter' => '^2.0',
        'http-interop/http-factory-guzzle' => '^1.0',
    ],
    'expect' => [
        'httpClient' => 'Http\Adapter\Guzzle6\Client',
        'httpRequestFactory' => 'Http\Factory\Guzzle\RequestFactory',
        'httpResponseFactory' => 'Http\Factory\Guzzle\ResponseFactory',
        'httpServerRequestFactory' => 'Http\Factory\Guzzle\ServerRequestFactory',
        'httpStreamFactory' => 'Http\Factory\Guzzle\StreamFactory',
        'httpUploadedFileFactory' => 'Http\Factory\Guzzle\UploadedFileFactory',
        'httpUriFactory' => 'Http\Factory\Guzzle\UriFactory',
    ],
    'listed' => [
        'httpClients' => ['php-http/guzzle6-adapter'],
        'httpFactories' => ['http-interop/http-factory-guzzle'],
    ],
];
