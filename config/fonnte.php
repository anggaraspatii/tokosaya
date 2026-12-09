<?php

return [
    'token' => env('FONNTE_TOKEN'),

    'url' => env(
        'FONNTE_URL',
        env('FONNTE_API_URL', 'https://api.fonnte.com/send')
    ),

    'aktif' => (bool) env('FONNTE_AKTIF', false),

    'alihkan_ke' => env('FONNTE_ALIHKAN_KE'),

    'batas_per_jam' => 5,
];
