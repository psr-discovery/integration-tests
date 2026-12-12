<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

use RuntimeException;

use function array_key_exists;
use function count;
use function in_array;
use function is_array;
use function is_string;

final class Scenarios
{
    private const KEYS = ['app', 'bootstrap', 'composer', 'description', 'expect', 'listed', 'php', 'replace', 'require', 'skip', 'suite'];

    private const MERGED = ['expect', 'listed', 'replace', 'require', 'skip'];

    /**
     * @return array<string, array<string, list<string>>>
     */
    public static function frameworks(string $root): array
    {
        $frameworks = [];

        foreach (glob($root . '/scenarios/*.php') ?: [] as $file) {
            foreach ((require $file)['versions'] ?? [] as $definition) {
                $package = array_key_first($definition['require'] ?? []);

                if (null !== $package) {
                    $frameworks[basename($file, '.php')][$package][] = $definition['require'][$package];
                }
            }
        }

        return $frameworks;
    }

    /**
     * @return list<Cell>
     */
    public static function load(string $root): array
    {
        $cells = [];

        foreach (glob($root . '/scenarios/*.php') ?: [] as $file) {
            $name = basename($file, '.php');
            $scenario = require $file;

            if (! is_array($scenario)) {
                throw new RuntimeException("scenarios/{$name}.php must return an array.");
            }

            $versions = $scenario['versions'] ?? ['' => []];
            unset($scenario['versions']);

            foreach ($versions as $version => $overrides) {
                $cells[] = self::cell($root, $name, (string) $version, self::merge($name, $scenario, $overrides));
            }
        }

        return $cells;
    }

    /**
     * @param list<Cell>   $cells
     * @param list<string> $filters
     *
     * @return list<Cell>
     */
    public static function select(array $cells, array $filters): array
    {
        $filters = array_values(array_filter($filters, static fn (string $filter): bool => '' !== $filter));

        if ([] === $filters) {
            return $cells;
        }

        $matches = static fn (Cell $cell, string $filter): bool => $filter === $cell->id || $filter === $cell->scenario || fnmatch($filter, $cell->id);
        $unmatched = array_values(array_filter($filters, static fn (string $filter): bool => [] === array_filter($cells, static fn (Cell $cell): bool => $matches($cell, $filter))));

        if ([] !== $unmatched) {
            throw new RuntimeException('No scenario matches ' . implode(', ', $unmatched) . '.');
        }

        return array_values(array_filter($cells, static fn (Cell $cell): bool => [] !== array_filter($filters, static fn (string $filter): bool => $matches($cell, $filter))));
    }

    /**
     * @param array<string, mixed> $definition
     */
    private static function cell(string $root, string $name, string $version, array $definition): Cell
    {
        $id = '' === $version ? $name : $name . '-' . $version;
        $php = $definition['php'] ?? [Suite::MINIMUM_PHP, null];

        if (! is_array($php) || 2 !== count($php) || ! self::version($php[0]) || (null !== $php[1] && (! self::version($php[1]) || version_compare($php[0], $php[1], '>')))) {
            throw new RuntimeException("{$id}: php must be [lowest, highest] such as ['8.3', '8.5'], or [lowest, null] where no version is too new.");
        }

        $suite = $definition['suite'] ?? 'all';
        $registries = 'all' === $suite ? Suite::REGISTRIES : $suite;

        if (! is_array($registries) || [] !== array_diff($registries, Suite::REGISTRIES)) {
            throw new RuntimeException("{$id}: suite must be 'all' or a list drawn from " . implode(', ', Suite::REGISTRIES) . '.');
        }

        return new Cell(
            id: $id,
            scenario: $name,
            version: $version,
            description: $definition['description'] ?? $name,
            minimumPhp: $php[0],
            maximumPhp: $php[1],
            require: array_filter($definition['require'] ?? [], static fn (mixed $constraint): bool => null !== $constraint),
            replace: $definition['replace'] ?? [],
            all: 'all' === $suite,
            composer: $definition['composer'] ?? [],
            expect: self::expectations($id, $definition['expect'] ?? [], $registries),
            listed: self::listed($id, $definition['listed'] ?? []),
            bootstrap: self::script($root, $id, $definition['bootstrap'] ?? null),
            app: self::script($root, $id, $definition['app'] ?? null),
            skip: $definition['skip'] ?? [],
        );
    }

    /**
     * @param array<string, null|string> $expect
     * @param list<string>               $registries
     *
     * @return array<string, null|string>
     */
    private static function expectations(string $id, array $expect, array $registries): array
    {
        if ([] !== ($unknown = array_diff(array_keys($expect), array_keys(Suite::METHODS), ['httpFactories']))) {
            throw new RuntimeException("{$id}: expect has unknown keys: " . implode(', ', $unknown) . '.');
        }

        $resolved = [];

        foreach (Suite::METHODS as $method => $meta) {
            if (! in_array($meta['registry'], $registries, true)) {
                $resolved[$method] = Suite::UNSUPPORTED;

                continue;
            }

            $class = array_key_exists($method, $expect)
                ? $expect[$method]
                : (in_array($method, Suite::FACTORIES, true) ? ($expect['httpFactories'] ?? null) : null);

            $resolved[$method] = null === $class ? null : ltrim($class, '\\');
        }

        return $resolved;
    }

    /**
     * @param array<string, list<string>> $listed
     *
     * @return array<string, list<string>>
     */
    private static function listed(string $id, array $listed): array
    {
        if ([] !== ($unknown = array_diff(array_keys($listed), array_column(Suite::METHODS, 'plural'), ['httpFactories']))) {
            throw new RuntimeException("{$id}: listed has unknown keys: " . implode(', ', $unknown) . '.');
        }

        $resolved = [];

        foreach (Suite::METHODS as $method => $meta) {
            $packages = $listed[$meta['plural']] ?? (in_array($method, Suite::FACTORIES, true) ? ($listed['httpFactories'] ?? null) : null);

            if (null !== $packages) {
                $resolved[$meta['plural']] = $packages;
            }
        }

        return $resolved;
    }

    /**
     * @param array<string, mixed> $scenario
     *
     * @return array<string, mixed>
     */
    private static function merge(string $name, array $scenario, mixed $overrides): array
    {
        if (! is_array($overrides)) {
            throw new RuntimeException("scenarios/{$name}.php: every version must be an array.");
        }

        foreach ([$scenario, $overrides] as $definition) {
            if ([] !== ($unknown = array_diff(array_keys($definition), self::KEYS))) {
                throw new RuntimeException("scenarios/{$name}.php has unknown keys: " . implode(', ', $unknown) . '.');
            }
        }

        foreach ($overrides as $key => $value) {
            $scenario[$key] = in_array($key, self::MERGED, true) ? array_replace($scenario[$key] ?? [], $value) : $value;
        }

        return $scenario;
    }

    private static function script(string $root, string $id, ?string $path): ?string
    {
        if (null === $path) {
            return null;
        }

        if (! is_file($root . '/' . $path)) {
            throw new RuntimeException("{$id}: {$path} does not exist.");
        }

        return $root . '/' . $path;
    }

    private static function version(mixed $value): bool
    {
        return is_string($value) && 1 === preg_match('/^\d+\.\d+$/', $value);
    }
}
