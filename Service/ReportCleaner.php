<?php

declare(strict_types=1);

namespace MageSuite\Csp\Service;

class ReportCleaner
{
    protected \MageSuite\Csp\Model\ResourceModel\Report $reportResource;
    protected \MageSuite\Csp\Helper\Configuration $configuration;

    public function __construct(
        \MageSuite\Csp\Model\ResourceModel\Report $reportResource,
        \MageSuite\Csp\Helper\Configuration $configuration
    ) {
        $this->reportResource = $reportResource;
        $this->configuration = $configuration;
    }

    public function clean(): void
    {
        $days = $this->configuration->getDeleteReportOlderThanDays();

        if ($days <= 0) {
            return;
        }

        $date = date('Y-m-d H:i:s', strtotime("-$days days"));
        $this->reportResource->deleteOlderThan($date);
    }
}
