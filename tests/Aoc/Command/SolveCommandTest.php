<?php

declare(strict_types=1);

namespace Kosmera\Tests\Aoc\Command;

use Kosmera\Aoc\Command\SolveCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class SolveCommandTest extends TestCase
{
    public function testSolvesADayFromTheGivenInputFile(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'aoc-input-');
        self::assertIsString($file);
        file_put_contents($file, "57\n57\n55\n57\n76\n78\n57\n45\n43\n78\n43\n76\n43\n78\n57\n45\n57\n76\n43\n43\n76\n");

        try {
            $tester = $this->tester();
            $tester->execute(['day' => '1', 'input-file' => $file]);
        } finally {
            unlink($file);
        }

        self::assertSame(Command::SUCCESS, $tester->getStatusCode());
        self::assertStringContainsString('Part 1: 186276', $tester->getDisplay());
        self::assertStringContainsString('Part 2: 193050', $tester->getDisplay());
    }

    public function testFailsForADayWithoutASolver(): void
    {
        $tester = $this->tester();
        $tester->execute(['day' => '99']);

        self::assertSame(Command::FAILURE, $tester->getStatusCode());
        self::assertStringContainsString('No solver found for day 99', $tester->getDisplay());
    }

    private function tester(): CommandTester
    {
        $app = new Application();
        $app->addCommand(new SolveCommand(dirname(__DIR__, 3)));

        return new CommandTester($app->find('solve'));
    }
}
