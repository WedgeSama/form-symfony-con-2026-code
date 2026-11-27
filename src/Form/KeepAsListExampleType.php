<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

final class KeepAsListExampleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $common = [
            'entry_type' => TextType::class,
            'entry_options' => ['label' => false, 'block_prefix' => 'removable_entry'],
            'allow_delete' => true,
            'prototype' => false,
            'attr' => ['data-controller' => 'collection-remove'],
        ];

        $builder
            ->add('without', CollectionType::class, $common + [
                'label' => 'keep_as_list: false (the default)',
                'keep_as_list' => false,
            ])
            ->add('with', CollectionType::class, $common + [
                'label' => 'keep_as_list: true',
                'keep_as_list' => true,
            ])
            ->add('save', SubmitType::class)
        ;
    }
}
