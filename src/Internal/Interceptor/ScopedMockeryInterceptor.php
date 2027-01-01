<?php

declare(strict_types=1);

namespace Spiral\Testing\Internal\Interceptor;

use Spiral\Testing\Stage;
use Testo\Bridge\Mockery\Internal\MockeryInterceptor;
use Testo\Core\Context\TestInfo;
use Testo\Core\Context\TestResult;
use Testo\Core\Value\TestType;
use Testo\Pipeline\Attribute\InterceptorOptions;
use Testo\Pipeline\Middleware\TestRunInterceptor;

/**
 * The regular bridge guards the Mockery container across fiber switches outside coverage.
 * Verify expectations inside the test scopes, before their services are torn down. Closing
 * the container leaves the outer guard no expectations to report a second time.
 *
 * @internal
 */
#[InterceptorOptions(order: Stage::SCOPED + 10_000, testType: TestType::Test)]
final readonly class ScopedMockeryInterceptor implements TestRunInterceptor
{
    private TestRunInterceptor $bridge;

    public function __construct(MockeryInterceptor $bridge)
    {
        $this->bridge = $bridge;
    }

    #[\Override]
    public function runTest(TestInfo $info, callable $next): TestResult
    {
        # Pass the bridge only the outcome. Letting it drive $next here would put a suspending
        # fiber between Testo's coverage collector and its coroutine scheduler.
        try {
            $result = $next($info);
        } catch (\Throwable $e) {
            return $this->bridge->runTest($info, static fn(): never => throw $e);
        }

        return $this->bridge->runTest($info, static fn(): TestResult => $result);
    }
}
