<?php

declare(strict_types=1);

return [
    'description' => 'The oldest releases the cache registry accepts, which its own test suite cannot install next to its other candidates.',
    'versions' => [
        'php-cache-1' => [
            'require' => [
                'cache/array-adapter' => '^1.0',
                'cache/void-adapter' => '^1.0',
            ],
            'skip' => ['cache/void-adapter' => 'This cache stores nothing, by design.'],
            'expect' => ['cache' => 'Cache\Adapter\PHPArray\ArrayCachePool'],
            'listed' => ['caches' => ['cache/array-adapter', 'cache/void-adapter']],
        ],
        'stash-0.16' => [
            'require' => ['tedivm/stash' => '^0.16'],
            'expect' => ['cache' => 'Stash\Pool'],
            'listed' => ['caches' => ['tedivm/stash']],
        ],
        'stash-0.17' => [
            'require' => ['tedivm/stash' => '^0.17'],
            'expect' => ['cache' => 'Stash\Pool'],
            'listed' => ['caches' => ['tedivm/stash']],
        ],
    ],
];
