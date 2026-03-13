<?php

declare(strict_types=1);

namespace MurTest\CheckoutSubscribe\Plugin;

use Magento\Checkout\Block\Checkout\LayoutProcessor as OriginalLayoutProcessor;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Newsletter\Model\Subscriber;
use Psr\Log\LoggerInterface;

readonly class LayoutProcessor
{
    public function __construct(
        private CustomerSession $customerSession,
        private Subscriber $subscriber,
        private LoggerInterface $logger
    ) {
    }

    public function afterProcess(OriginalLayoutProcessor $subject, array $jsLayout): array
    {
        $isSubscribed = false;
        try {
            $isLoggedIn = $this->customerSession->isLoggedIn();
            if ($isLoggedIn) {
                $customerId = $this->customerSession->getCustomerId();
                $subscriber = $this->subscriber->loadByCustomerId($customerId);
                $isSubscribed = $subscriber->isSubscribed();
            }
        } catch (\Exception) {
            $this->logger->error('Error loading subscriber data: ' . $e->getMessage());
        }

        $customCheckbox = [
            'component' => 'Magento_Ui/js/form/element/boolean',
            'config' => [
                'customScope' => 'checkoutConfig',
                'template' => 'ui/form/field',
                'elementTmpl' => 'ui/form/element/checkbox',
                'id' => 'subscribe_newsletter'
            ],
            'dataScope' => 'checkoutConfig.subscribe_newsletter',
            'label' => '',
            'description' => __('Subscribe to newsletter'),
            'provider' => 'checkoutProvider',
            'visible' => true,
            'validation' => [],
            'value' => $isSubscribed,
            'sortOrder' => 250,
        ];

        if (isset(
            $jsLayout['components']['checkout']['children']['steps']['children']['billing-step']
            ['children']['payment']['children']['payments-list']['children']['before-place-order']['children']
        )) {
            $jsLayout['components']['checkout']['children']['steps']['children']['billing-step']
            ['children']['payment']['children']['payments-list']['children']['before-place-order']['children']['subscribe_newsletter'] = $customCheckbox;
        }

        return $jsLayout;
    }
}
