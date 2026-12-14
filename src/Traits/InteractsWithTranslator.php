<?php

declare(strict_types=1);

namespace Spiral\Testing\Traits;

use Spiral\Translator\TranslatorInterface;

trait InteractsWithTranslator
{
    final public function getTranslator(): TranslatorInterface
    {
        return $this->getContainer()->get(TranslatorInterface::class);
    }

    /**
     * Switches the locale using Spiral\Translator\Translator::setLocale().
     * TranslatorInterface alone does not provide this method.
     */
    public function withLocale(string $locale): self
    {
        /** @psalm-suppress UndefinedInterfaceMethod Known bug: setLocale() exists only on Spiral\Translator\Translator, another TranslatorInterface fails here */
        $this->getTranslator()->setLocale($locale);

        return $this;
    }
}
