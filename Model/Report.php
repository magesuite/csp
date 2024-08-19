<?php
declare(strict_types=1);

namespace MageSuite\Csp\Model;

class Report extends \Magento\Framework\Model\AbstractModel implements \MageSuite\Csp\Api\Data\ReportInterface
{
    protected $_eventPrefix = 'csp_report';
    protected $_eventObject = 'csp_report';

    protected function _construct(): void
    {
        $this->_init(\MageSuite\Csp\Model\ResourceModel\Report::class);
    }

    public function getBlockedUri(): string
    {
        return $this->getData(self::BLOCKED_URI);
    }

    public function setBlockedUri(string $blockedUri): self
    {
        return $this->setData(self::BLOCKED_URI, $blockedUri);
    }

    public function getDocumentUri(): string
    {
        return $this->getData(self::DOCUMENT_URI);
    }

    public function setDocumentUri(string $documentUri): self
    {
        return $this->setData(self::DOCUMENT_URI, $documentUri);
    }

    public function getEffectiveDirective(): string
    {
        return $this->getData(self::EFFECTIVE_DIRECTIVE);
    }

    public function setEffectiveDirective(string $effectiveDirective): self
    {
        return $this->setData(self::EFFECTIVE_DIRECTIVE, $effectiveDirective);
    }

    public function getChecksum(): string
    {
        return $this->getData(self::CHECKSUM_FIELD);
    }

    public function setChecksum(string $checksum): self
    {
        return $this->setData(self::CHECKSUM, $checksum);
    }

    public function getCreatedAt(): string
    {
        return $this->getData(self::CREATED_AT);
    }

    public function setCreatedAt(string $createdAt): self
    {
        return $this->setData(self::CREATED_AT, $createdAt);
    }
}
