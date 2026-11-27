<?php

namespace App\Controller;

use App\Example\DataDumper;
use App\Form\CounterExampleType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CharacterCounterController extends AbstractController
{
    #[Route('/examples/character-counter', name: 'example_character_counter')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $form = $this->createForm(CounterExampleType::class);
        $before = $dumper->dump($form->getData());

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($form->getData()) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

            return $this->redirectToRoute('example_character_counter');
        }

        return $this->render('example/character_counter.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
