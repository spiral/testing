<?php

declare(strict_types=1);

namespace Spiral\Testing\Internal;

use Spiral\Core\Container;
use Spiral\Exceptions\ExceptionHandlerInterface;
use Spiral\Exceptions\ExceptionRendererInterface;
use Spiral\Exceptions\Verbosity;

/**
 * Lets exceptions escape to the test instead of being rendered or reported.
 *
 * @internal
 */
final class RethrowingExceptionHandler implements ExceptionHandlerInterface, ExceptionRendererInterface
{
    public static function install(Container $container): void
    {
        $container->removeBinding(ExceptionHandlerInterface::class);
        $container->bind(ExceptionHandlerInterface::class, new self());
    }

    #[\Override]
    public function register(): void {}

    #[\Override]
    public function handleGlobalException(\Throwable $e): void {}

    #[\Override]
    public function getRenderer(?string $format = null): ?ExceptionRendererInterface
    {
        return $this;
    }

    #[\Override]
    public function render(
        \Throwable $exception,
        ?Verbosity $verbosity = Verbosity::BASIC,
        ?string $format = null,
    ): string {
        throw $exception;
    }

    #[\Override]
    public function canRender(string $format): bool
    {
        return true;
    }

    #[\Override]
    public function report(\Throwable $exception): void
    {
        throw $exception;
    }
}
