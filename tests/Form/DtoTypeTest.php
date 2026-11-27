<?php

namespace App\Tests\Form;

use App\Form\DtoType;
use App\Sdk\Dto\Brand;
use App\Sdk\Dto\Product;
use App\Sdk\Dto\Supplier;
use App\Sdk\Fake\FakeApiHttpClient;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Exception\MissingOptionsException;

final class DtoTypeTest extends KernelTestCase
{
    public function testDtoClassIsRequired(): void
    {
        $this->expectException(MissingOptionsException::class);
        $this->expectExceptionMessage('dto_class');

        $this->createForm(['product' => []]);
    }

    public function testDtoClassMustHaveAClient(): void
    {
        $this->expectException(InvalidOptionsException::class);
        $this->expectExceptionMessage('The SDK has no HTTP client for the DTO class "stdClass". The DTO classes with a client are: "App\Sdk\Dto\Product", "App\Sdk\Dto\Supplier".');

        $this->createForm(['product' => ['dto_class' => \stdClass::class]]);
    }

    public function testChoicesComeFromTheHttpClient(): void
    {
        $form = $this->createForm(['product' => ['dto_class' => Product::class, 'choice_label' => 'name']]);
        $choices = $form->createView()['product']->vars['choices'];

        self::assertCount(5, $choices);
        self::assertSame('2', $choices[1]->value);
        self::assertSame('Wireless mouse', $choices[1]->label);
        self::assertSame(['GET /products'], $this->api()->getRequests());
    }

    public function testLabelIsTheStringRepresentationOfTheDtoByDefault(): void
    {
        $choices = $this->createForm(['product' => ['dto_class' => Product::class]])->createView()['product']->vars['choices'];

        self::assertSame('Webcam', $choices[4]->label);
    }

    public function testFieldsOfTheSameDtoClassMakeOneHttpCall(): void
    {
        $form = $this->createForm([
            'main' => ['dto_class' => Product::class],
            'other' => ['dto_class' => Product::class],
            'supplier' => ['dto_class' => Supplier::class],
        ]);
        $form->createView();

        self::assertSame(['GET /products', 'GET /suppliers'], $this->api()->getRequests());
    }

    public function testSubmitLoadsOnlyTheSubmittedDto(): void
    {
        $form = $this->createForm(['product' => ['dto_class' => Product::class]]);
        $form->submit(['product' => '2']);

        self::assertTrue($form->isValid());
        self::assertInstanceOf(Product::class, $form->get('product')->getData());
        self::assertSame('Wireless mouse', $form->get('product')->getData()->name);
        self::assertSame(['GET /products?ids=2'], $this->api()->getRequests());
    }

    public function testUnknownIdIsInvalid(): void
    {
        $form = $this->createForm(['product' => ['dto_class' => Product::class]]);
        $form->submit(['product' => '99']);

        self::assertFalse($form->isValid());
        self::assertNull($form->get('product')->getData());
    }

    public function testMultipleChoices(): void
    {
        $form = $this->createForm(['suppliers' => ['dto_class' => Supplier::class, 'multiple' => true]]);
        $form->submit(['suppliers' => ['1', '3']]);

        self::assertTrue($form->isValid());
        self::assertSame(['Northwind', 'Globex'], array_map(static fn (Supplier $supplier): string => $supplier->name, $form->get('suppliers')->getData()));
        self::assertSame(['GET /suppliers?ids=1,3'], array_unique($this->api()->getRequests()));
    }

    public function testInitialDataIsConvertedWithoutHttpCall(): void
    {
        $form = $this->createForm(['product' => ['dto_class' => Product::class]], ['product' => new Product(2, 'Wireless mouse', Brand::Logitech, 29.5)]);

        self::assertSame('2', $form->get('product')->getViewData());
        self::assertSame([], $this->api()->getRequests());
    }

    public function testChoiceValueCanBeChanged(): void
    {
        $form = $this->createForm(['product' => ['dto_class' => Product::class, 'choice_value' => 'name']]);
        $choices = $form->createView()['product']->vars['choices'];

        self::assertSame('Mechanical keyboard', $choices[0]->value);
    }

    public function testLoadersAreForgottenOnReset(): void
    {
        $this->createForm(['product' => ['dto_class' => Product::class]])->createView();
        self::getContainer()->get(DtoType::class)->reset();
        $this->createForm(['product' => ['dto_class' => Product::class]])->createView();

        self::assertSame(['GET /products', 'GET /products'], $this->api()->getRequests());
    }

    /**
     * @param array<string, array<string, mixed>> $fields Options of the DtoType fields
     * @param array<string, mixed>                $data
     */
    private function createForm(array $fields, array $data = []): FormInterface
    {
        if (!self::$booted) {
            self::bootKernel();
        }

        $builder = self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, $data, ['csrf_protection' => false]);

        foreach ($fields as $name => $options) {
            $builder->add($name, DtoType::class, $options);
        }

        return $builder->getForm();
    }

    private function api(): FakeApiHttpClient
    {
        return self::getContainer()->get(FakeApiHttpClient::class);
    }
}
