<?php

declare(strict_types=1);

namespace Spiral\Testing\Traits;

use Spiral\Boot\DispatcherInterface;
use Spiral\Boot\KernelInterface;
use Spiral\Core\Container;
use Spiral\Testing\TestableKernelInterface;
use Testo\Assert;
use Testo\Common\Attribute\AssertMethod;

trait InteractsWithDispatcher
{
    /**
     * @param class-string<DispatcherInterface> $dispatcher
     */
    #[AssertMethod]
    public function assertDispatcherCanBeServed(string $dispatcher): void
    {
        Assert::true(
            $this->getContainer()->invoke([$dispatcher, 'canServe']),
            \sprintf('Dispatcher [%s] can not be served.', $dispatcher),
        );
    }

    /**
     * @param class-string<DispatcherInterface> $dispatcher
     */
    #[AssertMethod]
    public function assertDispatcherCannotBeServed(string $dispatcher): void
    {
        Assert::false(
            $this->getContainer()->invoke([$dispatcher, 'canServe']),
            \sprintf('Dispatcher [%s] can be served.', $dispatcher),
        );
    }

    /**
     * @param class-string<DispatcherInterface> $dispatcher
     * @param array<non-empty-string, callable|non-empty-string|object|list{class-string, non-empty-string}> $bindings Bindings of the child scope the dispatcher is served in.
     */
    #[AssertMethod]
    public function serveDispatcher(string $dispatcher, array $bindings = []): void
    {
        $this->assertDispatcherRegistered($dispatcher);

        // Bound to itself so the dispatcher is built in the child scope, where the bindings live;
        // the app's own binding would resolve it in the parent.
        $this->runScoped(
            static function (Container $container) use ($dispatcher): void {
                $container->get($dispatcher)->serve();
            },
            [...$bindings, $dispatcher => $dispatcher],
        );
    }

    /**
     * @param class-string<DispatcherInterface> $dispatcher
     */
    #[AssertMethod]
    public function assertDispatcherRegistered(string $dispatcher): void
    {
        Assert::contains(
            $this->getRegisteredDispatchers(),
            $dispatcher,
            \sprintf('Dispatcher [%s] was not loaded.', $dispatcher),
        );
    }

    /**
     * @param class-string<DispatcherInterface> $dispatcher
     */
    #[AssertMethod]
    public function assertDispatcherMissed(string $dispatcher): void
    {
        Assert::iterable($this->getRegisteredDispatchers())->notContains(
            $dispatcher,
            \sprintf('Dispatcher [%s] was loaded.', $dispatcher),
        );
    }

    /**
     * @return class-string<DispatcherInterface>[]
     */
    public function getRegisteredDispatchers(): array
    {
        /** @var TestableKernelInterface $kernel */
        $kernel = $this->getContainer()->get(KernelInterface::class);

        return \array_map(
            /**
             * TestableKernelInterface used to document instances here, so implementations may still return them.
             *
             * @param class-string<DispatcherInterface>|DispatcherInterface $dispatcher
             * @return class-string<DispatcherInterface>
             */
            static function (string|DispatcherInterface $dispatcher): string {
                return \is_object($dispatcher) ? $dispatcher::class : $dispatcher;
            },
            $kernel->getRegisteredDispatchers(),
        );
    }
}
