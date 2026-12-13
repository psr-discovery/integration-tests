<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests\Runtime;

use DateTimeImmutable;
use Psr\Container\NotFoundExceptionInterface;
use stdClass;

use function is_array;

final class Exercises
{
    /**
     * @param array<string, null|object> $discovered
     */
    public static function run(Checks $checks, string $method, string $package, object $instance, array $discovered, string $url): void
    {
        $label = "{$method}(): {$package} ";

        match ($method) {
            'cache' => $checks->attempt($label . 'keeps an item', static fn (): bool | string => self::cache($instance)),
            'clock' => $checks->attempt($label . 'tells the time', static fn (): bool | string => self::clock($instance)),
            'container' => $checks->attempt($label . 'reports a missing entry', static fn (): bool | string => self::container($instance)),
            'eventDispatcher' => $checks->attempt($label . 'dispatches an event', static fn (): bool | string => self::eventDispatcher($instance)),
            'httpClient' => self::client($checks, $label . 'sends a request', $instance, $discovered, $url),
            'httpRequestFactory' => $checks->attempt($label . 'creates a request', static fn (): bool | string => self::request($instance)),
            'httpResponseFactory' => $checks->attempt($label . 'creates a response', static fn (): bool | string => self::response($instance)),
            'httpServerRequestFactory' => $checks->attempt($label . 'creates a server request', static fn (): bool | string => self::serverRequest($instance)),
            'httpStreamFactory' => $checks->attempt($label . 'creates streams', static fn (): bool | string => self::streams($instance)),
            'httpUploadedFileFactory' => self::upload($checks, $label . 'creates an uploaded file', $instance, $discovered),
            'httpUriFactory' => $checks->attempt($label . 'creates a URI', static fn (): bool | string => self::uri($instance)),
            'log' => $checks->attempt($label . 'writes a record', static fn (): bool => self::log($instance)),
            'simpleCache' => $checks->attempt($label . 'keeps a value', static fn (): bool | string => self::simpleCache($instance)),
        };
    }

    private static function cache(object $cache): bool | string
    {
        $item = $cache->getItem('psr_discovery_integration');
        $item->set('value');

        if (! $cache->save($item)) {
            return 'save() returned false';
        }

        $stored = $cache->getItem('psr_discovery_integration');

        return $stored->isHit() && 'value' === $stored->get() ? true : 'the saved item did not come back';
    }

    /**
     * @param array<string, null|object> $discovered
     */
    private static function client(Checks $checks, string $name, object $client, array $discovered, string $url): void
    {
        $requests = $discovered['httpRequestFactory'] ?? null;
        $streams = $discovered['httpStreamFactory'] ?? null;

        if (null === $requests || null === $streams) {
            $checks->skip($name, 'no request factory or stream factory was discovered to build it with');

            return;
        }

        $checks->attempt($name, static function () use ($client, $requests, $streams, $url): bool | string {
            $request = $requests->createRequest('POST', $url . '/echo?source=psr-discovery')
                ->withHeader('Content-Type', 'text/plain')
                ->withBody($streams->createStream('ping'));

            $response = $client->sendRequest($request);
            $echo = json_decode((string) $response->getBody(), true);

            if (200 !== $response->getStatusCode()) {
                return 'the server answered ' . $response->getStatusCode();
            }

            $found = is_array($echo) ? [$echo['method'] ?? null, $echo['path'] ?? null, $echo['query']['source'] ?? null, $echo['body'] ?? null] : null;

            return ['POST', '/echo', 'psr-discovery', 'ping'] === $found ? true : 'the server saw ' . json_encode($found);
        });
    }

    private static function clock(object $clock): bool | string
    {
        $now = $clock->now();

        if (! $now instanceof DateTimeImmutable) {
            return 'now() returned ' . get_debug_type($now);
        }

        return abs($now->getTimestamp() - time()) <= 60 ? true : 'now() returned ' . $now->format(DATE_ATOM);
    }

