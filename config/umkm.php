<?php

return [
    /*
    |--------------------------------------------------------------------------
    | UMKM Business Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for general UMKM operations such as default WhatsApp settings,
    | country codes, and message templates.
    |
    */

    'whatsapp' => [
        // Default country code for formatting WhatsApp numbers
        'country_code' => '62',
        
        // Default fallback number if UMKM has no specific number
        'default_number' => env('UMKM_DEFAULT_WA', '6281234567890'),
        
        // Message template
        'message_template' => "Halo *[UMKM_NAME]*\nSaya ingin memesan:\n\n[ORDER_ITEMS]\n\nNama: [BUYER_NAME]\nAlamat: [BUYER_ADDRESS]\nCatatan: [BUYER_NOTES]\n\nTerima kasih.",
    ]
];
