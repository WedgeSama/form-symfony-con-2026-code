<?php

namespace App\Form;

use App\Sdk\Dto\Product;
use App\Sdk\Dto\Supplier;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Count;
use Symfony\Component\Validator\Constraints\NotBlank;

final class DtoExampleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('product', DtoType::class, [
                'dto_class' => Product::class,
                'choice_label' => 'name',
                'placeholder' => 'Choose a product',
                'constraints' => [new NotBlank()],
            ])
            ->add('suppliers', DtoType::class, [
                'dto_class' => Supplier::class,
                'choice_label' => static fn (Supplier $supplier): string => \sprintf('%s (%s)', $supplier->name, $supplier->country),
                'multiple' => true,
                'help' => 'Hold Ctrl or Cmd to choose several suppliers.',
                'constraints' => [new Count(min: 1)],
            ])
            ->add('save', SubmitType::class)
        ;
    }
}
