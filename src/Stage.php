<?php

declare(strict_types=1);

namespace Spiral\Testing;

use Testo\Pipeline\Attribute\InterceptorOptions;

/**
 * Interceptor orders reserved for the application under test, for use in
 * {@see InterceptorOptions::$order}.
 *
 * The stages run inside Testo's assertion collector and coverage window, outside Mockery
 * verification and the lifecycle hooks. Data sets, retries and repeats wrap the whole range
 * so each gets a fresh test instance and a fresh application.
 *
 * Keep the range before {@see InterceptorOptions::ORDER_ASYNC_COROUTINE} so the application
 * stays up until all of the test's coroutines finish.
 *
 * An interceptor placed between two stages sees the {@see AppContext} in the state the earlier stage
 * left it: `$info->getAttribute(AppContext::class)`.
 */
final class Stage
{
    /** A fresh test instance and its {@see AppContext} are created. */
    public const INSTANCE = InterceptorOptions::ORDER_COVERAGE + 10_000;

    /** Env, configs and boot callbacks are collected into the {@see AppContext}. */
    public const CONFIGURE = self::INSTANCE + 10_000;

    /** The application boots. */
    public const BOOT = self::CONFIGURE + 10_000;

    /** The container scopes declared by {@see Attribute\TestScope} are entered. */
    public const SCOPE = self::BOOT + 10_000;

    /** Inside the test scopes: scoped services are available from {@see AppContext::getContainer()}. */
    public const SCOPED = self::SCOPE + 10_000;

    private function __construct() {}
}
