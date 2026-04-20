<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    | Server Key & Client Key diambil dari dashboard Midtrans.
    | https://dashboard.midtrans.com → Settings → Access Keys
    */

    'server_key'    => env('MIDTRANS_SERVER_KEY', ''),
    'client_key'    => env('MIDTRANS_CLIENT_KEY', ''),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized'  => true,
    'is_3ds'        => true,

    /*
    |--------------------------------------------------------------------------
    | Tarif biaya magang per hari kerja
    |--------------------------------------------------------------------------
    */
    'tarif_per_hari' => env('MAGANG_TARIF_PER_HARI', 10000),
];
