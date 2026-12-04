<?php

declare(strict_types=1);

namespace Kosmera\Aoc\Command;

use InvalidArgumentException;
use Kosmera\Aoc\Scaffolder;
use RuntimeException;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'new', description: 'Create the solver, test and input files for a new day')]
final readonly class NewCommand
{
    public function __construct(
        private Scaffolder $scaffolder,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('The day to create, e.g. 2')] int $day,
    ): int {
        try {
            $created = $this->scaffolder->scaffold($day);
        } catch (InvalidArgumentException|RuntimeException $e) {
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        foreach ($created as $path) {
            $io->writeln("Created {$path}");
        }
        $io->writeln("Puzzle: https://adventofcode.com/2026/day/{$day}");

        return Command::SUCCESS;
    }
}
