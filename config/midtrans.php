<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-xHnI3e_f5xJ1QG_3fG_L1Q_M'), // Dummy sandbox server key
    'client_key' => env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-DqWqH8A2L4_2xW_W'), // Dummy sandbox client key
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];
