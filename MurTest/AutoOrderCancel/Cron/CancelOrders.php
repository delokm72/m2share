<?php

declare(strict_types=1);

namespace MurTest\AutoOrderCancel\Cron;

use MurTest\AutoOrderCancel\Model\Config\Data as ConfigData;
use Psr\Log\LoggerInterface;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;

readonly class CancelOrders
{
    /**
     * @param ConfigData $configData
     * @param CollectionFactory $orderCollectionFactory
     * @param LoggerInterface $logger
     * @param DateTime $dateTime
     */
    public function __construct(
        private ConfigData $configData,
        private CollectionFactory $orderCollectionFactory,
        private LoggerInterface $logger,
        private DateTime $dateTime
    ) {}

    /**
     * Execute the cron job to cancel orders based on configured statuses
     *
     * @return void
     */
    public function execute(): void
    {
        if (!$this->configData->isEnabled()) {
            return;
        }

        $statuses = $this->configData->getOrderStatuses();
        if (empty($statuses)) {
            return;
        }

        $hours = (int)$this->configData->getCancelAfterHours();
        $startDate = $this->configData->getStartDate();
        if (!$hours || $hours < 0 || !$startDate || !strtotime($startDate)) {
            return;
        }
        try {
            $collection = $this->orderCollectionFactory->create();
            $collection->addFieldToFilter('status', ['in' => $statuses]);
            $toTime = $this->dateTime->gmtDate(
                'Y-m-d H:i:s',
                strtotime("-{$hours} hours")
            );
            $collection->addFieldToFilter('created_at', ['lteq' => $toTime]);
            $collection->addFieldToFilter('created_at', ['gteq' => $startDate]);
            $collection->setOrder('entity_id', 'ASC');
            $collection->setPageSize(200);
            foreach ($collection as $order) {
                if (!$order->canCancel()) {
                    continue;
                }

                try {
                    $order->cancel();
                    $order->addCommentToStatusHistory(
                        __('Order automatically cancelled by MurTest_AutoOrderCancel.')
                    );
                    $order->save();

                    $this->logger->info(sprintf(
                        'Order %s has been automatically cancelled.',
                        $order->getIncrementId()
                    ));
                } catch (\Throwable $e) {
                    $this->logger->error(sprintf(
                        'Error cancelling order %s: %s',
                        $order->getIncrementId(),
                        $e->getMessage()
                    ));
                }
            }
        } catch (\Throwable $e) {
            $this->logger->critical(
                'Error in MurTest_AutoOrderCancel cron: ' . $e->getMessage(),
                ['exception' => $e]
            );
        }
    }
}
