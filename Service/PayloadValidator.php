<?php
declare(strict_types=1);

namespace MageSuite\Csp\Service;

class PayloadValidator
{
    public function validate($payload): bool
    {
        if (!is_array($payload)) {
            throw new \Magento\Framework\Exception\ValidatorException(
                __('Invalid CSP report payload')
            );
        }

        if (!isset($payload['type']) || $payload['type'] !== 'csp-violation') {
            throw new \Magento\Framework\Exception\ValidatorException(
                __('Invalid CSP report type.')
            );
        }

        if (!isset($payload['body']['blockedURL'], $payload['body']['documentURL'], $payload['body']['effectiveDirective'])) {
            throw new \Magento\Framework\Exception\ValidatorException(
                __('Invalid CSP report payload')
            );
        }

        return true;
    }

}
