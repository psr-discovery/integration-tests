<?php

declare(strict_types=1);

return [
    'description' => 'Guzzle 6 behind its PSR-18 adapter.',
    'require' => [
        'php-http/guzzle6-adapter' => '^2.0',
        'nyholm/psr7' => '^1.0',
    ],
    'expect' => [
        'httpClient' => 'Http\Adapter\Guzzle6\Client',
        'httpFactories' => 'Nyholm\Psr7\Factory\Psr17Factory',
    ],
    'listed' => [
        'httpClients' => ['php-http/guzzle6-adapter'],
        'httpFactories' => ['nyholm/psr7'],
    ],
];
