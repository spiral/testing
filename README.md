<p align="center">
    <a href="https://spiral.dev"><img alt="Spiral" src="https://raw.githubusercontent.com/spiral/.github/main/logo.svg" style="width: 6in; display: block"></a>
</p>

<p align="center">Spiral Framework testing SDK</p>

<div align="center">

[![Documentation](https://img.shields.io/badge/Documentation-blue?style=for-the-badge&logo=gitbook&logoColor=white)](https://spiral.dev/docs/testing-start)
[![Sponsor](https://img.shields.io/static/v1?style=for-the-badge&label=&message=Sponsor&logo=githubsponsors&logoColor=white&color=%23EA4AAA)](https://github.com/sponsors/spiral)

[![Psalm Level](https://shepherd.dev/github/spiral/testing/level.svg)](https://shepherd.dev/github/spiral/testing)
[![Type Coverage](https://shepherd.dev/github/spiral/testing/coverage.svg)](https://shepherd.dev/github/spiral/testing)
[![Codecov](https://codecov.io/gh/spiral/testing/branch/4.x/graph/badge.svg)](https://app.codecov.io/gh/spiral/testing/tree/4.x)

</div>

<br />

This package boots a Spiral application for every test and gives the test the tools to drive it: an HTTP client, fakes for the queue, mailer, events and storage, and helpers for the console, container and config. Tests run on [Testo](https://php-testo.github.io).

## Get Started

### Installation

```bash
composer require --dev spiral/testing
```

[![PHP](https://img.shields.io/packagist/php-v/spiral/testing.svg?style=flat-square&logo=php)](https://packagist.org/packages/spiral/testing)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/spiral/testing.svg?style=flat-square&logo=packagist)](https://packagist.org/packages/spiral/testing)
[![License](https://img.shields.io/packagist/l/spiral/testing.svg?style=flat-square)](LICENSE)
[![Total Downloads](https://img.shields.io/packagist/dt/spiral/testing.svg?style=flat-square)](https://packagist.org/packages/spiral/testing/stats)

The package requires PHP 8.2+ and Spiral Framework 3.16+. The full guide is on the [Testing — Getting Started](https://spiral.dev/docs/testing-start) page.

### Running tests with Testo

`Spiral\Testing\TestCase` has no PHPUnit parent: tests run on Testo. Declare the suites in `testo.php`
at the project root and run `vendor/bin/testo`:

```php
use Spiral\Testing\SpiralTestingPlugin;
use Testo\Application\Config\ApplicationConfig;
use Testo\Application\Config\SuiteConfig;

return new ApplicationConfig(
    src: ['app/src'],
    suites: [
        new SuiteConfig(name: 'Feature', location: ['tests/Feature']),
    ],
    plugins: [new SpiralTestingPlugin()],
);
```

`SpiralTestingPlugin` registers the services the test cases of a suite share in the Testo container.

Mark the tests with `#[\Testo\Test]` (on the class or on each method) and assert through `Testo\Assert`:

```php
use Testo\Assert;
use Testo\Test;

#[Test]
final class UserControllerTest extends TestCase
{
    public function showsTheProfile(): void
    {
        $this->fakeHttp()->get('/profile')->assertOk();

        Assert::true($this->getContainer()->has(UserRepository::class));
    }
}
```

Every test gets a fresh `TestCase` instance and a freshly booted application, the same as under PHPUnit. Put the
per-test preparation into `#[BeforeTest]` / `#[AfterTest]` methods: they run with the application already booted.
Overriding `setUp()` / `tearDown()` still works but is deprecated. A `SkipTest` thrown from a hook skips the test,
any other exception is reported as a test error. Mockery expectations are verified after each test without any extra
configuration.

#### Shaping the application with attributes

The application is set up before the lifecycle hooks run, so whatever it needs at boot time is declared up front,
on the test method or on the class:

```php
use Spiral\Testing\Attribute\BeforeBooting;
use Spiral\Testing\Attribute\BeforeInit;
use Spiral\Testing\Attribute\Config;
use Spiral\Testing\Attribute\Env;
use Spiral\Testing\Attribute\TestScope;
use Spiral\Testing\Attribute\WithoutExceptionHandling;

#[Env('APP_ENV', 'testing')]
#[BeforeBooting('registerFakes')]           // a method of the test class, of any visibility
final class OrderTest extends TestCase
{
    #[Env('QUEUE', 'sync')]                 // overrides the class for this test
    #[Config('app.debug', true)]
    #[BeforeInit([Seeder::class, 'prepare'])]
    #[TestScope('http', bindings: [Clock::class => FrozenClock::class])]
    #[WithoutExceptionHandling]
    #[Test]
    public function placesAnOrder(): void { /* ... */ }

    private function registerFakes(Container $container): void { /* ... */ }
}
```

`#[TestScope]` wraps the lifecycle hooks too, so a `#[BeforeTest]` method already works with the scoped services.
`beforeBooting()` and `beforeInit()` are deprecated in favour of `#[BeforeBooting]` and `#[BeforeInit]`; called once
the application has booted they throw. `initApp()` boots the application once more, for instance with another env.

#### Extending the test pipeline

The attributes above are plain Testo interceptors ordered by the stages of `Spiral\Testing\Stage`:
`INSTANCE` → `CONFIGURE` → `BOOT` → `SCOPE` → `SCOPED`. An interceptor of your own takes one of these orders and
reaches the application under test through `Spiral\Testing\AppContext`:

```php
#[InterceptorOptions(order: Stage::SCOPED)]
final readonly class TransactionInterceptor implements TestRunInterceptor
{
    public function runTest(TestInfo $info, callable $next): TestResult
    {
        $db = AppContext::fromTest($info, WithTransaction::class)->getContainer()->get(DatabaseInterface::class);

        $db->begin();
        try {
            return $next($info);
        } finally {
            $db->rollback();
        }
    }
}
```

Between `CONFIGURE` and `BOOT` an interceptor still adds env and boot callbacks to the `AppContext`; from `SCOPED` on
the container it hands out is the scoped one.

The application boots inside Testo's coverage window, so each test gets credit for the bootloader `init()` and `boot()`
calls it runs. Use the `Stage` constants for interceptor orders, as the numeric priorities depend on the Testo version.

## Spiral package testing

There are some differences between app and package testing. One of them: a package has no application and bootloaders of its own.

TestCase from the package has custom TestApp implementation that will help you to test your packages without creating
extra classes.

The following example will show you how it is easy-peasy.

#### Tests folder structure:

```
tests
  - app
    - config
      - my-config.php
    - ...
  - src
    - TestCase.php
    - MyFirstTestCase.php
```

### TestCase configuration

```php
namespace MyPackage\Tests;

abstract class TestCase extends \Spiral\Testing\TestCase
{
    public function rootDirectory(): string
    {
        return __DIR__.'/../';
    }

    public function defineBootloaders(): array
    {
        return [
            \MyPackage\Bootloaders\PackageBootloader::class,
            // ...
        ];
    }
}
```

## Agent skills

spiral/testing comes with the `spiral-testing` [Agent Skill](https://agentskills.io) for coding agents such as Claude Code and Codex, so an agent can set up and write tests that boot a Spiral app, fake its services, shape the app with attributes and upgrade tests from spiral/testing 3.x.

Install the [llm/skills](https://github.com/roxblnfk/skills) Composer plugin:

```bash
composer require --dev llm/skills
```

On every `composer install` and `update` the plugin copies the skills of the project's packages into `.agents/skills/`, so they match the installed version of spiral/testing. The first time, it offers to link them into the agent directories the project has, such as `.claude/skills/` for Claude Code.

### Set up by hand

If you skipped the first-run offer or installed with `--no-interaction`, create `skills.json` next to `composer.json` and run `composer skills:update`. A `.claude/skills/` that already holds files has to be moved out of the way first.

```json
{"aliases": [".claude/skills"]}
```

`composer skills:show` lists the skills found and where they come from.
