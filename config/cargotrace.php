<?php

return [
    'group_scenario' => env('CARGOTRACE_GROUP_SCENARIO', 'Group A: Southeast Asia -> Europe (12h SLA Threshold)'),
    'delay_threshold_hours' => (float) env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 12),
    'severity_bounds' => [
        'low_max_hours' => 6,
        'medium_max_hours' => 24,
    ],
    'external' => [
        'weather_url' => env('OPEN_METEO_URL', 'https://api.open-meteo.com/v1/forecast'),
        'geocoding_url' => env('NOMINATIM_URL', 'https://nominatim.openstreetmap.org/search'),
        'geocoding_user_agent' => env('NOMINATIM_USER_AGENT', 'CargoTraceSpaceVisibility/1.0 (contact@cargotrace.local)'),
        'currency_url' => env('FRANKFURTER_URL', 'https://api.frankfurter.app/latest'),
        'world_currency_url' => env('WORLD_FX_URL', 'https://open.er-api.com/v6/latest'),
        'timeout_seconds' => (int) env('EXTERNAL_API_TIMEOUT', 5),
    ],
];
