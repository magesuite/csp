<?php
declare(strict_types=1);

namespace MageSuite\Csp\Api\Data;

interface ReportInterface
{
    public const REPORT_ID = 'report_id';
    public const BLOCKED_URI = 'blocked_uri';
    public const DOCUMENT_URI = 'document_uri';
    public const EFFECTIVE_DIRECTIVE = 'effective_directive';
    public const CHECKSUM = 'checksum';
    public const CREATED_AT = 'created_at';

    public function getBlockedUri(): string;
    public function setBlockedUri(string $blockedUri): self;
    public function getDocumentUri(): string;
    public function setDocumentUri(string $documentUri): self;
    public function getEffectiveDirective(): string;
    public function setEffectiveDirective(string $effectiveDirective): self;
    public function getChecksum(): string;
    public function setChecksum(string $checksum): self;
    public function getCreatedAt(): string;
    public function setCreatedAt(string $createdAt): self;
}

