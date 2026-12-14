<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Fixture\FailingFake;

use Spiral\Mailer\Message;
use Spiral\Testing\Tests\Acceptance\Fixture\FixtureTestCase;
use Testo\Test;

#[Test]
final class FailingFakeTest extends FixtureTestCase
{
    public function failsOnMissingMessage(): void
    {
        $this->fakeMailer()->assertSent(Message::class);
    }

    public function failsOnMissingJob(): void
    {
        $this->fakeQueue()->getConnection()->assertPushed('acceptance-job');
    }
}
