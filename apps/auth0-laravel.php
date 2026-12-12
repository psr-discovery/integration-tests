<?php

declare(strict_types=1);

use Auth0\SDK\Utility\{HttpClient, HttpRequest};
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Http\{JsonResponse, Request};
use Illuminate\Support\Facades\Route;
use PsrDiscovery\IntegrationTests\Runtime\Checks;

return static function (Checks $checks, array $context): void {
    $base = $context['project'];

    foreach (['bootstrap/cache', 'config', 'storage/framework/cache', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs'] as $directory) {
        if (! is_dir($base . '/' . $directory)) {
            mkdir($base . '/' . $directory, 0o777, true);
        }
    }

    copy($base . '/vendor/auth0/login/config/auth0.php', $base . '/config/auth0.php');

    file_put_contents($base . '/.env', implode("\n", [
        'APP_DEBUG=true',
        'APP_KEY=base64:' . base64_encode(random_bytes(32)),
        'AUTH0_STRATEGY=api',
        'AUTH0_DOMAIN=tenant.example.test',
        'AUTH0_AUDIENCE=https://api.example.test',
        'CACHE_STORE=array',
        'SESSION_DRIVER=array',
        '',
    ]));

    $application = Application::configure(basePath: $base)
        ->withRouting(then: static function () use ($context): void {
            Route::get('/discovery', static function () use ($context): JsonResponse {
                $configuration = auth('auth0-api')->sdk()->configuration();

                $response = (new HttpRequest($configuration, HttpClient::CONTEXT_GENERIC_CLIENT, 'post', '/echo', [], $context['url']))
                    ->withParam('source', 'laravel')
                    ->withBody(['ping' => 'pong'])
                    ->call();

                return response()->json([
                    'httpClient' => $configuration->getHttpClient()::class,
                    'httpRequestFactory' => $configuration->getHttpRequestFactory()::class,
                    'httpResponseFactory' => $configuration->getHttpResponseFactory()::class,
                    'httpStreamFactory' => $configuration->getHttpStreamFactory()::class,
                    'status' => $response->getStatusCode(),
                    'echo' => json_decode((string) $response->getBody(), true),
                ]);
            });
        })
        ->withMiddleware()
        ->withExceptions()
        ->create();

    $response = $application->make(Kernel::class)->handle(Request::create('/discovery', server: ['HTTP_ACCEPT' => 'application/json']));
    $data = json_decode((string) $response->getContent(), true);

    $checks->that(
        'the Laravel application answers the request',
        200 === $response->getStatusCode() && \is_array($data) && isset($data['httpClient']),
        'it answered ' . $response->getStatusCode() . ': ' . (\is_array($data) ? ($data['message'] ?? '') . ' in ' . ($data['file'] ?? '') . ':' . ($data['line'] ?? '') : substr((string) $response->getContent(), 0, 300)),
    );

    if (200 !== $response->getStatusCode() || ! \is_array($data) || ! isset($data['httpClient'])) {
        return;
    }

    foreach (['httpClient', 'httpRequestFactory', 'httpResponseFactory', 'httpStreamFactory'] as $method) {
        $expected = $context['instances'][$method] ?? null;

        $checks->that(
            "the Auth0 guard takes {$method}() from discovery",
            null !== $expected && $data[$method] === $expected::class,
            'it holds a ' . $data[$method],
        );
    }

    $found = [$data['status'], $data['echo']['method'] ?? null, $data['echo']['query']['source'] ?? null, $data['echo']['body'] ?? null];

    $checks->that(
        'the Auth0 guard sends a request through them',
        [200, 'POST', 'laravel', '{"ping":"pong"}'] === $found,
        'the server saw ' . json_encode($found),
    );
};
