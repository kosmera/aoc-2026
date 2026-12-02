<?php

declare(strict_types=1);

namespace Aoc\Year2026;

use Aoc\AbstractDay;

/**
 * Day 1: Dusty Shed.
 *
 * Part one: find the three container IDs that appear most often in the
 * list and multiply them together.
 *
 * @see https://adventofcode.com/2026/day/1
 */
final class Day01 extends AbstractDay
{
    public function partOne(string $input): int
    {
        $counts = $this->countIds($input);
        arsort($counts);

        $topThree = array_slice(array_keys($counts), 0, 3);

        return (int) array_product($topThree);
    }

    public function partTwo(string $input): int
    {
        // TODO: implement once part two unlocks.
        return 0;
    }

    /**
     * @return array<int, int> map of ID => number of occurrences
     */
    private function countIds(string $input): array
    {
        $ids = array_map(
            'intval',
            preg_split('/[\s,]+/', trim($input), -1, PREG_SPLIT_NO_EMPTY) ?: [],
        );

        $counts = [];
        foreach ($ids as $id) {
            $counts[$id] = ($counts[$id] ?? 0) + 1;
        }

        return $counts;
    }
}
