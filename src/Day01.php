<?php

declare(strict_types=1);

namespace Kosmera;

use Kosmera\Aoc\Solver;
use UnexpectedValueException;

/**
 * Day 1: Dusty Shed.
 *
 * @see https://adventofcode.com/2026/day/1
 */
final class Day01 implements Solver
{
    public function solve(array $input): array
    {
        // ---------- Parse input: count how many times each ID occurs
        $counts = [];
        foreach ($input as $line) {
            $id = (int) $line;
            $counts[$id] = ($counts[$id] ?? 0) + 1;
        }

        // ---------- Part 1: product of the three most common IDs
        $ans1 = $this->productOfThree($counts, mostCommon: true);

        // ---------- Part 2: product of the three least common IDs
        $ans2 = $this->productOfThree($counts, mostCommon: false);

        return [$ans1, $ans2];
    }

    /**
     * Pick the most (or least) common ID, take it out of the running, and
     * repeat until we have three, then multiply them. No sorting needed.
     *
     * Arrays are passed by value, so removing IDs here does not affect the
     * caller's map.
     *
     * @param array<int, int> $counts map of ID => number of occurrences
     */
    private function productOfThree(array $counts, bool $mostCommon): int
    {
        $product = 1;

        for ($round = 1; $round <= 3; $round++) {
            $pickedId = null;
            $pickedCount = 0;

            foreach ($counts as $id => $count) {
                $wins = $mostCommon ? $count > $pickedCount : $count < $pickedCount;
                if ($pickedId === null || $wins) {
                    $pickedId = $id;
                    $pickedCount = $count;
                }
            }

            if ($pickedId === null) {
                throw new UnexpectedValueException('Need at least three distinct IDs.');
            }

            $product *= $pickedId;
            unset($counts[$pickedId]);
        }

        return $product;
    }
}
