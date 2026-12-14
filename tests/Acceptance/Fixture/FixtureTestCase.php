<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Fixture;

use Spiral\Testing\Tests\TestCase;

/**
 * The test application of the package, with its runtime directory in the working directory of the run.
 */
abstract class FixtureTestCase extends TestCase
{
    public function defineDirectories(string $root): array
    {
        $runtime = (\getcwd() ?: \sys_get_temp_dir()) . '/runtime';

        return [
            ...parent::defineDirectories($root),
            'runtime' => $runtime,
            'cache' => $runtime . '/cache',
        ];
    }
}
