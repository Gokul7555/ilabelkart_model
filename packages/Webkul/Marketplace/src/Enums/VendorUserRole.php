<?php

namespace Webkul\Marketplace\Enums;

enum VendorUserRole: string
{
    case OWNER = 'owner';
    case ORDERS = 'orders';
    case CATALOG = 'catalog';
    case ACCOUNTS = 'accounts';
}
