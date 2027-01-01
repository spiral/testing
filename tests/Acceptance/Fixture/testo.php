<?php

declare(strict_types=1);

use Spiral\Testing\SpiralTestingPlugin;
use Testo\Application\Config\ApplicationConfig;
use Testo\Application\Config\SuiteConfig;

# One suite per scenario: the acceptance tests pick one with --suite.
return new ApplicationConfig(
    src: [__DIR__ . '/../../../src', __DIR__ . '/../../app/Bootloader'],
    suites: \array_map(
        static fn(string $name): SuiteConfig => new SuiteConfig(name: $name, location: [__DIR__ . '/' . $name]),
        ['Passing', 'FailingAssertion', 'FailingFake', 'BootFailure', 'Attributes', 'Isolation', 'Deprecations'],
    ),
    plugins: [new SpiralTestingPlugin()],
);
