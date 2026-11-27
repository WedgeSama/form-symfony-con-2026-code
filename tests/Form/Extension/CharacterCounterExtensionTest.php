<?php

namespace App\Tests\Form\Extension;

use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\SearchType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Exception\UndefinedOptionsException;
use Symfony\Component\Validator\Constraints\Length;
use Twig\Environment;

final class CharacterCounterExtensionTest extends KernelTestCase
{
    public function testCounterIsEnabledByDefaultButHiddenWithoutLimit(): void
    {
        $view = $this->createView(TextType::class, []);

        self::assertFalse($view->vars['counter']);
        self::assertArrayNotHasKey('minlength', $view->vars['attr']);
        self::assertStringNotContainsString('char-counter', $this->render(TextType::class, []));
    }

    public function testViewVariables(): void
    {
        $view = $this->createView(TextType::class, ['counter_options' => ['min' => 3, 'max' => 10]], 'hello');

        self::assertTrue($view->vars['counter']);
        self::assertSame(3, $view->vars['counter_min']);
        self::assertSame(10, $view->vars['counter_max']);
        self::assertSame(5, $view->vars['counter_length']);
        self::assertSame('valid', $view->vars['counter_state']);
    }

    #[DataProvider('provideStates')]
    public function testState(?int $min, ?int $max, string $value, string $expected): void
    {
        $view = $this->createView(TextType::class, ['counter_options' => ['min' => $min, 'max' => $max, 'html_attributes' => false]], $value);

        self::assertSame($expected, $view->vars['counter_state']);
    }

    public static function provideStates(): iterable
    {
        yield 'max only' => [null, 10, 'hello', 'neutral'];
        yield 'max only, too long' => [null, 3, 'hello', 'long'];
        yield 'min not reached' => [10, null, 'hello', 'short'];
        yield 'min reached' => [5, null, 'hello', 'valid'];
        yield 'both, in range' => [3, 10, 'hello', 'valid'];
        yield 'both, too long' => [3, 4, 'hello', 'long'];
        yield 'characters, not bytes' => [3, 3, 'é😀€', 'valid'];
    }

    public function testHtmlAttributes(): void
    {
        $view = $this->createView(TextType::class, ['counter_options' => ['min' => 3, 'max' => 10]]);

        self::assertSame(3, $view->vars['attr']['minlength']);
        self::assertSame(10, $view->vars['attr']['maxlength']);
    }

    public function testHtmlAttributesCanBeDisabled(): void
    {
        $view = $this->createView(TextType::class, ['counter_options' => ['min' => 3, 'max' => 10, 'html_attributes' => false]]);

        self::assertArrayNotHasKey('minlength', $view->vars['attr']);
        self::assertArrayNotHasKey('maxlength', $view->vars['attr']);
        self::assertTrue($view->vars['counter']);
    }

    public function testAttrOptionWins(): void
    {
        $view = $this->createView(TextType::class, ['attr' => ['maxlength' => 50], 'counter_options' => ['max' => 10]]);

        self::assertSame(50, $view->vars['attr']['maxlength']);
    }

    public function testDisabledCounterDoesNothing(): void
    {
        $view = $this->createView(TextType::class, ['counter' => false, 'counter_options' => ['max' => 10]]);

        self::assertFalse($view->vars['counter']);
        self::assertArrayNotHasKey('maxlength', $view->vars['attr']);
    }

    #[DataProvider('provideTypes')]
    public function testItWorksOnTheTypesThatExtendTextType(string $type): void
    {
        self::assertTrue($this->createView($type, ['counter_options' => ['max' => 10]])->vars['counter']);
    }

    public static function provideTypes(): iterable
    {
        yield 'textarea' => [TextareaType::class];
        yield 'email' => [EmailType::class];
    }

    #[DataProvider('provideInvalidOptions')]
    public function testInvalidCounterOptions(array $counterOptions): void
    {
        $this->expectException(InvalidOptionsException::class);

        $this->createView(TextType::class, ['counter_options' => $counterOptions]);
    }

    public static function provideInvalidOptions(): iterable
    {
        yield 'min below 1' => [['min' => 0]];
        yield 'max below 1' => [['max' => 0]];
        yield 'max lower than min' => [['min' => 10, 'max' => 5]];
        yield 'not an int' => [['max' => '5']];
    }

    public function testUnknownCounterOption(): void
    {
        $this->expectException(UndefinedOptionsException::class);

        $this->createView(TextType::class, ['counter_options' => ['maximum' => 5]]);
    }

