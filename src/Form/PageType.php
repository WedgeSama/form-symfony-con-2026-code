<?php

namespace App\Form;

use App\Dto\ColorBlock;
use App\Dto\Page;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PolymorphicCollectionType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class PageType extends AbstractType
{
    public function __construct(
        private readonly BlockEntryTypeProvider $entryTypeProvider,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $newColorBlock = new ColorBlock();
        $newColorBlock->color = '#3366cc';

        $builder
            ->add('title')
            ->add('blocks', PolymorphicCollectionType::class, [
                'entry_types' => [
                    BlockEntryTypeProvider::TEXT => TextBlockType::class,
                    BlockEntryTypeProvider::COLOR => ColorBlockType::class,
                ],
                'entry_type_provider' => $this->entryTypeProvider,
                'entry_options' => [
                    BlockEntryTypeProvider::TEXT => ['label' => 'Text block', 'block_prefix' => 'block_entry'],
                    BlockEntryTypeProvider::COLOR => ['label' => 'Color block', 'block_prefix' => 'block_entry'],
                ],
                'prototype_data' => [BlockEntryTypeProvider::COLOR => $newColorBlock],
                'allow_add' => true,
                'allow_delete' => true,
                'keep_as_list' => true,
                'label' => 'Blocks',
                'error_bubbling' => false,
            ])
            ->add('save', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Page::class]);
    }
}
