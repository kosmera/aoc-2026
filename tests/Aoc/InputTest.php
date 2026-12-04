<?php

declare(strict_types=1);

namespace Kosmera\Tests\Aoc;

use Kosmera\Aoc\Input;
use PHPUnit\Framework\TestCase;

final class InputTest extends TestCase
{
    public function testLinesStripLineBreaksButKeepInteriorBlankLines(): void
    {
        $input = new Input("57\r\n57  \n\n55\n");

        // No "" at the end: a trailing newline must not become an extra line.
        self::assertSame(['57', '57', '', '55'], $input->lines());
    }

    public function testLinesOfEmptyInputIsEmpty(): void
    {
        self::assertSame([], (new Input("\n"))->lines());
    }

    public function testLinesOfASingleLineInputIsOneElement(): void
    {
        // The shape Day 2 ("roygbv") needs: one line, the whole program.
        self::assertSame(['roygbv'], (new Input("roygbv\n"))->lines());
    }
}
