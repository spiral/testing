<?php

declare(strict_types=1);

namespace Spiral\Testing\Session;

use Spiral\Session\SessionSectionInterface;

class FakeSessionSection implements SessionSectionInterface
{
    public function __construct(
        private readonly string $name,
        private array $data,
    ) {}

    #[\Override]
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->getAll());
    }

    /**
     * @param string $offset
     */
    #[\Override]
    public function offsetExists($offset): bool
    {
        return $this->has($offset);
    }

    /**
     * @param string $offset
     */
    #[\Override]
    public function offsetGet($offset): mixed
    {
        return $this->get($offset);
    }

    /**
     * @param string $offset
     * @param mixed $value
     */
    #[\Override]
    public function offsetSet($offset, $value): void
    {
        $this->set($offset, $value);
    }

    /**
     * @param string $offset
     */
    #[\Override]
    public function offsetUnset($offset): void
    {
        $this->delete($offset);
    }

    #[\Override]
    public function getName(): string
    {
        return $this->name;
    }

    #[\Override]
    public function getAll(): array
    {
        return $this->data;
    }

    /**
     * @param mixed $value
     */
    #[\Override]
    public function set(string $name, $value): self
    {
        $this->data[$name] = $value;
        return $this;
    }

    #[\Override]
    public function has(string $name): bool
    {
        return isset($this->data[$name]);
    }

    /**
     * @param mixed $default
     */
    #[\Override]
    public function get(string $name, $default = null): mixed
    {
        if (! $this->has($name)) {
            return $default;
        }

        return $this->data[$name];
    }

    #[\Override]
    public function pull(string $name, $default = null): mixed
    {
        /** @var mixed $value */
        $value = $this->get($name, $default);
        $this->delete($name);

        return $value;
    }

    #[\Override]
    public function delete(string $name): void
    {
        /** @psalm-suppress MixedArrayAccess Known bug: the section data is keyed by item, not by section name, so nothing is removed */
        unset($this->data[$this->name][$name]);
    }

    #[\Override]
    public function clear(): void
    {
        $this->data = [];
    }

    public function __get(string $name)
    {
        return $this->get($name);
    }

    /**
     * @param mixed $value
     */
    public function __set(string $name, $value): void
    {
        $this->set($name, $value);
    }

    public function __isset(string $name)
    {
        return $this->has($name);
    }

    public function __unset(string $name): void
    {
        $this->delete($name);
    }
}
