<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

final readonly class Cell
{
    /**
     * @param array<string, string>       $require
     * @param array<string, string>       $replace
     * @param list<string>                $composer
     * @param array<string, null|string>  $expect
     * @param array<string, list<string>> $listed
     * @param array<string, string>       $skip
     */
    public function __construct(
        public string $id,
        public string $scenario,
        public string $version,
        public string $description,
        public string $minimumPhp,
        public ?string $maximumPhp,
        public array $require,
        public array $replace,
        public bool $all,
        public array $composer,
        public array $expect,
        public array $listed,
        public ?string $bootstrap,
        public ?string $app,
        public array $skip,
    ) {
    }

    public function supports(string $php): bool
    {
        return version_compare($php, $this->minimumPhp, '>=') && (null === $this->maximumPhp || version_compare($php, $this->maximumPhp, '<='));
    }
}
