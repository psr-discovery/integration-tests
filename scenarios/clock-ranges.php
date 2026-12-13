<?php

declare(strict_types=1);

return [
    'description' => 'The releases the clock registry accepts and its own test suite never installs.',
    'versions' => [
        'carbon-2' => [
            'require' => ['nesbot/carbon' => '^2.69'],
            'expect' => ['clock' => 'Carbon\FactoryImmutable'],
            'listed' => ['clocks' => ['nesbot/carbon']],
        ],
        'lendable-3' => [
            'require' => ['lendable/clock' => '^3.0'],
            'expect' => ['clock' => 'Lendable\Clock\SystemClock'],
            'listed' => ['clocks' => ['lendable/clock']],
        ],
        'nexus-1' => [
            'php' => ['8.3', null],
            'require' => ['nexusphp/clock' => '^1.0'],
            'expect' => ['clock' => 'Nexus\Clock\SystemClock'],
            'listed' => ['clocks' => ['nexusphp/clock']],
        ],
        'okvpn-clock-lts-1' => [
            'require' => ['okvpn/clock-lts' => '^1.0'],
            'expect' => ['clock' => 'Lcobucci\Clock\SystemClock'],
            'listed' => ['clocks' => ['lcobucci/clock', 'okvpn/clock-lts']],
        ],
    ],
];
