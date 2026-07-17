<?php

return [
    'app' => [
        'favicon' => env('ASSET_URL') . '/app/img/favicon.png',
        'logo' => env('ASSET_URL') . '/app/img/logo.png',
        'logo2' => env('ASSET_URL') . '/app/img/logo2.png',
        'partner_app' => env('ASSET_URL') . '/app/img/partner-app.webp',
        'order_placed' => env('ASSET_URL') . '/app/img/placed.gif',
        'order_failed' => env('ASSET_URL') . '/app/img/failed.png',
        'payment_options' => env('ASSET_URL') . '/app/img/payment-options.jpg',
        'product_thumbnail' => env('ASSET_URL') . '/app/img/product-thumbnail.png',
        'product_bundle' => env('ASSET_URL') . '/app/img/product-bundle.png',
        'collection_thumbnail' => env('ASSET_URL') . '/app/img/collection-thumbnail.png',
        'blog_thumbnail' => env('ASSET_URL') . '/app/img/blog-thumbnail.png',

    ],

    'preview' => env('PREVIEW_KEY', 'D5vwo3Q2iBUdTILUmRbbXStKKg2WzK'),

    'name' => env('APP_NAME', 'Laravel'),
    'billing_address' => "XYZ, Delhi, India - 000000",
    'gst_number' => "XXXXXXXXXXXXXXX",
    'gst_charge' => 18,

    'email' => [
        'from' => env('MAIL_FROM_ADDRESS'),
        'reply' => env('MAIL_REPLY_ADDRESS'),
        'primary' => env('MAIL_PRIMARY'),
        'secondary' =>  env('MAIL_SECONDARY'),
    ],

    'phone' => [
        'primary' => [
            'label' => '+91-999 999 9999',
            'number' => '+91999999999',
        ],
        'secondary' => [
            'label' => '+91-999 999 9999',
            'number' => '+91999999999',
        ],
    ],

    'whatsapp' => [
        'primary' => [
            'label' => '999 999 9999',
            'number' => '+91999999999',
            'message' => 'Hello ' . env('APP_NAME', 'Laravel'),
        ],
    ],

    'address' => [
        'primary' => 'L-29, Shastri Nagar, New Delhi, Delhi India - 110052',
        'secondary' => '',
    ],

    'working' => [
        'primary' => [
            'days' => 'Monday - Sunday:',
            'timing' => '10:00 AM - 9:00 PM',
        ],
    ],
    'booking_service_charge' => env('BOOKING_SERVICE_CHARGE')
];