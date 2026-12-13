<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

use function array_slice;
use function count;
use function sprintf;

final class Report
{
    /**
     * @param list<Result> $results
     * @param list<Cell>   $skipped
     */
    public static function github(array $results, array $skipped, string $php, bool $record): void
    {
        $file = getenv('GITHUB_STEP_SUMMARY');

        if (false === $file || '' === $file) {
            return;
        }

        $lines = ['### PHP ' . $php, '', self::summary($results, $skipped, $php, $record), '', '| Scenario | Result | Installed |', '| --- | --- | --- |'];
        $details = [];

        foreach ($results as $result) {
            $failures = $result->failures($record);
            $versions = [];

            foreach ($result->versions as $package => $version) {
                $versions[] = $package . ' ' . $version;
            }

            $lines[] = sprintf('| %s | %s | %s |', $result->cell->id, [] === $failures ? ($result->installs > 1 ? 'Passed on the second install' : 'Passed') : '**Failed**', implode(', ', $versions));

            if ([] !== $failures) {
                $details = [...$details, '', '#### ' . $result->cell->id, '', '```text', ...$failures, '```'];
            }
        }

        file_put_contents($file, implode("\n", [...$lines, ...$details]) . "\n", FILE_APPEND);
    }

    public static function line(Result $result, bool $record): string
    {
        $failures = $result->failures($record);
        $versions = [];

        foreach (array_slice($result->versions, 0, 2, true) as $package => $version) {
            $versions[] = $package . ' ' . $version;
        }

        $line = sprintf(
            '%s  %s on PHP %s%s in %ds',
            [] === $failures ? 'PASS' : 'FAIL',
            $result->cell->id,
            $result->php,
            [] === $versions ? '' : ' (' . implode(', ', $versions) . ')',
            (int) round($result->seconds),
        );

        foreach ($failures as $failure) {
            $line .= "\n      " . str_replace("\n", "\n      ", $failure);
        }

        if ($result->installs > 1 && Result::DONE === $result->stage) {
            $line .= "\n      composer update succeeded on the second attempt";
        }

        foreach ($result->checks as $check) {
            if (null === $check['passed']) {
                $line .= "\n      skipped " . $check['name'] . ': ' . $check['detail'];
            }
        }

        return $line;
    }

    public static function recorded(Result $result): string
    {
        $expect = array_filter($result->discovered, static fn (?string $class): bool => null !== $class && Suite::UNSUPPORTED !== $class);
        $factories = array_intersect_key($expect, array_flip(Suite::FACTORIES));

        if (count(Suite::FACTORIES) === count($factories) && 1 === count(array_unique($factories))) {
            $expect = array_diff_key($expect, $factories) + ['httpFactories' => reset($factories)];
            ksort($expect);
        }

        $lines = ["    'expect' => ["];

        foreach ($expect as $method => $class) {
            $lines[] = sprintf("        '%s' => '%s',", $method, $class);
        }

        $listed = array_filter($result->listed);
        $plurals = array_map(static fn (string $method): string => Suite::METHODS[$method]['plural'], Suite::FACTORIES);
        $factories = array_intersect_key($listed, array_flip($plurals));

        if (count($plurals) === count($factories) && 1 === count(array_unique($factories, SORT_REGULAR))) {
            $listed = array_diff_key($listed, $factories) + ['httpFactories' => reset($factories)];
            ksort($listed);
        }

        $lines[] = '    ],';
        $lines[] = "    'listed' => [";

        foreach ($listed as $plural => $packages) {
            $lines[] = sprintf("        '%s' => ['%s'],", $plural, implode("', '", $packages));
        }

        $lines[] = '    ],';

        return implode("\n", $lines);
    }

    /**
     * @param list<Result> $results
     * @param list<Cell>   $skipped
     */
    public static function summary(array $results, array $skipped, string $php, bool $record): string
    {
        $failed = count(array_filter($results, static fn (Result $result): bool => [] !== $result->failures($record)));
        $summary = sprintf('%d passed, %d failed', count($results) - $failed, $failed);

        if ([] !== $skipped) {
            $summary .= sprintf(
                ', %d not run because PHP %s is outside their range (%s)',
                count($skipped),
                $php,
                implode(', ', array_map(static fn (Cell $cell): string => $cell->id, $skipped)),
            );
        }

        return $summary . '.';
    }
}
