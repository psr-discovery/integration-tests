<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

use Throwable;

use function is_array;

final class Runner
{
    /**
     * @param array<string, string> $overrides
     */
    public function __construct(
        private readonly string $root,
        private readonly string $work,
        private readonly array $overrides,
    ) {
    }

    public function run(Cell $cell): Result
    {
        $started = microtime(true);

        try {
            return $this->attempt($cell, $started);
        } catch (Throwable $throwable) {
            return Result::broken($cell, 'runner', $throwable->getMessage(), microtime(true) - $started);
        }
    }

    private function attempt(Cell $cell, float $started): Result
    {
        $directory = $this->work . '/' . $cell->id;

        $project = new Project($directory, $this->overrides);
        $code = $project->install($cell);
        $installs = 1;

        if (0 !== $code && Process::TIMEOUT !== $code) {
            $code = $project->install($cell, true);
            $installs = 2;
        }

        if (0 !== $code) {
            return Result::broken($cell, 'install', Process::tail($directory . '/install.log'), microtime(true) - $started);
        }

        $input = $directory . '/check-input.json';
        $output = $directory . '/check-output.json';
        $server = new EchoServer($this->root . '/runtime/echo.php', $directory . '/server.log');

        file_put_contents($output, '');
        file_put_contents($input, json_encode([
            'app' => $cell->app,
            'bootstrap' => $cell->bootstrap,
            'overrides' => $this->overrides,
            'packages' => array_keys($cell->require),
            'skip' => $cell->skip,
            'url' => $server->url,
        ], JSON_THROW_ON_ERROR));

        try {
            $code = Process::run([PHP_BINARY, $this->root . '/runtime/check.php', $directory, $input, $output], $directory, $directory . '/check.log', 300);
        } finally {
            $server->stop();
        }

        $data = json_decode((string) file_get_contents($output), true);

        if (0 !== $code || ! is_array($data)) {
            return Result::broken($cell, 'check', Process::tail($directory . '/check.log'), microtime(true) - $started);
        }

        return new Result(
            $cell,
            PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION,
            Result::DONE,
            '',
            $data['discovered'],
            $data['listed'],
            $data['checks'],
            $data['versions'],
            microtime(true) - $started,
            $installs,
        );
    }
}
