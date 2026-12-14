<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Fixture\FailingAssertion;

use Spiral\Storage\Config\StorageConfig;
use Spiral\Testing\Tests\Acceptance\Fixture\FixtureTestCase;
use Testo\Assert;
use Testo\Test;

#[Test]
final class FailingAssertionTest extends FixtureTestCase
{
    public function passes(): void
    {
        Assert::same($this->getConfig(StorageConfig::CONFIG)['default'], 'uploads');
    }

    public function failsOnMismatch(): void
    {
        Assert::same($this->getConfig(StorageConfig::CONFIG)['default'], 'acceptance-mismatch');
    }
}
