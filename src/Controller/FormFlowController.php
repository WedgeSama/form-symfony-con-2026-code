<?php

namespace App\Controller;

use App\Dto\Booking;
use App\Example\DataDumper;
use App\Form\BookingType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FormFlowController extends AbstractController
{
    #[Route('/examples/form-flow', name: 'example_form_flow')]
    public function __invoke(Request $request, DataDumper $dumper): Response
    {
        $booking = new Booking();
        $flow = $this->createForm(BookingType::class, $booking, ['auto_reset' => false])->handleRequest($request);

        if ($flow->isSubmitted() && $flow->isValid()) {
            if (!$flow->isFinished()) {
                // moves the cursor, the data stays in the session: redirect so Turbo shows the new step
                $flow->getStepForm();

                return $this->redirectToRoute('example_form_flow');
            }

            $this->addFlash('form_data', ['before' => $dumper->dump(new Booking()), 'after' => $dumper->dump($flow->getData())]);
            $flow->reset();

            return $this->redirectToRoute('example_form_flow');
        }

        return $this->render('example/form_flow.html.twig', [
            'form' => $flow,
            'before' => $dumper->dump($booking),
            'after' => $flow->isSubmitted() ? $dumper->dump($flow->getData()) : null,
        ]);
    }
}
