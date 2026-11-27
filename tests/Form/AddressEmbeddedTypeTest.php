<?php

namespace App\Tests\Form;

use App\Entity\Address;
use App\Entity\Contact;
use App\Entity\Customer;
use App\Form\ContactAddressType;
use App\Form\CustomerType;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;

final class AddressEmbeddedTypeTest extends KernelTestCase
{
    public function testAddressFormHasItsOwnData(): void
    {
        $customer = new Customer();
        $form = $this->createForm($customer);

        self::assertFalse($form->get('address')->getConfig()->getInheritData());
        self::assertSame(Address::class, $form->get('address')->getConfig()->getDataClass());
        self::assertSame($customer->getAddress(), $form->get('address')->getData());
        self::assertNotSame($customer, $form->get('address')->getData());
    }

    public function testSubmitWritesTheAddressObject(): void
    {
        $customer = new Customer();
        $form = $this->createForm($customer);
        $form->submit($this->data(['address' => ['street' => '1 rue de la Paix', 'postalCode' => '75002', 'city' => 'Paris', 'country' => 'FR']]));

        self::assertTrue($form->isValid(), (string) $form->getErrors(true));
        self::assertSame('1 rue de la Paix', $customer->getAddress()->getStreet());
        self::assertSame('Paris', $customer->getAddress()->getCity());
        self::assertSame('FR', $customer->getAddress()->getCountry());
    }

    public function testViolationIsShownOnTheFieldOfTheSubForm(): void
    {
        $form = $this->createForm(new Customer());
        $form->submit($this->data(['address' => ['street' => str_repeat('a', 256)]]));

        self::assertFalse($form->isValid());
        self::assertCount(1, $form->get('address')->get('street')->getErrors());
    }

    public function testSameFieldsAsTheInheritDataVersion(): void
    {
        self::bootKernel();
        $factory = self::getContainer()->get(FormFactoryInterface::class);
        $inherited = $factory->create(ContactAddressType::class, new Contact(), ['csrf_protection' => false]);
        $embedded = $this->createForm(new Customer());

        self::assertSame(array_keys($inherited->get('address')->all()), array_keys($embedded->get('address')->all()));
    }

    private function createForm(Customer $customer): FormInterface
    {
        self::bootKernel();

        return self::getContainer()->get(FormFactoryInterface::class)
            ->create(CustomerType::class, $customer, ['csrf_protection' => false]);
    }

    private function data(array $extra = []): array
    {
        return $extra + [
            'name' => 'Ada',
            'email' => 'ada@example.com',
            'address' => ['street' => '', 'postalCode' => '', 'city' => '', 'country' => ''],
        ];
    }
}
