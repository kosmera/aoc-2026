<?php

declare(strict_types=1);

namespace Aoc;

/**
 * Contract every daily puzzle solution must implement.
 */
interface Solver
{
    /**
     * Solve part one of the puzzle for the given raw puzzle input.
     */
    public function partOne(string $input): string|int;

    /**
     * Solve part two of the puzzle for the given raw puzzle input.
     */
    public function partTwo(string $input): string|int;
}
