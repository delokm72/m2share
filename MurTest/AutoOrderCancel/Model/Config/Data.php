<?php

namespace MurTest\AutoOrderCancel\Model\Config;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Data
{
    const string XML_PATH_ENABLED = 'murtest_auto_order_cancel/general/enabled';
    const string XML_PATH_ORDER_STATUSES = 'murtest_auto_order_cancel/general/order_statuses';
    const string XML_PATH_CANCEL_AFTER_HOURS = 'murtest_auto_order_cancel/general/cancel_after_hours';
    const string XML_PATH_START_DATE = 'murtest_auto_order_cancel/general/start_date';

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig
    ) {}

    /**
     * Check if the module is enabled
     *
     * @param int|string|null $storeId
     * @return bool
     */
    public function isEnabled(int|string|null $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Get configured order statuses for cancellation
     *
     * @param int|string|null $storeId
     * @return array
     */
    public function getOrderStatuses(int|string $storeId = null): array
    {
        $statuses = $this->scopeConfig->getValue(
            self::XML_PATH_ORDER_STATUSES,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        if (!$statuses) {
            return [];
        }

        return explode(',', $statuses);
    }

    /**
     * Get configured hours to wait before cancellation
     *
     * @param int|string|null $storeId
     * @return int
     */
    public function getCancelAfterHours(int|string $storeId = null): int
    {
        return (int)$this->scopeConfig->getValue(
            self::XML_PATH_CANCEL_AFTER_HOURS,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * @param int|string|null $storeId
     * @return string
     */
    public function getStartDate(int|string $storeId = null): string
    {
        return (string)$this->scopeConfig->getValue(
            self::XML_PATH_START_DATE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }
}
