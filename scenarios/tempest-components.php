<?php

declare(strict_types=1);

return [
    'description' => 'The components of Tempest the registries know, each without the framework.',
    'php' => ['8.4', null],
    'versions' => [
        'clock-1' => [
            'require' => ['tempest/clock' => '^1.0'],
            'expect' => ['clock' => 'Tempest\Clock\PsrClock'],
            'listed' => ['clocks' => ['tempest/clock']],
        ],
        'clock-1-first' => [
            'require' => ['tempest/clock' => '1.0.0'],
            'expect' => ['clock' => 'Tempest\Clock\PsrClock'],
            'listed' => ['clocks' => ['tempest/clock']],
        ],
        'clock-2' => [
            'require' => ['tempest/clock' => '^2.0'],
            'expect' => ['clock' => 'Tempest\Clock\PsrClock'],
            'listed' => ['clocks' => ['tempest/clock']],
        ],
        'clock-2-first' => [
            'require' => ['tempest/clock' => '2.0.0'],
            'expect' => ['clock' => 'Tempest\Clock\PsrClock'],
            'listed' => ['clocks' => ['tempest/clock']],
        ],
        'clock-3' => [
            'php' => ['8.5', null],
            'require' => ['tempest/clock' => '^3.0'],
            'expect' => ['clock' => 'Tempest\Clock\PsrClock'],
            'listed' => ['clocks' => ['tempest/clock']],
        ],
        'clock-3-first' => [
            'php' => ['8.5', null],
            'require' => ['tempest/clock' => '3.0.0'],
            'expect' => ['clock' => 'Tempest\Clock\PsrClock'],
            'listed' => ['clocks' => ['tempest/clock']],
        ],
        'log-1' => [
            'require' => ['tempest/log' => '^1.0'],
            'listed' => ['logs' => ['monolog/monolog', 'tempest/log']],
        ],
        'log-3' => [
            'php' => ['8.5', null],
            'require' => ['tempest/log' => '^3.0'],
            'listed' => ['logs' => ['monolog/monolog', 'tempest/log']],
        ],
        'container-3' => [
            'php' => ['8.5', null],
            'require' => ['tempest/container' => '^3.4'],
            'listed' => ['containers' => ['tempest/container']],
        ],
        'container-3-first' => [
            'php' => ['8.5', null],
            'require' => ['tempest/container' => '3.4.0'],
            'listed' => ['containers' => ['tempest/container']],
        ],
    ],
];
