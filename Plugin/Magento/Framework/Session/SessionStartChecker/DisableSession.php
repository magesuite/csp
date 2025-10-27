<?php

declare(strict_types=1);

namespace MageSuite\Csp\Plugin\Magento\Framework\Session\SessionStartChecker;

class DisableSession
{
    public function __construct(
        protected \Magento\Framework\App\Request\Http $request
    ) {}

    public function afterCheck(\Magento\Framework\Session\SessionStartChecker $subject, bool $result): bool
    {
        $pathInfo = (string)$this->request->getPathInfo();

        if (str_contains($pathInfo, 'csp/report')) {
            return false;
        }

        return $result;
    }
}
