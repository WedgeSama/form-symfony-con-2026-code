<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Example\DataDumper;
use App\Form\ContactType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    #[Route('/examples/data-transformer', name: 'example_data_transformer')]
    public function __invoke(Request $request, EntityManagerInterface $entityManager, DataDumper $dumper): Response
    {
        $contact = new Contact()
        ->setPhone('+33699887766');
        $form = $this->createForm(ContactType::class, $contact);
        $before = $dumper->dump($form->getData());

        $form->handleRequest($request);
        $after = null;

        if ($form->isSubmitted()) {
            $after = $dumper->dump($form->getData());

            if ($form->isValid()) {
                $entityManager->persist($contact);
                $entityManager->flush();
                $this->addFlash('success', \sprintf('Contact saved with phone %s.', $contact->getPhone()));
                $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

                return $this->redirectToRoute('example_data_transformer');
            }
        }

        return $this->render('example/data_transformer.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
