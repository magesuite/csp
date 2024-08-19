<?php
declare(strict_types=1);

namespace MageSuite\Csp\Test\Integration\Controller\Report;

class IndexTest extends \Magento\TestFramework\TestCase\AbstractController
{
    protected ?\MageSuite\Csp\Api\ReportRepositoryInterface $reportRepository = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->reportRepository = $this->_objectManager->get(\MageSuite\Csp\Api\ReportRepositoryInterface::class);
    }

    /**
     * @magentoConfigFixture magesuite_csp/report/is_enabled 0
     */
    public function testItRespondsWith404CodeOnDisabledReporting(): void
    {
        $this->dispatch('/csp/report');
        $this->assert404NotFound();
    }

    /**
     * @magentoConfigFixture magesuite_csp/report/is_enabled 1
     * @magentoDbIsolation enabled
     */
    public function testItSavesCspReportsToDatabase(): void
    {
        $payload = [
            'type' => 'csp-violation',
            'body' => [
                'blockedURL' => 'http://example.com/css/style.css',
                'documentURL' => 'http://example.com/signup.html',
                'effectiveDirective' => 'style-src-elem',
            ]
        ];
        $this->getRequest()
            ->setMethod(\Magento\Framework\App\Request\Http::METHOD_POST)
            ->setContent(json_encode([$payload]));
        $this->dispatch('/csp/report');
        $this->assertEquals(201, $this->getResponse()->getHttpResponseCode());

        $checksum = '48cccba693f91bb55605b8e5d55dbfd6c8a47ec2';
        $report = $this->reportRepository->getByChecksum($checksum);
        $this->assertEquals($payload['body']['blockedURL'], $report->getBlockedUri());
        $this->assertEquals($payload['body']['documentURL'], $report->getDocumentUri());
    }

    /**
     * @magentoConfigFixture magesuite_csp/report/is_enabled 1
     * @magentoDbIsolation enabled
     */
    public function testItRespondsWith400CodeOnInvalidPayload(): void
    {
        $payload = [
            'type' => 'other-report-type',
            'body' => [
                'blockedURL' => 'http://example.com/css/style.css',
                'documentURL' => 'http://example.com/signup.html',
                'effectiveDirective' => 'style-src-elem',
            ]
        ];
        $this->getRequest()
            ->setMethod(\Magento\Framework\App\Request\Http::METHOD_POST)
            ->setContent(json_encode([$payload]));
        $this->dispatch('/csp/report');
        $this->assertEquals(400, $this->getResponse()->getHttpResponseCode());
    }
}
