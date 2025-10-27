<?php

declare(strict_types=1);

namespace MageSuite\Csp\Plugin\Magento\Csp\Model\Mode\ConfigManager;

class InjectCspReportUri
{
    public const CSP_REPORT_URI = 'csp/report';

    protected \MageSuite\Csp\Helper\Configuration $config;
    protected \Magento\Framework\UrlInterface $urlBuilder;
    protected \Magento\Framework\App\State $state;

    public function __construct(
        \MageSuite\Csp\Helper\Configuration $config,
        \Magento\Framework\UrlInterface $urlBuilder,
        \Magento\Framework\App\State $state
    ) {
        $this->config = $config;
        $this->urlBuilder = $urlBuilder;
        $this->state = $state;
    }

    public function afterGetConfigured(
        \Magento\Csp\Model\Mode\ConfigManager $subject,
        \Magento\Csp\Api\Data\ModeConfiguredInterface $result,
    ): \Magento\Csp\Api\Data\ModeConfiguredInterface {
        if ($result->getReportUri() !== null || !$this->config->isReportingEnabled()) {
            return $result;
        }

        return new \Magento\Csp\Model\Mode\Data\ModeConfigured(
            $result->isReportOnly(),
            $this->urlBuilder->getUrl(self::CSP_REPORT_URI)
        );
    }
}
