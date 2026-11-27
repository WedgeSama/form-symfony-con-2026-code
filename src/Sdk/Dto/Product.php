<?php

namespace App\Sdk\Dto;

final class Product implements \Stringable
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly Brand $brand,
        public readonly float $price,
    ) {
    }

    public function __toString(): string
    {
        return $this->name;
    }
}
