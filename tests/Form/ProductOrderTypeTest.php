<?php

namespace App\Tests\Form;

use App\Dto\ProductOrder;
use App\Form\ProductOrderType;
use App\Sdk\Dto\Brand;
use App\Sdk\Dto\Product;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;

final class ProductOrderTypeTest extends KernelTestCase
{
    public function testNewOrderHasNothingToChoose(): void
    {
        $view = $this->createForm(new ProductOrder())->createView();

        self::assertTrue($view['product']->vars['disabled']);
        self::assertSame([], $view['product']->vars['choices']);
        self::assertSame('Choose a brand first', $view['product']->vars['placeholder']);
        self::assertArrayNotHasKey('warrantyYears', $view->children);
    }

    public function testProductsAreThoseOfTheBrandOfTheData(): void
    {
        $order = new ProductOrder();
        $order->brand = Brand::Logitech;
        $view = $this->createForm($order)->createView();

        self::assertFalse($view['product']->vars['disabled']);
        self::assertSame(['2', '5'], array_map(static fn ($choice): string => $choice->value, $view['product']->vars['choices']));
        self::assertSame('Wireless mouse (29.50)', $view['product']->vars['choices'][0]->label);
    }

    public function testWarrantyOnlyExistsForAnExpensiveProduct(): void
    {
        $cheap = new ProductOrder();
        $cheap->brand = Brand::Keychron;
        $cheap->product = new Product(1, 'Mechanical keyboard', Brand::Keychron, 89.9);

        $expensive = new ProductOrder();
        $expensive->brand = Brand::Dell;
        $expensive->product = new Product(4, '27 inch monitor', Brand::Dell, 259.0);

        self::assertFalse($this->createForm($cheap)->has('warrantyYears'));
        self::assertTrue($this->createForm($expensive)->has('warrantyYears'));
        self::assertStringContainsString('"27 inch monitor" costs 100 or more', $this->createForm($expensive)->createView()['warrantyYears']->vars['help']);
    }

    public function testSubmitBuildsTheFieldsFromTheSubmittedValues(): void
    {
        $order = new ProductOrder();
        $form = $this->createForm($order);
        $form->submit(['brand' => 'dell', 'product' => '4', 'warrantyYears' => '2']);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame(Brand::Dell, $order->brand);
        self::assertSame(4, $order->product->id);
        self::assertSame(2, $order->warrantyYears);
    }

    public function testNoWarrantyFieldForACheapProduct(): void
    {
        $order = new ProductOrder();
        $form = $this->createForm($order);
        $form->submit(['brand' => 'keychron', 'product' => '1']);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertFalse($form->has('warrantyYears'));
        self::assertNull($order->warrantyYears);
    }

    public function testProductOfAnotherBrandMakesTheFormInvalidWithoutAnErrorOnTheField(): void
    {
        $order = new ProductOrder();
        $form = $this->createForm($order);
        $form->submit(['brand' => 'dell', 'product' => '2']);

        self::assertFalse($form->isValid());
        self::assertCount(0, $form->get('product')->getErrors());
        self::assertCount(1, $form->get('__dynamic_error')->getErrors());
        self::assertNull($order->product);
    }

    public function testChangingTheBrandOfAnOrder(): void
    {
        $order = new ProductOrder();
        $order->brand = Brand::Dell;
        $order->product = new Product(4, '27 inch monitor', Brand::Dell, 259.0);
        $form = $this->createForm($order);
        $form->submit(['brand' => 'anker', 'product' => '3']);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame(Brand::Anker, $order->brand);
        self::assertSame(3, $order->product->id);
        self::assertFalse($form->has('warrantyYears'));
    }

    public function testWithoutBrandNothingIsValid(): void
    {
        $form = $this->createForm(new ProductOrder());
        $form->submit(['brand' => '']);

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('brand')->getErrors());
        self::assertCount(1, $form->get('product')->getErrors());
    }

    public function testFieldsOfTheFormAndAutoSubmitAttributes(): void
    {
        $view = $this->createForm(new ProductOrder())->createView();

        self::assertSame('this.form.requestSubmit()', $view['brand']->vars['attr']['onchange']);
        self::assertSame('this.form.requestSubmit()', $view['product']->vars['attr']['onchange']);
        self::assertSame('save', $view['save']->vars['attr']['value']);
        self::assertSame('_top', $view['save']->vars['attr']['data-turbo-frame']);
    }

    private function createForm(ProductOrder $order, array $options = []): FormInterface
    {
        if (!self::$booted) {
            self::bootKernel();
        }

        return self::getContainer()->get(FormFactoryInterface::class)->create(ProductOrderType::class, $order, $options + ['csrf_protection' => false]);
    }
}
