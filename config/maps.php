<?php

return [
    'kunci' => env('GOOGLE_MAPS_KEY', ''),
    'map_id' => env('GOOGLE_MAPS_MAP_ID', 'DEMO_MAP_ID'),
    'embed' => env('GOOGLE_MAPS_EMBED', true),

    'awal' => [
        'lintang' => -8.6566,
        'bujur' => 115.2163,
        'zoom' => 16,
    ],
];
