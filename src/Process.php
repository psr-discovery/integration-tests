<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

use RuntimeException;

use function array_slice;
use function is_resource;

final class Process
{
    public const TIMEOUT = 124;

    public static function null(): string
    {
        return 'Windows' === PHP_OS_FAMILY ? 'NUL' : '/dev/null';
    }

    /**
     * @param list<string> $command
     */
    public static function run(array $command, string $directory, string $log, int $timeout, bool $append = false): int
    {
        if (! $append) {
            file_put_contents($log, '');
        }

        $process = proc_open($command, [['file', self::null(), 'r'], ['file', $log, 'a'], ['file', $log, 'a']], $pipes, $directory);

        if (! is_resource($process)) {
            throw new RuntimeException('Could not start ' . $command[0] . '.');
        }

        $deadline = microtime(true) + $timeout;

        while (true) {
            $status = proc_get_status($process);

            if (! $status['running']) {
                proc_close($process);

                return $status['exitcode'];
            }

            if (microtime(true) > $deadline) {
                proc_terminate($process);
                proc_close($process);
                file_put_contents($log, "\nStopped after {$timeout} seconds.\n", FILE_APPEND);

                return self::TIMEOUT;
            }

            usleep(50000);
        }
    }

    public static function tail(string $log, int $lines = 15): string
    {
        $content = is_file($log) ? trim((string) file_get_contents($log)) : '';

        return implode("\n", array_slice(explode("\n", $content), -$lines));
    }
}
