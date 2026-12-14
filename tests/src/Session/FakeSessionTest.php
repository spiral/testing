<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Session;

use Spiral\Testing\Session\FakeSession;
use Testo\Assert;
use Testo\Data\DataSet;
use Testo\Test;

#[Test]
final class FakeSessionTest
{
    #[DataSet(['abc'])]
    #[DataSet(['0'])]
    public function resumeKeepsGivenId(string $id): void
    {
        $session = new FakeSession([], 'signature', 3600, $id);

        $session->resume();

        Assert::same($session->getID(), $id);
    }

    #[DataSet(['bad id!'])]
    #[DataSet([''])]
    public function rejectsInvalidId(string $id): void
    {
        $session = new FakeSession([], 'signature', 3600, $id);

        Assert::null($session->getID());
    }

    public function resumeCreatesIdForNewSession(): void
    {
        $session = new FakeSession([], 'signature');

        $session->resume();

        Assert::string($session->getID())->startsWith('session-');
    }

    public function regenerateIdReplacesGivenId(): void
    {
        $session = new FakeSession([], 'signature', 3600, 'abc');

        $session->regenerateID();

        Assert::string($session->getID())->startsWith('session-');
    }
}
