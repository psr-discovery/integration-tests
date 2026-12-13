<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

use function sprintf;

final readonly class Result
{
    private const STAGES = [
        'install' => 'composer update failed',
        'check' => 'the checks did not finish',
        'runner' => 'the runner stopped',
    ];

    public const DONE = 'done';

    /**
     * @param array<string, null|string>                                   $discovered
     * @param array<string, list<string>>                                  $listed
     * @param list<array{name: string, passed: null|bool, detail: string}> $checks
     * @param array<string, string>                                        $versions
     */
    public function __construct(
        public Cell $cell,
        public string $php,
        public string $stage,
        public string $log,
        public array $discovered,
        public array $listed,
        public array $checks,
        public array $versions,
        public float $seconds,
        public int $installs = 1,
    ) {
    }

    /**
     * @return list<string>
     */
    public function failures(bool $record = false): array
    {
        if (self::DONE !== $this->stage) {
            return [self::STAGES[$this->stage] . ":\n" . $this->log];
        }

        $failures = [];

        if (! $record) {
            foreach ($this->cell->expect as $method => $expected) {
                $found = $this->discovered[$method] ?? null;

                if ($expected !== $found) {
                    $failures[] = sprintf('%s: expected %s, found %s', $method, $expected ?? 'nothing', $found ?? 'nothing');
                }
            }

            foreach ($this->cell->listed as $plural => $packages) {
                $found = $this->listed[$plural] ?? [];

                if ([] !== ($missing = array_diff($packages, $found))) {
                    $failures[] = sprintf('%s: %s not listed (found %s)', $plural, implode(', ', $missing), [] === $found ? 'nothing' : implode(', ', $found));
                }
            }
        }

        foreach ($this->checks as $check) {
            if (false === $check['passed']) {
                $failures[] = $check['name'] . ('' === $check['detail'] ? '' : ': ' . $check['detail']);
            }
        }

        return $failures;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->cell->id,
            'php' => $this->php,
            'stage' => $this->stage,
            'log' => $this->log,
            'discovered' => $this->discovered,
            'listed' => $this->listed,
            'checks' => $this->checks,
            'versions' => $this->versions,
            'seconds' => round($this->seconds, 1),
            'installs' => $this->installs,
            'failures' => $this->failures(),
        ];
    }

    public static function broken(Cell $cell, string $stage, string $log, float $seconds = 0.0): self
    {
        return new self($cell, PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION, $stage, $log, [], [], [], [], $seconds);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(Cell $cell, array $data): self
    {
        return new self(
            $cell,
            $data['php'],
            $data['stage'],
            $data['log'],
            $data['discovered'],
            $data['listed'],
            $data['checks'],
            $data['versions'],
            (float) $data['seconds'],
            (int) ($data['installs'] ?? 1),
        );
    }
}
