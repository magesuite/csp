<?php
declare(strict_types=1);

namespace MageSuite\Csp\Controller\Report;

class Index implements \Magento\Framework\App\ActionInterface, \Magento\Framework\App\CsrfAwareActionInterface
{
    protected \MageSuite\Csp\Helper\Configuration $configuration;
    protected \MageSuite\Csp\Service\PayloadProcessor $payloadProcessor;
    protected \Magento\Framework\Controller\ResultFactory $resultFactory;
    protected \Magento\Framework\App\RequestInterface $request;

    public function __construct(
        \MageSuite\Csp\Helper\Configuration $configuration,
        \MageSuite\Csp\Service\PayloadProcessor $payloadProcessor,
        \Magento\Framework\Controller\ResultFactory $resultFactory,
        \Magento\Framework\App\RequestInterface $request
    ) {
        $this->configuration = $configuration;
        $this->payloadProcessor = $payloadProcessor;
        $this->resultFactory = $resultFactory;
        $this->request = $request;
    }

    public function execute(): \Magento\Framework\Controller\ResultInterface
    {
        if (!$this->configuration->isReportingEnabled()) {
            return $this->resultFactory->create(\Magento\Framework\Controller\ResultFactory::TYPE_FORWARD)->forward('noroute');
        }

        $result = $this->resultFactory->create(\Magento\Framework\Controller\ResultFactory::TYPE_RAW);

        try {
            $payload = json_decode(
                $this->getRequest()->getContent(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );
            $includeDocumentUri = $this->configuration->includeDocumentUri();

            foreach ($payload as $report) {
                $report['body']['documentURL'] = $includeDocumentUri ? $report['body']['documentURL'] : "";
                $this->payloadProcessor->process($report);
            }

            $result->setHttpResponseCode(201);
        } catch (\JsonException | \Magento\Framework\Exception\ValidatorException) {
            $result->setHttpResponseCode(400);
        } catch (\Exception) {
            $result->setHttpResponseCode(500);
        }

        return $result;
    }

    public function createCsrfValidationException(\Magento\Framework\App\RequestInterface $request): ?\Magento\Framework\App\Request\InvalidRequestException
    {
        return null;
    }

    public function validateForCsrf(\Magento\Framework\App\RequestInterface $request): ?bool
    {
        return true;
    }

    public function getRequest()
    {
        return $this->request;
    }
}
