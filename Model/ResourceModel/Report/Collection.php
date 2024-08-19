<?php
declare(strict_types=1);

namespace MageSuite\Csp\Model\ResourceModel\Report;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(\MageSuite\Csp\Model\Report::class, \MageSuite\Csp\Model\ResourceModel\Report::class);
    }
}
