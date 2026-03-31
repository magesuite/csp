<?php

declare(strict_types=1);

namespace MageSuite\Csp\ViewModel;

class NonceInjector implements \Magento\Framework\View\Element\Block\ArgumentInterface
{
    public function __construct(
        protected \Magento\Csp\Helper\CspNonceProvider $cspNonceProvider,
    ) {
    }

    public function getNonce(): string
    {
        return $this->cspNonceProvider->generateNonce();
    }
}
