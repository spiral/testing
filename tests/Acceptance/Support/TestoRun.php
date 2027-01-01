<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Support;

/**
 * A finished `vendor/bin/testo` process run on one suite of the fixture project.
 */
final readonly class TestoRun
{
    private const CONFIG = __DIR__ . '/../Fixture/testo.php';

    private function __construct(
        public int $exitCode,
        public string $stdout,
        public string $stderr,
    ) {}

    /**
     * @param non-empty-string $suite Suite of the fixture `testo.php`.
     * @param non-empty-string $workDir Working directory of the process; relative report paths land there.
     */
    public static function suite(string $suite, string $workDir, string ...$options): self
    {
        $root = \dirname(__DIR__, 3);
        $stdout = $workDir . '/stdout.txt';
        $stderr = $workDir . '/stderr.txt';

        # Files instead of pipes: reading one pipe to the end while the child fills the other deadlocks.
        $process = \proc_open(
            [
                \PHP_BINARY,
                # PCOV would otherwise look for sources in the temporary report directory.
                '-dpcov.directory=' . $root,
                $root . '/vendor/bin/testo',
                '--config=' . self::CONFIG,
                '--suite=' . $suite,
                '--no-ansi',
                ...$options,
            ],
            [1 => ['file', $stdout, 'w'], 2 => ['file', $stderr, 'w']],
            $pipes,
            $workDir,
        );
        \is_resource($process) or throw new \RuntimeException('Failed to start vendor/bin/testo.');

        return new self(\proc_close($process), (string) \file_get_contents($stdout), (string) \file_get_contents($stderr));
    }

    /**
     * The `--json` report printed to stdout.
     *
     * @return array<string, mixed>
     */
    public function report(): array
    {
        $report = \json_decode($this->stdout, true, flags: \JSON_THROW_ON_ERROR);
        \is_array($report) or throw new \UnexpectedValueException('The --json report is not an object.');

        return $report;
    }
}
