<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class Page
{
    #[Assert\NotBlank]
    public ?string $title = null;

    /** @var list<Block> */
    #[Assert\Count(min: 1, minMessage: 'Add at least one block.')]
    #[Assert\Valid]
    public array $blocks = [];
}
