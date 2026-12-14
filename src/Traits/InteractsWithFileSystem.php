<?php

declare(strict_types=1);

namespace Spiral\Testing\Traits;

use Spiral\Boot\DirectoriesInterface;
use Spiral\Files\FilesInterface;
use Testo\Assert;
use Testo\Common\Attribute\AssertMethod;

trait InteractsWithFileSystem
{
    #[AssertMethod]
    public function assertDirectoryAliasDefined(string $name): void
    {
        Assert::true(
            $this->getDirectories()->has($name),
            \sprintf('Application directory with alias [%s] is not defined.', $name),
        );
    }

    /**
     * @param non-empty-string $name
     */
    #[AssertMethod]
    public function assertDirectoryAliasMatches(string $name, string $path): void
    {
        $this->assertDirectoryAliasDefined($name);

        $currentPath = $this->getDirectories()->get($name);

        Assert::same(
            $currentPath,
            $path,
            \sprintf(
                'Application directory with alias [%s] does not match [%s]. Current path is [%s]',
                $name,
                $path,
                $currentPath,
            ),
        );
    }

    public function getDirectories(): DirectoriesInterface
    {
        return $this->getContainer()->get(DirectoriesInterface::class);
    }

    /**
     * @param non-empty-string $name
     */
    public function getDirectoryByAlias(string $name, ?string $path = null): string
    {
        $dir = $this->getDirectories()->get($name);

        /** @psalm-suppress RiskyTruthyFalsyComparison Known bug: the path '0' is dropped */
        if ($path) {
            return $dir . ltrim($path, '/');
        }

        return $dir;
    }

    #[AssertMethod]
    public function cleanupDirectories(string ...$directories): void
    {
        $fs = $this->getContainer()->get(FilesInterface::class);

        foreach ($directories as $directory) {
            if ($directory !== '' && $fs->isDirectory($directory)) {
                $fs->deleteDirectory($directory);
            }
        }
    }

    /**
     * @param non-empty-string ...$aliases
     */
    #[AssertMethod]
    public function cleanupDirectoriesByAliases(string ...$aliases): void
    {
        $directories = \array_map(/** @param non-empty-string $alias */ function (string $alias): string {
            return $this->getDirectoryByAlias($alias);
        }, $aliases);

        $this->cleanupDirectories(...$directories);
    }

    #[AssertMethod]
    public function cleanUpRuntimeDirectory(): void
    {
        $this->cleanupDirectoriesByAliases('runtime');
    }
}
