<?php

declare(strict_types=1);

namespace Spiral\Testing;

use Spiral\Boot\AbstractKernel;
use Spiral\Core\Container;
use Spiral\Core\Scope;
use Spiral\Testing\Internal\TestCaseLifecycle;
use Testo\Common\Attribute\AssertMethod;
use Testo\Lifecycle\AfterTest;
use Testo\Lifecycle\BeforeTest;

/**
 * Configures the application each test runs against; the Testo interceptors of {@see Stage} bring it up.
 */
#[TestCaseLifecycle]
abstract class TestCase
{
    use Traits\InteractsWithConsole;
    use Traits\InteractsWithHttp;
    use Traits\InteractsWithCore;
    use Traits\InteractsWithFileSystem;
    use Traits\InteractsWithConfig;
    use Traits\InteractsWithDispatcher;
    use Traits\InteractsWithMailer;
    use Traits\InteractsWithQueue;
    use Traits\InteractsWithEvents;
    use Traits\InteractsWithStorage;
    use Traits\InteractsWithExceptions;
    use Traits\InteractsWithViews;
    use Traits\InteractsWithTranslator;
    use Traits\InteractsWithScaffolder;

    /** @var array<non-empty-string, mixed> */
    public const ENV = [];

    private ?AppContext $appContext = null;

    /**
     * @return array<int, class-string>|array<class-string, array<non-empty-string, mixed>>
     */
    public function defineBootloaders(): array
    {
        return [];
    }

    /**
     * @return array{
     *     app: string,
     *     public: string,
     *     vendor: string,
     *     runtime: string,
     *     cache: string,
     *     config: string,
     *     resources: string,
     * }|array<non-empty-string, string>
     */
    public function defineDirectories(string $root): array
    {
        return [
            'root' => $root,
            'app' => $root . '/app',
            'runtime' => $root . '/runtime',
            'cache' => $root . '/runtime/cache',
        ];
    }

    public function rootDirectory(): string
    {
        return dirname(__DIR__);
    }

    /**
     * @deprecated Use the {@see Attribute\BeforeBooting} attribute.
     */
    # Public void methods would be discovered as tests under a class-level #[Test];
    # #[AssertMethod] keeps them out of discovery.
    #[AssertMethod]
    public function beforeBooting(\Closure $callback): void
    {
        $context = $this->appContext();
        $context->deprecated(\sprintf(
            '%s::beforeBooting() is deprecated, use the #[%s] attribute.',
            self::class,
            Attribute\BeforeBooting::class,
        ));
        $context->beforeBooting($callback);
    }

    /**
     * @deprecated Use the {@see Attribute\BeforeInit} attribute.
     */
    #[AssertMethod]
    public function beforeInit(\Closure $callback): void
    {
        $context = $this->appContext();
        $context->deprecated(\sprintf(
            '%s::beforeInit() is deprecated, use the #[%s] attribute.',
            self::class,
            Attribute\BeforeInit::class,
        ));
        $context->beforeInit($callback);
    }

    public function getApp(): TestableKernelInterface
    {
        return $this->appContext()->getApp();
    }

    public function getContainer(): Container
    {
        return $this->getApp()->getContainer();
    }

    public function createAppInstance(Container $container = new Container()): TestableKernelInterface
    {
        return TestApp::create(
            directories: $this->defineDirectories(
                $this->rootDirectory(),
            ),
            handleErrors: false,
            container: $container,
        )->withBootloaders($this->defineBootloaders());
    }

    /**
     * @param array<non-empty-string,mixed> $env
     * @return AbstractKernel&TestableKernelInterface
     */
    public function makeApp(array $env = [], Container $container = new Container()): AbstractKernel
    {
        $app = $this->appContext()->boot($env, $container);
        \assert($app instanceof AbstractKernel);

        return $app;
    }

    /**
     * @param array<non-empty-string,mixed> $env
     */
    #[AssertMethod]
    public function initApp(array $env = [], Container $container = new Container()): void
    {
        $this->appContext()->boot($env, $container);
    }

    /**
     * Runs the callback in a child container opened with the given scope.
     *
     * @template TReturn
     *
     * @param \Closure(mixed ...$params): TReturn $callback
     * @param Scope|array<non-empty-string, callable|non-empty-string|object|list{class-string, non-empty-string}> $scope
     *        An array is the bindings of an unnamed scope.
     *
     * @return TReturn
     * @throws \Throwable
     */
    public function runScoped(\Closure $callback, Scope|array $scope = new Scope()): mixed
    {
        \is_array($scope) and $scope = new Scope(bindings: $scope);

        /** @var TReturn $result */
        $result = $this->getContainer()->runScope($scope, $callback);

        return $result;
    }

    /**
     * @deprecated Declare a {@see BeforeTest} method instead; an override is reported when the test runs.
     */
    #[BeforeTest]
    protected function setUp(): void {}

    /**
     * @deprecated Declare an {@see AfterTest} method instead; an override is reported when the test runs.
     */
    #[AfterTest]
    protected function tearDown(): void {}

    private function appContext(): AppContext
    {
        # Attached by the Testo pipeline; an instance used outside of it gets a context of its own.
        return $this->appContext ??= new AppContext($this);
    }
}
