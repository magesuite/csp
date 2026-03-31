<?php

declare(strict_types=1);

namespace MageSuite\Csp\Helper;

class Configuration
{
    public const XML_PATH_CSP_REPORT_ENABLED = 'magesuite_csp/report/is_enabled';
    public const XML_PATH_CSP_REPORT_DELETE_OLDER_THAN = 'magesuite_csp/report/delete_older_than';
    public const XML_PATH_CSP_REPORT_INCLUDE_DOCUMENT_URI = 'magesuite_csp/report/include_document_uri';
    public const XML_PATH_NONCE_INJECTOR_IS_ENABLED = 'magesuite_csp/nonce/is_enabled';

    protected \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig;

    public function __construct(\Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    public function isReportingEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_CSP_REPORT_ENABLED);
    }

    public function getDeleteReportOlderThanDays(): int
    {
        return (int)$this->scopeConfig->getValue(self::XML_PATH_CSP_REPORT_DELETE_OLDER_THAN);
    }

    public function getPolicyDomainList(string $type): string
    {
        return (string)$this->scopeConfig->getValue('csp/domain/' . $type);
    }

    public function getPolicyHashList(string $type): string
    {
        return (string)$this->scopeConfig->getValue('csp/hash/' . $type);
    }

    public function includeDocumentUri(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_CSP_REPORT_INCLUDE_DOCUMENT_URI);
    }

    public function isNonceInjectorEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_NONCE_INJECTOR_IS_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }
}
