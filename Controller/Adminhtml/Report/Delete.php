<?php
declare(strict_types=1);

namespace MageSuite\Csp\Controller\Adminhtml\Report;

class Delete extends \Magento\Backend\App\Action implements \Magento\Framework\App\Action\HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'MageSuite_Csp::report';

    protected \MageSuite\Csp\Api\ReportRepositoryInterface $reportRepository;

    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \MageSuite\Csp\Api\ReportRepositoryInterface $reportRepository
    ) {
        parent::__construct($context);
        $this->reportRepository = $reportRepository;
    }

    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $id = (int)$this->getRequest()->getParam('report_id');

        if ($id) {
            try {
                $this->reportRepository->deleteById($id);
                $this->messageManager->addSuccess(__('You deleted the report.'));

                return $resultRedirect->setPath('*/*/index');
            } catch (\Exception $e) {
                $this->messageManager->addError($e->getMessage());

                return $resultRedirect->setPath('*/*/edit', ['report_id' => $id]);
            }
        }

        $this->messageManager->addError(__('We can\'t find a report to delete.'));

        return $resultRedirect->setPath('*/*/index');
    }
}
