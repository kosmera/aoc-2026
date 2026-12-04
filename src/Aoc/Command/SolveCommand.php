<?php

declare(strict_types=1);

namespace Kosmera\Aoc\Command;

use Kosmera\Aoc\Input;
use Kosmera\Aoc\Solver;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'solve', description: "Solve both parts of a day's puzzle")]
final readonly class SolveCommand
{
    public function __construct(
        private string $rootDir,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('The day to solve, e.g. 1')] int $day,
        #[Argument('Input file to use instead of inputs/dayNN.txt')] ?string $inputFile = null,
    ): int {
        $nn = sprintf('%02d', $day);
        $class = "Kosmera\\Day{$nn}";

        if (!is_a($class, Solver::class, true)) {
            $io->error("No solver found for day {$day} ({$class}). Create one with: bin/aoc new {$day}");

            return Command::FAILURE;
        }

        $file = $inputFile ?? "{$this->rootDir}/inputs/day{$nn}.txt";
        $raw = is_file($file) ? file_get_contents($file) : false;
        if ($raw === false) {
            $io->error("Cannot read input file {$file}. Save your puzzle input there, or pass a path as the second argument.");

            return Command::FAILURE;
        }

        [$part1, $part2] = (new $class())->solve((new Input($raw))->lines());

        $io->writeln("Day {$nn}");
        $io->writeln("Part 1: {$part1}");
        $io->writeln("Part 2: {$part2}");

        return Command::SUCCESS;
    }
}
