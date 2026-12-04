# Advent of Code 2026 — PHP

Solutions to [Advent of Code 2026](https://adventofcode.com/2026) in PHP 8.3+,
packaged as a standard Composer project.

This repository is scoped to the 2026 event only; other years live in their
own repositories (and may use a different language).

> [!NOTE]  
> I used AI to scaffold the project structure and help me with test (TDD), as well as the day solver architecture. The resolution is all done by hands.

## Structure

```
.
├── bin/aoc                  # CLI (Symfony Console): solve, new, list, help
├── src/
│   ├── Aoc/                 # Shared plumbing (namespace Kosmera\Aoc)
│   │   ├── Command/
│   │   │   ├── SolveCommand.php  # bin/aoc solve <day> [<input-file>]
│   │   │   └── NewCommand.php    # bin/aoc new <day>
│   │   ├── Solver.php       # Interface every day implements
│   │   ├── Input.php        # Splits raw puzzle text into lines
│   │   └── Scaffolder.php   # Creates the files for a new day
│   └── Day01.php            # One class per day, with a single solve()
├── tests/
│   ├── Aoc/
│   │   ├── Command/         # Command tests (Symfony CommandTester)
│   │   ├── InputTest.php    # Tests for the line splitting
│   │   └── ScaffolderTest.php
│   └── Day01Test.php        # PHPUnit tests, seeded with the puzzle's example
├── inputs/                  # Your personal puzzle inputs (gitignored, not committed)
├── composer.json
├── phpunit.xml
├── phpstan.neon
└── .php-cs-fixer.dist.php
```

Each day is a small, independent class in the `Kosmera` namespace,
implementing `Kosmera\Aoc\Solver`:

```php
interface Solver
{
    /**
     * @param list<string> $input the lines of the input, without line breaks
     * @return array{int|string, int|string} the answers to part 1 and part 2
     */
    public function solve(array $input): array;
}
```

The runner reads the input file and splits it into lines (`src/Aoc/Input.php`);
`solve()` turns those lines into whatever it needs, then answers both parts.

## Setup

```bash
composer install
```

## Running a day

1. Log in to [adventofcode.com](https://adventofcode.com) and save your
   personal input to `inputs/day01.txt` (puzzle inputs are per-account
   and must not be committed — see `.gitignore`).
2. Run it:

   ```bash
   bin/aoc solve 1                  # uses inputs/day01.txt
   bin/aoc solve 1 path/to/file.txt # or any other input file
   ```

`bin/aoc list` shows every command and `bin/aoc help <command>` shows its
arguments.

## Adding a new day

1. Run `bin/aoc new NN`. It creates `src/DayNN.php`, `tests/DayNNTest.php`
   and an empty `inputs/dayNN.txt`, and never overwrites existing files.
2. Paste the puzzle's example and its expected answers into the test.
3. Paste your puzzle input into `inputs/dayNN.txt`.
4. Implement `solve()`; it returns `[part1, part2]`, with `0` for a part you
   haven't solved yet.
5. Run `composer test`, then `bin/aoc solve NN`.

## Quality checks

```bash
composer test       # PHPUnit
composer stan        # PHPStan (level 8)
composer cs-check     # PHP-CS-Fixer, dry-run
composer cs-fix       # PHP-CS-Fixer, apply fixes
composer check        # all of the above
```

CI runs the same checks on every push via GitHub Actions
(`.github/workflows/ci.yml`).
