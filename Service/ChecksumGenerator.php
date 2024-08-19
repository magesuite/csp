<?php
declare(strict_types=1);

namespace MageSuite\Csp\Service;

class ChecksumGenerator
{
    public function generate(\MageSuite\Csp\Api\Data\ReportInterface $report): string
    {
        $data = sprintf(
            '%s%s%s',
            $report->getBlockedUri(),
            $report->getDocumentUri(),
            $report->getEffectiveDirective()
        );

        return hash('sha1', strtolower($data));
    }
}
