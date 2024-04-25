<?php

declare(strict_types=1);

namespace MageSuite\Csp\Test\Integration\Model\Collector;

class CdnTest extends \Magento\TestFramework\TestCase\AbstractController
{
    /**
     * @magentoConfigFixture current_store web/unsecure/base_media_url http://cdn.domain.com/
     */
    public function testCspPolicyIncludesCdnDomain(): void
    {
        $this->dispatch('/');
        $this->assertHeaderPcre('Content-Security-Policy-Report-Only', '/cdn.domain.com/');
    }
}
