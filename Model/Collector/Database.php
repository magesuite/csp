<?php

declare(strict_types=1);

namespace MageSuite\Csp\Model\Collector;

class Database implements \Magento\Csp\Api\PolicyCollectorInterface
{
    protected \MageSuite\Csp\Helper\Configuration $configuration;

    public function __construct(\MageSuite\Csp\Helper\Configuration $configuration)
    {
        $this->configuration = $configuration;
    }

    public function collect(array $defaultPolicies = []): array
    {
        foreach ($defaultPolicies as $type => $policy) {
            $domainList = $this->configuration->getPolicyDomainList($type);

            if (empty($domainList)) {
                continue;
            }

            $domainList = array_map('trim', explode(',', $domainList));
            $defaultPolicies[] = new \Magento\Csp\Model\Policy\FetchPolicy(
                $type,
                $policy->isNoneAllowed(),
                $domainList
            );
        }

        return $defaultPolicies;
    }
}
