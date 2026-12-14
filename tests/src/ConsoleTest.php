<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests;

use Symfony\Component\Console\Output\OutputInterface;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Expect;
use Testo\Test;

final class ConsoleTest extends TestCase
{
    #[Test]
    public function testRegisteredCommand(): void
    {
        $this->assertCommandRegistered('foo');
    }

    #[Test]
    public function testNotRegisteredCommandShouldThrowAnException(): void
    {
        Expect::exception(AssertionException::class)->withMessageContaining('Command [bar] is not registered.');

        $this->assertCommandRegistered('bar');
    }

    #[Test]
    public function testOutputContainsStringsAtGivenVerbosity(): void
    {
        $this->assertConsoleCommandOutputContainsStrings(
            'verbose',
            strings: ['summary', 'details'],
            verbosityLevel: OutputInterface::VERBOSITY_VERBOSE,
        );
    }

    #[Test]
    public function testOutputAtDefaultVerbosity(): void
    {
        Expect::exception(AssertionException::class)->withMessageContaining('does not contain string [details]');

        $this->assertConsoleCommandOutputContainsStrings('verbose', strings: 'details');
    }
}
