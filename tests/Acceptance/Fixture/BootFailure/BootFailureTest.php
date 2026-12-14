<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Fixture\BootFailure;

use Spiral\Testing\Attribute\BeforeBooting;
use Spiral\Testing\Tests\Acceptance\Fixture\FixtureTestCase;
use Spiral\Testing\Tests\App\Services\BlogServiceInterface;
use Testo\Test;

#[Test]
final class BootFailureTest extends FixtureTestCase
{
    #[BeforeBooting('failBooting')]
    public function failsToBoot(): void
    {
        $this->assertContainerBound(BlogServiceInterface::class);
    }

    public function bootsAfterFailedNeighbour(): void
    {
        $this->assertContainerBound(BlogServiceInterface::class);
    }

    private function failBooting(): never
    {
        throw new \RuntimeException('acceptance boot failure');
    }
}
