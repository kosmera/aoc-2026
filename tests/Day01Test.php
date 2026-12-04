<?php

declare(strict_types=1);

namespace Kosmera\Tests;

use Kosmera\Aoc\Input;
use Kosmera\Day01;
use PHPUnit\Framework\TestCase;

final class Day01Test extends TestCase
{
    // The puzzle's example, in the same one-ID-per-line format as the real input.
    private const EXAMPLE = <<<'TXT'
        57
        57
        55
        57
        76
        78
        57
        45
        43
        78
        43
        76
        43
        78
        57
        45
        57
        76
        43
        43
        76
        TXT;

    public function testExample(): void
    {
        $input = (new Input(self::EXAMPLE))->lines();

        // Part 1: 57 × 43 × 76, the three most common IDs.
        // Part 2: 55 × 45 × 78, the three least common IDs.
        self::assertSame([186276, 193050], (new Day01())->solve($input));
    }
}
