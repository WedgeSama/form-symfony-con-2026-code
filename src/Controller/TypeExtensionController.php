<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Example\DataDumper;
use App\Form\ContactIconType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TypeExtensionController extends AbstractController
{
    #[Route('/examples/type-extension', name: 'example_type_extension')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $form = $this->createForm(ContactIconType::class, new Contact());
        $before = $dumper->dump($form->getData());

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($form->getData()) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

            return $this->redirectToRoute('example_type_extension');
        }

        return $this->render('example/type_extension.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
