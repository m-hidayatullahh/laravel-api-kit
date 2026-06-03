<?php

return [

    /*
    |--------------------------------------------------------------------------
    | API Prefix
    |--------------------------------------------------------------------------
    | Used by the exception renderer to decide whether a request should
    | receive a standardized JSON error response. Requests under this prefix
    | (or any request that expectsJson) will be handled.
    */
    'api_prefix' => env('API_KIT_PREFIX', 'api'),

    /*
    |--------------------------------------------------------------------------
    | Debug Output
    |--------------------------------------------------------------------------
    | When true, 5xx responses include exception class/file/line for debugging.
    | null = follow the framework's app.debug flag.
    */
    'debug' => env('API_KIT_DEBUG', null),

    /*
    |--------------------------------------------------------------------------
    | Include Machine-Readable Error Code
    |--------------------------------------------------------------------------
    | When true, error responses include a stable "code" key (e.g.
    | VALIDATION_FAILED) on top of the human-readable message. Keep it off to
    | match the minimal default envelope; turn on for stricter API contracts.
    */
    'include_code' => env('API_KIT_INCLUDE_CODE', false),

    /*
    |--------------------------------------------------------------------------
    | Envelope Keys
    |--------------------------------------------------------------------------
    | Rename top-level keys without touching code. Useful when migrating
    | legacy clients incrementally.
    */
    'keys' => [
        'success' => 'success',
        'message' => 'message',
        'data'    => 'data',
        'errors'  => 'errors',
        'code'    => 'code',
        'meta'    => 'meta',
        'links'   => 'links',
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Strategy
    |--------------------------------------------------------------------------
    | The exception renderer logs unexpected (5xx) errors. Client errors (4xx)
    | are intentionally NOT logged by default to avoid noise.
    */
    'logging' => [
        'enabled'           => env('API_KIT_LOG_ENABLED', true),
        'channel'           => env('API_KIT_LOG_CHANNEL', null), // null = default channel
        'level'             => env('API_KIT_LOG_LEVEL', 'error'),
        'log_client_errors' => env('API_KIT_LOG_CLIENT_ERRORS', false),
    ],
];
