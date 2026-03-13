<?php

declare(strict_types=1);

namespace MurTest\AutoOrderCancel\Model\Config\Backend;

use Magento\Framework\App\Config\Value;
use Magento\Framework\Exception\ValidatorException;

class CronSchedule extends Value
{
    public function beforeSave()
    {
        $value = trim((string)$this->getValue());
        if ($value === '') {
            // Example fallback:
            $this->setValue('*/30 * * * *');
            return parent::beforeSave();
        }
        $pattern = '/^([\*\d\/,\-]+)\s+([\*\d\/,\-]+)\s+([\*\d\/,\-]+)\s+([\*\d\/,\-]+)\s+([\*\d\/,\-]+)$/';

        if (!preg_match($pattern, $value)) {
            throw new ValidatorException(
                __('Cron expression is invalid. Example: */30 * * * *')
            );
        }

        if (preg_match('/^\*\s+\*\s+\*\s+\*\s+\*$/', $value)) {
            throw new ValidatorException(__('Cron cannot run every minute.'));
        }

        return parent::beforeSave();
    }
}
