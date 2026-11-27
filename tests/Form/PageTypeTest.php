<?php

namespace App\Tests\Form;

use App\Dto\ColorBlock;
use App\Dto\Page;
use App\Dto\TextBlock;
use App\Form\ColorBlockType;
use App\Form\PageType;
use App\Form\TextBlockType;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Twig\Environment;

final class PageTypeTest extends KernelTestCase
{
    public function testEachEntryHasTheTypeOfItsBlock(): void
    {
        $form = $this->createForm($this->page());

        self::assertInstanceOf(TextBlockType::class, $form->get('blocks')->get('0')->getConfig()->getType()->getInnerType());
        self::assertInstanceOf(ColorBlockType::class, $form->get('blocks')->get('1')->getConfig()->getType()->getInnerType());
        self::assertSame(TextBlock::class, $form->get('blocks')->get('0')->getConfig()->getDataClass());
        self::assertSame(ColorBlock::class, $form->get('blocks')->get('1')->getConfig()->getDataClass());
    }

    public function testEntryOptionsAreGivenByName(): void
    {
        $view = $this->createForm($this->page())->createView();

        self::assertSame('Text block', $view['blocks'][0]->vars['label']);
        self::assertSame('Color block', $view['blocks'][1]->vars['label']);
        self::assertContains('block_entry', $view['blocks'][0]->vars['block_prefixes']);
    }

    public function testSubmitKeepsTheTypeOfTheEntries(): void
    {
        $page = $this->page();
        $form = $this->createForm($page);
        $form->submit([
            'title' => 'Page',
            'blocks' => [
                0 => ['type' => 'text', 'content' => 'Changed'],
                1 => ['type' => 'color', 'color' => '#00ff00'],
            ],
        ]);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertContainsOnlyInstancesOf(TextBlock::class, [$page->blocks[0]]);
        self::assertContainsOnlyInstancesOf(ColorBlock::class, [$page->blocks[1]]);
        self::assertSame('Changed', $page->blocks[0]->content);
        self::assertSame('#00ff00', $page->blocks[1]->color);
    }

    public function testAnAddedEntryGetsItsTypeFromTheSubmittedData(): void
    {
        $page = $this->page();
        $form = $this->createForm($page);
        $form->submit([
            'title' => 'Page',
            'blocks' => [
                0 => ['type' => 'text', 'content' => 'Hello'],
                1 => ['type' => 'color', 'color' => '#c0392b'],
                2 => ['type' => 'color', 'color' => '#0000ff'],
                3 => ['type' => 'text', 'content' => 'The end'],
            ],
        ]);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame(
            [TextBlock::class, ColorBlock::class, ColorBlock::class, TextBlock::class],
            array_map(static fn (object $block): string => $block::class, $page->blocks),
        );
        self::assertSame('#0000ff', $page->blocks[2]->color);
    }

    public function testRemovedEntriesAreRenumbered(): void
    {
        $page = $this->page();
        $form = $this->createForm($page);
        $form->submit([
            'title' => 'Page',
            'blocks' => [1 => ['type' => 'color', 'color' => '#c0392b']],
        ]);

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertTrue(array_is_list($page->blocks));
        self::assertCount(1, $page->blocks);
        self::assertInstanceOf(ColorBlock::class, $page->blocks[0]);
    }

    public function testErrorsAreOnTheFieldsOfTheEntry(): void
    {
        $form = $this->createForm($this->page());
        $form->submit([
            'title' => 'Page',
            'blocks' => [
                0 => ['type' => 'text', 'content' => ''],
                1 => ['type' => 'color', 'color' => 'red'],
            ],
        ]);

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('blocks')->get('0')->get('content')->getErrors());
        self::assertCount(1, $form->get('blocks')->get('1')->get('color')->getErrors());
        self::assertSame('This value is not a valid HTML5 color.', $form->get('blocks')->get('1')->get('color')->getErrors()[0]->getMessage());
    }

    public function testAtLeastOneBlock(): void
    {
        $form = $this->createForm($this->page());
        $form->submit(['title' => 'Page', 'blocks' => []]);

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('blocks')->getErrors());
    }

    public function testUnknownTypeInTheSubmittedDataIsRefused(): void
    {
        $this->expectException(InvalidOptionsException::class);
        $this->expectExceptionMessage('must return a key of the "entry_types" option, but it returned "video"');

        $this->createForm($this->page())->submit([
            'title' => 'Page',
            'blocks' => [0 => ['type' => 'text', 'content' => 'a'], 1 => ['type' => 'color', 'color' => '#c0392b'], 2 => ['type' => 'video']],
        ]);
    }

    public function testThereIsAPrototypeForEachType(): void
    {
        $view = $this->createForm($this->page())->createView();

        self::assertSame(['text', 'color'], array_keys($view['blocks']->vars['prototypes']));
        self::assertSame('text', $view['blocks']->vars['prototypes']['text']['type']->vars['value']);
        self::assertSame('color', $view['blocks']->vars['prototypes']['color']['type']->vars['value']);
        self::assertSame('#3366cc', $view['blocks']->vars['prototypes']['color']['color']->vars['value']);
        self::assertSame('', $view['blocks']->vars['prototypes']['text']['content']->vars['value']);
    }

    public function testWidgetRendersThePrototypesAndTheButtons(): void
    {
        $html = $this->twig($this->createForm($this->page()));

        self::assertStringContainsString('data-controller="polymorphic-collection collection-remove"', $html);
        self::assertStringContainsString('data-polymorphic-collection-next-value="2"', $html);
        self::assertStringContainsString('data-prototype-text="', $html);
        self::assertStringContainsString('data-prototype-color="', $html);
        self::assertStringContainsString('name=&quot;page[blocks][__name__][content]&quot;', $html);
        self::assertStringContainsString('name=&quot;page[blocks][__name__][color]&quot;', $html);
        self::assertStringContainsString('type=&quot;color&quot;', $html);
        self::assertStringContainsString('value=&quot;#3366cc&quot;', $html);
        self::assertStringContainsString('data-polymorphic-collection-type-param="text"', $html);
        self::assertStringContainsString('data-polymorphic-collection-type-param="color"', $html);
        self::assertStringContainsString('Add color', $html);
        self::assertSame(2, substr_count($html, 'data-action="collection-remove#remove"'));
        self::assertStringContainsString('data-polymorphic-collection-target="entries"', $html);
    }

    private function page(): Page
    {
        $text = new TextBlock();
        $text->content = 'Hello';
        $color = new ColorBlock();
        $color->color = '#c0392b';

        $page = new Page();
        $page->title = 'Page';
        $page->blocks = [$text, $color];

        return $page;
    }

    private function createForm(Page $page): FormInterface
    {
        if (!self::$booted) {
            self::bootKernel();
        }

        return self::getContainer()->get(FormFactoryInterface::class)->createNamed('page', PageType::class, $page, ['csrf_protection' => false]);
    }

    private function twig(FormInterface $form): string
    {
        return self::getContainer()->get(Environment::class)
            ->createTemplate('{{ form_widget(form.blocks) }}')
            ->render(['form' => $form->createView()]);
    }
}
