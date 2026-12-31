<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\TestCase;

use Spiral\Exceptions\ExceptionHandler;
use Spiral\Exceptions\ExceptionHandlerInterface;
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
        # Infection aborts its initial test run on any stderr output, where the handler renders the boot failure.
        $context->beforeInit(static function (ExceptionHandlerInterface $handler): void {
            $handler instanceof ExceptionHandler and $handler->setOutput(\fopen('php://memory', 'wb'));
        });
        $context->beforeBooting(static fn() => throw new \RuntimeException('boot failure'));

        Expect::exception(\RuntimeException::class)->withMessage('boot failure');

        $context->boot();
    }
}
