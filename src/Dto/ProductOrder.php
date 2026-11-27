<?php

namespace App\Dto;

use App\Sdk\Dto\Brand;
use App\Sdk\Dto\Product;
use Symfony\Component\Validator\Constraints as Assert;

final class ProductOrder
{
    #[Assert\NotNull(message: 'Choose a brand.')]
    public ?Brand $brand = null;

    #[Assert\NotNull(message: 'Choose a product.')]
    public ?Product $product = null;

    public ?int $warrantyYears = null;
}
