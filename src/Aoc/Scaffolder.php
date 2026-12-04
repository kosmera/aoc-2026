<?php

declare(strict_types=1);

namespace Kosmera\Aoc;

use InvalidArgumentException;
use RuntimeException;

/**
 * Creates the boilerplate files for a new puzzle day.
 */
final readonly class Scaffolder
{
    private const SOLVER_TEMPLATE = <<<'PHP'
        <?php

        declare(strict_types=1);

        namespace Kosmera;

        use Kosmera\Aoc\Solver;

        /**
         * Day {{DAY}}: TODO puzzle title.
         *
         * @see https://adventofcode.com/2026/day/{{DAY}}
         */
        final class Day{{NN}} implements Solver
        {
            public function solve(array $input): array
            {
                // ---------- Parse input

                // ---------- Part 1
                $ans1 = 0;

                // ---------- Part 2
                $ans2 = 0;

                return [$ans1, $ans2];
            }
        }

        PHP;

    private const TEST_TEMPLATE = <<<'PHP'
        <?php

        declare(strict_types=1);

        namespace Kosmera\Tests;

        use Kosmera\Aoc\Input;
        use Kosmera\Day{{NN}};
        use PHPUnit\Framework\TestCase;

        final class Day{{NN}}Test extends TestCase
        {
            // Paste the puzzle's example between the markers, as-is.
            private const EXAMPLE = <<<'TXT'
        TXT;

            public function testExample(): void
            {
                $input = (new Input(self::EXAMPLE))->lines();

                // The example's answers to part 1 and part 2 (0 = not known yet).
                self::assertSame([0, 0], (new Day{{NN}}())->solve($input));
            }
        }

        PHP;

    public function __construct(
        private string $rootDir,
    ) {
    }

    /**
     * Create the solver, its test and an empty input file for a day.
     *
     * Never overwrites anything: it refuses to run if the solver or its test
     * already exists, and keeps an existing input file as it is.
     *
     * @return list<string> the files created, relative to the project root
     *
     * @throws InvalidArgumentException when the day is out of range
     * @throws RuntimeException         when the day already exists or a file cannot be written
     */
    public function scaffold(int $day): array
    {
        if ($day < 1 || $day > 25) {
            throw new InvalidArgumentException("Day must be between 1 and 25, got {$day}.");
        }

        $nn = sprintf('%02d', $day);
        $placeholders = ['{{DAY}}' => (string) $day, '{{NN}}' => $nn];

        $files = [
            "src/Day{$nn}.php" => strtr(self::SOLVER_TEMPLATE, $placeholders),
            "tests/Day{$nn}Test.php" => strtr(self::TEST_TEMPLATE, $placeholders),
        ];

        foreach ($files as $path => $content) {
            if (file_exists("{$this->rootDir}/{$path}")) {
                throw new RuntimeException("{$path} already exists, nothing was created.");
            }
        }

        $inputPath = "inputs/day{$nn}.txt";
        if (!file_exists("{$this->rootDir}/{$inputPath}")) {
            $files[$inputPath] = '';
        }

        $created = [];
        foreach ($files as $path => $content) {
            $this->write($path, $content);
            $created[] = $path;
        }

        return $created;
    }

    private function write(string $path, string $content): void
    {
        $fullPath = "{$this->rootDir}/{$path}";
        $directory = dirname($fullPath);

        if (!is_dir($directory) && !mkdir($directory, 0o777, true)) {
            throw new RuntimeException("Cannot create directory {$directory}.");
        }

        if (file_put_contents($fullPath, $content) === false) {
            throw new RuntimeException("Cannot write {$path}.");
        }
    }
}
