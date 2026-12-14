<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Fixture\Passing;

use Spiral\Testing\Tests\Acceptance\Fixture\FixtureTestCase;
use Spiral\Testing\Tests\App\Bootloader\BlogBootloader;
use Spiral\Testing\Tests\App\Services\BlogService;
use Spiral\Testing\Tests\App\Services\BlogServiceInterface;
use Testo\Test;

#[Test]
final class BootedAppTest extends FixtureTestCase
{
    public function registersBootloaders(): void
    {
        $this->assertBootloaderRegistered(BlogBootloader::class);
        $this->assertContainerBound(BlogServiceInterface::class, BlogService::class);
    }

    public function servesRoutes(): void
    {
        $this->fakeHttp()->get('/get/query-params', ['foo' => 'bar'])->assertOk()->assertBodyContains('"foo":"bar"');
    }
}