    private static function container(object $container): bool | string
    {
        if ($container->has('psr-discovery.integration.missing')) {
            return 'has() returned true for an entry nobody defined';
        }

        try {
            $container->get('psr-discovery.integration.missing');
        } catch (NotFoundExceptionInterface) {
            return true;
        }

        return 'get() did not throw a NotFoundExceptionInterface';
    }

    private static function eventDispatcher(object $dispatcher): bool | string
    {
        $event = new stdClass();

        return $event === $dispatcher->dispatch($event) ? true : 'dispatch() did not return the event it was given';
    }

    private static function log(object $log): bool
    {
        ob_start();

        try {
            $log->info('psr-discovery integration check {id}', ['id' => 1]);
        } finally {
            ob_end_clean();
        }

        return true;
    }

    private static function request(object $factory): bool | string
    {
        $request = $factory->createRequest('GET', 'https://example.test/path?query=1');
        $found = $request->getMethod() . ' ' . $request->getUri();

        return 'GET https://example.test/path?query=1' === $found ? true : 'it created ' . $found;
    }

    private static function response(object $factory): bool | string
    {
        $status = $factory->createResponse(201)->getStatusCode();

        return 201 === $status ? true : 'it created a response with status ' . $status;
    }

    private static function serverRequest(object $factory): bool | string
    {
        $request = $factory->createServerRequest('POST', 'https://example.test/path?query=1', ['REMOTE_ADDR' => '192.0.2.1']);
        $found = [$request->getMethod(), (string) $request->getUri(), $request->getServerParams()['REMOTE_ADDR'] ?? null];

        return ['POST', 'https://example.test/path?query=1', '192.0.2.1'] === $found ? true : 'it created ' . json_encode($found);
    }

    private static function simpleCache(object $cache): bool | string
    {
        if (! $cache->set('psr_discovery_integration', 'value')) {
            return 'set() returned false';
        }

        return $cache->has('psr_discovery_integration') && 'value' === $cache->get('psr_discovery_integration') ? true : 'the stored value did not come back';
    }

    private static function streams(object $factory): bool | string
    {
        $file = (string) tempnam(sys_get_temp_dir(), 'psr');
        file_put_contents($file, 'from a file');
        $resource = fopen('php://temp', 'r+b');
        fwrite($resource, 'from a resource');
        rewind($resource);

        try {
            $found = [
                (string) $factory->createStream('from a string'),
                (string) $factory->createStreamFromFile($file),
                (string) $factory->createStreamFromResource($resource),
            ];
        } finally {
            unlink($file);
        }

        return ['from a string', 'from a file', 'from a resource'] === $found ? true : 'it created ' . json_encode($found);
    }

    /**
     * @param array<string, null|object> $discovered
     */
    private static function upload(Checks $checks, string $name, object $factory, array $discovered): void
    {
        $streams = $discovered['httpStreamFactory'] ?? null;

        if (null === $streams) {
            $checks->skip($name, 'no stream factory was discovered to build its stream with');

            return;
        }

        $checks->attempt($name, static function () use ($factory, $streams): bool | string {
            $upload = $factory->createUploadedFile($streams->createStream('upload'), 6, UPLOAD_ERR_OK, 'upload.txt', 'text/plain');
            $found = [$upload->getSize(), $upload->getClientFilename(), (string) $upload->getStream()];

            return [6, 'upload.txt', 'upload'] === $found ? true : 'it created ' . json_encode($found);
        });
    }

    private static function uri(object $factory): bool | string
    {
        $uri = $factory->createUri('https://example.test:8443/path?query=1#fragment');
        $found = [$uri->getScheme(), $uri->getHost(), $uri->getPort(), $uri->getPath(), $uri->getQuery(), $uri->getFragment()];

        return ['https', 'example.test', 8443, '/path', 'query=1', 'fragment'] === $found ? true : 'it created ' . json_encode($found);
    }
}
