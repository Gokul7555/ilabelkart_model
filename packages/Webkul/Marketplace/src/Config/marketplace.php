<?php

return [
    'otp' => [
        'length' => 6,
        'ttl_minutes' => 10,
        'max_attempts' => 5,
    ],

    'certificate_expiry_warning_days' => 30,

    'orders' => [
        'default_lead_days' => 7,
        'rejection_reasons' => ['no_stock', 'cannot_meet_date', 'artwork_issue', 'pricing_error', 'other'],
        'couriers' => ['Delhivery', 'Blue Dart', 'DTDC', 'Ekart', 'Xpressbees', 'India Post', 'Own fleet', 'Other'],
    ],

    'upload' => [
        'max_kb' => 5120,
        'mimes' => 'pdf,jpg,jpeg,png',
    ],

    'label_types' => [
        'woven_label',
        'printed_label',
        'care_label',
        'size_label',
        'hang_tag',
        'sticker',
        'heat_transfer',
        'patch',
        'barcode_label',
        'rfid_tag',
    ],

    'finishes' => [
        'matte',
        'gloss',
        'satin',
        'laser_cut',
        'ultrasonic_cut',
        'folded',
        'die_cut',
    ],

    'business_types' => [
        'proprietorship',
        'partnership',
        'llp',
        'private_limited',
        'public_limited',
    ],

    'print_methods' => [
        'woven',
        'printed_satin',
        'heat_transfer',
        'screen_print',
        'offset',
        'flexo',
        'digital',
        'rfid',
    ],

    'materials' => [
        'polyester',
        'satin',
        'cotton',
        'nylon_taffeta',
        'paper_board',
        'kraft',
        'pvc',
        'tpu',
    ],
];
