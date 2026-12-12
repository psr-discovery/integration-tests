<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

use RuntimeException;

use function array_key_exists;
use function count;
use function dirname;
use function in_array;
use function is_array;
use function is_resource;
use function strlen;

final class Cli
{
    private const OPTIONS = ['jobs', 'local', 'override', 'quiet', 'record', 'report', 'work-dir'];

    public function __construct(
        private readonly string $root,
    ) {
    }

    /**
     * @param list<string> $arguments
     */
    public function run(array $arguments): int
    {
        $command = array_shift($arguments) ?? 'help';

        try {
            [$options, $filters] = self::parse($arguments);
            $cells = Scenarios::select(Scenarios::load($this->root), $filters);

            return match ($command) {
                'help', '--help', '-h' => $this->help(),
                'list' => $this->list($cells),
                'outdated' => $this->outdated($options),
                'run' => $this->execute($cells, $options),
                default => throw new RuntimeException("Unknown command {$command}."),
            };
        } catch (RuntimeException $exception) {
            fwrite(STDERR, $exception->getMessage() . "\n");

            return 2;
        }
    }

    private function absolute(string $path): string
    {
        if (str_starts_with($path, '/') || 1 === preg_match('/^[A-Za-z]:[\\\\\/]/', $path)) {
            return $path;
        }

        return getcwd() . '/' . $path;
    }

