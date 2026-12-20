<?php

return [
    // Existing — your local scanner bridge (dphost proxy)
    'scanner_host' => env('FINGERPRINT_SCANNER_HOST', 'http://localhost:8766'),

    // New — the Node.js match service
    'match_service_url'     => env('FINGERPRINT_MATCH_SERVICE_URL',   'http://127.0.0.1:8765'),
    'match_service_token'   => env('FINGERPRINT_MATCH_SERVICE_TOKEN', ''),
    'match_service_timeout' => env('FINGERPRINT_MATCH_SERVICE_TIMEOUT', 30),
];
