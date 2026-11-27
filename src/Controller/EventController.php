<?php

namespace App\Controller;

use App\Entity\Event;
use App\Example\DataDumper;
use App\Form\EventType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EventController extends AbstractController
{
    #[Route('/examples/type-guesser', name: 'example_type_guesser')]
    public function __invoke(Request $request, EntityManagerInterface $entityManager, DataDumper $dumper): Response
    {
        $event = new Event();
        $form = $this->createForm(EventType::class, $event);
        $before = $dumper->dump($form->getData());

        $form->handleRequest($request);
        $after = null;

        if ($form->isSubmitted()) {
            $after = $dumper->dump($form->getData());

            if ($form->isValid()) {
                $entityManager->persist($event);
                $entityManager->flush();
                $this->addFlash('success', 'Event saved.');
                $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

                return $this->redirectToRoute('example_type_guesser');
            }
        }

        return $this->render('example/type_guesser.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
