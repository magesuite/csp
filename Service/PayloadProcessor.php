<?php
declare(strict_types=1);

namespace MageSuite\Csp\Service;

class PayloadProcessor
{
    protected \MageSuite\Csp\Service\PayloadValidator $payloadValidator;
    protected \MageSuite\Csp\Api\ReportRepositoryInterface $reportRepository;
    protected \MageSuite\Csp\Api\Data\ReportInterfaceFactory $reportFactory;

    public function __construct(
        \MageSuite\Csp\Service\PayloadValidator $payloadValidator,
        \MageSuite\Csp\Api\ReportRepositoryInterface $reportRepository,
        \MageSuite\Csp\Api\Data\ReportInterfaceFactory $reportFactory
    ) {
        $this->payloadValidator = $payloadValidator;
        $this->reportFactory = $reportFactory;
        $this->reportRepository = $reportRepository;
    }

    public function process($payload): void
    {
        $this->payloadValidator->validate($payload);
        $report = $this->reportFactory->create();
        $report->setBlockedUri($payload['body']['blockedURL'])
            ->setDocumentUri($payload['body']['documentURL'])
            ->setEffectiveDirective($payload['body']['effectiveDirective']);
        $this->reportRepository->save($report);
    }
}
