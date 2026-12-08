<?php

return [
    'enabled' => (bool) env('SSO_ENABLED', false),
    'idp_url' => rtrim(trim((string) env('SSO_IDP_URL', '')), '/'),
    'client_id' => trim((string) env('SSO_CLIENT_ID', 'web_utama')) ?: 'web_utama',
    'shared_secret' => (string) env('SSO_SHARED_SECRET', ''),
    'single_logout' => (bool) env('SSO_SINGLE_LOGOUT', true),
    'verify_ssl' => (bool) env('SSO_VERIFY_SSL', true),
    'timeout' => max(3, (int) env('SSO_HTTP_TIMEOUT', 10)),
    'signature_ttl_seconds' => max(15, (int) env('SSO_SIGNATURE_TTL', 60)),
];
