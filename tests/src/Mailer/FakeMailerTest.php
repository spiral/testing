<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Mailer;

use Spiral\Mailer\Message;
use Spiral\Mailer\MessageInterface;
use Spiral\Testing\Mailer\FakeMailer;
use Spiral\Testing\Tests\Mailer\Stub\WelcomeMessage;
use Testo\Assert;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Codecov\Covers;
use Testo\Expect;
use Testo\Test;

#[Test]
#[Covers(FakeMailer::class)]
final class FakeMailerTest
{
    public function sentMessagesAreMatchedByClass(): void
    {
        $mailer = new FakeMailer();
        $welcome = new WelcomeMessage('Welcome', 'alice@example.com');
        $plain = new Message('Hi', 'bob@example.com');

        $mailer->send($plain, $welcome);

        Assert::same($mailer->assertSent(WelcomeMessage::class), [$welcome]);
        Assert::count($mailer->assertSentTimes(Message::class, 2), 2);
        Assert::same($mailer->assertSentTimes(WelcomeMessage::class), [$welcome]);
    }

    public function callbackNarrowsTheSentMessages(): void
    {
        $mailer = new FakeMailer();
        $mailer->send(new Message('Hi', 'alice@example.com'), new Message('Hi', 'bob@example.com'));

        $sent = $mailer->assertSent(
            Message::class,
            static fn(MessageInterface $message): bool => $message->getTo() === ['bob@example.com'],
        );

        Assert::count($sent, 1);
        $mailer->assertNotSent(
            Message::class,
            static fn(MessageInterface $message): bool => $message->getTo() === ['carol@example.com'],
        );
        $mailer->assertNotSent(WelcomeMessage::class);
    }

    public function clearForgetsSentMessages(): void
    {
        $mailer = new FakeMailer();
        $mailer->send(new Message('Hi', 'alice@example.com'));

        $mailer->clear();

        $mailer->assertNothingSent();
    }

    public function assertSentFailsWhenNothingMatches(): never
    {
        $mailer = new FakeMailer();
        $mailer->send(new Message('Hi', 'alice@example.com'));

        Expect::exception(AssertionException::class)
            ->withMessageContaining(\sprintf('The expected [%s] message was not sent.', WelcomeMessage::class));

        $mailer->assertSent(WelcomeMessage::class);
    }

    public function assertNotSentFailsForASentMessage(): never
    {
        $mailer = new FakeMailer();
        $mailer->send(new Message('Hi', 'alice@example.com'));

        Expect::exception(AssertionException::class)
            ->withMessageContaining(\sprintf('The unexpected [%s] message was sent.', Message::class));

        $mailer->assertNotSent(Message::class);
    }

    public function assertSentTimesReportsTheActualCount(): never
    {
        $mailer = new FakeMailer();
        $mailer->send(new Message('Hi', 'alice@example.com'));

        Expect::exception(AssertionException::class)
            ->withMessageContaining('message was sent {1} times instead of {3} times.');

        $mailer->assertSentTimes(Message::class, 3);
    }

    public function assertNothingSentNamesTheUnexpectedMessages(): never
    {
        $mailer = new FakeMailer();
        $mailer->send(new WelcomeMessage('Welcome', 'alice@example.com'));

        Expect::exception(AssertionException::class)
            ->withMessageContaining(\sprintf('The following messages were sent unexpectedly: %s.', WelcomeMessage::class));

        $mailer->assertNothingSent();
    }
}
