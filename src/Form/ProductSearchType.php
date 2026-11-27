<?php

namespace App\Form;

use App\Dto\ProductSearch;
use App\Sdk\Dto\Brand;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ProductSearchType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('q', TextType::class, [
                'required' => false,
                'label' => 'Search',
                'attr' => ['placeholder' => 'Keyboard, mouse...'],
            ])
            ->add('max_price', NumberType::class, [
                'required' => false,
                'label' => 'Maximum price',
                'property_path' => 'maxPrice',
            ])
            ->add('brand', EnumType::class, [
                'class' => Brand::class,
                'required' => false,
                'placeholder' => 'All brands',
            ])
            ->add('search', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ProductSearch::class,
            'method' => 'GET',
            'csrf_protection' => false,
            'allow_extra_fields' => true,
            'block_prefix' => 'product_search',
        ]);
    }

    public function getBlockPrefix(): string
    {
        return '';
    }
}
