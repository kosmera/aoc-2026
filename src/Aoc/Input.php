<?php

declare(strict_types=1);

namespace Kosmera\Aoc;

/**
 * Raw puzzle input, split into the lines a solver receives.
 */
final readonly class Input
{
    public function __construct(
        private string $raw,
    ) {
    }

    /**
     * Split the input into lines, without line breaks.
     *
     * Trailing whitespace is removed from each line (so Windows line endings
     * work) and the final newline does not produce an empty last line.
     * Blank lines inside the input are kept, since some puzzles use them as
     * separators.
     *
     * @return list<string>
     */
    public function lines(): array
    {
        $content = rtrim($this->raw);
        if ($content === '') {
            return [];
        }

        $lines = [];
        foreach (explode("\n", $content) as $line) {
            $lines[] = rtrim($line);
        }

        return $lines;
    }
}
