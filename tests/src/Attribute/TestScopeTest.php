<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Attribute;

use Spiral\Boot\EnvironmentInterface;
use Spiral\Core\Container;
use Spiral\Core\Internal\Introspector;
use Spiral\Core\Scope;
use Spiral\Testing\Attribute\TestScope;
use Spiral\Testing\Tests\TestCase;
use Testo\Assert;
use Testo\Test;

final class TestScopeTest extends TestCase
{
    #[Test]
    public function testDefaultScope(): void
    {
        Assert::same(Introspector::scopeNames($this->getContainer()), ['root']);
    }

    #[Test]
    public function testRunScopedAutowiresNamedScope(): void
    {
        $bound = new \stdClass();

        $service = $this->runScoped(
            static function (Container $container, \stdClass $test): \stdClass {
                Assert::same(Introspector::scopeNames($container), ['foo', 'root']);
                return $test;
            },
            new Scope('foo', [\stdClass::class => $bound]),
        );

        Assert::same($service, $bound);
    }

    #[Test]
    public function testRunScopedOpensChildContainerByDefault(): void
    {
        $root = $this->getContainer();

        $this->runScoped(static function (Container $container) use ($root): void {
            Assert::true($container !== $root);
            Assert::same(Introspector::scopeNames($container), [null, 'root']);
        });
    }

    #[Test]
    public function testRunScopedBindingsDoNotLeakToParent(): void
    {
        $this->runScoped(static fn() => null, new Scope(bindings: ['test' => \stdClass::class]));

        Assert::false($this->getContainer()->has('test'));
    }

    #[Test]
    public function testRunScopedTakesBindingsArray(): void
    {
        $root = $this->getContainer();
        $bound = new \stdClass();

        $service = $this->runScoped(
            static function (Container $container, \stdClass $test) use ($root): \stdClass {
                Assert::true($container !== $root);
                Assert::same(Introspector::scopeNames($container), [null, 'root']);
                return $test;
            },
            [\stdClass::class => $bound],
        );

        Assert::same($service, $bound);
        Assert::false($root->hasInstance(\stdClass::class));
    }

    #[Test]
    public function testRunScopedWithoutAutowirePassesContainer(): void
    {
        $service = $this->runScoped(
            static function ($container) {
                Assert::same(Introspector::scopeNames($container), ['foo', 'root']);
                return $container->get('test');
            },
            new Scope('foo', ['test' => \stdClass::class], autowire: false),
        );

        Assert::instanceOf($service, \stdClass::class);
    }

    #[Test]
    public function testRunScopedKeepsEnvironmentOverride(): void
    {
        $this->withEnvironment(['RUN_SCOPED' => 'yes']);

        $value = $this->runScoped(
            static fn(EnvironmentInterface $env): mixed => $env->get('RUN_SCOPED'),
            new Scope('foo'),
        );

        Assert::same($value, 'yes');
    }

    #[TestScope('foo')]
    #[Test]
    public function testScopeFromAttribute(): void
    {
        Assert::same(Introspector::scopeNames($this->getContainer()), ['foo', 'root']);
    }

    #[TestScope(['foo', 'bar'])]
    #[Test]
    public function testNestedScopes(): void
    {
        Assert::same(Introspector::scopeNames($this->getContainer()), ['bar', 'foo', 'root']);
    }

    #[TestScope('foo', ['test' => \stdClass::class])]
    #[Test]
    public function testScopeWithBindings(): void
    {
        Assert::same(Introspector::scopeNames($this->getContainer()), ['foo', 'root']);
        Assert::instanceOf($this->getContainer()->get('test'), \stdClass::class);
    }
}
