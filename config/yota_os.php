<?php

return [
    'api_base_url' => rtrim((string) env('YOTA_OS_API_URL', 'https://os.siyota.or.id'), '/'),
    'api_key' => env('YOTA_PUBLIC_API_KEY', ''),
    'sync_secret' => env('YOTA_PUBLIC_SYNC_SECRET', ''),
    'cache_ttl' => (int) env('YOTA_OS_CACHE_TTL', 300),
];
