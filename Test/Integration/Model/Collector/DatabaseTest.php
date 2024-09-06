<?php

declare(strict_types=1);

namespace MageSuite\Csp\Test\Integration\Model\Collector;

class DatabaseTest extends \Magento\TestFramework\TestCase\AbstractController
{
    /**
     * @magentoConfigFixture default/csp/domain/script-src dummy.domain.com
     * @magentoConfigFixture default/csp/domain/font-src dummy.domain2.com
     */
    public function testCspPolicyIncludesDomainFromDatabase(): void
    {
        $this->dispatch('/');
        $this->assertHeaderPcre('Content-Security-Policy-Report-Only', '/dummy.domain.com/');
        $this->assertHeaderPcre('Content-Security-Policy-Report-Only', '/dummy.domain2.com/');
    }

    /**
     * @magentoConfigFixture magesuite_csp/report/is_enabled 1
     */
    public function testReportToIncludesReportUri(): void
    {
        $this->dispatch('/');
        $this->assertHeaderPcre('Report-To', '@csp\\\/report@');
    }
}
