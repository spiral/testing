<?php

declare(strict_types=1);

namespace Spiral\Testing\Tests\Session;

use Spiral\Testing\Session\FakeSessionSection;
use Testo\Assert;
use Testo\Test;

#[Test]
final class FakeSessionSectionTest
{
    public function deleteRemovesValue(): void
    {
        $section = new FakeSessionSection('cart', ['item' => 1, 'total' => 2]);

        $section->delete('item');

        Assert::same($section->getAll(), ['total' => 2]);
    }

    public function pullReturnsAndRemovesValue(): void
    {
        $section = new FakeSessionSection('cart', ['item' => 1]);

        $value = $section->pull('item');

        Assert::same($value, 1);
        Assert::false($section->has('item'));
    }

    public function unsetRemovesValue(): void
    {
        $section = new FakeSessionSection('cart', ['item' => 1, 'total' => 2]);

        unset($section['item'], $section->total);

        Assert::same($section->getAll(), []);
    }
}
