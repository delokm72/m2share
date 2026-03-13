<?php

declare(strict_types=1);

namespace MurTest\CheckoutSubscribe\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Newsletter\Model\SubscriptionManagerInterface;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

readonly class SaveNewsletterSubscribe implements ObserverInterface
{
    public function __construct(
        private SubscriptionManagerInterface $subscriber,
        private LoggerInterface $logger,
        private StoreManagerInterface $storeManager
    ) {
    }

    public function execute(Observer $observer)
    {
        try {
            $quote = $observer->getEvent()->getQuote();
            $storeId = (int)$this->storeManager->getStore()->getId();

            $subscribe = $quote->getData('subscribe_newsletter');
            $customerId = (int)$quote->getData('customer_id');
            if (!$customerId || $subscribe === null) {
                return;
            }

            (bool)$subscribe ? $this->subscriber->subscribeCustomer($customerId, $storeId) :
                $this->subscriber->unsubscribeCustomer($customerId, $storeId);
        } catch (\Throwable $e) {
            $this->logger->error('Error saving newsletter subscription: ' . $e->getMessage());
        }
    }
}
