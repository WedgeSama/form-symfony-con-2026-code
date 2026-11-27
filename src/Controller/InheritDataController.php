<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Example\DataDumper;
use App\Form\ContactAddressType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class InheritDataController extends AbstractController
{
    #[Route('/examples/inherit-data', name: 'example_inherit_data')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $form = $this->createForm(ContactAddressType::class, new Contact());
        $before = $dumper->dump($form->getData());

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($form->getData()) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

            return $this->redirectToRoute('example_inherit_data');
        }

        return $this->render('example/inherit_data.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
