<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Core;

use Spiral\Testing\Tests\TestCase;
use Testo\Assert\State\Assertion\AssertionException;
use Testo\Expect;
use Testo\Test;

final class AssertionMessagesTest extends TestCase
{
    #[Test]
    public function containerInstantiableFailsForNonObjectBinding(): never
    {
        $this->getContainer()->bindSingleton('scalar-entry', static fn(): string => 'value');

        Expect::exception(AssertionException::class);

        $this->assertContainerInstantiable('scalar-entry', \stdClass::class);
    }

    #[Test]
    public function environmentValueSameFailsForObjectValue(): never
    {
        $this->withEnvironment(['OBJECT' => new \ArrayObject()]);

        Expect::exception(AssertionException::class)->withMessageContaining('is [ArrayObject], expected [value]');

        $this->assertEnvironmentValueSame('OBJECT', 'value');
    }

    #[Test]
    public function environmentValueSameFailsForArrayValue(): never
    {
        $this->withEnvironment(['LIST' => ['a']]);

        Expect::exception(AssertionException::class)->withMessageContaining('is [array], expected [value]');

        $this->assertEnvironmentValueSame('LIST', 'value');
    }
}
