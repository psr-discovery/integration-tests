<?php

declare(strict_types=1);

return [
    'description' => 'The Spiral framework, with the PSR-7 bridge its application skeleton asks for.',
    'versions' => [
        '3' => [
            'require' => [
                'spiral/framework' => '^3.0',
                'spiral/nyholm-bridge' => '^1.0',
            ],
            'expect' => [
                'container' => 'Spiral\Core\Container',
                'eventDispatcher' => 'Symfony\Component\EventDispatcher\EventDispatcher',
                'httpFactories' => 'Nyholm\Psr7\Factory\Psr17Factory',
            ],
            'listed' => [
                'containers' => ['spiral/core'],
                'eventDispatchers' => ['symfony/event-dispatcher'],
                'httpFactories' => ['nyholm/psr7'],
                'logs' => ['monolog/monolog', 'symfony/console'],
                'simpleCaches' => ['spiral/cache'],
            ],
        ],
    ],
];
