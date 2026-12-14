<?php

declare(strict_types=1);

namespace Spiral\Testing\Traits;

use Spiral\Console\Console;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Testo\Assert;
use Testo\Common\Attribute\AssertMethod;

trait InteractsWithConsole
{
    public int $defaultVerbosityLevel = OutputInterface::VERBOSITY_NORMAL;

    /**
     * @param non-empty-string[]|non-empty-string $strings
     */
    #[AssertMethod]
    public function assertConsoleCommandOutputContainsStrings(
        string $command,
        array $args = [],
        array|string $strings = [],
        ?int $verbosityLevel = null,
    ): void {
        $output = $this->runCommand($command, $args, verbosityLevel: $verbosityLevel);

        foreach ((array) $strings as $string) {
            /** @psalm-suppress RedundantConditionGivenDocblockType Assert::string() opens the string assertions; the type check is a side effect */
            Assert::string($output)->contains(
                $string,
                \sprintf(
                    'Console command [%s] with args [%s] does not contain string [%s]',
                    $command,
                    json_encode($args, JSON_THROW_ON_ERROR),
                    $string,
                ),
            );
        }
    }

    #[AssertMethod]
    public function assertCommandRegistered(string $name): void
    {
        Assert::true(
            $this->getConsole()->getApplication()->has($name),
            \sprintf('Command [%s] is not registered.', $name),
        );
    }

    /**
     * @return string The command output; empty when the given `$output` does not buffer it.
     */
    final public function runCommand(
        string $command,
        array $args = [],
        ?OutputInterface $output = null,
        ?int $verbosityLevel = null,
    ): string {
        $input = new ArrayInput($args);
        $input->setInteractive(false);
        $output = $output ?? new BufferedOutput();
        /** @psalm-suppress ArgumentTypeCoercion The verbosity is a plain int, setVerbosity() takes only the VERBOSITY_* values */
        $output->setVerbosity($verbosityLevel ?? $this->defaultVerbosityLevel);

        $this->getConsole()->run($command, $input, $output);

        return $output instanceof BufferedOutput ? $output->fetch() : '';
    }

    final public function getConsole(): Console
    {
        return $this->getContainer()->get(Console::class);
    }
}
