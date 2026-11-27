<?php

namespace App\Dto;

use Symfony\Component\Form\Attribute\AsFormType;
use Symfony\Component\Form\Attribute\FormField;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Validator\Constraints as Assert;

#[AsFormType]
final class Registration
{
    #[FormField]
    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 50)]
    public ?string $name = null;

    #[FormField(EmailType::class, ['help' => 'We send the confirmation to this address.'])]
    #[Assert\NotBlank]
    #[Assert\Email]
    public ?string $email = null;

    #[FormField(options: ['label' => 'Number of seats'])]
    #[Assert\Range(min: 1, max: 10)]
    public int $seats = 1;

    #[FormField]
    public Plan $plan = Plan::Free;

    #[FormField(name: 'terms', options: ['label' => 'I accept the terms'])]
    #[Assert\IsTrue(message: 'You must accept the terms.')]
    public bool $acceptTerms = false;
}
