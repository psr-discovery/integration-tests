<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

use RuntimeException;

final class Project
{
    /**
     * @param array<string, string> $overrides
     */
    public function __construct(
        private readonly string $directory,
        private readonly array $overrides,
    ) {
    }

    public function install(Cell $cell, bool $again = false): int
    {
        if (! is_dir($this->directory)) {
            mkdir($this->directory, 0o777, true);
        }

        file_put_contents(
            $this->directory . '/composer.json',
            json_encode($this->manifest($cell), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR) . "\n",
        );

        if ($again) {
            file_put_contents($this->directory . '/install.log', "\nThe first attempt failed. Second attempt:\n\n", FILE_APPEND);
        }

        return Process::run(
            [...self::composer(), 'update', '--no-interaction', '--no-progress', '--no-plugins', '--no-scripts', '--no-audit', '--prefer-dist', ...$cell->composer],
            $this->directory,
            $this->directory . '/install.log',
            1800,
            $again,
        );
    }

    /**
     * @return list<string>
     */
    public static function composer(): array
    {
        $binary = getenv('COMPOSER_BINARY') ?: self::find('composer') ?? self::find('composer.phar');

        if (null === $binary || ! is_file($binary)) {
            throw new RuntimeException('Composer was not found. Put it on the PATH or set COMPOSER_BINARY to its path.');
        }

        return str_contains((string) file_get_contents($binary, false, null, 0, 64), 'php') ? [PHP_BINARY, $binary] : [$binary];
    }

    /**
     * @return array<string, mixed>
     */
    private function manifest(Cell $cell): array
    {
        $require = $cell->require;

        if ($cell->all) {
            $require['psr-discovery/all'] = '^1';
        }

        ksort($require);

        $manifest = [
            'name' => 'psr-discovery-integration/' . $cell->id,
            'description' => $cell->description,
            'license' => 'MIT',
            'type' => 'project',
            'require' => $require,
        ];

        if ([] !== $cell->replace) {
            $manifest['replace'] = $cell->replace;
        }

        foreach ($this->overrides as $package => $directory) {
            $manifest['repositories'][] = [
                'type' => 'path',
                'url' => $directory,
                'options' => ['checkout' => $directory, 'reference' => 'config', 'symlink' => true, 'versions' => [$package => Suite::OVERRIDE_VERSION]],
            ];
        }

        $manifest['config'] = [
            'allow-plugins' => false,
            'policy' => ['advisories' => ['block' => false]],
            'sort-packages' => true,
        ];

        return $manifest;
    }

    private static function find(string $name): ?string
    {
        foreach (explode(PATH_SEPARATOR, (string) getenv('PATH')) as $directory) {
            if (is_file($directory . '/' . $name) && is_executable($directory . '/' . $name)) {
                return $directory . '/' . $name;
            }
        }

        return null;
    }
}
