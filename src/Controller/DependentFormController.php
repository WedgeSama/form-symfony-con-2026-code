<?php

namespace App\Controller;

use App\Dto\ProductOrder;
use App\Example\DataDumper;
use App\Form\ProductOrderType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\SubmitButton;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DependentFormController extends AbstractController
{
    #[Route('/examples/dependent-form', name: 'example_dependent_form')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $order = new ProductOrder();
        $options = ['action' => $this->generateUrl('example_dependent_form')];
        $form = $this->createForm(ProductOrderType::class, $order, $options);
        $before = $dumper->dump($order);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            /** @var SubmitButton $save */
            $save = $form->get('save');

            if (!$save->isClicked()) {
                return $this->render('example/dependent_form.html.twig', [
                    'form' => $this->createForm(ProductOrderType::class, $order, $options),
                    'before' => $before,
                    'after' => null,
                ]);
            }

            if ($form->isValid()) {
                $this->addFlash('form_data', ['before' => $before, 'after' => $dumper->dump($order)]);

                return $this->redirectToRoute('example_dependent_form');
            }
        }

        return $this->render('example/dependent_form.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $form->isSubmitted() ? $dumper->dump($order) : null,
        ]);
    }
}
