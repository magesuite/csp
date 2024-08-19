<?php
declare(strict_types=1);

namespace MageSuite\Csp\Service;

class ReportCleaner
{
    protected \MageSuite\Csp\Api\ReportRepositoryInterface $reportRepository;
    protected \MageSuite\Csp\Helper\Configuration $configuration;
    protected \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder;

    public function __construct(
        \MageSuite\Csp\Api\ReportRepositoryInterface $reportRepository,
        \MageSuite\Csp\Helper\Configuration $configuration,
        \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder
    ) {
        $this->reportRepository = $reportRepository;
        $this->configuration = $configuration;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
    }

    public function clean(): void
    {
        $days = $this->configuration->getDeleteReportOlderThanDays();

        if ($days <= 0) {
            return;
        }

        $date = date('Y-m-d H:i:s', strtotime("-$days days"));
        $searchCriteria = $this->searchCriteriaBuilder
            ->addFilter('created_at', $date, 'lt')
            ->create();

        $list = $this->reportRepository->getList($searchCriteria);

        foreach ($list->getItems() as $report) {
            $this->reportRepository->delete($report);
        }
    }
}
