<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class Booking
{
    public string $currentStep = 'traveler';

    #[Assert\NotBlank(groups: ['traveler'])]
    #[Assert\Length(min: 2, max: 50, groups: ['traveler'])]
    public ?string $name = null;

    #[Assert\NotBlank(groups: ['traveler'])]
    #[Assert\Email(groups: ['traveler'])]
    public ?string $email = null;

    #[Assert\NotBlank(groups: ['trip'])]
    public ?string $destination = null;

    #[Assert\NotNull(groups: ['trip'])]
    #[Assert\Range(min: 1, max: 30, groups: ['trip'])]
    public ?int $nights = 3;

    #[Assert\IsTrue(message: 'You must accept the terms.', groups: ['confirm'])]
    public bool $acceptTerms = false;
}
