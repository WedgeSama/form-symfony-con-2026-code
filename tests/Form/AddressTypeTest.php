<?php

namespace App\Tests\Form;

use App\Entity\Contact;
use App\Form\ContactAddressType;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;

final class AddressTypeTest extends KernelTestCase
{
    public function testAddressFormInheritsTheDataOfTheContact(): void
    {
        $contact = new Contact();
        $form = $this->createForm($contact);

        self::assertTrue($form->get('address')->getConfig()->getInheritData());
        self::assertSame($contact, $form->get('address')->getData());
    }

    public function testAddressIsNotMarkedAsRequired(): void
    {
        self::assertFalse($this->createForm(new Contact())->get('address')->isRequired());
    }

    public function testSubmitWritesTheAddressOnTheContact(): void
    {
        $contact = new Contact();
        $form = $this->createForm($contact);
        $form->submit($this->data(['address' => ['street' => '1 rue de la Paix', 'postalCode' => '75002', 'city' => 'Paris', 'country' => 'FR']]));

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame('1 rue de la Paix', $contact->getStreet());
        self::assertSame('75002', $contact->getPostalCode());
        self::assertSame('Paris', $contact->getCity());
        self::assertSame('FR', $contact->getCountry());
        self::assertSame('Ada', $contact->getName());
    }

    public function testFormReadsTheAddressFromTheContact(): void
    {
        $contact = (new Contact())->setCity('Lyon')->setCountry('FR');
        $form = $this->createForm($contact);

        self::assertSame('Lyon', $form->get('address')->get('city')->getData());
        self::assertSame('FR', $form->get('address')->get('country')->getData());
    }

    public function testAddressIsOptional(): void
    {
        $contact = new Contact();
        $form = $this->createForm($contact);
        $form->submit($this->data());

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertNull($contact->getCity());
    }

    public function testViolationOfTheTraitIsShownOnTheFieldOfTheSubForm(): void
    {
        $form = $this->createForm(new Contact());
        $form->submit($this->data(['address' => ['street' => str_repeat('a', 256)]]));

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('address')->get('street')->getErrors());
        self::assertCount(0, $form->get('address')->getErrors());
    }

    private function createForm(Contact $contact): FormInterface
    {
        self::bootKernel();

        return self::getContainer()->get(FormFactoryInterface::class)
            ->create(ContactAddressType::class, $contact, ['csrf_protection' => false]);
    }

    private function data(array $extra = []): array
    {
        return $extra + [
            'name' => 'Ada',
            'email' => 'ada@example.com',
            'phone' => ['country' => 'FR', 'number' => '6 99 66 33 22'],
            'address' => ['street' => '', 'postalCode' => '', 'city' => '', 'country' => ''],
        ];
    }
}
