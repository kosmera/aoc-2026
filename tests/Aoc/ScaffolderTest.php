<?php

declare(strict_types=1);

namespace Kosmera\Tests\Aoc;

use InvalidArgumentException;
use Kosmera\Aoc\Scaffolder;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class ScaffolderTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = sys_get_temp_dir() . '/aoc-scaffolder-' . bin2hex(random_bytes(4));
        mkdir($this->root);
    }

    protected function tearDown(): void
    {
        foreach (['src/Day07.php', 'tests/Day07Test.php', 'inputs/day07.txt'] as $file) {
            if (is_file("{$this->root}/{$file}")) {
                unlink("{$this->root}/{$file}");
            }
        }
        foreach (['src', 'tests', 'inputs', ''] as $directory) {
            if (is_dir("{$this->root}/{$directory}")) {
                rmdir("{$this->root}/{$directory}");
            }
        }
    }

    public function testCreatesSolverTestAndInputFiles(): void
    {
        $created = (new Scaffolder($this->root))->scaffold(7);

        self::assertSame(['src/Day07.php', 'tests/Day07Test.php', 'inputs/day07.txt'], $created);
        self::assertStringContainsString('final class Day07 implements Solver', $this->read('src/Day07.php'));
        self::assertStringContainsString('adventofcode.com/2026/day/7', $this->read('src/Day07.php'));
        self::assertStringContainsString('final class Day07Test extends TestCase', $this->read('tests/Day07Test.php'));
        self::assertSame('', $this->read('inputs/day07.txt'));
    }

    public function testKeepsAnExistingInputFile(): void
    {
        mkdir("{$this->root}/inputs");
        file_put_contents("{$this->root}/inputs/day07.txt", "my input\n");

        $created = (new Scaffolder($this->root))->scaffold(7);

        self::assertSame(['src/Day07.php', 'tests/Day07Test.php'], $created);
        self::assertSame("my input\n", $this->read('inputs/day07.txt'));
    }

    public function testRefusesToOverwriteAnExistingDay(): void
    {
        mkdir("{$this->root}/src");
        file_put_contents("{$this->root}/src/Day07.php", 'my solution');

        try {
            (new Scaffolder($this->root))->scaffold(7);
            self::fail('Expected the scaffolder to refuse an existing day.');
        } catch (RuntimeException) {
            self::assertSame('my solution', $this->read('src/Day07.php'));
            self::assertFileDoesNotExist("{$this->root}/tests/Day07Test.php");
        }
    }

    public function testRejectsADayOutOfRange(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Scaffolder($this->root))->scaffold(26);
    }

    private function read(string $file): string
    {
        return (string) file_get_contents("{$this->root}/{$file}");
    }
}
