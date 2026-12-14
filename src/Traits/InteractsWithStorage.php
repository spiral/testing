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
     * Replaces every bucket from StorageConfig with a fake.
     *
     * The bound storage must have add($name, $bucket, $overwrite) that replaces an existing bucket,
     * as Spiral\Storage\Storage does. StorageInterface does not declare add().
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
            /** @psalm-suppress UndefinedInterfaceMethod add() is required from the bound storage, see the method docblock */
            $storage->add(
                $name,
                $factory->createFromAdapter($adapter, $name, new StaticResolver(new Uri('http://127.0.0.1/public'))),
                true,
            );
        }

        return $storage;
    }
}
