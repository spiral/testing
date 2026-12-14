<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Event;

use Spiral\Testing\Events\FakeEventDispatcher;
use Spiral\Testing\Tests\App\Event\AnotherEvent;
use Spiral\Testing\Tests\App\Event\SomeEvent;
use Spiral\Testing\Tests\App\Listener\SomeListener;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Codecov\Covers;
use Testo\Expect;
use Testo\Test;

#[Test]
#[Covers(FakeEventDispatcher::class)]
final class FakeEventDispatcherTest
{
    public function onlyTheListedEventsAreRecorded(): void
    {
        $dispatcher = new FakeEventDispatcher([SomeEvent::class]);

        $dispatcher->dispatch(new SomeEvent(1));
        $dispatcher->dispatch(new AnotherEvent('2'));

        $dispatcher->assertDispatched(SomeEvent::class);
        $dispatcher->assertNotDispatched(AnotherEvent::class);
    }

    public function assertDispatchedTimesCountsEveryDispatch(): void
    {
        $dispatcher = new FakeEventDispatcher();

        $dispatcher->dispatch(new SomeEvent(1));
        $dispatcher->dispatch(new SomeEvent(2));

        $dispatcher->assertDispatchedTimes(SomeEvent::class, 2);
        $dispatcher->assertDispatchedTimes(AnotherEvent::class, 0);
    }

    public function assertDispatchedTimesReportsTheActualCount(): never
    {
        $dispatcher = new FakeEventDispatcher();
        $dispatcher->dispatch(new SomeEvent(1));

        Expect::exception(AssertionException::class)
            ->withMessageContaining(\sprintf('The expected [%s] event was dispatched 1 times instead of 3 times.', SomeEvent::class));

        $dispatcher->assertDispatchedTimes(SomeEvent::class, 3);
    }

    public function assertListeningFailsWithoutAListenerProvider(): never
    {
        $dispatcher = new FakeEventDispatcher();

        Expect::exception(AssertionException::class)->withMessageContaining(\sprintf(
            'Event [%s] does not have the [%s] listener attached to it.',
            SomeEvent::class,
            SomeListener::class,
        ));

        $dispatcher->assertListening(SomeEvent::class, SomeListener::class);
    }
}
