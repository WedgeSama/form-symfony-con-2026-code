<?php

namespace App\Controller;

use App\Dto\ProductSearch;
use App\Example\DataDumper;
use App\Form\ProductSearchType;
use App\Sdk\Dto\Product;
use App\Sdk\ProductHttpClient;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SearchFormController extends AbstractController
{
    #[Route('/examples/search-form', name: 'example_search_form')]
    public function __invoke(Request $request, ProductHttpClient $products, DataDumper $dumper): Response
    {
        $search = new ProductSearch();
        $form = $this->createForm(ProductSearchType::class, $search);
        $before = $dumper->dump($search);

        $form->handleRequest($request);
        $after = $form->isSubmitted() ? $dumper->dump($search) : null;

        return $this->render('example/search_form.html.twig', [
            'form' => $form,
            'before' => $before,
            'after' => $after,
            'results' => $form->isSubmitted() && !$form->isValid() ? [] : $this->search($products, $search),
        ]);
    }

    /**
     * The remote service has no search: the products are filtered here.
     *
     * @return list<Product>
     */
    private function search(ProductHttpClient $products, ProductSearch $search): array
    {
        return array_values(array_filter($products->all(), static fn (Product $product): bool => (null === $search->q || '' === $search->q || false !== mb_stripos($product->name, $search->q))
            && (null === $search->maxPrice || $product->price <= $search->maxPrice)
            && (null === $search->brand || $product->brand === $search->brand)));
    }
}
