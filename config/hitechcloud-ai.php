<?php

// HiTechCloud AI Hub — AI Gateway: configuration of hitechcloud/ai-laravel.
// Publish with: php artisan vendor:publish --tag=hitechcloud-ai-config

return [
    // API base URL; empty uses the SDK default (https://ai-hub.hitechcloud.vn/gateway/v1).
    'base_url' => env('HITECHCLOUD_AI_URL'),

    // API key (sent as a bearer token).
    'key' => env('HITECHCLOUD_AI_KEY'),

    // Request timeout (seconds) and retry policy.
    'timeout' => (float) env('HITECHCLOUD_AI_TIMEOUT', 30),
    'max_retries' => (int) env('HITECHCLOUD_AI_MAX_RETRIES', 3),
    'max_retry_delay' => (float) env('HITECHCLOUD_AI_MAX_RETRY_DELAY', 30),

    // Extra headers sent with every request.
    'headers' => [],
];
