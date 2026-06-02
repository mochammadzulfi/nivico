<?php

return [

    'bank' => [
        'name'    => env('STORE_BANK_NAME', 'BCA'),
        'account' => env('STORE_BANK_ACCOUNT', ''),
        'holder'  => env('STORE_BANK_HOLDER', ''),
    ],

    'default_product_weight' => (int) env('DEFAULT_PRODUCT_WEIGHT', 1000),

    'stock_hold_minutes' => (int) env('STOCK_HOLD_MINUTES', 120),

    'free_shipping_min' => 150000, // gratis ongkir min belanja (display)

];
