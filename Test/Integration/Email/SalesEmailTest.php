<?php

declare(strict_types=1);

namespace Loki\QuoteExtendedExample\Test\Integration\Email;

use Loki\QuoteExtended\Test\Integration\Trait\QuoteExtendedTestTrait;
use Magento\Email\Model\Template\Config as TemplateConfig;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Catalog\Test\Fixture\Product as ProductFixture;
use Magento\Checkout\Test\Fixture\SetBillingAddress as SetBillingAddressFixture;
use Magento\Checkout\Test\Fixture\SetDeliveryMethod as SetDeliveryMethodFixture;
use Magento\Checkout\Test\Fixture\SetGuestEmail as SetGuestEmailFixture;
use Magento\Checkout\Test\Fixture\SetPaymentMethod as SetPaymentMethodFixture;
use Magento\Checkout\Test\Fixture\SetShippingAddress as SetShippingAddressFixture;
use Magento\Quote\Test\Fixture\AddProductToCart as AddProductToCartFixture;
use Magento\Quote\Test\Fixture\GuestCart as GuestCartFixture;
use Magento\Sales\Api\CreditmemoRepositoryInterface;
use Magento\Sales\Api\Data\CreditmemoInterface;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\ShipmentInterface;
use Magento\Sales\Api\RefundOrderInterface;
use Magento\Sales\Api\ShipmentRepositoryInterface;
use Magento\Sales\Api\ShipOrderInterface;
use Magento\Sales\Model\Order\Email\Container\Template;
use Magento\Sales\Model\Order\Email\Sender\CreditmemoSender;
use Magento\Sales\Model\Order\Email\Sender\InvoiceSender;
use Magento\Sales\Model\Order\Email\Sender\OrderSender;
use Magento\Sales\Model\Order\Email\Sender\ShipmentSender;
use Magento\Store\Model\ScopeInterface;
use Magento\TestFramework\App\Config as TestConfig;
use Magento\TestFramework\Fixture\AppArea;
use Magento\TestFramework\Fixture\DataFixture;
use Magento\TestFramework\Fixture\DataFixtureStorageManager;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\Helper\Bootstrap;
use Magento\TestFramework\Mail\Template\TransportBuilderMock;
use PHPUnit\Framework\TestCase;

#[
    DbIsolation(true),
    AppArea('frontend'),
    DataFixture(ProductFixture::class, as: 'product'),
    DataFixture(GuestCartFixture::class, as: 'cart'),
    DataFixture(AddProductToCartFixture::class, ['cart_id' => '$cart.id$', 'product_id' => '$product.id$', 'qty' => 1]),
    DataFixture(SetBillingAddressFixture::class, ['cart_id' => '$cart.id$']),
    DataFixture(SetShippingAddressFixture::class, ['cart_id' => '$cart.id$']),
    DataFixture(SetGuestEmailFixture::class, ['cart_id' => '$cart.id$']),
    DataFixture(SetDeliveryMethodFixture::class, ['cart_id' => '$cart.id$']),
    DataFixture(SetPaymentMethodFixture::class, ['cart_id' => '$cart.id$']),
]
class SalesEmailTest extends TestCase
{
    use QuoteExtendedTestTrait;

    private const VALUE = 'Hello <b>world</b>';
    private const ESCAPED_VALUE = 'Hello &lt;b&gt;world&lt;/b&gt;';

    public function testCoreTemplateOwnershipIsUnchanged(): void
    {
        $config = $this->get(TemplateConfig::class);
        foreach (['order', 'invoice', 'shipment', 'creditmemo'] as $type) {
            foreach (['template', 'guest_template'] as $audience) {
                $this->assertSame(
                    'Magento_Sales',
                    $config->getTemplateModule('sales_email_' . $type . '_' . $audience)
                );
            }
        }
    }

    public function testAllOptInEmailsEscapePopulatedValue(): void
    {
        $this->assertEmailMatrix(self::VALUE, true);
    }

