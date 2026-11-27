<?php

namespace App\Controller;

use App\Dto\ColorBlock;
use App\Dto\Page;
use App\Dto\TextBlock;
use App\Example\DataDumper;
use App\Form\PageType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PolymorphicCollectionController extends AbstractController
{
    #[Route('/examples/polymorphic-collection', name: 'example_polymorphic_collection')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $text = new TextBlock();
        $text->content = 'Forms can have blocks of different types.';
        $color = new ColorBlock();
        $color->color = '#c0392b';

        $page = new Page();
        $page->title = 'Polymorphic collection';
        $page->blocks = [$text, $color];

        $form = $this->createForm(PageType::class, $page);
        $before = $dumper->dump($page);

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($page) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

            return $this->redirectToRoute('example_polymorphic_collection');
        }

        return $this->render('example/polymorphic_collection.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
