<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Fixture\Attributes;

use Spiral\Core\Container;
use Spiral\Core\Internal\Introspector;
use Spiral\Storage\Config\StorageConfig;
use Spiral\Testing\Attribute\BeforeBooting;
use Spiral\Testing\Attribute\Config;
use Spiral\Testing\Attribute\Env;
use Spiral\Testing\Attribute\TestScope;
use Spiral\Testing\Tests\Acceptance\Fixture\FixtureTestCase;
use Testo\Assert;
use Testo\Test;

#[Test]
#[Env('ACCEPTANCE_CLASS', 'class')]
final class AttributesTest extends FixtureTestCase
{
    public const ENV = ['ACCEPTANCE_CONST' => 'const', 'ACCEPTANCE_CLASS' => 'const'];

    #[Env('ACCEPTANCE_METHOD', 'method')]
    public function appliesEnv(): void
    {
        $this->assertEnvironmentValueSame('ACCEPTANCE_CONST', 'const');
        $this->assertEnvironmentValueSame('ACCEPTANCE_CLASS', 'class');
        $this->assertEnvironmentValueSame('ACCEPTANCE_METHOD', 'method');
    }

    #[Config('storage.default', 'acceptance')]
    public function appliesConfig(): void
    {
        Assert::same($this->getConfig(StorageConfig::CONFIG)['default'], 'acceptance');
    }

    #[BeforeBooting('bindMarker')]
    public function runsBootCallbacks(): void
    {
        Assert::true($this->getContainer()->has('acceptance.marker'));
    }

    #[TestScope('http', ['acceptance.scoped' => \stdClass::class])]
    public function entersScope(): void
    {
        Assert::same(Introspector::scopeNames($this->getContainer()), ['http', 'root']);
        Assert::instanceOf($this->getContainer()->get('acceptance.scoped'), \stdClass::class);
    }

    private function bindMarker(Container $container): void
    {
        $container->bindSingleton('acceptance.marker', new \stdClass());
    }
}