    /**
     * @param list<Cell>           $cells
     * @param array<string, mixed> $options
     */
    private function execute(array $cells, array $options): int
    {
        $php = PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION;
        $record = array_key_exists('record', $options);
        $quiet = array_key_exists('quiet', $options);
        $runnable = array_values(array_filter($cells, static fn (Cell $cell): bool => $cell->supports($php)));
        $skipped = array_values(array_filter($cells, static fn (Cell $cell): bool => ! $cell->supports($php)));
        $overrides = $this->overrides($options);
        $work = $this->absolute((string) ($options['work-dir'] ?? $this->root . '/.work'));
        $jobs = max(1, (int) ($options['jobs'] ?? 1));

        if (! $quiet && [] !== $overrides) {
            echo 'Using ' . implode(', ', array_map(static fn (string $package, string $directory): string => $package . ' from ' . $directory, array_keys($overrides), $overrides)) . ".\n";
        }

        $report = static function (Result $result) use ($quiet, $record): void {
            if ($quiet) {
                return;
            }

            echo Report::line($result, $record) . "\n";

            if ($record && Result::DONE === $result->stage) {
                echo Report::recorded($result) . "\n";
            }
        };

        $results = $jobs > 1 && count($runnable) > 1
            ? $this->parallel($runnable, $overrides, $work, $record, $jobs, $report)
            : $this->sequential($runnable, $overrides, $work, $report);

        if (isset($options['report'])) {
            file_put_contents((string) $options['report'], json_encode(array_map(static fn (Result $result): array => $result->toArray(), $results), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n");
        }

        if (! $quiet) {
            Report::github($results, $skipped, $php, $record);
            echo "\n" . Report::summary($results, $skipped, $php, $record) . "\n";
        }

        if ([] === $results) {
            return 1;
        }

        return [] === array_filter($results, static fn (Result $result): bool => [] !== $result->failures($record)) ? 0 : 1;
    }

    private function help(): int
    {
        echo <<<'HELP'
            Usage:
              bin/integrate list [scenario...]
              bin/integrate run [scenario...] [options]
              bin/integrate outdated [options]

            A scenario is a name (laravel), one of its versions (laravel-12) or a pattern (laravel-1*).
            run uses the PHP that started it and leaves out the scenarios that PHP is outside the range of.
            outdated reports packages whose newest release is outside the ranges of the registries or of the
            scenario versions. It takes --local, --override and --work-dir.

            Options for run:
              --local[=DIR]     Use the checkouts of the suite found in DIR, by default the parent directory.
              --override=DIR    Use the suite package checked out in DIR. Can be repeated.
              --jobs=N          Run N scenarios at a time.
              --record          Print what was discovered as scenario code, without comparing it.
              --report=FILE     Write every result to FILE as JSON.
              --work-dir=DIR    Where the apps are installed, by default .work.
              --quiet           Print nothing.

            HELP;

        return 0;
    }

    /**
     * @param list<Cell> $cells
     */
    private function list(array $cells): int
    {
        foreach ($cells as $cell) {
            $range = match ($cell->maximumPhp) {
                null => $cell->minimumPhp . '+',
                $cell->minimumPhp => $cell->minimumPhp,
                default => $cell->minimumPhp . ' to ' . $cell->maximumPhp,
            };

            printf("%-18s PHP %-11s %s\n", $cell->id, $range, implode(', ', array_map(static fn (string $package, string $constraint): string => $package . ' ' . $constraint, array_keys($cell->require), $cell->require)));
        }

        return 0;
    }

    /**
     * @param array<string, mixed> $options
     */
    private function outdated(array $options): int
    {
        $work = $this->absolute((string) ($options['work-dir'] ?? $this->root . '/.work'));
        $audit = (new Outdated($this->root, $work, $this->overrides($options)))->run();

        foreach ($audit['findings'] as $finding) {
            echo $finding . "\n";
        }

        printf("%s%d packages checked, %d outside their ranges.\n", [] === $audit['findings'] ? '' : "\n", $audit['checked'], count($audit['findings']));

        return [] === $audit['findings'] ? 0 : 1;
    }

    /**
     * @param array<string, mixed> $options
     *
     * @return array<string, string>
     */
    private function overrides(array $options): array
    {
        $directories = $options['override'] ?? [];

        if (array_key_exists('local', $options)) {
            $base = true === $options['local'] ? dirname($this->root) : (string) $options['local'];
            $found = [];

            foreach (Suite::PACKAGES as $package) {
                $directory = $base . '/' . substr($package, strlen('psr-discovery/'));

                if (is_file($directory . '/composer.json')) {
                    $found[] = $directory;
                }
            }

            if ([] === $found) {
                throw new RuntimeException("No checkout of the suite was found in {$base}.");
            }

            $directories = [...$directories, ...$found];
        }

        $overrides = [];

        foreach ($directories as $directory) {
            $path = realpath($directory);
            $manifest = false === $path ? null : json_decode((string) file_get_contents($path . '/composer.json'), true);
            $package = is_array($manifest) ? ($manifest['name'] ?? '') : '';

            if (false === $path || ! in_array($package, Suite::PACKAGES, true)) {
                throw new RuntimeException("{$directory} does not hold a package of the suite.");
            }

            $overrides[$package] = $path;
        }

        return $overrides;
    }

    /**
     * @param list<Cell>            $cells
     * @param array<string, string> $overrides
     * @param callable(Result):void $report
     *
     * @return list<Result>
     */
    private function parallel(array $cells, array $overrides, string $work, bool $record, int $jobs, callable $report): array
    {
        $pending = $cells;
        $running = [];
        $results = [];

        while ([] !== $pending || [] !== $running) {
            while (count($running) < $jobs && [] !== $pending) {
                $cell = array_shift($pending);
                $file = (string) tempnam(sys_get_temp_dir(), 'integrate');
                $command = [PHP_BINARY, $this->root . '/bin/integrate', 'run', $cell->id, '--quiet', '--report=' . $file, '--work-dir=' . $work];

                foreach ($overrides as $directory) {
                    $command[] = '--override=' . $directory;
                }

                if ($record) {
                    $command[] = '--record';
                }

                $null = ['file', Process::null(), 'r+'];
                $running[$cell->id] = [proc_open($command, [$null, $null, $null], $pipes), $file, $cell];
            }

            foreach ($running as $id => [$process, $file, $cell]) {
                if (is_resource($process) && proc_get_status($process)['running']) {
                    continue;
                }

                if (is_resource($process)) {
                    proc_close($process);
                }

                $data = json_decode((string) file_get_contents($file), true);
                unlink($file);
                $result = is_array($data) && isset($data[0]) ? Result::fromArray($cell, $data[0]) : Result::broken($cell, 'runner', 'The child process wrote no result.');
                $results[$id] = $result;
                $report($result);
                unset($running[$id]);
            }

            usleep(100000);
        }

        return array_values(array_filter(array_map(static fn (Cell $cell): ?Result => $results[$cell->id] ?? null, $cells)));
    }

    /**
     * @param list<Cell>            $cells
     * @param array<string, string> $overrides
     * @param callable(Result):void $report
     *
     * @return list<Result>
     */
    private function sequential(array $cells, array $overrides, string $work, callable $report): array
    {
        $runner = new Runner($this->root, $work, $overrides);
        $results = [];

        foreach ($cells as $cell) {
            $results[] = $result = $runner->run($cell);
            $report($result);
        }

        return $results;
    }

    /**
     * @param list<string> $arguments
     *
     * @return array{array<string, mixed>, list<string>}
     */
    private static function parse(array $arguments): array
    {
        $options = [];
        $filters = [];

        foreach ($arguments as $argument) {
            if (! str_starts_with($argument, '--')) {
                $filters[] = $argument;

                continue;
            }

            [$name, $value] = array_pad(explode('=', substr($argument, 2), 2), 2, true);

            if (! in_array($name, self::OPTIONS, true)) {
                throw new RuntimeException("Unknown option --{$name}.");
            }

            if ('override' === $name) {
                $options['override'][] = (string) $value;
            } else {
                $options[$name] = $value;
            }
        }

        return [$options, $filters];
    }
}
