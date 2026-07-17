<?php

return [
    'route_prefix' => 'affiliate-management',
    'route_name_prefix' => 'affiliate-management.',
    'middleware' => ['web', 'auth'],
    'auth_guard' => null,

    'models' => [
        'user' => App\Models\User::class,
        'order' => App\Models\Order::class,
    ],

    'tables' => [
        'users' => 'users',
        'affiliate_ranks' => 'affiliate_ranks',
        'affiliates' => 'affiliates',
        'affiliate_order_links' => 'affiliate_order_links',
    ],

    'user_columns' => [
        'name' => 'name',
        'email' => 'email',
        'phone' => 'phone',
        'avatar' => 'avatar',
        'password' => 'password',
    ],

    'order_columns' => [
        'code' => 'code',
        'email' => 'email',
        'status' => 'status',
        'amount' => 'total',
        'created_at' => 'created_at',
    ],

    'order_statuses' => [
        1 => 'Pending payment',
        2 => 'In progress',
        3 => 'Completed',
        4 => 'Canceled',
        5 => 'Refunded',
    ],

    'client_url' => env('AFFILIATE_CLIENT_URL', env('APP_URL')),
    'referral_path' => '/ref/{code}',
    'ref_code_length' => 10,
    'currency' => env('AFFILIATE_CURRENCY', 'USD'),
    'money_precision' => 2,
    'orders_per_page' => 10,

    'ui' => [
        'brand' => env('AFFILIATE_BRAND', 'Affiliate Management'),
        'logo_url' => env('AFFILIATE_LOGO_URL'),
        'primary_color' => env('AFFILIATE_PRIMARY_COLOR', '#e73121'),
    ],

    'default_ranks' => [
        [
            'name' => 'Starter',
            'commission_rate' => 5,
            'min_earned' => 0,
            'color' => '#64748b',
            'is_active' => true,
        ],
    ],
];
