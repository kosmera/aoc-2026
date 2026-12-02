<?php

declare(strict_types=1);

namespace Aoc\Tests\Year2026;

use Aoc\Year2026\Day01;
use PHPUnit\Framework\TestCase;

final class Day01Test extends TestCase
{
    private const EXAMPLE = '57, 57, 55, 57, 76, 78, 57, 45, 43, 78, 43, 76, 43, 78, 57, 45, 57, 76, 43, 43, 76';

    public function testPartOneExample(): void
    {
        $day = new Day01();

        self::assertSame(186276, $day->partOne(self::EXAMPLE));
    }
}
