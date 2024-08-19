<?php
declare(strict_types=1);

namespace MageSuite\Csp\Model;

class ReportRepository implements \MageSuite\Csp\Api\ReportRepositoryInterface
{
    protected \MageSuite\Csp\Model\ResourceModel\Report $resource;
    protected \MageSuite\Csp\Model\ReportFactory $reportFactory;
    protected \MageSuite\Csp\Service\ChecksumGenerator $checksumGenerator;
    protected \MageSuite\Csp\Model\ResourceModel\Report\CollectionFactory $reportCollectionFactory;
    protected \Magento\Framework\Api\SearchResultsInterfaceFactory $searchResultsFactory;
    protected \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder;
    protected \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor;

    public function __construct(
        \MageSuite\Csp\Model\ResourceModel\Report $resource,
        \MageSuite\Csp\Model\ReportFactory $reportFactory,
        \MageSuite\Csp\Service\ChecksumGenerator $checksumGenerator,
        \MageSuite\Csp\Model\ResourceModel\Report\CollectionFactory $reportCollectionFactory,
        \Magento\Framework\Api\SearchResultsInterfaceFactory $searchResultsFactory,
        \Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder,
        \Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface $collectionProcessor
    ) {
        $this->resource = $resource;
        $this->reportFactory = $reportFactory;
        $this->checksumGenerator = $checksumGenerator;
        $this->reportCollectionFactory = $reportCollectionFactory;
        $this->searchResultsFactory = $searchResultsFactory;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->collectionProcessor = $collectionProcessor;
    }

    public function get(int $reportId): \MageSuite\Csp\Api\Data\ReportInterface
    {
        $report = $this->reportFactory->create();
        $this->resource->load($report, $reportId);

        if (!$report->getId()) {
            throw new \Magento\Framework\Exception\NoSuchEntityException(
                __('The CSP report with the "%1" ID doesn\'t exist.', $reportId)
            );
        }

        return $report;
    }

    public function getByChecksum(string $checksum): \MageSuite\Csp\Api\Data\ReportInterface
    {
        $report = $this->reportFactory->create();
        $this->resource->load($report, $checksum, 'checksum');

        if (!$report->getId()) {
            throw new \Magento\Framework\Exception\NoSuchEntityException(
                __('The CSP report with the "%1" checksum doesn\'t exist.', $checksum)
            );
        }

        return $report;
    }

    public function save(\MageSuite\Csp\Api\Data\ReportInterface $report): \MageSuite\Csp\Api\Data\ReportInterface
    {
        $checksum = $this->checksumGenerator->generate($report);

        try {
            return $this->getByChecksum($checksum);
        } catch (\Magento\Framework\Exception\NoSuchEntityException) {
            $report->setChecksum($checksum);
        }

        try {
            $this->resource->save($report);
        } catch (\Exception $exception) {
            throw new \Magento\Framework\Exception\CouldNotSaveException(
                __('Could not save the CSP report: %1', $exception->getMessage()),
                $exception
            );
        }

        return $report;
    }

    public function getList(\Magento\Framework\Api\SearchCriteriaInterface $searchCriteria): \Magento\Framework\Api\SearchResults
    {
        $collection = $this->reportCollectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    public function delete(\MageSuite\Csp\Api\Data\ReportInterface $report): bool
    {
        try {
            $this->resource->delete($report);
        } catch (\Exception $exception) {
            throw new \Magento\Framework\Exception\CouldNotDeleteException(
                __('Could not delete the CSP report: %1', $exception->getMessage())
            );
        }

        return true;
    }

    public function deleteById(int $reportId): bool
    {
        return $this->delete($this->get($reportId));
    }
}
