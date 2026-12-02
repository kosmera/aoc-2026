<?php

declare(strict_types=1);

namespace Aoc;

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

        // Manually track the three highest counts seen so far, instead of
        // sorting the whole map. bestId[0] always holds the current
        // leader, bestId[2] the current third place.
        $bestId = [null, null, null];
        $bestCount = [0, 0, 0];

        foreach ($counts as $id => $count) {
            for ($slot = 0; $slot < 3; $slot++) {
                if ($count <= $bestCount[$slot]) {
                    continue;
                }

                // Push the lower-ranked entries down one slot to make
                // room, then insert the new value here.
                for ($shift = 2; $shift > $slot; $shift--) {
                    $bestId[$shift] = $bestId[$shift - 1];
                    $bestCount[$shift] = $bestCount[$shift - 1];
                }

                $bestId[$slot] = $id;
                $bestCount[$slot] = $count;
                break;
            }
        }

        $product = 1;
        foreach ($bestId as $id) {
            $product *= $id ?? 1;
        }

        return $product;
    }

    public function partTwo(string $input): int
    {
        // TODO: implement once part two unlocks.
        return 0;
    }

    /**
     * Tokenize the comma-separated list of IDs and count how many times
     * each one occurs, using the array as a plain hash map.
     *
     * @return array<int, int> map of ID => number of occurrences
     */
    private function countIds(string $input): array
    {
        $counts = [];
        $tokens = explode(',', trim($input));

        foreach ($tokens as $token) {
            $token = trim($token);
            if ($token === '') {
                continue;
            }

            $id = (int) $token;

            if (!isset($counts[$id])) {
                $counts[$id] = 0;
            }
            $counts[$id]++;
        }

        return $counts;
    }
}
