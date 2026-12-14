<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Queue;

use Spiral\Core\Container;
use Spiral\Queue\Config\QueueConfig;
use Spiral\Queue\HandlerInterface;
use Spiral\Queue\HandlerRegistryInterface;
use Spiral\Queue\Options;
use Spiral\Testing\Queue\FakeQueue;
use Spiral\Testing\Queue\FakeQueueManager;
use Testo\Assert;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Codecov\Covers;
use Testo\Expect;
use Testo\Test;

#[Test]
final class FakeQueueTest
{
    #[Covers(FakeQueue::class)]
    public function pushedJobIsRecordedWithPayloadAndOptions(): void
    {
        $queue = $this->queue();
        $options = Options::onQueue('emails');

        $id = $queue->push('mail', ['to' => 'alice'], $options);

        Assert::same($id, 'job-id');
        $jobs = $queue->assertPushed('mail');
        Assert::count($jobs, 1);
        Assert::same($jobs[0]['payload'], ['to' => 'alice']);
        Assert::same($jobs[0]['options'], $options);
        Assert::null($jobs[0]['handler']);
        $queue->assertNotPushed('sms');
    }

    #[Covers(FakeQueue::class)]
    public function jobNamedAfterAClassGetsItsHandlerFromTheRegistry(): void
    {
        $handler = $this->handler();
        $queue = new FakeQueue($this->registry($handler), 'memory', 'sync');

        $queue->push(\stdClass::class);

        Assert::same($queue->assertPushed(\stdClass::class)[0]['handler'], $handler);
    }

    #[Covers(FakeQueue::class)]
    public function callbackNarrowsThePushedJobs(): void
    {
        $queue = $this->queue();
        $queue->push('mail', ['to' => 'alice']);
        $queue->push('mail', ['to' => 'bob']);

        $jobs = $queue->assertPushed('mail', static fn(array $job): bool => $job['payload']['to'] === 'bob');

        Assert::count($jobs, 1);
        Assert::same($jobs[0]['payload'], ['to' => 'bob']);
        $queue->assertNotPushed('mail', static fn(array $job): bool => $job['payload']['to'] === 'carol');
        $queue->assertPushedTimes('mail', 2);
    }

    #[Covers(FakeQueue::class)]
    public function assertPushedOnQueueMatchesTheQueueName(): void
    {
        $queue = $this->queue();
        $queue->push('mail', ['to' => 'alice'], Options::onQueue('emails'));

        $queue->assertPushedOnQueue('emails', 'mail');
        $queue->assertPushedOnQueue('emails', 'mail', static fn(array $job): bool => $job['payload']['to'] === 'alice');
    }

    #[Covers(FakeQueue::class)]
    public function assertPushedOnQueueFailsForAnotherQueue(): never
    {
        $queue = $this->queue();
        $queue->push('mail', [], Options::onQueue('emails'));

        Expect::exception(AssertionException::class)
            ->withMessageContaining('The expected job [mail] was not pushed.');

        $queue->assertPushedOnQueue('default', 'mail');
    }

    #[Covers(FakeQueue::class)]
    public function clearForgetsPushedJobs(): void
    {
        $queue = $this->queue();
        $queue->push('mail');

        $queue->clear();

        $queue->assertNothingPushed();
    }

    #[Covers(FakeQueue::class)]
    public function assertNothingPushedNamesTheUnexpectedJobs(): never
    {
        $queue = $this->queue();
        $queue->push('mail');
        $queue->push('sms');

        Expect::exception(AssertionException::class)
            ->withMessageContaining('The following jobs were pushed unexpectedly: mail, sms');

        $queue->assertNothingPushed();
    }

    #[Covers(FakeQueue::class)]
    public function assertPushedTimesReportsTheActualCount(): never
    {
        $queue = $this->queue();
        $queue->push('mail');

        Expect::exception(AssertionException::class)
            ->withMessageContaining('The expected job [mail] was sent {1} times instead of {2} times.');

        $queue->assertPushedTimes('mail', 2);
    }

    #[Covers(FakeQueueManager::class)]
    public function managerResolvesTheDefaultConnectionOnce(): void
    {
        $manager = $this->manager();

        $queue = $manager->getConnection();

        Assert::instanceOf($queue, FakeQueue::class);
        Assert::same($manager->getConnection('memory'), $queue);
    }

    #[Covers(FakeQueueManager::class)]
    public function managerResolvesAnAliasToItsConnection(): void
    {
        $manager = $this->manager();

        Assert::same($manager->getConnection('mail-queue'), $manager->getConnection('memory'));
        Assert::notSame($manager->getConnection('other'), $manager->getConnection('memory'));
    }

    #[Covers(FakeQueueManager::class)]
    public function managerResolvesTheConnectionNamedZero(): void
    {
        $container = new Container();
        $container->bindSingleton(HandlerRegistryInterface::class, $this->registry($this->handler()));
        $manager = new FakeQueueManager($container, new QueueConfig([
            'default' => 'memory',
            'connections' => [
                'memory' => ['driver' => 'sync'],
                '0' => ['driver' => 'sync'],
            ],
        ]));

        Assert::notSame($manager->getConnection('0'), $manager->getConnection('memory'));
    }

    #[Covers(FakeQueueManager::class)]
    public function clearAllClearsEveryResolvedConnection(): void
    {
        $manager = $this->manager();
        $manager->getConnection('memory')->push('mail');
        $manager->getConnection('other')->push('sms');

        $manager->clearAll();

        $manager->getConnection('memory')->assertNothingPushed();
        $manager->getConnection('other')->assertNothingPushed();
    }

    private function queue(): FakeQueue
    {
        return new FakeQueue($this->registry($this->handler()), 'memory', 'sync');
    }

    private function manager(): FakeQueueManager
    {
        $container = new Container();
        $container->bindSingleton(HandlerRegistryInterface::class, $this->registry($this->handler()));

        return new FakeQueueManager($container, new QueueConfig([
            'default' => 'memory',
            'aliases' => ['mail-queue' => 'memory'],
            'connections' => [
                'memory' => ['driver' => 'sync'],
                'other' => ['driver' => 'sync'],
            ],
        ]));
    }

    private function registry(HandlerInterface $handler): HandlerRegistryInterface
    {
        return new class($handler) implements HandlerRegistryInterface {
            public function __construct(
                private readonly HandlerInterface $handler,
            ) {}

            public function getHandler(string $jobType): HandlerInterface
            {
                return $this->handler;
            }
        };
    }

    private function handler(): HandlerInterface
    {
        return new class implements HandlerInterface {
            public function handle(string $name, string $id, mixed $payload, array $headers = []): void {}
        };
    }
}