    public function testRowRendering(): void
    {
        $html = $this->render(TextType::class, ['counter_options' => ['min' => 3, 'max' => 10]], 'hello');

        self::assertStringContainsString('<div class="char-field" data-controller="character-counter"', $html);
        self::assertStringContainsString('data-character-counter-min-value="3"', $html);
        self::assertStringContainsString('data-character-counter-max-value="10"', $html);
        self::assertStringContainsString('data-character-counter-target="input"', $html);
        self::assertStringContainsString('data-action="input-&gt;character-counter#update"', $html);
        self::assertStringContainsString('minlength="3"', $html);
        self::assertStringContainsString('maxlength="10"', $html);
        self::assertStringContainsString('aria-describedby="form_name_counter"', $html);
        self::assertStringContainsString('<div id="form_name_counter" class="char-counter" data-state="valid" data-character-counter-target="counter">', $html);
        self::assertStringContainsString('<span data-character-counter-target="current">5</span>/10', $html);
        self::assertStringContainsString('(min 3)', $html);
        self::assertStringContainsString('data-character-counter-target="status">Enough characters</span>', $html);
    }

    public function testOnlyMaxIsRenderedAsXOverY(): void
    {
        $html = $this->render(TextareaType::class, ['counter_options' => ['max' => 20]], 'abc');

        self::assertStringContainsString('<span data-character-counter-target="current">3</span>/20', $html);
        self::assertStringNotContainsString('data-character-counter-min-value', $html);
        self::assertStringNotContainsString('char-counter-min', $html);
        self::assertStringContainsString('data-state="neutral"', $html);
    }

    public function testTheTypesThatExtendTextTypeHaveTheCounterToo(): void
    {
        $types = [
            TextareaType::class => '<textarea',
            EmailType::class => 'type="email"',
            TelType::class => 'type="tel"',
            UrlType::class => 'type="url"',
            SearchType::class => 'type="search"',
            PasswordType::class => 'type="password"',
        ];

        foreach ($types as $type => $tag) {
            $html = $this->render($type, ['counter_options' => ['max' => 20]], 'abc');

            self::assertStringContainsString($tag, $html);
            self::assertStringContainsString('data-character-counter-target="input"', $html);
            self::assertStringContainsString('<span data-character-counter-target="current">3</span>/20', $html);
        }
    }

    public function testTypesThatDontExtendTextTypeAreNotWrapped(): void
    {
        $html = $this->render(NumberType::class, []);

        self::assertStringNotContainsString('char-field', $html);
        self::assertStringContainsString('<input type="text"', $html);
    }

    public function testNoWrapperWithoutCounter(): void
    {
        $html = $this->render(TextType::class, []);

        self::assertStringNotContainsString('char-field', $html);
        self::assertStringNotContainsString('character-counter', $html);
    }

    public function testRowKeepsOtherAttributes(): void
    {
        $html = $this->render(TextType::class, [
            'counter_options' => ['max' => 20],
            'row_attr' => ['class' => 'mine', 'data-controller' => 'other'],
            'help' => 'The help',
            'notice' => 'The notice',
        ]);

        self::assertStringContainsString('class="form-row mine" data-controller="other"', $html);
        self::assertSame(1, substr_count($html, 'data-controller="other"'));
        self::assertStringContainsString('aria-describedby="form_name_help form_name_notice form_name_counter"', $html);
    }

    public function testCounterIsBetweenWidgetAndErrors(): void
    {
        $form = $this->createForm(TextType::class, ['counter_options' => ['min' => 3], 'constraints' => [new Length(min: 3)]]);
        $form->submit(['name' => 'a']);
        $html = $this->twig($form);

        $positions = array_map(fn (string $needle) => strpos($html, $needle), ['<input', 'char-counter', 'form-errors']);

        self::assertNotContains(false, $positions);
        $sorted = $positions;
        sort($sorted);
        self::assertSame($sorted, $positions);
        self::assertStringContainsString('data-state="short"', $html);
    }

    private function createForm(string $type, array $options, mixed $data = null): FormInterface
    {
        self::bootKernel();

        return self::getContainer()->get(FormFactoryInterface::class)
            ->createBuilder(FormType::class, ['name' => $data], ['csrf_protection' => false])
            ->add('name', $type, $options)
            ->getForm();
    }

    private function createView(string $type, array $options, mixed $data = null): FormView
    {
        return $this->createForm($type, $options, $data)->createView()['name'];
    }

    private function render(string $type, array $options, mixed $data = null): string
    {
        return $this->twig($this->createForm($type, $options, $data));
    }

    private function twig(FormInterface $form): string
    {
        return self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form_row(form.name) }}')
            ->render(['form' => $form->createView()]);
    }
}
