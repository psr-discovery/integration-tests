<?php

declare(strict_types=1);

use PsrDiscovery\Discover;
use PsrDiscovery\IntegrationTests\Runtime\Checks;
use Tempest\Core\Tempest;
use Tempest\HttpClient\{HttpClient, HttpClientDriver};

return static function (Checks $checks, array $context): void {
    $container = Tempest::boot($context['project']);
    $driver = $container->get(HttpClientDriver::class);
    $client = (new ReflectionProperty($driver, 'client'))->getValue($driver);

    $checks->that(
        'Tempest builds its HTTP driver on the discovered client',
        $client::class === Discover::httpClient()::class,
        'its driver wraps a ' . $client::class,
    );

    $response = $container->get(HttpClient::class)->post(
        $context['url'] . '/echo?source=tempest',
        ['Content-Type' => 'application/json'],
        '{"ping":"pong"}',
    );

    $echo = \is_string($response->body) ? json_decode($response->body, true) : $response->body;
    $found = [$response->status->value, $echo['method'] ?? null, $echo['query']['source'] ?? null, $echo['body'] ?? null];

    $checks->that(
        'Tempest sends a request through its HTTP client',
        [200, 'POST', 'tempest', '{"ping":"pong"}'] === $found,
        'the server saw ' . json_encode($found),
    );
};
