<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Acceptance\Fixture\Isolation;

use Spiral\Boot\EnvironmentInterface;
use Spiral\Mailer\Message;
use Spiral\Testing\Attribute\Env;
use Spiral\Testing\Tests\Acceptance\Fixture\FixtureTestCase;
use Testo\Assert;
use Testo\Data\DataSet;
use Testo\Test;

/**
 * Every test checks that nothing is left from another one, then leaves state of its own,
 * so a leak fails whichever test runs second.
 */
#[Test]
final class IsolationTest extends FixtureTestCase
{
    private ?string $property = null;

    #[Env('ACCEPTANCE_FIRST', 'first')]
    public function first(): void
    {
        Assert::null($this->env()->get('ACCEPTANCE_SECOND'));
        $this->assertCleanThenLeaveState();
    }

    #[Env('ACCEPTANCE_SECOND', 'second')]
    public function second(): void
    {
        Assert::null($this->env()->get('ACCEPTANCE_FIRST'));
        $this->assertCleanThenLeaveState();
    }

    #[DataSet(['one'])]
    #[DataSet(['two'])]
    public function dataSets(string $name): void
    {
        $this->assertCleanThenLeaveState();
        $this->withEnvironment(['ACCEPTANCE_DATA_SET' => $name]);
    }

    private function assertCleanThenLeaveState(): void
    {
        $container = $this->getContainer();
        Assert::null($this->property);
        Assert::false($container->has('acceptance.leak'));
        Assert::null($this->env()->get('ACCEPTANCE_RUNTIME_ENV'));
        Assert::null($this->env()->get('ACCEPTANCE_DATA_SET'));
        $this->fakeMailer()->assertNothingSent();
        $this->fakeQueue()->getConnection()->assertNothingPushed();

        $this->property = 'set';
        $container->bindSingleton('acceptance.leak', new \stdClass());
        $this->withEnvironment(['ACCEPTANCE_RUNTIME_ENV' => 'set']);
        $this->fakeMailer()->send(new Message('subject', 'to@example.com'));
        $this->fakeQueue()->getConnection()->push('acceptance-job');
    }

    private function env(): EnvironmentInterface
    {
        return $this->getContainer()->get(EnvironmentInterface::class);
    }
}
