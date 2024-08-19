<?php
declare(strict_types=1);

namespace MageSuite\Csp\Cron;

class RemoveOldReports
{
    protected \MageSuite\Csp\Service\ReportCleaner $cleaner;

    public function __construct(\MageSuite\Csp\Service\ReportCleaner $cleaner)
    {
        $this->cleaner = $cleaner;
    }

    public function execute(): void
    {
        $this->cleaner->clean();
    }
}
