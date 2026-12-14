<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

use RuntimeException;

use function is_array;

final class Outdated
{
    private const ABANDONED = [
        'laminas/laminas-log',
        'php-http/guzzle6-adapter',
    ];

    private const ACCEPTED = [
        'cache-ranges: cache/array-adapter',
        'cache-ranges: tedivm/stash',
        'clock-ranges: lendable/clock',
        'clock-ranges: nesbot/carbon',
        'httpRequestFactory(): typo3/cms-core',
    ];

    /**
     * @param array<string, string> $overrides
     */
    public function __construct(
        private readonly string $root,
        private readonly string $work,
        private readonly array $overrides,
    ) {
    }

    /**
     * @return array{checked: int, findings: list<string>}
     */
    public function run(): array
    {
        $cell = Scenarios::select(Scenarios::load($this->root), ['bare'])[0];
        $directory = $this->work . '/' . $cell->id;

        if (0 !== (new Project($directory, $this->overrides))->install($cell)) {
            throw new RuntimeException("composer update failed:\n" . Process::tail($directory . '/install.log'));
        }

        $input = $directory . '/outdated-input.json';
        $output = $directory . '/outdated-output.json';

        file_put_contents($output, '');
        file_put_contents($input, json_encode([
            'abandoned' => self::ABANDONED,
            'accepted' => self::ACCEPTED,
            'frameworks' => Scenarios::frameworks($this->root),
        ], JSON_THROW_ON_ERROR));

        $code = Process::run([PHP_BINARY, $this->root . '/runtime/outdated.php', $directory, $input, $output], $directory, $directory . '/outdated.log', 600);
        $data = json_decode((string) file_get_contents($output), true);

        if (0 !== $code || ! is_array($data)) {
            throw new RuntimeException("The comparison did not finish:\n" . Process::tail($directory . '/outdated.log'));
        }

        return $data;
    }
}
