<?php

$weekdays = array_map(fn ($day) => [
    'title' => 'marketplace::app.configuration.weekdays.'.$day,
    'value' => $day,
], ['monday', 'tuesday', 'wednesday', 'thursday', 'friday']);

return [
    [
        'key' => 'marketplace',
        'name' => 'marketplace::app.configuration.title',
        'info' => 'marketplace::app.configuration.info',
        'sort' => 4,
    ], [
        'key' => 'marketplace.settings',
        'name' => 'marketplace::app.configuration.settings.title',
        'info' => 'marketplace::app.configuration.settings.info',
        'icon' => 'settings/store.svg',
        'sort' => 1,
    ], [
        'key' => 'marketplace.settings.commission',
        'name' => 'marketplace::app.configuration.commission.title',
        'info' => 'marketplace::app.configuration.commission.info',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'default_rate',
                'title' => 'marketplace::app.configuration.commission.default-rate',
                'type' => 'number',
                'default' => 10,
                'validation' => 'required|numeric|min:0|max:100',
            ], [
                'name' => 'tds_rate',
                'title' => 'marketplace::app.configuration.commission.tds-rate',
                'type' => 'number',
                'default' => 1,
                'validation' => 'required|numeric|min:0|max:100',
            ],
        ],
    ], [
        'key' => 'marketplace.settings.payouts',
        'name' => 'marketplace::app.configuration.payouts.title',
        'info' => 'marketplace::app.configuration.payouts.info',
        'sort' => 2,
        'fields' => [
            [
                'name' => 'return_window_days',
                'title' => 'marketplace::app.configuration.payouts.return-window',
                'type' => 'number',
                'default' => 7,
                'validation' => 'required|integer|min:0|max:90',
            ], [
                'name' => 'cycle',
                'title' => 'marketplace::app.configuration.payouts.cycle',
                'type' => 'select',
                'default' => 'weekly',
                'options' => [
                    ['title' => 'marketplace::app.configuration.payouts.cycles.weekly', 'value' => 'weekly'],
                    ['title' => 'marketplace::app.configuration.payouts.cycles.biweekly', 'value' => 'biweekly'],
                    ['title' => 'marketplace::app.configuration.payouts.cycles.monthly', 'value' => 'monthly'],
                ],
            ], [
                'name' => 'weekday',
                'title' => 'marketplace::app.configuration.payouts.weekday',
                'type' => 'select',
                'default' => 'monday',
                'options' => $weekdays,
            ],
        ],
    ], [
        'key' => 'marketplace.settings.orders',
        'name' => 'marketplace::app.configuration.orders.title',
        'info' => 'marketplace::app.configuration.orders.info',
        'sort' => 3,
        'fields' => [
            [
                'name' => 'accept_within_hours',
                'title' => 'marketplace::app.configuration.orders.accept-within',
                'type' => 'number',
                'default' => 48,
                'validation' => 'required|integer|min:1|max:720',
            ], [
                'name' => 'complaint_response_hours',
                'title' => 'marketplace::app.configuration.orders.complaint-response',
                'type' => 'number',
                'default' => 48,
                'validation' => 'required|integer|min:1|max:720',
            ], [
                'name' => 'rfq_expiry_days',
                'title' => 'marketplace::app.configuration.orders.rfq-expiry',
                'type' => 'number',
                'default' => 7,
                'validation' => 'required|integer|min:1|max:90',
            ],
        ],
    ],
];
