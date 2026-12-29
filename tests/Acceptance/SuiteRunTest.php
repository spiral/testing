<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance;

use Spiral\Testing\Tests\Acceptance\Support\TestoRun;
use Testo\Assert;
use Testo\Core\Exception\SkipTest;
use Testo\Lifecycle\AfterTest;
use Testo\Lifecycle\BeforeTest;
use Testo\Test;

/**
 * Runs `vendor/bin/testo` on the suites of `Fixture/testo.php` and checks what a user of the package sees:
 * the exit code, the `--json` report, the JUnit log and stderr.
 */
#[Test]
final class SuiteRunTest
{
    /** @var non-empty-string */
    private string $workDir;

    public function passingSuitePasses(): void
    {
        $run = TestoRun::suite('Passing', $this->workDir, '--json', '--log-junit=junit.xml');

        Assert::same($run->exitCode, 0);
        Assert::same($run->report()['status'], 'passed');
        Assert::same($run->report()['totals']['passed'], 3);
        Assert::string((string) \file_get_contents($this->workDir . '/junit.xml'))
            ->contains('registersBootloaders')
            ->contains('servesRoutes')
            ->contains('runsWithoutApplication');
    }

    public function bootloaderCoverageBelongsToEachTestThatBootsTheApp(): void
    {
        $run = TestoRun::suite('Passing', $this->workDir, '--json', '--coverage-xml=coverage');

        Assert::same($run->exitCode, 0);
        $coverage = $this->workDir . '/coverage';
        \is_dir($coverage) or throw new SkipTest('No coverage driver available to the fixture.');

        # MiddlewareBootloader only runs during the automatic boot, before the test method.
        Assert::string((string) \file_get_contents($coverage . '/tests/app/Bootloader/MiddlewareBootloader.php.xml'))
            ->contains('::registersBootloaders')
            ->contains('::servesRoutes')
            ->notContains('::runsWithoutApplication');
    }

    public function failingAssertionFailsTheRun(): void
    {
        $run = TestoRun::suite('FailingAssertion', $this->workDir, '--json');

        $report = $run->report();
        Assert::same($run->exitCode, 1);
        Assert::same($report['status'], 'failed');
        Assert::same($report['totals']['passed'], 1);
        Assert::same($report['totals']['failed'], 1);
        Assert::string($report['failures'][0]['test'])->endsWith('::failsOnMismatch');
        Assert::string($report['failures'][0]['message'])->contains('acceptance-mismatch');
    }

    public function failedFakeAssertionFailsTheTest(): void
    {
        $run = TestoRun::suite('FailingFake', $this->workDir, '--json');

        $report = $run->report();
        Assert::same($run->exitCode, 1);
        Assert::same($report['totals'], ['total' => 2, 'assertions' => 2, 'failed' => 2]);
        Assert::string($report['failures'][0]['message'])->contains('was not sent');
        Assert::string($report['failures'][1]['message'])->contains('was not pushed');
    }

    public function bootFailureErrorsOnlyThatTest(): void
    {
        $run = TestoRun::suite('BootFailure', $this->workDir, '--json');

        $report = $run->report();
        Assert::same($run->exitCode, 1);
        Assert::same($report['totals']['error'], 1);
        Assert::same($report['totals']['passed'], 1);
        Assert::string($report['failures'][0]['test'])->endsWith('::failsToBoot');
        # The cause may come wrapped: look for it in the message and the previous chain alike.
        Assert::string(\json_encode($report['failures'][0], \JSON_THROW_ON_ERROR))->contains('acceptance boot failure');
    }

    public function attributesShapeTheApp(): void
    {
        $run = TestoRun::suite('Attributes', $this->workDir, '--json');

        Assert::same($run->exitCode, 0);
        Assert::same($run->report()['totals']['passed'], 4);
    }

    public function stateDoesNotLeakBetweenTests(): void
    {
        $run = TestoRun::suite('Isolation', $this->workDir, '--json');

        Assert::same($run->exitCode, 0);
        Assert::same($run->report()['totals']['passed'], 4);
    }

    public function pluginReportsDeprecationOncePerRun(): void
    {
        $run = TestoRun::suite('Deprecations', $this->workDir);

        Assert::same($run->exitCode, 0);
        Assert::same(\substr_count($run->stderr, 'SetUpOverrideTest::setUp() overrides'), 1);
    }

    #[BeforeTest]
    public function createWorkDir(): void
    {
        $this->workDir = \sys_get_temp_dir() . '/spiral-testing-acceptance-' . \bin2hex(\random_bytes(6));
        \mkdir($this->workDir);
    }

    #[AfterTest]
    public function removeWorkDir(): void
    {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->workDir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST,
        );
        foreach ($files as $file) {
            \assert($file instanceof \SplFileInfo);
            $file->isDir() ? \rmdir($file->getPathname()) : \unlink($file->getPathname());
        }

        \rmdir($this->workDir);
    }
}
