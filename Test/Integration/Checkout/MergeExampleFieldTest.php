<?php

declare(strict_types=1);

namespace Loki\QuoteExtendedExample\Test\Integration\Checkout;

use Loki\QuoteExtended\Test\Integration\Trait\QuoteExtendedTestTrait;
use Magento\Catalog\Test\Fixture\Product as ProductFixture;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Customer\Test\Fixture\Customer as CustomerFixture;
use Magento\Quote\Test\Fixture\AddProductToCart as AddProductToCartFixture;
use Magento\Quote\Test\Fixture\CustomerCart as CustomerCartFixture;
use Magento\Quote\Test\Fixture\GuestCart as GuestCartFixture;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\AppIsolation;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DataFixtureStorageManager;
use Magento\TestFramework\Fixture\DbIsolation;
use PHPUnit\Framework\TestCase;

#[
    DbIsolation(true),
    AppIsolation(true),
    AppArea('frontend'),
    DataFixture(ProductFixture::class, as: 'product'),
    DataFixture(CustomerFixture::class, as: 'customer'),
    DataFixture(GuestCartFixture::class, as: 'guest_cart'),
    DataFixture(AddProductToCartFixture::class, ['cart_id' => '$guest_cart.id$', 'product_id' => '$product.id$']),
    DataFixture(CustomerCartFixture::class, ['customer_id' => '$customer.id$'], as: 'customer_cart'),
]
class MergeExampleFieldTest extends TestCase
{
    use QuoteExtendedTestTrait;

    public function testEmptyGuestValuePreservesCustomerValueOnLogin(): void
    {
        $fixtures = DataFixtureStorageManager::getStorage();
        $guestCartId = (int)$fixtures->get('guest_cart')->getId();
        $customerCartId = (int)$fixtures->get('customer_cart')->getId();
        $customerId = (int)$fixtures->get('customer')->getId();
        $this->saveQuoteExtended($guestCartId, ['example_field' => '']);
        $this->saveQuoteExtended($customerCartId, ['example_field' => 'Customer value']);
        $checkoutSession = $this->om()->get(CheckoutSession::class);
        $customerSession = $this->om()->get(CustomerSession::class);

        try {
            $checkoutSession->setQuoteId($guestCartId);
            $checkoutSession->getQuote();
            $customer = $this->om()->get(CustomerRepositoryInterface::class)->getById($customerId);
            $customerSession->setCustomerDataAsLoggedIn($customer);
            $checkoutSession->loadCustomerQuote();

            $this->assertSame($customerCartId, (int)$checkoutSession->getQuoteId());
            $row = $this->getQuoteExtendedRepository()->getByQuoteId($customerCartId);
            $this->assertSame('Customer value', $row->getData('example_field'));
        } finally {
            $customerSession->setCustomerId(null);
            $checkoutSession->clearQuote();
            $checkoutSession->setCustomerData(null);
        }
    }
}
