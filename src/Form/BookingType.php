<?php

namespace App\Form;

use App\Dto\Booking;
use App\Form\Booking\ConfirmStepType;
use App\Form\Booking\TravelerStepType;
use App\Form\Booking\TripStepType;
use Symfony\Component\Form\Flow\AbstractFlowType;
use Symfony\Component\Form\Flow\FormFlowBuilderInterface;
use Symfony\Component\Form\Flow\Type\NavigatorFlowType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class BookingType extends AbstractFlowType
{
    public function buildFormFlow(FormFlowBuilderInterface $builder, array $options): void
    {
        $builder
            ->addStep('traveler', TravelerStepType::class, ['inherit_data' => true])
            ->addStep('trip', TripStepType::class, ['inherit_data' => true])
            ->addStep('confirm', ConfirmStepType::class, ['inherit_data' => true])
            ->add('navigator', NavigatorFlowType::class, ['with_reset' => true])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Booking::class,
            'step_property_path' => 'currentStep',
        ]);
    }
}
