<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Traits;

use Spiral\Testing\Tests\TestCase;
use Spiral\Views\ViewsInterface;
use Testo\Test;

final class InteractsWithViewsTest extends TestCase
{
    #[Test]
    public function testAssertViewContainsWithoutStringsStillRenders(): void
    {
        $this->expectViewRender();

        $this->assertViewContains('welcome', ['name' => 'Spiral']);
    }

    #[Test]
    public function testAssertViewNotContainsWithoutStringsStillRenders(): void
    {
        $this->expectViewRender();

        $this->assertViewNotContains('welcome', ['name' => 'Spiral']);
    }

    private function expectViewRender(): void
    {
        $views = \Mockery::mock(ViewsInterface::class);
        $views->shouldReceive('render')
            ->once()
            ->with('welcome', ['name' => 'Spiral'])
            ->andReturn('Hello Spiral');

        $this->getContainer()->bindSingleton(ViewsInterface::class, $views);
    }
}
