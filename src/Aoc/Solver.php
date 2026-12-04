<?php

declare(strict_types=1);

namespace Kosmera\Aoc;

/**
 * Contract every daily puzzle solution must implement.
 */
interface Solver
{
    /**
     * Solve both parts of the puzzle for a given input, without IO.
     *
     * @param list<string> $input the lines of the input, without line breaks
     *
     * @return array{int|string, int|string} the answers to part 1 and part 2
     */
    public function solve(array $input): array;
}
