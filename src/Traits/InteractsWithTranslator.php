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
     * The bound translator must have setLocale($locale), as Spiral\Translator\Translator does.
     * TranslatorInterface does not declare it.
     */
    public function withLocale(string $locale): self
    {
        /** @psalm-suppress UndefinedInterfaceMethod setLocale() is required from the bound translator, see the method docblock */
        $this->getTranslator()->setLocale($locale);

        return $this;
    }
}
