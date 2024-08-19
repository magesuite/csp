<?php
declare(strict_types=1);

namespace MageSuite\Csp\Controller\Adminhtml\Report;

class Flush extends \Magento\Backend\App\Action implements \Magento\Framework\App\Action\HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'MageSuite_Csp::report';

    protected \MageSuite\Csp\Model\ResourceModel\Report $reportResource;

    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \MageSuite\Csp\Model\ResourceModel\Report $reportResource
    ) {
        parent::__construct($context);
        $this->reportResource = $reportResource;
    }

    public function execute()
    {
        /** @var \Magento\Backend\Model\View\Result\Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $this->reportResource->truncate();
        $this->messageManager->addSuccess(__('You removed all reports.'));

        return $resultRedirect->setPath('*/*/index');
    }
}
