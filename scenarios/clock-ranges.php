<?php

declare(strict_types=1);

return [
    'description' => 'The releases the clock registry accepts and its own test suite never installs.',
    'versions' => [
        'lendable-3' => [
            'require' => ['lendable/clock' => '^3.0'],
            'expect' => ['clock' => 'Lendable\Clock\SystemClock'],
            'listed' => ['clocks' => ['lendable/clock']],
        ],
        'okvpn-clock-lts-1' => [
            'require' => ['okvpn/clock-lts' => '^1.0'],
            'expect' => ['clock' => 'Lcobucci\Clock\SystemClock'],
            'listed' => ['clocks' => ['lcobucci/clock', 'okvpn/clock-lts']],
        ],
    ],
];
