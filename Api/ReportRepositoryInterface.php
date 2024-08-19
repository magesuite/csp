<?php
declare(strict_types=1);

namespace MageSuite\Csp\Api;

interface ReportRepositoryInterface
{
    public function get(int $reportId): \MageSuite\Csp\Api\Data\ReportInterface;
    public function save(\MageSuite\Csp\Api\Data\ReportInterface $report): \MageSuite\Csp\Api\Data\ReportInterface;
    public function getByChecksum(string $checksum): \MageSuite\Csp\Api\Data\ReportInterface;
    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria): \Magento\Framework\Api\SearchResults;
    public function delete(\MageSuite\Csp\Api\Data\ReportInterface $cspReport): bool;
    public function deleteById(int $reportId): bool;
}
