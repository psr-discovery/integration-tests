<?php

declare(strict_types=1);

return [
    'description' => 'Several implementations of every interface at once, to hold which of them wins.',
    'require' => [
        'guzzlehttp/guzzle' => '^7.0',
        'symfony/http-client' => '*',
        'kriswallsmith/buzz' => '^1.0',
        'nyholm/psr7' => '^1.0',
        'laminas/laminas-diactoros' => '*',
        'slim/psr7' => '^1.0',
        'illuminate/container' => '*',
        'league/container' => '*',
        'php-di/php-di' => '*',
        'symfony/event-dispatcher' => '*',
        'league/event' => '^3.0',
        'cache/array-adapter' => '*',
        'cache/void-adapter' => '*',
        'beste/in-memory-cache' => '^1.1',
        'colinodell/psr-testlogger' => '^1.0',
        'apix/log' => '^1.0',
        'monolog/monolog' => '*',
    ],
    'skip' => ['cache/void-adapter' => 'This cache stores nothing, by design.'],
    'expect' => [
        'cache' => 'Cache\Adapter\PHPArray\ArrayCachePool',
        'container' => 'Illuminate\Container\Container',
        'eventDispatcher' => 'Symfony\Component\EventDispatcher\EventDispatcher',
        'httpClient' => 'GuzzleHttp\Client',
        'httpFactories' => 'GuzzleHttp\Psr7\HttpFactory',
        'log' => 'ColinODell\PsrTestLogger\TestLogger',
        'simpleCache' => 'Cache\Adapter\PHPArray\ArrayCachePool',
    ],
    'listed' => [
        'caches' => ['cache/array-adapter', 'cache/void-adapter', 'beste/in-memory-cache'],
        'containers' => ['illuminate/container', 'league/container', 'php-di/php-di'],
        'eventDispatchers' => ['symfony/event-dispatcher', 'league/event'],
        'httpClients' => ['guzzlehttp/guzzle', 'symfony/http-client', 'kriswallsmith/buzz'],
        'httpFactories' => ['guzzlehttp/psr7', 'nyholm/psr7', 'laminas/laminas-diactoros', 'slim/psr7'],
        'logs' => ['colinodell/psr-testlogger', 'apix/log', 'monolog/monolog'],
        'simpleCaches' => ['cache/array-adapter', 'cache/void-adapter'],
    ],
];
