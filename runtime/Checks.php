<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests\Runtime;

use Throwable;

use function is_string;

final class Checks
{
    /**
     * @var list<array{name: string, passed: null|bool, detail: string}>
     */
    private array $entries = [];

    /**
     * @return list<array{name: string, passed: null|bool, detail: string}>
     */
    public function all(): array
    {
        return $this->entries;
    }

    /**
     * @param callable():(bool|string) $test
     */
    public function attempt(string $name, callable $test): void
    {
        try {
            $outcome = $test();
        } catch (Throwable $throwable) {
            $outcome = $throwable::class . ': ' . $throwable->getMessage();
        }

        $this->that($name, true === $outcome, is_string($outcome) ? $outcome : '');
    }

    public function skip(string $name, string $reason): void
    {
        $this->entries[] = ['name' => $name, 'passed' => null, 'detail' => $reason];
    }

    public function that(string $name, bool $passed, string $detail = ''): void
    {
        $this->entries[] = ['name' => $name, 'passed' => $passed, 'detail' => $passed ? '' : $detail];
    }
}
