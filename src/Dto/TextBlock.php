<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class TextBlock extends Block
{
    #[Assert\NotBlank]
    public ?string $content = null;
}
