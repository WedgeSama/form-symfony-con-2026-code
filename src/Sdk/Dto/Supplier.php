<?php

namespace App\Sdk\Dto;

final class Supplier implements \Stringable
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $country,
    ) {
    }

    public function __toString(): string
    {
        return $this->name;
    }
}
