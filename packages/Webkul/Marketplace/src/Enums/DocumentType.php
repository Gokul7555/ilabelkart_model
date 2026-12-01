<?php

namespace Webkul\Marketplace\Enums;

enum DocumentType: string
{
    case PAN = 'pan';
    case GST = 'gst';
    case CANCELLED_CHEQUE = 'cancelled_cheque';
    case MSME = 'msme';

    /**
     * The document types a vendor must have verified before approval.
     *
     * @return self[]
     */
    public static function required(): array
    {
        return [self::PAN, self::GST, self::CANCELLED_CHEQUE];
    }

    /**
     * Whether the document type is required for KYC.
     */
    public function isRequired(): bool
    {
        return in_array($this, self::required(), true);
    }
}
