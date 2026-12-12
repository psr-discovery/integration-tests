<?php

declare(strict_types=1);

return [
    'description' => 'Mezzio, with the packages its application skeleton asks for.',
    'versions' => [
        '3' => [
            'require' => [
                'mezzio/mezzio' => '^3.0',
                'laminas/laminas-diactoros' => '^3.0',
                'laminas/laminas-servicemanager' => '^3.0 || ^4.0',
            ],
            'expect' => [
                'container' => 'Laminas\ServiceManager\ServiceManager',
                'httpRequestFactory' => 'Laminas\Diactoros\RequestFactory',
                'httpResponseFactory' => 'Laminas\Diactoros\ResponseFactory',
                'httpServerRequestFactory' => 'Laminas\Diactoros\ServerRequestFactory',
                'httpStreamFactory' => 'Laminas\Diactoros\StreamFactory',
                'httpUploadedFileFactory' => 'Laminas\Diactoros\UploadedFileFactory',
                'httpUriFactory' => 'Laminas\Diactoros\UriFactory',
            ],
            'listed' => [
                'containers' => ['laminas/laminas-servicemanager'],
                'httpFactories' => ['laminas/laminas-diactoros'],
            ],
        ],
    ],
];
