<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Example\DataDumper;
use App\Form\ContactNoticeType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NoticeController extends AbstractController
{
    #[Route('/examples/notice', name: 'example_notice')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $form = $this->createForm(ContactNoticeType::class, new Contact());
        $before = $dumper->dump($form->getData());

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($form->getData()) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

            return $this->redirectToRoute('example_notice');
        }

        return $this->render('example/notice.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
