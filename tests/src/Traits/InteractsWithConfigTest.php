<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Traits;

use Spiral\Testing\Tests\TestCase;
use Testo\Test;

final class InteractsWithConfigTest extends TestCase
{
    #[Test]
    public function updatesConfigValueByPath(): void
    {
        $this->setConfig('testing', ['a' => 1, 'b' => 1]);

        $this->updateConfig('testing.a', 2);

        $this->assertConfigMatches('testing', ['a' => 2, 'b' => 1]);
    }

    #[Test]
    public function replacesWholeConfigByName(): void
    {
        $this->setConfig('testing', ['a' => 1]);

        $this->updateConfig('testing', ['b' => 2]);

        $this->assertConfigMatches('testing', ['b' => 2]);
    }
}
