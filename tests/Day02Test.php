<?php

declare(strict_types=1);

namespace Kosmera\Tests;

use Kosmera\Aoc\Input;
use Kosmera\Day02;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class Day02Test extends TestCase
{
    #[DataProvider('partOneExamples')]
    public function testPartOneExamples(string $program, int $expectedDistance): void
    {
        $input = (new Input($program))->lines();

        [$distance] = (new Day02())->solve($input);

        self::assertSame($expectedDistance, $distance);
    }

    #[DataProvider('partTwoExamples')]
    public function testPartTwoExamples(string $program, int $expectedDistance): void
    {
        $input = (new Input($program))->lines();

        [, $maxDistance] = (new Day02())->solve($input);

        self::assertSame($expectedDistance, $maxDistance);
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function partOneExamples(): iterable
    {
        yield 'roygbv' => ['roygbv', 11];
        yield 'vbgyor' => ['vbgyor', 30];
        yield 'vvvvvv' => ['vvvvvv', 35];
    }

    /**
     * Each program can be freely rearranged (same letters, any order)
     * before the robot runs it. These are the puzzle's own worked totals
     * for its best rearrangement of each program.
     *
     * @return iterable<string, array{string, int}>
     */
    public static function partTwoExamples(): iterable
    {
        yield 'rybryb' => ['rybryb', 32];
        yield 'vrvbvg' => ['vrvbvg', 33];
        yield 'groovyyoyo' => ['groovyyoyo', 55];
        yield 'roygbvroygbvroygbv' => ['roygbvroygbvroygbv', 103];
    }
}
