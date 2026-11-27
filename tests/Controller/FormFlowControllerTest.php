<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class FormFlowControllerTest extends WebTestCase
{
    public function testTheFlowStartsOnTheFirstStep(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/form-flow');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('input[name="booking[traveler][name]"]');
        self::assertSelectorNotExists('select[name="booking[trip][destination]"]');
        self::assertSelectorCount(3, '.flow-steps li');
        self::assertSelectorTextContains('.flow-steps [aria-current="step"]', 'Traveler');
    }

    public function testAnInvalidStepStaysOnTheStep(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/form-flow');
        $client->submitForm('Next', ['booking[traveler][name]' => 'A', 'booking[traveler][email]' => 'nope']);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('.flow-steps [aria-current="step"]', 'Traveler');
        self::assertSelectorExists('#booking_traveler_name-container .form-errors');
    }

    public function testTheWholeFlow(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/form-flow');

        $client->submitForm('Next', ['booking[traveler][name]' => 'Ada', 'booking[traveler][email]' => 'ada@example.com']);
        self::assertResponseRedirects();
        $client->followRedirect();
        self::assertSelectorTextContains('.flow-steps [aria-current="step"]', 'Trip');

        $client->submitForm('Next', ['booking[trip][destination]' => 'lisbon', 'booking[trip][nights]' => '5']);
        self::assertResponseRedirects();
        $client->followRedirect();
        self::assertSelectorTextContains('.flow-steps [aria-current="step"]', 'Confirm');

        $client->submitForm('Finish', ['booking[confirm][acceptTerms]' => '1']);
        self::assertResponseRedirects('/examples/form-flow');
        $client->followRedirect();

        self::assertSelectorTextContains('main', 'ada@example.com');
        self::assertSelectorTextContains('main', 'lisbon');
        self::assertSelectorTextContains('.flow-steps [aria-current="step"]', 'Traveler');
    }

    public function testPreviousGoesBackOneStep(): void
    {
        $client = static::createClient();
        $client->request('GET', '/examples/form-flow');
        $client->submitForm('Next', ['booking[traveler][name]' => 'Ada', 'booking[traveler][email]' => 'ada@example.com']);
        $client->followRedirect();
        $client->submitForm('Next', ['booking[trip][destination]' => 'lisbon', 'booking[trip][nights]' => '5']);
        $client->followRedirect();
        self::assertSelectorTextContains('.flow-steps [aria-current="step"]', 'Confirm');

        $client->submitForm('Previous');
        self::assertResponseRedirects();
        $client->followRedirect();
        self::assertSelectorTextContains('.flow-steps [aria-current="step"]', 'Trip');
    }
}
