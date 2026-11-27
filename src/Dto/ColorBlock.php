<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class ColorBlock extends Block
{
    #[Assert\NotBlank]
    public ?string $color = null;
}
