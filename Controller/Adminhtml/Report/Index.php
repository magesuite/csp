<?php
declare(strict_types=1);

namespace MageSuite\Csp\Controller\Adminhtml\Report;

class Index extends \Magento\Backend\App\Action implements \Magento\Framework\App\Action\HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'MageSuite_Csp::report';

    protected \Magento\Framework\View\Result\PageFactory $pageFactory;

    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\View\Result\PageFactory $pageFactory
    ) {
        parent::__construct($context);
        $this->pageFactory = $pageFactory;
    }

    public function execute()
    {
        $resultPage = $this->pageFactory->create();
        $resultPage->setActiveMenu('MageSuite_Csp::report_menu');
        $resultPage->getConfig()->getTitle()->prepend(__('CSP Reports'));

        return $resultPage;
    }
}
