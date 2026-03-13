<?php

declare(strict_types=1);

namespace MurTest\CheckoutSubscribe\Plugin;

use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\PaymentInterface;
use Magento\Quote\Api\Data\AddressInterface;
use Magento\Quote\Model\QuoteIdMaskFactory;
use Magento\Checkout\Model\GuestPaymentInformationManagement;

readonly class SaveGuestSubscribeNewsletterPlugin
{
    public function __construct(
        private CartRepositoryInterface $quoteRepository,
        private QuoteIdMaskFactory $quoteIdMaskFactory
    ) {}

    /**
     * @param GuestPaymentInformationManagement $subject
     * @param string $cartId
     * @param string $email
     * @param PaymentInterface $paymentMethod
     * @param AddressInterface|null $billingAddress
     * @return array
     * @throws NoSuchEntityException
     */
    public function beforeSavePaymentInformationAndPlaceOrder(
        GuestPaymentInformationManagement $subject,
        string $cartId,
        string $email,
        PaymentInterface $paymentMethod,
        AddressInterface $billingAddress = null
    ): array {
        $extensionAttributes = $paymentMethod->getExtensionAttributes();
        if ($extensionAttributes && $extensionAttributes->getSubscribeNewsletter() !== null) {
            $quoteIdMask = $this->quoteIdMaskFactory->create()->load($cartId, 'masked_id');
            $quote = $this->quoteRepository->getActive($quoteIdMask->getQuoteId());
            $quote->setData('subscribe_newsletter', $extensionAttributes->getSubscribeNewsletter());
        }

        return [$cartId, $email, $paymentMethod, $billingAddress];
    }
}
