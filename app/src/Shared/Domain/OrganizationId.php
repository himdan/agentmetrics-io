<?php

namespace App\Shared\Domain;

use Symfony\Component\Uid\UuidV7;

class OrganizationId
{
    public function __construct(public readonly UuidV7 $value)
    {
    }

    public static function fromString(string $uuid): self
    {
        return new self(new UuidV7($uuid));
    }

    public function equals(self $other): bool
    {
        return $this->value->equals($other->value);
    }

    public function __toString(): string
    {
        return $this->value->toRfc4122();
    }
}
