<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Fixture\Deprecations;

use Spiral\Testing\Tests\Acceptance\Fixture\FixtureTestCase;
use Testo\Assert;
use Testo\Test;

#[Test]
final class SetUpOverrideTest extends FixtureTestCase
{
    private bool $prepared = false;

    public function first(): void
    {
        Assert::true($this->prepared);
    }

    public function second(): void
    {
        Assert::true($this->prepared);
    }

    protected function setUp(): void
    {
        $this->prepared = true;
    }
}
