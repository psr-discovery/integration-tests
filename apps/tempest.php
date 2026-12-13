<?php

declare(strict_types=1);

use PsrDiscovery\Discover;
use PsrDiscovery\IntegrationTests\Runtime\Checks;
use Tempest\Core\Tempest;
use Tempest\HttpClient\{HttpClient, HttpClientDriver};
use Tempest\HttpClient\Testing\MockClient;

return static function (Checks $checks, array $context): void {
    $container = Tempest::boot($context['project']);
    $driver = $container->get(HttpClientDriver::class);

    $discovered = [
        'client' => Discover::httpClient(),
        'uriFactory' => Discover::httpUriFactory(),
        'requestFactory' => Discover::httpRequestFactory(),
        'streamFactory' => Discover::httpStreamFactory(),
    ];
    $wanted = [];
    $found = [];

    foreach ($discovered as $property => $instance) {
        $wanted[$property] = get_debug_type($instance);
        $found[$property] = get_debug_type((new ReflectionProperty($driver, $property))->getValue($driver));
    }

    $checks->that(
        'Tempest builds its HTTP driver on the discovered client and factories',
        $wanted === $found,
        'its driver holds ' . json_encode($found),
    );

    $client = $container->get(HttpClient::class);
    $url = $context['url'] . '/echo?source=tempest';
    $headers = ['Content-Type' => 'application/json'];
    $body = '{"ping":"pong"}';
    $responses = [
        'GET' => $client->get($url, $headers),
        'POST' => $client->post($url, $headers, $body),
        'PUT' => $client->put($url, $headers, $body),
        'PATCH' => $client->patch($url, $headers, $body),
        'DELETE' => $client->delete($url, $headers),
    ];
    $wanted = [];
    $found = [];

    foreach ($responses as $method => $response) {
        $echo = \is_string($response->body) ? json_decode($response->body, true) : $response->body;
        $wanted[$method] = [200, $method, 'tempest', \in_array($method, ['GET', 'DELETE'], true) ? '' : $body];
        $found[$method] = [$response->status->value, $echo['method'] ?? null, $echo['query']['source'] ?? null, $echo['body'] ?? null];
    }

    $checks->that(
        'Tempest sends requests with and without a body through its HTTP client',
        $wanted === $found,
        'the server saw ' . json_encode($found),
    );

    $response = MockClient::response(['ping' => 'pong'], 201, ['X-Source' => 'tempest']);
    $found = [$response::class, $response->getStatusCode(), (string) $response->getBody(), $response->getHeaderLine('X-Source')];

    $checks->that(
        "Tempest's mock client builds a response with the discovered response and stream factories",
        [get_debug_type(Discover::httpResponseFactory()?->createResponse()), 201, $body, 'tempest'] === $found,
        'it built ' . json_encode($found),
    );

    $request = Discover::httpRequestFactory()?->createRequest('GET', 'https://example.test/');
    $status = null === $request ? null : (new MockClient())->sendRequest($request)->getStatusCode();

    $checks->that(
        "Tempest's mock client answers a request nobody faked with an empty response",
        200 === $status,
        'it answered ' . json_encode($status),
    );
};
