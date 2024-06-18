<?php
declare(strict_types=1);

namespace MageSuite\Csp\Helper;

class Configuration
{
    protected \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig;

    public function __construct(\Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    public function getPolicyDomainList(string $type): string
    {
        return (string)$this->scopeConfig->getValue('csp/domain/' . $type);
    }
}
