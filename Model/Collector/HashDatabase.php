<?php

declare(strict_types=1);

namespace MageSuite\Csp\Model\Collector;

class HashDatabase implements \Magento\Csp\Api\PolicyCollectorInterface
{
    public function __construct(
        protected \MageSuite\Csp\Helper\Configuration $configuration
    ) {
    }

    public function collect(array $defaultPolicies = []): array
    {
        foreach ($defaultPolicies as $policy) {
            if (!$policy instanceof \Magento\Csp\Model\Policy\FetchPolicy) {
                continue;
            }

            $policyId = $policy->getId();
            $hashList = $this->configuration->getPolicyHashList($policyId);

            if ($hashList === '') {
                continue;
            }

            $hashes = $this->parseHashList($hashList);

            if ($hashes === []) {
                continue;
            }

            $defaultPolicies[] = new \Magento\Csp\Model\Policy\FetchPolicy(
                $policyId,
                $policy->isNoneAllowed(),
                [],
                [],
                false,
                false,
                false,
                [],
                $hashes
            );
        }

        return $defaultPolicies;
    }

    protected function parseHashList(string $hashList): array
    {
        $tokens = preg_split('/[\\s,]+/', $hashList, -1, PREG_SPLIT_NO_EMPTY);

        if (!is_array($tokens)) {
            return [];
        }

        $hashes = [];

        foreach ($tokens as $token) {
            $parsed = $this->parseSingleHashToken((string)$token);

            if ($parsed === null) {
                continue;
            }

            $hashes[$parsed['hash']] = $parsed['algorithm'];
        }

        return $hashes;
    }

    protected function parseSingleHashToken(string $token): ?array
    {
        $token = trim($token, " \t\n\r\0\x0B'\"");

        if ($token === '') {
            return null;
        }

        if (preg_match('/^(sha256|sha384|sha512)[-:](.+)$/', $token, $matches) !== 1) {
            return null;
        }

        $hash = trim((string)$matches[2]);

        if ($hash === '') {
            return null;
        }

        return [
            'algorithm' => (string)$matches[1],
            'hash' => $hash,
        ];
    }
}
