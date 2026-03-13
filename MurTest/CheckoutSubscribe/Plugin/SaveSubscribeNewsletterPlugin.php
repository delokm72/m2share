<?php

declare(strict_types=1);

namespace MurTest\CheckoutSubscribe\Plugin;

use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Checkout\Model\PaymentInformationManagement;
use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Api\Data\AddressInterface;

readonly class SaveSubscribeNewsletterPlugin
{
    public function __construct(
        private CartRepositoryInterface $quoteRepository
    ) {
    }

    public function beforeSavePaymentInformationAndPlaceOrder(
        PaymentInformationManagement $subject,
        $cartId,
        PaymentInterface $paymentMethod,
        AddressInterface $billingAddress = null
    ): array {
        $extensionAttributes = $paymentMethod->getExtensionAttributes();
        if ($extensionAttributes && $extensionAttributes->getSubscribeNewsletter() !== null) {
            $quote = $this->quoteRepository->getActive($cartId);
            $quote->setData('subscribe_newsletter', $extensionAttributes->getSubscribeNewsletter());
        }

        return [$cartId, $paymentMethod, $billingAddress];
    }
}
