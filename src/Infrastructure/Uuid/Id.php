<?php

namespace Modular\Infrastructure\Uuid;

use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

class Id implements \JsonSerializable
{
    private UuidInterface $uuid;

    public function __construct(?UuidInterface $uuid = null)
    {
        $this->uuid = $uuid ?? Uuid::uuid7();
    }

    public function __toString(): string
    {
        return $this->uuid->toString();
    }

    public static function fromString(string $uuidString): self
    {
        return new self(Uuid::fromString($uuidString));
    }

    public function toString(): string
    {
        return $this->uuid->toString();
    }

    public function equals(Id $id): bool
    {
        return $this->toString() === $id->toString();
    }

    public function jsonSerialize(): string
    {
        return $this->uuid->toString();
    }
}
