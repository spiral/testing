<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\App\Command;

use Spiral\Console\Command;

final class VerboseCommand extends Command
{
    protected const NAME = 'verbose';

    public function perform(): int
    {
        $this->writeln('summary');
        $this->isVerbose() and $this->writeln('details');

        return self::SUCCESS;
    }
}
