<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests\Runtime;

use Composer\Semver\{Semver, VersionParser};
use PsrDiscovery\IntegrationTests\Suite;
use RuntimeException;

use function array_key_exists;
use function count;
use function in_array;
use function is_string;

[, $project, $inputFile, $outputFile] = $argv;

require $project . '/vendor/autoload.php';
require __DIR__ . '/../src/Suite.php';

$input = json_decode((string) file_get_contents($inputFile), true, 16, JSON_THROW_ON_ERROR);
$context = stream_context_create(['http' => ['header' => "User-Agent: integration-tests\r\n", 'timeout' => 30]]);
$abandoned = [];
$findings = [];
$kept = [];
$matched = [];
$owners = [];
$ranges = [];
$releases = [];

foreach (Suite::METHODS as $method => $meta) {
    foreach ($meta['class']::allCandidates()->all() as $candidate) {
        $ranges[] = [$method . '()', $candidate->getPackage(), [$candidate->getVersion()]];
    }
}

foreach ($input['frameworks'] as $scenario => $packages) {
    foreach ($packages as $package => $constraints) {
        $ranges[] = [$scenario, $package, $constraints];
    }
}

$newest = static function (string $package) use ($context, &$abandoned, &$releases): false | string | null {
    if (array_key_exists($package, $releases)) {
        return $releases[$package];
    }

    $body = false;

    for ($attempt = 0; $attempt < 3 && false === $body; ++$attempt) {
        error_clear_last();
        $body = @file_get_contents('https://repo.packagist.org/p2/' . $package . '.json', false, $context);

        if (false === $body && str_contains(error_get_last()['message'] ?? '', ' 404 ')) {
            return $releases[$package] = null;
        }
    }

    if (false === $body) {
        throw new RuntimeException("Packagist did not answer for {$package}: " . (error_get_last()['message'] ?? 'no response'));
    }

    $list = json_decode($body, true, 64, JSON_THROW_ON_ERROR)['packages'][$package] ?? [];
    $abandoned[$package] = $list[0]['abandoned'] ?? false;
    $stable = [];

    foreach ($list as $release) {
        if ('stable' === VersionParser::parseStability($release['version'])) {
            $stable[] = $release['version'];
        }
    }

    return $releases[$package] = [] === $stable ? false : Semver::rsort($stable)[0];
};

foreach ($ranges as [$owner, $package, $constraints]) {
    $version = $newest($package);

    $finding = match (true) {
        null === $version => 'is not on Packagist',
        false === $version => null,
        [] !== array_filter($constraints, static fn (string $constraint): bool => Semver::satisfies($version, $constraint)) => null,
        default => $version . ' is outside ' . implode(', ', $constraints),
    };

    if (null === $finding) {
        continue;
    }

    if (in_array($owner . ': ' . $package, $input['accepted'], true)) {
        $matched[] = $owner . ': ' . $package;

        continue;
    }

    $findings[] = "{$owner}: {$package} {$finding}";
}

foreach (array_diff($input['accepted'], $matched) as $entry) {
    $findings[] = "{$entry} is accepted as outside its range, and is inside it";
}

foreach ($ranges as [$owner, $package]) {
    if (str_ends_with($owner, '()') && false !== ($abandoned[$package] ?? false)) {
        $owners[$package][] = $owner;
    }
}

foreach ($owners as $package => $methods) {
    if (in_array($package, $input['abandoned'], true)) {
        $kept[] = $package;

        continue;
    }

    $replacement = is_string($abandoned[$package]) && '' !== $abandoned[$package] ? ' in favour of ' . $abandoned[$package] : '';
    $findings[] = implode(', ', array_unique($methods)) . ": {$package} is abandoned on Packagist{$replacement}";
}

foreach (array_diff($input['abandoned'], $kept) as $package) {
    $findings[] = "{$package} is accepted as an abandoned candidate, and is not one";
}

file_put_contents($outputFile, json_encode(['checked' => count($releases), 'findings' => $findings], JSON_THROW_ON_ERROR));
