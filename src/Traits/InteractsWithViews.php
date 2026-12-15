<?php

declare(strict_types=1);

namespace Spiral\Testing\Traits;

use Spiral\Views\ViewsInterface;
use Testo\Assert;
use Testo\Common\Attribute\AssertMethod;

trait InteractsWithViews
{
    final public function getViews(): ViewsInterface
    {
        return $this->getContainer()->get(ViewsInterface::class);
    }

    #[AssertMethod]
    public function assertViewSame(string $path, array $data = [], string $expected = ''): void
    {
        Assert::same(
            $this->getViews()->render($path, $data),
            $expected,
        );
    }

    /**
     * Renders the view without checking its contents when no strings are provided.
     *
     * @param non-empty-string[]|non-empty-string $strings
     */
    #[AssertMethod]
    public function assertViewContains(string $path, array $data = [], array|string $strings = []): void
    {
        $result = $this->getViews()->render($path, $data);

        foreach ((array) $strings as $string) {
            /** @psalm-suppress RedundantConditionGivenDocblockType Assert::string() opens the string assertions; the type check is a side effect */
            Assert::string($result)->contains($string);
        }
    }

    /**
     * Renders the view without checking its contents when no strings are provided.
     *
     * @param non-empty-string[]|non-empty-string $strings
     */
    #[AssertMethod]
    public function assertViewNotContains(string $path, array $data = [], array|string $strings = []): void
    {
        $result = $this->getViews()->render($path, $data);

        foreach ((array) $strings as $string) {
            /** @psalm-suppress RedundantConditionGivenDocblockType Assert::string() opens the string assertions; the type check is a side effect */
            Assert::string($result)->notContains($string);
        }
    }
}
