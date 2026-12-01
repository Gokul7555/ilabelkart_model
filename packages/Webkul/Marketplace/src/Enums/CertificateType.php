<?php

namespace Webkul\Marketplace\Enums;

enum CertificateType: string
{
    case OEKO_TEX = 'oeko_tex';
    case FSC = 'fsc';
    case ISO_9001 = 'iso_9001';
    case GOTS = 'gots';
    case OTHER = 'other';
}
