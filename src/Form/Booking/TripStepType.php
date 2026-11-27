<?php

namespace App\Form\Booking;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;

final class TripStepType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('destination', ChoiceType::class, [
                'placeholder' => 'Choose a destination',
                'choices' => ['Lisbon' => 'lisbon', 'Prague' => 'prague', 'Reykjavik' => 'reykjavik'],
            ])
            ->add('nights', IntegerType::class)
        ;
    }
}
