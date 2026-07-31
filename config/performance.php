<?php

/**
 * Performance tuning for LAN server (1 server, ~15 clients).
 * Bump asset_version after deploying new CSS/JS to invalidate browser cache.
 */
return [

    'asset_version' => env('ASSET_VERSION', '1'),

    'query_log' => env('QUERY_LOG', false),

    'cache_ttl' => [
        'dashboard' => (int) env('CACHE_TTL_DASHBOARD', 120),
        'master' => (int) env('CACHE_TTL_MASTER', 3600),
        'counts' => (int) env('CACHE_TTL_COUNTS', 600),
    ],

];
