<?php

namespace App\Tests\Form;

use App\Dto\ProductSearch;
use App\Form\ProductSearchType;
use App\Sdk\Dto\Brand;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Twig\Environment;

final class ProductSearchTypeTest extends KernelTestCase
{
    public function testTheFormHasNoNameAndNoCsrfToken(): void
    {
        $form = $this->createForm();

        self::assertSame('', $form->getName());
        self::assertSame('', $form->getConfig()->getType()->getBlockPrefix());
        self::assertSame(['q', 'max_price', 'brand', 'search'], array_keys($form->all()));
        self::assertSame('GET', $form->getConfig()->getMethod());
    }

    public function testBlockPrefixOptionGivesTheThemeAPrefixWithoutChangingTheName(): void
    {
        $view = $this->createForm()->createView();

        self::assertContains('product_search', $view->vars['block_prefixes']);
        self::assertSame('', $view->vars['name']);
        self::assertSame('', $view->vars['full_name']);
        self::assertNotContains('product_search', $view['q']->vars['block_prefixes']);
    }

    public function testThemeBlockOfTheFormIsUsed(): void
    {
        $html = self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form(form) }}')
            ->render(['form' => $this->createForm()->createView()]);

        self::assertMatchesRegularExpression('/<div [^>]*class="search-form"[^>]*><div id="q-container" class="form-row">/', $html);
    }

    public function testFieldNamesAreTheNamesInTheUrl(): void
    {
        $view = $this->createForm()->createView();

        self::assertSame('q', $view['q']->vars['full_name']);
        self::assertSame('max_price', $view['max_price']->vars['full_name']);
        self::assertSame('brand', $view['brand']->vars['full_name']);
    }

    public function testRenderedFormUsesGetWithoutPrefixOrToken(): void
    {
        $html = self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form(form) }}')
            ->render(['form' => $this->createForm()->createView()]);

        self::assertStringContainsString('method="get"', $html);
        self::assertStringContainsString('name="q"', $html);
        self::assertStringContainsString('name="max_price"', $html);
        self::assertStringNotContainsString('_token', $html);
        self::assertStringNotContainsString('product_search', $html);
    }

    public function testSubmitFillsTheCriteria(): void
    {
        $search = new ProductSearch();
        $form = $this->createForm($search);
        $form->submit(['q' => 'mouse', 'max_price' => '50', 'brand' => 'logitech']);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame('mouse', $search->q);
        self::assertSame(50.0, $search->maxPrice);
        self::assertSame(Brand::Logitech, $search->brand);
    }

    public function testUnknownBrandIsInvalid(): void
    {
        $form = $this->createForm();
        $form->submit(['brand' => 'unknown']);

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('brand')->getErrors());
    }

    public function testMissingFieldsStayEmpty(): void
    {
        $search = new ProductSearch();
        $form = $this->createForm($search);
        $form->submit(['q' => 'mouse']);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertNull($search->brand);
        self::assertNull($search->maxPrice);
    }

    public function testUnknownParametersAreAllowed(): void
    {
        $form = $this->createForm();
        $form->submit(['q' => 'mouse', 'utm_source' => 'newsletter']);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
    }

    public function testNegativePriceIsInvalid(): void
    {
        $form = $this->createForm();
        $form->submit(['max_price' => '-5']);

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('max_price')->getErrors());
    }

    private function createForm(?ProductSearch $search = null): FormInterface
    {
        if (!self::$booted) {
            self::bootKernel();
        }

        return self::getContainer()->get(FormFactoryInterface::class)->create(ProductSearchType::class, $search ?? new ProductSearch());
    }
}
