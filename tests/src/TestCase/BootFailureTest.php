<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\TestCase;

use Spiral\Testing\AppContext;
use Spiral\Testing\Tests\TestCase;
use Testo\Expect;
use Testo\Test;

#[Test]
final class BootFailureTest
{
    public function bootRethrowsTheBootException(): never
    {
        $context = new AppContext(new class extends TestCase {});
        $context->beforeBooting(static fn() => throw new \RuntimeException('boot failure'));

        Expect::exception(\RuntimeException::class)->withMessage('boot failure');

        $context->boot();
    }
}
