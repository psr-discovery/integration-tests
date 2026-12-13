<?php

declare(strict_types=1);

return [
    'description' => 'Yii 3, with the packages its application template requires.',
    'php' => ['8.2', '8.5'],
    'expect' => [
        'container' => 'Yiisoft\Di\Container',
        'httpRequestFactory' => 'HttpSoft\Message\RequestFactory',
        'httpResponseFactory' => 'HttpSoft\Message\ResponseFactory',
        'httpServerRequestFactory' => 'HttpSoft\Message\ServerRequestFactory',
        'httpStreamFactory' => 'HttpSoft\Message\StreamFactory',
        'httpUploadedFileFactory' => 'HttpSoft\Message\UploadedFileFactory',
        'httpUriFactory' => 'HttpSoft\Message\UriFactory',
    ],
    'listed' => [
        'containers' => ['yiisoft/di'],
        'eventDispatchers' => ['yiisoft/event-dispatcher'],
        'httpFactories' => ['httpsoft/http-message'],
        'logs' => ['yiisoft/log', 'symfony/console'],
        'simpleCaches' => ['yiisoft/cache'],
    ],
    'versions' => [
        '3' => [
            'require' => [
                'yiisoft/yii-http' => '^1.1.1',
                'httpsoft/http-message' => '^1.1.6',
                'psr/container' => '^2.0.2',
                'psr/http-factory' => '^1.1',
                'psr/http-message' => '^2.0',
                'psr/http-server-handler' => '^1.0.2',
                'psr/log' => '^3.0.2',
                'symfony/console' => '^7.4.24 || ^8.0.7',
                'yiisoft/aliases' => '^3.1.1',
                'yiisoft/assets' => '^5.1.2',
                'yiisoft/config' => '^1.6.2',
                'yiisoft/csrf' => '^2.2.3',
                'yiisoft/definitions' => '^3.4.2',
                'yiisoft/di' => '^1.5.0',
                'yiisoft/error-handler' => '^4.3.3',
                'yiisoft/html' => '^4.3',
                'yiisoft/http' => '^1.4',
                'yiisoft/input-http' => '^1.0.1',
                'yiisoft/log' => '^2.2.1',
                'yiisoft/middleware-dispatcher' => '^5.4',
                'yiisoft/request-provider' => '^1.3.1',
                'yiisoft/router' => '^4.0.2',
                'yiisoft/router-fastroute' => '^4.0.3',
                'yiisoft/session' => '^3.0.3',
                'yiisoft/view' => '^12.2.4',
                'yiisoft/yii-console' => '^2.4.2',
                'yiisoft/yii-runner-console' => '^2.2.1',
                'yiisoft/yii-runner-http' => '^3.2.1',
                'yiisoft/yii-view-renderer' => '^7.4.1',
            ],
        ],
    ],
];
