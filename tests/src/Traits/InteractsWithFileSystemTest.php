<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Traits;

use Spiral\Testing\Tests\TestCase;
use Testo\Assert;
use Testo\Test;

final class InteractsWithFileSystemTest extends TestCase
{
    #[Test]
    public function directoryByAliasAppendsPath(): void
    {
        $runtime = $this->getDirectoryByAlias('runtime');

        Assert::same($this->getDirectoryByAlias('runtime', '/cache/views'), $runtime . 'cache/views');
        Assert::same($this->getDirectoryByAlias('runtime', '0'), $runtime . '0');
        Assert::same($this->getDirectoryByAlias('runtime', ''), $runtime);
    }
}
