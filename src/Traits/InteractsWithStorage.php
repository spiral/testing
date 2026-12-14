<?php

declare(strict_types=1);

namespace Spiral\Testing\Traits;

use Nyholm\Psr7\Uri;
use Spiral\Distribution\Resolver\StaticResolver;
use Spiral\Storage\Config\StorageConfig;
use Spiral\Storage\StorageInterface;
use Spiral\Testing\Storage\FakeBucketFactory;

trait InteractsWithStorage
{
    /**
     * Replaces configured buckets with fakes using Spiral\Storage\Storage::add() with $overwrite = true.
     * StorageInterface alone does not provide this operation.
     */
    public function fakeStorage(): StorageInterface
    {
        $factory = new FakeBucketFactory(
            $root = $this->getDirectoryByAlias('runtime', 'testing/disks'),
        );

        $this->cleanupDirectories($root);

        $storage = $this->getContainer()->get(StorageInterface::class);
        $config = $this->getContainer()->get(StorageConfig::class);

        foreach ($config->getAdapters() as $name => $adapter) {
            /** @psalm-suppress UndefinedInterfaceMethod Known bug: add() with $overwrite exists only on Spiral\Storage\Storage, another StorageInterface fails here */
            $storage->add(
                $name,
                $factory->createFromAdapter($adapter, $name, new StaticResolver(new Uri('http://127.0.0.1/public'))),
                true,
            );
        }

        return $storage;
    }
}
