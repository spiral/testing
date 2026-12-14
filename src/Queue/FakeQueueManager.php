<?php

declare(strict_types=1);

namespace Spiral\Testing\Queue;

use Spiral\Core\Container;
use Spiral\Queue\Config\QueueConfig;
use Spiral\Queue\QueueConnectionProviderInterface;

class FakeQueueManager implements QueueConnectionProviderInterface
{
    /**
     * @var array<FakeQueue>
     */
    private array $connections = [];

    public function __construct(
        private readonly Container $container,
        private readonly QueueConfig $config,
    ) {}

    #[\Override]
    public function getConnection(?string $name = null): FakeQueue
    {
        /** @psalm-suppress RiskyTruthyFalsyComparison Known bug: '' and '0' fall back to the default connection, QueueManager only does it for null */
        $name = $name ?: $this->getDefaultDriver();
        /** @var mixed $alias */
        $alias = $this->config->getAliases()[$name] ?? $name;
        $name = \is_string($alias) ? $alias : throw new \TypeError(\sprintf('Queue alias [%s] is not a string.', $name));

        if (isset($this->connections[$name])) {
            return $this->connections[$name];
        }

        $config = $this->config->getConnection($name);
        $config['name'] = $name;

        /** @var FakeQueue $queue */
        $queue = $this->container->make(FakeQueue::class, $config);

        return $this->connections[$name] = $queue;
    }

    public function clearAll(): void
    {
        foreach ($this->connections as $connection) {
            $connection->clear();
        }
    }

    private function getDefaultDriver(): string
    {
        return $this->config->getDefaultDriver();
    }
}
