<?php

namespace App\Controller;

use App\Example\DataDumper;
use App\Form\DtoExampleType;
use App\Sdk\Fake\FakeApiHttpClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DtoTypeController extends AbstractController
{
    #[Route('/examples/dto-type', name: 'example_dto_type')]
    public function __invoke(Request $request, DataDumper $dumper, FakeApiHttpClient $api): Response
    {
        $form = $this->createForm(DtoExampleType::class);
        $before = $dumper->dump($form->getData());

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($form->getData()) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);
            $this->addFlash('http_calls', $api->getRequests());

            return $this->redirectToRoute('example_dto_type');
        }

        return $this->render('example/dto_type.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
            'api' => $api,
        ]);
    }
}
