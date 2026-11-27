<?php

namespace App\Controller;

use App\Entity\Customer;
use App\Example\DataDumper;
use App\Form\CustomerType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmbeddableController extends AbstractController
{
    #[Route('/examples/embeddable', name: 'example_embeddable')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $form = $this->createForm(CustomerType::class, new Customer());
        $before = $dumper->dump($form->getData());

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($form->getData()) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

            return $this->redirectToRoute('example_embeddable');
        }

        return $this->render('example/embeddable.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
