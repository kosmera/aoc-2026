<?php

declare(strict_types=1);

namespace Kosmera\Tests\Aoc\Command;

use Kosmera\Aoc\Command\NewCommand;
use Kosmera\Aoc\Scaffolder;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class NewCommandTest extends TestCase
{
    public function testReportsScaffolderErrorsAsAFailure(): void
    {
        // The day is validated before anything touches the disk, so the root
        // directory is never used here.
        $app = new Application();
        $app->addCommand(new NewCommand(new Scaffolder('/nonexistent')));
        $tester = new CommandTester($app->find('new'));

        $tester->execute(['day' => '26']);

        self::assertSame(Command::FAILURE, $tester->getStatusCode());
        self::assertStringContainsString('Day must be between 1 and 25', $tester->getDisplay());
    }
}
