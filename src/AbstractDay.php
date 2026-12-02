<?php

declare(strict_types=1);

namespace Aoc;

/**
 * Convenience base class with small helpers shared by daily solutions.
 */
abstract class AbstractDay implements Solver
{
    /**
     * Split raw puzzle input into trimmed, non-empty lines.
     *
     * @return list<string>
     */
    protected function lines(string $input): array
    {
        $lines = preg_split('/\R/', trim($input)) ?: [];

        return array_values(array_filter(
            array_map('rtrim', $lines),
            static fn (string $line): bool => $line !== '',
        ));
    }

    /**
     * Split raw puzzle input into integers, one per line.
     *
     * @return list<int>
     */
    protected function intLines(string $input): array
    {
        return array_map('intval', $this->lines($input));
    }
}