    public function testAllOptInEmailsHideEmptyValue(): void
    {
        $this->assertEmailMatrix('', true);
    }

    public function testCoreEmailSelectionsDoNotRenderExampleValue(): void
    {
        $this->assertEmailMatrix(self::VALUE, false);
    }

    private function assertEmailMatrix(string $value, bool $optIn): void
    {
        $cartId = $this->getCartId();
        $this->saveQuoteExtended($cartId, ['example_field' => $value]);
        $order = $this->placeOrder($cartId);
        $invoice = $this->createInvoice($order);
        $shipment = $this->createShipmentForEmail($order);
        $creditmemo = $this->createCreditmemoForEmail($order);
        $entities = [
            'order' => [OrderSender::class, $order],
            'invoice' => [InvoiceSender::class, $invoice],
            'shipment' => [ShipmentSender::class, $shipment],
            'creditmemo' => [CreditmemoSender::class, $creditmemo],
        ];
        $config = $this->get(ScopeConfigInterface::class);
        $this->assertInstanceOf(TestConfig::class, $config);
        foreach ($entities as $type => [$senderClass, $entity]) {
            foreach ([false, true] as $guest) {
                $emailOrder = $type === 'order' ? $entity : $entity->getOrder();
                $emailOrder->setCustomerIsGuest($guest);
                $suffix = $guest ? 'guest_template' : 'template';
                $path = 'sales_email/' . $type . '/' . $suffix;
                $templateId = ($optIn ? 'loki_quote_extended_example_' : 'sales_email_') . $type . '_' . $suffix;
                $storeCode = $emailOrder->getStore()->getCode();
                $original = $config->getValue($path, ScopeInterface::SCOPE_STORE, $storeCode);
                try {
                    $config->setValue($path, $templateId, ScopeInterface::SCOPE_STORE, $storeCode);
                    $template = $this->om()->create(Template::class);
                    $sender = $this->om()->create($senderClass, ['templateContainer' => $template]);
                    $body = $this->sendAndGetBody(fn () => $sender->send($entity, true));
                    $this->assertSame($templateId, $template->getTemplateId());
                    $this->assertStringNotContainsString(self::VALUE, $body, $templateId);
                    if ($optIn && $value !== '') {
                        $this->assertStringContainsString('Example field', $body, $templateId);
                        $this->assertStringContainsString(self::ESCAPED_VALUE, $body, $templateId);
                    } else {
                        $this->assertStringNotContainsString('Example field', $body, $templateId);
                        $this->assertStringNotContainsString(self::ESCAPED_VALUE, $body, $templateId);
                    }
                } finally {
                    $config->setValue($path, $original, ScopeInterface::SCOPE_STORE, $storeCode);
                }
            }
        }
    }

    private function sendAndGetBody(callable $send): string
    {
        $transportBuilder = $this->get(TransportBuilderMock::class);
        $transportBuilder->clean();

        $this->assertTrue($send());

        $message = $transportBuilder->getSentMessage();
        $this->assertNotNull($message, 'No email was sent');

        return quoted_printable_decode($message->getBodyText());
    }

    private function createShipmentForEmail(OrderInterface $order): ShipmentInterface
    {
        $shipmentId = $this->om()->get(ShipOrderInterface::class)->execute((int)$order->getEntityId());

        return $this->om()->get(ShipmentRepositoryInterface::class)->get((int)$shipmentId);
    }

    private function createCreditmemoForEmail(OrderInterface $order): CreditmemoInterface
    {
        $creditmemoId = $this->om()->get(RefundOrderInterface::class)->execute((int)$order->getEntityId());

        return $this->om()->get(CreditmemoRepositoryInterface::class)->get((int)$creditmemoId);
    }

    private function get(string $className): object
    {
        return Bootstrap::getObjectManager()->get($className);
    }

    private function getCartId(): int
    {
        return (int)DataFixtureStorageManager::getStorage()->get('cart')->getId();
    }
}
