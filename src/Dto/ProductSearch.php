<?php

namespace App\Dto;

use App\Sdk\Dto\Brand;
use Symfony\Component\Validator\Constraints as Assert;

final class ProductSearch
{
    public ?string $q = null;

    #[Assert\PositiveOrZero]
    public ?float $maxPrice = null;

    public ?Brand $brand = null;
}
