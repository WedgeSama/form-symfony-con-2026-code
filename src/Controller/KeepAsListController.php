<?php

namespace App\Controller;

use App\Example\DataDumper;
use App\Form\KeepAsListExampleType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class KeepAsListController extends AbstractController
{
    private const TAGS = ['php', 'symfony', 'forms', 'twig'];

    #[Route('/examples/keep-as-list', name: 'example_keep_as_list')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $form = $this->createForm(KeepAsListExampleType::class, ['without' => self::TAGS, 'with' => self::TAGS]);
        $before = $dumper->dump($form->getData());

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($form->getData()) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);
            $this->addFlash('keys', array_map(
                static fn (array $entries): array => [
                    'keys' => array_keys($entries),
                    'is_list' => array_is_list($entries),
                    'json' => json_encode($entries, \JSON_THROW_ON_ERROR),
                ],
                $form->getData(),
            ));

            return $this->redirectToRoute('example_keep_as_list');
        }

        return $this->render('example/keep_as_list.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
        ]);
    }
}
