<?php

namespace App\Form;

use App\Entity\Address;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class AddressEmbeddedType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'inherit_data' => false,
            'data_class' => Address::class,
        ]);
    }

    public function getParent(): string
    {
        return AddressType::class;
    }
}
