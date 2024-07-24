<?php

declare(strict_types=1);

namespace MageSuite\Csp\Model\Collector;

class Cdn implements \Magento\Csp\Api\PolicyCollectorInterface
{
    protected array $allowedTypes = [
        'connect-src',
        'font-src',
        'img-src',
        'script-src',
        'style-src',
        'default-src',
        'form-action',
        'frame-src',
        'object-src',
        'media-src',
    ];

    protected \Magento\Store\Model\StoreManagerInterface $storeManager;

    public function __construct(\Magento\Store\Model\StoreManagerInterface $storeManager)
    {
        $this->storeManager = $storeManager;
    }

    public function collect(array $defaultPolicies = []): array
    {
        $domain = $this->getDomain();

        if ($domain === null) {
            return $defaultPolicies;
        }

        foreach ($defaultPolicies as $policy) {
            if (!in_array($policy->getId(), $this->allowedTypes)) {
                continue;
            }

            $defaultPolicies[] = new \Magento\Csp\Model\Policy\FetchPolicy(
                $policy->getId(),
                $policy->isNoneAllowed(),
                [$domain]
            );
        }

        return $defaultPolicies;
    }

    protected function getDomain(): ?string
    {
        $store = $this->storeManager->getStore();
        $mediaUrl = $store->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        $domain = parse_url($mediaUrl, PHP_URL_HOST); // phpcs:ignore Magento2.Functions.DiscouragedFunction

        if (filter_var($domain, FILTER_VALIDATE_DOMAIN) && !str_contains($store->getBaseUrl(), $domain)) {
            return $domain;
        }

        return null;
    }
}
