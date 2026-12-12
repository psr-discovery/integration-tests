<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests\Runtime;

use Composer\InstalledVersions;
use PsrDiscovery\Discover;
use PsrDiscovery\Entities\CandidateEntity;
use PsrDiscovery\Exceptions\SupportPackageNotFoundException;
use PsrDiscovery\IntegrationTests\Suite;
use Throwable;

use function array_key_exists;
use function strlen;

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', 'stderr');

[, $project, $inputFile, $outputFile] = $argv;

require $project . '/vendor/autoload.php';
require __DIR__ . '/../src/Suite.php';
require __DIR__ . '/Checks.php';
require __DIR__ . '/Exercises.php';

$input = json_decode((string) file_get_contents($inputFile), true, 16, JSON_THROW_ON_ERROR);
$context = ['project' => $project, 'url' => $input['url']];
$checks = new Checks();
$deprecations = [];
$discovered = [];
$instances = [];
$listed = [];
$sources = [];
$versions = [];
$warnings = [];

foreach (Suite::PACKAGES as $package) {
    $path = InstalledVersions::isInstalled($package) ? InstalledVersions::getInstallPath($package) : null;
    $path = null === $path ? false : realpath($path);

    if (false !== $path) {
        $sources[$package] = $path . DIRECTORY_SEPARATOR;
    }
}

set_error_handler(static function (int $level, string $message, string $file, int $line) use ($sources, &$deprecations, &$warnings): bool {
    $deprecation = 0 !== ($level & (E_DEPRECATED | E_USER_DEPRECATED));

    foreach ($sources as $package => $path) {
        if (str_starts_with($file, $path)) {
            $entry = "{$package} " . substr($file, strlen($path)) . ":{$line}: {$message}";

            if ($deprecation) {
                $deprecations[$entry] = true;
            } elseif (0 !== (error_reporting() & $level)) {
                $warnings[$entry] = true;
            }
        }
    }

    return $deprecation;
});

foreach ($input['overrides'] as $package => $directory) {
    if (InstalledVersions::isInstalled($package)) {
        $version = (string) InstalledVersions::getPrettyVersion($package);
        $source = rtrim($sources[$package] ?? $directory, DIRECTORY_SEPARATOR);
        $checks->that("{$package} is installed from the checkout", Suite::OVERRIDE_VERSION === $version && $directory === $source, "version {$version} is installed from {$source}");
    }
}

if (null !== $input['bootstrap']) {
    (require $input['bootstrap'])($context);
}

foreach (Suite::METHODS as $method => $meta) {
    fwrite(STDERR, "Discovering {$method}.\n");

    try {
        $instance = Discover::{$method}();
        $listed[$meta['plural']] = array_values(array_map(static fn (CandidateEntity $candidate): string => $candidate->getPackage(), Discover::{$meta['plural']}()));
    } catch (SupportPackageNotFoundException) {
        $discovered[$method] = Suite::UNSUPPORTED;

        continue;
    } catch (Throwable $throwable) {
        $discovered[$method] = '(threw ' . $throwable::class . ')';
        $checks->that($method . '() does not throw', false, $throwable::class . ': ' . $throwable->getMessage());

        continue;
    }

    $instances[$method] = $instance;
    $discovered[$method] = null === $instance ? null : $instance::class;

    if (null !== $instance) {
        $checks->that($method . '(singleton: true) returns one instance', Discover::{$method}(singleton: true) === Discover::{$method}(singleton: true));
    }
}

fwrite(STDERR, "Building every installed candidate.\n");

foreach (Suite::METHODS as $method => $meta) {
    $buildable = array_key_exists($method, $instances) ? $meta['class']::candidates() : null;

    foreach ($listed[$meta['plural']] ?? [] as $package) {
        $candidate = $buildable?->get($package);

        if (null === $candidate) {
            continue;
        }

        fwrite(STDERR, "Building {$package} for {$method}.\n");

        try {
            $built = $candidate->build();
        } catch (Throwable $throwable) {
            $checks->that("{$method}(): {$package} builds", false, $throwable::class . ': ' . $throwable->getMessage());

            continue;
        }

        $checks->that("{$method}(): {$package} builds a {$meta['interface']}", $built instanceof $meta['interface'], 'it built a ' . $built::class);

        if (isset($input['skip'][$package])) {
            $checks->skip("{$method}(): {$package} is exercised", $input['skip'][$package]);

            continue;
        }

        Exercises::run($checks, $method, $package, $built, $instances, $input['url']);
    }
}

if (null !== $input['app']) {
    fwrite(STDERR, "Running the app.\n");
    $checks->attempt('the app runs', static function () use ($input, $checks, $context, $instances): bool {
        (require $input['app'])($checks, $context + ['instances' => $instances]);

        return true;
    });
}

$checks->that('the suite raises no deprecation', [] === $deprecations, implode("\n", array_keys($deprecations)));
$checks->that('the suite raises no warning', [] === $warnings, implode("\n", array_keys($warnings)));

foreach ($input['packages'] as $package) {
    if (InstalledVersions::isInstalled($package)) {
        $versions[$package] = (string) InstalledVersions::getPrettyVersion($package);
    }
}

file_put_contents($outputFile, json_encode([
    'checks' => $checks->all(),
    'discovered' => $discovered,
    'listed' => $listed,
    'versions' => $versions,
], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE));
