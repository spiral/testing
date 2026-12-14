<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests;

use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Output\StreamOutput;
use Testo\Assert;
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

    #[Test]
    public function testRunCommandWritesToGivenOutput(): void
    {
        $output = new StreamOutput(\fopen('php://memory', 'w+b'));

        $result = $this->runCommand('verbose', output: $output);

        \rewind($output->getStream());
        Assert::same(\stream_get_contents($output->getStream()), 'summary' . \PHP_EOL);
        Assert::same($result, '');
    }
}
