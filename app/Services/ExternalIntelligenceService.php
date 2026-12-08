<?php

namespace App\Services;

use App\Models\Location;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ExternalIntelligenceService
{
    /**
     * Fetch maritime weather telemetry for monitored ports using Open-Meteo with caching & graceful fallback.
     *
     * @param  Collection<int, Location>  $locations
     * @return array<int, array<string, mixed>>
     */
    public function getMaritimeWeatherForLocations(Collection $locations): array
    {
        return $locations->map(function (Location $location): array {
            $cacheKey = "cargotrace.weather.{$location->id}";

            return Cache::remember($cacheKey, 900, function () use ($location): array {
                return $this->fetchPortWeather($location);
            });
        })->values()->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function fetchPortWeather(Location $location): array
    {
        $url = (string) config('cargotrace.external.weather_url');
        $timeout = (int) config('cargotrace.external.timeout_seconds', 5);

        try {
            $response = Http::timeout($timeout)
                ->retry(1, 150)
                ->acceptJson()
                ->get($url, [
                    'latitude' => $location->latitude,
                    'longitude' => $location->longitude,
                    'current' => 'temperature_2m,relative_humidity_2m,pressure_msl,wind_speed_10m,weather_code',
                ]);

            if ($response->successful()) {
                $current = $response->json('current');
                if (is_array($current) && isset($current['temperature_2m'])) {
                    $wind = (float) ($current['wind_speed_10m'] ?? 12.0);
                    $code = (int) ($current['weather_code'] ?? 1);

                    return $this->formatWeatherPayload(
                        $location,
                        (float) $current['temperature_2m'],
                        (int) ($current['relative_humidity_2m'] ?? 75),
                        (int) round((float) ($current['pressure_msl'] ?? 1011)),
                        $wind,
                        $code,
                        'live'
                    );
                }
            }
        } catch (Throwable $e) {
            Log::warning('Open-Meteo weather request failed, using deterministic fallback.', [
                'location_id' => $location->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $this->buildFallbackWeather($location);
    }

    /**
     * Geocode a city, port, or address via OpenStreetMap Nominatim with timeout and error handling.
     *
     * @return array{ok: bool, source: string, results: list<array<string, mixed>>, error: ?string}
     */
    public function geocode(string $query): array
    {
        $query = trim($query);
        if ($query === '') {
            return ['ok' => false, 'source' => 'validation', 'results' => [], 'error' => 'Search query is required.'];
        }

        $cacheKey = 'cargotrace.geocode.'.md5(strtolower($query));

        return Cache::remember($cacheKey, 3600, function () use ($query): array {
            $url = (string) config('cargotrace.external.geocoding_url');
            $userAgent = (string) config('cargotrace.external.geocoding_user_agent');
            $timeout = (int) config('cargotrace.external.timeout_seconds', 5);

            try {
                $response = Http::timeout($timeout)
                    ->withHeaders(['User-Agent' => $userAgent])
                    ->acceptJson()
                    ->get($url, [
                        'q' => $query,
                        'format' => 'json',
                        'limit' => 5,
                        'addressdetails' => 1,
                    ]);

                if (! $response->successful()) {
                    return [
                        'ok' => false,
                        'source' => 'nominatim',
                        'results' => [],
                        'error' => 'Geocoding provider returned HTTP '.$response->status(),
                    ];
                }

                $items = $response->json();
                if (! is_array($items) || empty($items)) {
                    return [
                        'ok' => true,
                        'source' => 'nominatim',
                        'results' => [],
                        'error' => null,
                    ];
                }

                $results = collect($items)->map(fn (array $item): array => [
                    'display_name' => $item['display_name'] ?? $query,
                    'latitude' => (float) ($item['lat'] ?? 0),
                    'longitude' => (float) ($item['lon'] ?? 0),
                    'city' => $item['address']['city']
                        ?? $item['address']['town']
                        ?? $item['address']['state']
                        ?? $query,
                    'country' => $item['address']['country'] ?? 'Unknown',
                ])->values()->all();

                return [
                    'ok' => true,
                    'source' => 'nominatim',
                    'results' => $results,
                    'error' => null,
                ];
            } catch (Throwable $e) {
                Log::warning('Nominatim geocoding error', ['query' => $query, 'error' => $e->getMessage()]);

                return [
                    'ok' => false,
                    'source' => 'nominatim',
                    'results' => [],
                    'error' => 'Geocoding service temporarily unavailable: '.$e->getMessage(),
                ];
            }
        });
    }

    /**
     * Fetch FX rates for ALL world currencies via Open ExchangeRate-API / Frankfurter with deterministic fallback.
     *
     * @return array{ok: bool, source: string, base: string, date: string, count: int, rates: array<string, float>, meta: array<string, array{name: string, country: string}>, error: ?string}
     */
    public function getExchangeRates(string $base = 'USD'): array
    {
        $base = strtoupper(preg_replace('/[^A-Za-z]/', '', $base) ?: 'USD');
        if (strlen($base) !== 3) {
            $base = 'USD';
        }

        return Cache::remember("cargotrace.world_fx.{$base}", 1800, function () use ($base): array {
            $worldUrl = rtrim((string) config('cargotrace.external.world_currency_url', 'https://open.er-api.com/v6/latest'), '/');
            $frankfurterUrl = (string) config('cargotrace.external.currency_url');
            $timeout = (int) config('cargotrace.external.timeout_seconds', 5);
            $meta = WorldCurrencyCatalog::metadataMap();

            try {
                $response = Http::timeout($timeout)
                    ->acceptJson()
                    ->get("{$worldUrl}/{$base}");

                if ($response->successful() && $response->json('result') === 'success') {
                    $rates = $response->json('rates');
                    if (is_array($rates) && count($rates) > 20) {
                        unset($rates[$base]);
                        $cleanRates = $this->prioritizeWorldRates(array_map('floatval', $rates));

                        return [
                            'ok' => true,
                            'source' => 'open_er_api_live',
                            'base' => $base,
                            'date' => now()->toDateString(),
                            'count' => count($cleanRates),
                            'rates' => $cleanRates,
                            'meta' => $meta,
                            'error' => null,
                        ];
                    }
                }
            } catch (Throwable $e) {
                Log::warning('Open ER-API world FX failed, trying Frankfurter.', ['error' => $e->getMessage()]);
            }

            try {
                $response = Http::timeout($timeout)
                    ->acceptJson()
                    ->get($frankfurterUrl, ['from' => $base]);

                if ($response->successful()) {
                    $rates = $response->json('rates');
                    if (is_array($rates) && ! empty($rates)) {
                        $merged = array_merge(WorldCurrencyCatalog::crossRates($base), array_map('floatval', $rates));
                        unset($merged[$base]);
                        $cleanRates = $this->prioritizeWorldRates($merged);

                        return [
                            'ok' => true,
                            'source' => 'frankfurter_live',
                            'base' => $base,
                            'date' => (string) ($response->json('date') ?? now()->toDateString()),
                            'count' => count($cleanRates),
                            'rates' => $cleanRates,
                            'meta' => $meta,
                            'error' => null,
                        ];
                    }
                }
            } catch (Throwable $e) {
                Log::warning('Currency FX API failed, using world fallback rates.', ['error' => $e->getMessage()]);
            }

            $fallbackRates = $this->prioritizeWorldRates(WorldCurrencyCatalog::crossRates($base));

            return [
                'ok' => false,
                'source' => 'fallback_reference',
                'base' => $base,
                'date' => now()->toDateString(),
                'count' => count($fallbackRates),
                'rates' => $fallbackRates,
                'meta' => $meta,
                'error' => 'Using built-in global reference exchange rates (live FX feed unreachable).',
            ];
        });
    }

    /**
     * Keep major trade & CargoTrace corridor currencies first, followed alphabetically by all remaining currencies.
     *
     * @param  array<string, float>  $rates
     * @return array<string, float>
     */
    private function prioritizeWorldRates(array $rates): array
    {
        $priority = ['USD', 'IDR', 'EUR', 'SGD', 'JPY', 'GBP', 'CNY', 'AUD', 'MYR', 'KRW', 'THB', 'SAR', 'AED', 'CAD', 'CHF', 'INR', 'HKD', 'TWD', 'VND', 'PHP'];
        $ordered = [];

        foreach ($priority as $code) {
            if (isset($rates[$code])) {
                $ordered[$code] = $rates[$code];
                unset($rates[$code]);
            }
        }

        ksort($rates);

        return $ordered + $rates;
    }

    /**
     * @return array<string, mixed>
     */
    private function formatWeatherPayload(
        Location $location,
        float $tempC,
        int $humidity,
        int $pressure,
        float $windSpeed,
        int $weatherCode,
        string $source
    ): array {
        [$conditionLabel, $icon] = $this->mapWeatherCode($weatherCode);

        $status = 'NORMAL';
        $statusBadge = 'AMAN BERLAYAR';

        if ($windSpeed >= 38 || in_array($weatherCode, [95, 96, 99, 45, 48], true)) {
            $status = 'ALERT';
            $statusBadge = 'PERINGATAN CUACA';
        } elseif ($windSpeed >= 24 || in_array($weatherCode, [63, 65, 80, 81, 82], true)) {
            $status = 'WASPADA';
            $statusBadge = 'WASPADA OMBAK';
        } elseif ($location->code === 'IDSUB') {
            $statusBadge = 'OPERASIONAL LANCAR';
        }

        $waveHeight = round(max(0.3, min(4.8, ($windSpeed / 12) + ($status === 'ALERT' ? 1.4 : 0.2))), 1);
        $visibilityKm = $status === 'ALERT' ? 2.4 : ($status === 'WASPADA' ? 6.5 : 14.0);

        return [
            'location_id' => $location->id,
            'code' => $location->code,
            'name' => $location->name,
            'city' => strtoupper($location->city),
            'country' => strtoupper($location->country),
            'latitude' => $location->latitude,
            'longitude' => $location->longitude,
            'temperature_c' => round($tempC),
            'humidity_pct' => $humidity,
            'pressure_hpa' => $pressure,
            'wind_kmh' => round($windSpeed, 1),
            'wave_m' => $waveHeight,
            'visibility_km' => $visibilityKm,
            'condition' => $conditionLabel,
            'icon' => $icon,
            'operational_status' => $status,
            'status_badge' => $statusBadge,
            'source' => $source,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildFallbackWeather(Location $location): array
    {
        $presets = [
            'IDJKT' => [30, 78, 1010, 14.2, 2],
            'IDSUB' => [32, 68, 1012, 11.8, 0],
            'SGSIN' => [29, 84, 1009, 15.6, 61],
            'NLRTM' => [11, 86, 1004, 27.5, 63],
            'DEHAM' => [9, 88, 1001, 29.0, 80],
            'USLAX' => [21, 64, 1016, 12.0, 1],
            'USSEA' => [12, 91, 998, 41.2, 45],
            'USMIA' => [27, 76, 1013, 18.4, 2],
            'KRPUS' => [15, 62, 1015, 16.0, 1],
            'JPTYO' => [16, 60, 1017, 13.5, 0],
        ];

        [$temp, $hum, $pres, $wind, $code] = $presets[$location->code] ?? [24, 72, 1012, 14.0, 1];

        return $this->formatWeatherPayload($location, $temp, $hum, $pres, $wind, $code, 'fallback_cache');
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function mapWeatherCode(int $code): array
    {
        return match (true) {
            $code === 0 => ['Cerah', 'sun'],
            in_array($code, [1, 2, 3], true) => ['Berawan Sebagian', 'partly-cloudy'],
            in_array($code, [45, 48], true) => ['Kabut Tebal', 'fog'],
            in_array($code, [51, 53, 55, 61, 80], true) => ['Hujan Ringan', 'rain'],
            in_array($code, [63, 65, 81, 82], true) => ['Hujan Deras', 'storm'],
            $code >= 95 => ['Badai Petir', 'storm'],
            default => ['Berawan', 'cloudy'],
        };
    }
}
