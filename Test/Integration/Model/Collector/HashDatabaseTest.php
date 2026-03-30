<?php

declare(strict_types=1);

namespace MageSuite\Csp\Test\Integration\Model\Collector;

class HashDatabaseTest extends \Magento\TestFramework\TestCase\AbstractController
{
    /**
     * @magentoConfigFixture default/csp/hash/script-src sha256-dGVzdA==
     * @magentoConfigFixture default/csp/hash/style-src sha256-YWJj
     * @magentoConfigFixture default_store csp/policies/storefront/styles/inline 0
     * @magentoConfigFixture default_store csp/policies/storefront/scripts/inline 0
     */
    public function testCspPolicyIncludesHashesFromDatabase(): void
    {
        $this->dispatch('/');
        $this->assertHeaderPcre('Content-Security-Policy-Report-Only', '/sha256-dGVzdA==/');
        $this->assertHeaderPcre('Content-Security-Policy-Report-Only', '/sha256-YWJj/');
    }
}
