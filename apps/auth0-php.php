<?php

declare(strict_types=1);

use Auth0\SDK\Auth0;
use Auth0\SDK\Configuration\SdkConfiguration;
use Auth0\SDK\Utility\{HttpClient, HttpRequest};
use PsrDiscovery\IntegrationTests\Runtime\Checks;

return static function (Checks $checks, array $context): void {
    $configuration = new SdkConfiguration(
        strategy: SdkConfiguration::STRATEGY_API,
        domain: 'tenant.example.test',
        audience: ['https://api.example.test'],
    );

    $taken = [
        'httpClient' => $configuration->getHttpClient(),
        'httpRequestFactory' => $configuration->getHttpRequestFactory(),
        'httpResponseFactory' => $configuration->getHttpResponseFactory(),
        'httpStreamFactory' => $configuration->getHttpStreamFactory(),
    ];

    foreach ($taken as $method => $instance) {
        $expected = $context['instances'][$method] ?? null;

        $checks->that(
            "the SDK takes {$method}() from discovery",
            null !== $instance && null !== $expected && $instance::class === $expected::class,
            'it holds ' . (null === $instance ? 'nothing' : 'a ' . $instance::class),
        );
    }

    $checks->attempt('the SDK builds its API clients', static function () use ($configuration): bool {
        (new Auth0($configuration))->authentication();

        return true;
    });

    $response = (new HttpRequest($configuration, HttpClient::CONTEXT_GENERIC_CLIENT, 'post', '/echo', [], $context['url']))
        ->withParam('source', 'auth0')
        ->withBody(['ping' => 'pong'])
        ->call();

    $echo = json_decode((string) $response->getBody(), true);
    $found = [$response->getStatusCode(), $echo['method'] ?? null, $echo['query']['source'] ?? null, $echo['body'] ?? null, isset($echo['headers']['auth0-client'])];

    $checks->that(
        'the SDK sends a request through them',
        [200, 'POST', 'auth0', '{"ping":"pong"}', true] === $found,
        'the server saw ' . json_encode($found),
    );
};
