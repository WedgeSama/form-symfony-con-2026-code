<?php

namespace App\Controller;

use App\Entity\Article;
use App\Example\DataDumper;
use App\Form\ArticleType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmbeddedFormController extends AbstractController
{
    #[Route('/examples/embedded-form', name: 'example_embedded_form')]
    public function __invoke(Request $request, EntityManagerInterface $entityManager, DataDumper $dumper): Response
    {
        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $before = $dumper->dump($article);

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($article) : null;

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($article);
            $entityManager->flush();
            $this->addFlash('success', \sprintf('Article "%s" saved, with its new author.', $article->getTitle()));
            $this->addFlash('form_data', ['before' => $before, 'after' => $after]);

            return $this->redirectToRoute('example_embedded_form');
        }

        return $this->render('example/embedded_form.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
            'articles' => $entityManager->getRepository(Article::class)->findBy([], ['id' => 'DESC'], 5),
        ]);
    }
}
