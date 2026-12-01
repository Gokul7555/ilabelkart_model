<?php

return [
    [
        'key' => 'marketplace',
        'name' => 'marketplace::app.acl.marketplace',
        'route' => 'admin.marketplace.vendors.index',
        'sort' => 3,
    ], [
        'key' => 'marketplace.vendors',
        'name' => 'marketplace::app.acl.vendors',
        'route' => [
            'admin.marketplace.vendors.index',
            'admin.marketplace.vendors.view',
            'admin.marketplace.vendors.files.download',
        ],
        'sort' => 1,
    ], [
        'key' => 'marketplace.vendors.decide',
        'name' => 'marketplace::app.acl.decide',
        'route' => 'admin.marketplace.vendors.decide',
        'sort' => 1,
    ], [
        'key' => 'marketplace.products',
        'name' => 'marketplace::app.acl.products',
        'route' => [
            'admin.marketplace.products.index',
            'admin.marketplace.products.view',
        ],
        'sort' => 2,
    ], [
        'key' => 'marketplace.products.decide',
        'name' => 'marketplace::app.acl.product-decide',
        'route' => 'admin.marketplace.products.decide',
        'sort' => 1,
    ], [
        'key' => 'marketplace.orders',
        'name' => 'marketplace::app.acl.orders',
        'route' => [
            'admin.marketplace.orders.index',
            'admin.marketplace.orders.view',
            'admin.marketplace.orders.invoice',
        ],
        'sort' => 3,
    ], [
        'key' => 'marketplace.orders.intervene',
        'name' => 'marketplace::app.acl.order-intervene',
        'route' => [
            'admin.marketplace.orders.cancel',
            'admin.marketplace.orders.cancellation.decline',
            'admin.marketplace.orders.delivered',
            'admin.marketplace.orders.refund',
        ],
        'sort' => 1,
    ], [
        'key' => 'marketplace.complaints',
        'name' => 'marketplace::app.acl.complaints',
        'route' => [
            'admin.marketplace.complaints.index',
            'admin.marketplace.complaints.view',
            'admin.marketplace.complaints.photo',
        ],
        'sort' => 4,
    ], [
        'key' => 'marketplace.complaints.decide',
        'name' => 'marketplace::app.acl.complaint-decide',
        'route' => [
            'admin.marketplace.complaints.decide',
            'admin.marketplace.complaints.refunded',
        ],
        'sort' => 1,
    ], [
        'key' => 'marketplace.rfqs',
        'name' => 'marketplace::app.acl.rfqs',
        'route' => [
            'admin.marketplace.rfqs.index',
            'admin.marketplace.rfqs.view',
            'admin.marketplace.rfqs.artwork',
        ],
        'sort' => 4,
    ], [
        'key' => 'marketplace.payouts',
        'name' => 'marketplace::app.acl.payouts',
        'route' => [
            'admin.marketplace.payouts.index',
            'admin.marketplace.payouts.view',
        ],
        'sort' => 4,
    ], [
        'key' => 'marketplace.payouts.manage',
        'name' => 'marketplace::app.acl.payouts-manage',
        'route' => [
            'admin.marketplace.payouts.run_cycle',
            'admin.marketplace.payouts.adjustments.store',
            'admin.marketplace.payouts.release',
            'admin.marketplace.payouts.paid',
            'admin.marketplace.payouts.hold',
            'admin.marketplace.payouts.resume',
        ],
        'sort' => 1,
    ], [
        'key' => 'marketplace.commission',
        'name' => 'marketplace::app.acl.commission',
        'route' => [
            'admin.marketplace.commission.index',
            'admin.marketplace.commission.rules.store',
            'admin.marketplace.commission.rules.destroy',
            'admin.marketplace.commission.vendors.update',
        ],
        'sort' => 5,
    ], [
        'key' => 'marketplace.vendors.verify',
        'name' => 'marketplace::app.acl.verify',
        'route' => [
            'admin.marketplace.vendors.documents.review',
            'admin.marketplace.vendors.bank.review',
            'admin.marketplace.vendors.certificates.review',
        ],
        'sort' => 2,
    ],
];
