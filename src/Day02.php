<?php

declare(strict_types=1);

namespace Kosmera;

use Exception;
use Kosmera\Aoc\Solver;

/**
 * Day 2: Fulminating Farmland.
 *
 * @see https://adventofcode.com/2026/day/2
 */
final class Day02 implements Solver
{
    /**
     *
     * @param array<int, string> $input The lines of the input
     *
     * @return array<int, int> The answers for Part 1 and Part 2 (as int)
     *
     * @phpstan-return array{int, int}
     */
    public function solve(array $input): array
    {
        // ---------- Parse input
        $chars = str_split($input[0]);

        // ---------- Part 1
        $ans1 = $this->walk($chars);

        // ---------- Part 2
        // We need to sort input()
        usort($chars, fn ($a, $b) => (strpos('rvbgyo', $a) ?: 0) <=> (strpos('rvbgyo', $b) ?: 0));
        $ans2 = $this->walk($chars);

        return [$ans1, $ans2];
    }


    /**
     * Walk make the robot moving by reading program input
     *
     * @param array<string> $chars each character of the program input
     *
     * @return int the answer for a given simulation based on program input
     *
     * @phpstan-return int
     */
    private function walk(array $chars): int
    {
        $ans = 0;
        $idx = 0;

        foreach ($chars as $c) {
            $next = strpos('roygbv', $c);
            if ($next === false) {
                throw new Exception("Invalid input");
            }

            // 0 1 2 3 4 5 6 7 8 9 10 11 12 13 14 15 16 17
            // r o y g b v r o y g b  v  r  o  y  g  b  v
            $delta = ($next - $idx + 6) % 6;
            if ($delta == 0) {
                $delta = 6;
            }

            $ans += $delta;
            $idx = $next;
        }

        return $ans;
    }
}
