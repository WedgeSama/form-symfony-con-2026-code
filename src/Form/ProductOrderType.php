<?php

namespace App\Form;

use App\Dto\ProductOrder;
use App\Sdk\Dto\Brand;
use App\Sdk\Dto\Product;
use App\Sdk\ProductHttpClient;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfonycasts\DynamicForms\DependentField;
use Symfonycasts\DynamicForms\DynamicFormBuilder;

final class ProductOrderType extends AbstractType
{
    public const WARRANTY_MIN_PRICE = 100.0;

    public function __construct(
        private readonly ProductHttpClient $products,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder = new DynamicFormBuilder($builder);

        $builder->add('brand', EnumType::class, [
            'class' => Brand::class,
            'placeholder' => 'Choose a brand',
            'attr' => ['onchange' => 'this.form.requestSubmit()'],
        ]);

        $builder->addDependent('product', 'brand', function (DependentField $field, ?Brand $brand): void {
            $products = null === $brand ? [] : array_values(array_filter(
                $this->products->all(),
                static fn (Product $product): bool => $product->brand === $brand,
            ));

            $field->add(ChoiceType::class, [
                'choices' => $products,
                'choice_value' => 'id',
                'choice_label' => static fn (Product $product): string => \sprintf('%s (%s)', $product->name, number_format($product->price, 2)),
                'choice_translation_domain' => false,
                'placeholder' => null === $brand ? 'Choose a brand first' : 'Choose a product',
                'disabled' => null === $brand,
                'attr' => ['onchange' => 'this.form.requestSubmit()'],
            ]);
        });

        $builder->addDependent('warrantyYears', 'product', function (DependentField $field, ?Product $product): void {
            if (null === $product || $product->price < self::WARRANTY_MIN_PRICE) {
                return; // The field is not needed: it is not in the form.
            }

            $field->add(ChoiceType::class, [
                'label' => 'Extra warranty',
                'required' => false,
                'placeholder' => 'No extra warranty',
                'choices' => ['1 year' => 1, '2 years' => 2, '3 years' => 3],
                'help' => \sprintf('Available because "%s" costs %s or more.', $product->name, number_format(self::WARRANTY_MIN_PRICE)),
            ]);
        });

        $builder->add('save', SubmitType::class, [
            'attr' => ['value' => 'save', 'data-turbo-frame' => '_top'],
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => ProductOrder::class]);
    }
}
