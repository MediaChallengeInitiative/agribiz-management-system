<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Performance Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains various performance settings for optimizing the
    | agricultural business management system.
    |
    */

    'cache' => [
        'enabled' => env('CACHE_ENABLED', true),
        'default_ttl' => env('CACHE_DEFAULT_TTL', 3600), // 1 hour
        
        'dashboard' => [
            'stats_ttl' => 300,      // 5 minutes
            'activities_ttl' => 120, // 2 minutes
            'charts_ttl' => 600,     // 10 minutes
        ],
        
        'database' => [
            'branches_ttl' => 1800,  // 30 minutes
            'roles_ttl' => 3600,     // 1 hour
            'settings_ttl' => 1800,  // 30 minutes
        ],
        
        'reports' => [
            'ttl' => 900,            // 15 minutes
            'export_ttl' => 300,     // 5 minutes
        ],
    ],

    'database' => [
        'query_log' => env('DB_QUERY_LOG', false),
        'slow_query_threshold' => env('DB_SLOW_QUERY_THRESHOLD', 1000), // ms
        'max_query_count' => env('DB_MAX_QUERY_COUNT', 50),
    ],

    'pagination' => [
        'default_per_page' => 15,
        'max_per_page' => 100,
    ],

    'assets' => [
        'lazy_loading' => true,
        'image_optimization' => true,
        'cdn_enabled' => env('CDN_ENABLED', false),
        'cdn_url' => env('CDN_URL', ''),
    ],

    'api' => [
        'rate_limit' => env('API_RATE_LIMIT', 60),
        'cache_responses' => env('API_CACHE_RESPONSES', true),
        'response_ttl' => env('API_RESPONSE_TTL', 300),
    ],

    'monitoring' => [
        'enabled' => env('PERFORMANCE_MONITORING', true),
        'log_slow_requests' => true,
        'slow_request_threshold' => 1000, // ms
        'memory_limit_warning' => 50, // MB
    ],

    'optimization' => [
        'eager_loading' => true,
        'select_specific_columns' => true,
        'use_indexes' => true,
        'compress_responses' => env('COMPRESS_RESPONSES', true),
    ],

];