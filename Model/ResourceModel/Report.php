<?php

declare(strict_types=1);

namespace MageSuite\Csp\Model\ResourceModel;

class Report extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('csp_report', 'report_id');
    }

    public function truncate(): void
    {
        $this->getConnection()->truncateTable($this->getMainTable());
    }

    public function deleteOlderThan(string $date): void
    {
        $this->getConnection()->delete($this->getMainTable(), ['created_at < ?' => $date]);
    }
}
