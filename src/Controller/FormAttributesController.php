<?php

namespace App\Controller;

use App\Dto\Registration;
use App\Example\DataDumper;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FormAttributesController extends AbstractController
{
    #[Route('/examples/form-attributes', name: 'example_form_attributes')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $registration = new Registration();
        $form = $this->createForm(Registration::class, $registration);
        $before = $dumper->dump($registration);

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($registration) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

            return $this->redirectToRoute('example_form_attributes');
        }

        return $this->render('example/form_attributes.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
            'fields' => array_map(
                static fn (FormInterface $field): string => $field->getConfig()->getType()->getInnerType()::class,
                iterator_to_array($form),
            ),
        ]);
    }
}
