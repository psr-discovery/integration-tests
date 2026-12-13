<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

final class Suite
{
    public const FACTORIES = [
        'httpRequestFactory',
        'httpResponseFactory',
        'httpServerRequestFactory',
        'httpStreamFactory',
        'httpUploadedFileFactory',
        'httpUriFactory',
    ];

    public const METHODS = [
        'cache' => ['class' => 'PsrDiscovery\Implementations\Psr6\Caches', 'plural' => 'caches', 'registry' => 'cache', 'interface' => 'Psr\Cache\CacheItemPoolInterface'],
        'clock' => ['class' => 'PsrDiscovery\Implementations\Psr20\Clocks', 'plural' => 'clocks', 'registry' => 'clock', 'interface' => 'Psr\Clock\ClockInterface'],
        'container' => ['class' => 'PsrDiscovery\Implementations\Psr11\Containers', 'plural' => 'containers', 'registry' => 'container', 'interface' => 'Psr\Container\ContainerInterface'],
        'eventDispatcher' => ['class' => 'PsrDiscovery\Implementations\Psr14\EventDispatchers', 'plural' => 'eventDispatchers', 'registry' => 'event-dispatcher', 'interface' => 'Psr\EventDispatcher\EventDispatcherInterface'],
        'httpClient' => ['class' => 'PsrDiscovery\Implementations\Psr18\Clients', 'plural' => 'httpClients', 'registry' => 'http-client', 'interface' => 'Psr\Http\Client\ClientInterface'],
        'httpRequestFactory' => ['class' => 'PsrDiscovery\Implementations\Psr17\RequestFactories', 'plural' => 'httpRequestFactories', 'registry' => 'http-factory', 'interface' => 'Psr\Http\Message\RequestFactoryInterface'],
        'httpResponseFactory' => ['class' => 'PsrDiscovery\Implementations\Psr17\ResponseFactories', 'plural' => 'httpResponseFactories', 'registry' => 'http-factory', 'interface' => 'Psr\Http\Message\ResponseFactoryInterface'],
        'httpServerRequestFactory' => ['class' => 'PsrDiscovery\Implementations\Psr17\ServerRequestFactories', 'plural' => 'httpServerRequestFactories', 'registry' => 'http-factory', 'interface' => 'Psr\Http\Message\ServerRequestFactoryInterface'],
        'httpStreamFactory' => ['class' => 'PsrDiscovery\Implementations\Psr17\StreamFactories', 'plural' => 'httpStreamFactories', 'registry' => 'http-factory', 'interface' => 'Psr\Http\Message\StreamFactoryInterface'],
        'httpUploadedFileFactory' => ['class' => 'PsrDiscovery\Implementations\Psr17\UploadedFileFactories', 'plural' => 'httpUploadedFileFactories', 'registry' => 'http-factory', 'interface' => 'Psr\Http\Message\UploadedFileFactoryInterface'],
        'httpUriFactory' => ['class' => 'PsrDiscovery\Implementations\Psr17\UriFactories', 'plural' => 'httpUriFactories', 'registry' => 'http-factory', 'interface' => 'Psr\Http\Message\UriFactoryInterface'],
        'log' => ['class' => 'PsrDiscovery\Implementations\Psr3\Logs', 'plural' => 'logs', 'registry' => 'log', 'interface' => 'Psr\Log\LoggerInterface'],
        'simpleCache' => ['class' => 'PsrDiscovery\Implementations\Psr16\SimpleCaches', 'plural' => 'simpleCaches', 'registry' => 'simple-cache', 'interface' => 'Psr\SimpleCache\CacheInterface'],
    ];

    public const MINIMUM_PHP = '8.2';

    public const OVERRIDE_VERSION = '1.999.0';

    public const PACKAGES = [
        'psr-discovery/all',
        'psr-discovery/cache-implementations',
        'psr-discovery/clock-implementations',
        'psr-discovery/container-implementations',
        'psr-discovery/discovery',
        'psr-discovery/event-dispatcher-implementations',
        'psr-discovery/http-client-implementations',
        'psr-discovery/http-factory-implementations',
        'psr-discovery/log-implementations',
        'psr-discovery/simple-cache-implementations',
    ];

    public const REGISTRIES = ['cache', 'clock', 'container', 'event-dispatcher', 'http-client', 'http-factory', 'log', 'simple-cache'];

    public const UNSUPPORTED = '(support package not installed)';
}
