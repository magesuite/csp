<?php
declare(strict_types=1);

namespace MageSuite\Csp\Test\Integration\Controller\Report;

class IndexTest extends \Magento\TestFramework\TestCase\AbstractController
{
    protected ?\MageSuite\Csp\Api\ReportRepositoryInterface $reportRepository = null;
    protected ?\Magento\Framework\Api\SearchCriteriaBuilder $searchCriteriaBuilder = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->reportRepository = $this->_objectManager->get(\MageSuite\Csp\Api\ReportRepositoryInterface::class);
        $this->searchCriteriaBuilder = $this->_objectManager->get(\Magento\Framework\Api\SearchCriteriaBuilder::class);
    }

    /**
     * @magentoConfigFixture magesuite_csp/report/is_enabled 0
     * @magentoConfigFixture magesuite_csp/report/include_document_uri 1
     */
    public function testItRespondsWith404CodeOnDisabledReporting(): void
    {
        $this->dispatch('/csp/report');
        $this->assert404NotFound();
    }

    /**
     * @magentoConfigFixture magesuite_csp/report/is_enabled 1
     * @magentoConfigFixture magesuite_csp/report/include_document_uri 1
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
        $this->runCspReportRequest($payload);
        $this->assertEquals(201, $this->getResponse()->getHttpResponseCode());

        $checksum = '48cccba693f91bb55605b8e5d55dbfd6c8a47ec2';
        $report = $this->reportRepository->getByChecksum($checksum);
        $this->assertEquals($payload['body']['blockedURL'], $report->getBlockedUri());
        $this->assertEquals($payload['body']['documentURL'], $report->getDocumentUri());
    }

    /**
     * @magentoConfigFixture magesuite_csp/report/is_enabled 1
     * @magentoConfigFixture magesuite_csp/report/include_document_uri 1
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
        $this->runCspReportRequest($payload);
        $this->assertEquals(400, $this->getResponse()->getHttpResponseCode());
    }

    /**
     * @magentoConfigFixture magesuite_csp/report/is_enabled 1
     * @magentoConfigFixture magesuite_csp/report/include_document_uri 0
     * @magentoDbIsolation enabled
     */
    public function testItSavesCspReportsToDatabaseWithNoDocumentUri(): void
    {
        $payload = [
            'type' => 'csp-violation',
            'body' => [
                'documentURL' => 'http://example.com/signup.html',
                'effectiveDirective' => 'style-src-elem',
            ]
        ];
        $blockedURLs = [
            'http://example.com/css/style-test-no-document-uri.css',
            'http://example.com/css/style-test-no-document-uri-2.css'
        ];

        foreach ($blockedURLs as $blockedURL) {
            $payload['body']['blockedURL'] = $blockedURL;

            for ($i = 0; $i < 2; $i++) {
                $this->runCspReportRequest($payload);
                $this->assertEquals(201, $this->getResponse()->getHttpResponseCode());
            }

            $this->searchCriteriaBuilder->addFilter('blocked_uri', $blockedURL);
            $reports = $this->reportRepository->getList($this->searchCriteriaBuilder->create());
            $this->assertEquals(1, $reports->getTotalCount());
            $item = array_values($reports->getItems())[0];
            $this->assertEquals($blockedURL, $item->getBlockedUri());
            $this->assertEmpty($item->getDocumentUri());
        }

        $reports = $this->reportRepository->getList($this->searchCriteriaBuilder->create());
        $this->assertEquals(2, $reports->getTotalCount());
    }

    protected function runCspReportRequest(array $payload): void
    {
        $this->getRequest()
            ->setMethod(\Magento\Framework\App\Request\Http::METHOD_POST)
            ->setContent(json_encode([$payload]));
        $this->dispatch('/csp/report');
    }
}
