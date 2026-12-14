<?php

declare(strict_types=1);

namespace Spiral\Testing\Traits;

use Spiral\Files\FilesInterface;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Testo\Assert;
use Testo\Common\Attribute\AssertMethod;

trait InteractsWithScaffolder
{
    /**
     * @param non-empty-string[] $expectedOutputStrings
     */
    #[AssertMethod]
    public function assertScaffolderCommandSame(
        string $command,
        array $args,
        string $expected,
        ?string $expectedFilename = null,
        array $expectedOutputStrings = [],
    ): void {
        $output = $this->mockScaffolder($command, $args, function (
            string $filename,
            string $data,
        ) use ($expected, $expectedFilename): bool {
            Assert::same($data, $expected, 'Generated code is not the same with expected.');

            /** @psalm-suppress RiskyTruthyFalsyComparison Known bug: the expected filename '0' is not checked */
            if ($expectedFilename) {
                $root = $this->getDirectoryByAlias('root');
                Assert::same(
                    \str_replace($root, '', $filename),
                    \str_replace($root, '', $expectedFilename),
                    'Generated filename is not the same with expected.',
                );
            }

            return true;
        });

        foreach ($expectedOutputStrings as $expected) {
            /** @psalm-suppress RedundantConditionGivenDocblockType Assert::string() opens the string assertions; the type check is a side effect */
            Assert::string($output)->contains($expected, 'Output does not contain expected string.');
        }
    }

    /**
     * @param non-empty-string[] $expectedStrings
     * @param non-empty-string[] $expectedOutputStrings
     */
    #[AssertMethod]
    public function assertScaffolderCommandContains(
        string $command,
        array $args,
        array $expectedStrings,
        ?string $expectedFilename = null,
        array $expectedOutputStrings = [],
    ): void {
        $output = $this->mockScaffolder($command, $args, function (
            string $filename,
            string $data,
        ) use ($expectedStrings, $expectedFilename): bool {
            foreach ($expectedStrings as $expected) {
                /** @psalm-suppress RedundantConditionGivenDocblockType Assert::string() opens the string assertions; the type check is a side effect */
                Assert::string($data)->contains($expected, 'Generated code does not contain expected string.');
            }

            /** @psalm-suppress RiskyTruthyFalsyComparison Known bug: the expected filename '0' is not checked */
            if ($expectedFilename) {
                $root = $this->getDirectoryByAlias('root');
                Assert::same(
                    \str_replace($root, '', $filename),
                    \str_replace($root, '', $expectedFilename),
                    'Generated filename is not the same with expected.',
                );
            }

            return true;
        });

        foreach ($expectedOutputStrings as $expected) {
            /** @psalm-suppress RedundantConditionGivenDocblockType Assert::string() opens the string assertions; the type check is a side effect */
            Assert::string($output)->contains($expected, 'Output does not contain expected string.');
        }
    }

    public function mockScaffolder(string $command, array $args, \Closure $expected): string
    {
        $originalFiles = $this->getContainer()->has(FilesInterface::class)
            ? $this->getContainer()->get(FilesInterface::class)
            : null;

        $files = $this->mockContainer(FilesInterface::class);
        $files->shouldReceive('exists')->andReturnFalse();
        $files->shouldReceive('write')->withArgs($expected);

        $this->getConsole()->run($command, new ArrayInput($args), $output = new BufferedOutput());

        $this->getContainer()->removeBinding(FilesInterface::class);
        if ($originalFiles !== null) {
            $this->getContainer()->bind(FilesInterface::class, $originalFiles);
        }

        return $output->fetch();
    }
}
