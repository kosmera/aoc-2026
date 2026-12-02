# Advent of Code 2026 — PHP

Solutions to [Advent of Code 2026](https://adventofcode.com/2026) in PHP 8.3+,
packaged as a standard Composer project.

## Structure

```
.
├── bin/aoc                  # CLI runner: bin/aoc <year> <day>
├── src/
│   ├── Solver.php           # Interface every day implements
│   ├── AbstractDay.php      # Shared input-parsing helpers
│   └── Year2026/
│       └── Day01.php        # One class per day: partOne()/partTwo()
├── tests/
│   └── Year2026/
│       └── Day01Test.php    # PHPUnit tests, seeded with the puzzle's example
├── inputs/2026/              # Your personal puzzle inputs (gitignored, not committed)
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
   personal input to `inputs/2026/day01.txt` (puzzle inputs are per-account
   and must not be committed — see `.gitignore`).
2. Run it:

   ```bash
   bin/aoc 2026 1
   ```

## Adding a new day

1. Create `src/Year2026/DayNN.php` extending `Aoc\AbstractDay`.
2. Create `tests/Year2026/DayNNTest.php` seeded with the puzzle's worked example.
3. Save your input to `inputs/2026/dayNN.txt`.
4. Run `bin/aoc 2026 NN`.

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
