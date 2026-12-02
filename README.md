# Advent of Code 2026 — PHP

Solutions to [Advent of Code 2026](https://adventofcode.com/2026) in PHP 8.3+,
packaged as a standard Composer project.

This repository is scoped to the 2026 event only; other years live in their
own repositories (and may use a different language).

## Structure

```
.
├── bin/aoc                  # CLI runner: bin/aoc <day>
├── src/
│   ├── Solver.php           # Interface every day implements
│   ├── AbstractDay.php      # Shared input-parsing helpers
│   └── Day01.php            # One class per day: partOne()/partTwo()
├── tests/
│   └── Day01Test.php        # PHPUnit tests, seeded with the puzzle's example
├── inputs/                  # Your personal puzzle inputs (gitignored, not committed)
├── composer.json
├── phpunit.xml
├── phpstan.neon
└── .php-cs-fixer.dist.php
```

Each day is a small, independent class implementing `Aoc\Solver`:

```php
interface Solver
{
    public function partOne(string $input): string|int;
    public function partTwo(string $input): string|int;
}
```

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
   bin/aoc 1
   ```

## Adding a new day

1. Create `src/DayNN.php` extending `Aoc\AbstractDay`.
2. Create `tests/DayNNTest.php` seeded with the puzzle's worked example.
3. Save your input to `inputs/dayNN.txt`.
4. Run `bin/aoc NN`.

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
