<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Fixture\Passing;

use Testo\Assert;
use Testo\Test;

#[Test]
final class PlainTest
{
    public function runsWithoutApplication(): void
    {
        Assert::true(true);
    }
}
