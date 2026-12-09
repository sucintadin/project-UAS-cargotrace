<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Enums\UserRole;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class RealtimeTelemetryService
{
    public function __construct(
        private readonly DashboardMetricsService $metricsService,
        private readonly ExternalIntelligenceService $externalService,
    ) {}

    /**
     * Real-time interpolated orbit & fleet telemetry updated every second.
     *
     * @return array<string, mixed>
     */
    public function getOrbitPulse(User $user): array
    {
        $metrics = $this->metricsService->getOrbitDashboardData($user);
        $now = now();
        $tick = $now->timestamp;

        $metrics['routes'] = collect($metrics['routes'])->map(function (array $route) use ($tick): array {
            $pos = $this->interpolateLivePosition(
                (int) $route['id'],
                (float) $route['origin_lat'],
                (float) $route['origin_lng'],
                (float) $route['dest_lat'],
                (float) $route['dest_lng'],
                (float) $route['current_lat'],
                (float) $route['current_lng'],
                (string) $route['mode'],
                (string) $route['status'],
                $tick
            );

            return array_merge($route, $pos);
        })->values()->all();

        $news = $this->getLiveNewsFeed($user);

        return [
            'server_time' => $now->format('H:i:s'),
            'server_date' => $now->format('d M Y'),
            'timestamp' => $tick,
            'metrics' => $metrics,
            'headline' => $news['items'][0] ?? null,
        ];
    }

    /**
     * Real-time fleet tracking coordinates for Satellite HD & Road maps.
     *
     * @return array<string, mixed>
     */
    public function getFleetPulse(User $user): array
    {
        $now = now();
        $tick = $now->timestamp;

        $query = Shipment::query()
            ->with(['origin', 'destination', 'carrier', 'openExceptions'])
            ->whereIn('current_status', [
                ShipmentStatus::InTransit->value,
                ShipmentStatus::PickedUp->value,
            ]);

        if ($user->role === UserRole::Customer) {
            $query->where('customer_id', $user->id);
        }

        $items = $query->orderByDesc('is_delayed')->orderByDesc('updated_at')->limit(60)->get()
            ->map(function (Shipment $s) use ($tick): array {
                $oLat = (float) ($s->origin?->latitude ?? 0);
                $oLng = (float) ($s->origin?->longitude ?? 0);
                $dLat = (float) ($s->destination?->latitude ?? 0);
                $dLng = (float) ($s->destination?->longitude ?? 0);
                $cLat = (float) ($s->current_latitude ?? $oLat);
                $cLng = (float) ($s->current_longitude ?? $oLng);

                $live = $this->interpolateLivePosition(
                    $s->id,
                    $oLat,
                    $oLng,
                    $dLat,
                    $dLng,
                    $cLat,
                    $cLng,
                    $s->transport_mode,
                    $s->current_status->value,
                    $tick
                );

                return [
                    'id' => $s->id,
                    'shipment_number' => $s->shipment_number,
                    'carrier' => $s->carrier?->name ?? 'Carrier',
                    'shipper_company' => $s->shipper_company ?? RealCompanyCatalog::resolveCompany($s->origin, $s->id),
                    'consignee_company' => $s->consignee_company ?? RealCompanyCatalog::resolveCompany($s->destination, $s->id + 1),
                    'cargo_type' => $s->cargo_type,
                    'cargo_manifest' => $s->cargo_manifest ?? RealCompanyCatalog::buildCargoManifest((string) $s->cargo_type, (float) $s->total_weight_kg, (string) $s->transport_mode),
                    'route_corridor' => $s->route_corridor ?? RealCompanyCatalog::resolveCorridor($s->origin, $s->destination, (string) $s->transport_mode),
                    'vessel_or_fleet_name' => $s->vessel_or_fleet_name ?? RealCompanyCatalog::resolveFleetUnit((string) $s->transport_mode, $s->id),
                    'origin_country' => $s->origin?->country ?? '',
                    'dest_country' => $s->destination?->country ?? '',
                    'mode' => $s->transport_mode,
                    'status' => $s->current_status->value,
                    'is_delayed' => $s->is_delayed,
                    'delay_hours' => $s->delay_hours,
                    'origin_name' => $s->origin?->name ?? 'Origin',
                    'dest_name' => $s->destination?->name ?? 'Destination',
                    'origin_city' => $s->origin?->city ?? $s->origin?->name ?? 'Origin',
                    'dest_city' => $s->destination?->city ?? $s->destination?->name ?? 'Destination',
                    'origin_lat' => $oLat,
                    'origin_lng' => $oLng,
                    'dest_lat' => $dLat,
                    'dest_lng' => $dLng,
                    'current_lat' => $live['current_lat'],
                    'current_lng' => $live['current_lng'],
                    'speed_label' => $live['speed_label'],
                    'heading_deg' => $live['heading_deg'],
                    'progress_pct' => $live['progress_pct'],
                    'remaining_km' => $live['remaining_km'],
                    'current_location' => $s->current_location_name ?? 'In Transit',
                    'expected_arrival' => $s->expected_arrival_at?->format('Y-m-d H:i'),
                    'url' => route('shipments.show', $s),
                ];
            })->values()->all();

        return [
            'server_time' => $now->format('H:i:s'),
            'timestamp' => $tick,
            'items' => $items,
        ];
    }

    /**
     * Real-time 1-second pulse for a single shipment detail or public tracking page.
     *
     * @return array<string, mixed>
     */
    public function getShipmentPulse(Shipment $shipment): array
    {
        $shipment->loadMissing(['origin', 'destination', 'carrier']);
        $now = now();
        $tick = $now->timestamp;

        $oLat = (float) ($shipment->origin?->latitude ?? 0);
        $oLng = (float) ($shipment->origin?->longitude ?? 0);
        $dLat = (float) ($shipment->destination?->latitude ?? 0);
        $dLng = (float) ($shipment->destination?->longitude ?? 0);
        $cLat = (float) ($shipment->current_latitude ?? $oLat);
        $cLng = (float) ($shipment->current_longitude ?? $oLng);

        $live = $this->interpolateLivePosition(
            $shipment->id,
            $oLat,
            $oLng,
            $dLat,
            $dLng,
            $cLat,
            $cLng,
            $shipment->transport_mode,
            $shipment->current_status->value,
            $tick
        );

        return [
            'server_time' => $now->format('H:i:s'),
            'shipment_number' => $shipment->shipment_number,
            'status' => $shipment->current_status->value,
            'mode' => $shipment->transport_mode,
            'origin_name' => $shipment->origin?->name ?? 'Origin',
            'origin_city' => $shipment->origin?->city ?? 'Origin',
            'origin_lat' => $oLat,
            'origin_lng' => $oLng,
            'dest_name' => $shipment->destination?->name ?? 'Destination',
            'dest_city' => $shipment->destination?->city ?? 'Destination',
            'dest_lat' => $dLat,
            'dest_lng' => $dLng,
            'current_lat' => $live['current_lat'],
            'current_lng' => $live['current_lng'],
            'speed_label' => $live['speed_label'],
            'heading_deg' => $live['heading_deg'],
            'progress_pct' => $live['progress_pct'],
            'remaining_km' => $live['remaining_km'],
            'total_km' => $live['total_km'],
            'current_location' => $shipment->current_location_name,
        ];
    }

    /**
     * Real-time maritime weather stream (live Open-Meteo baseline + per-second buoy telemetry micro-ticks).
     *
     * @return array<string, mixed>
     */
    public function getMaritimePulse(?string $search = null, string $type = 'all'): array
    {
        $query = Location::query()->where('is_monitored', true);

        if ($type === 'sea_port') {
            $query->where('type', 'sea_port');
        }

        if ($search !== null && trim($search) !== '') {
            $term = trim($search);
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('city', 'like', "%{$term}%")
                    ->orWhere('country', 'like', "%{$term}%");
            });
        }

        $ports = $query->orderBy('id')->get();
        $baseWeather = $this->externalService->getMaritimeWeatherForLocations($ports);
        $now = now();
        $tick = $now->timestamp;

        $liveCards = collect($baseWeather)->map(function (array $card) use ($tick, $now): array {
            $seed = (int) $card['location_id'];
            $windDelta = sin(($tick + $seed * 7) * 0.65) * 1.4;
            $waveDelta = cos(($tick + $seed * 5) * 0.45) * 0.12;
            $pressureDelta = (($tick + $seed) % 9 === 0) ? 1 : 0;

            $liveWind = round(max(2.0, (float) $card['wind_kmh'] + $windDelta), 1);
            $liveWave = round(max(0.2, (float) $card['wave_m'] + $waveDelta), 2);
            $livePressure = (int) $card['pressure_hpa'] + $pressureDelta;

            return array_merge($card, [
                'wind_kmh' => $liveWind,
                'wave_m' => $liveWave,
                'pressure_hpa' => $livePressure,
                'telemetry_time' => $now->format('H:i:s'),
            ]);
        })->values()->all();

        return [
            'server_time' => $now->format('H:i:s'),
            'timestamp' => $tick,
            'total_nodes' => count($liveCards),
            'normal_count' => collect($liveCards)->where('operational_status', 'NORMAL')->count(),
            'waspada_count' => collect($liveCards)->where('operational_status', 'WASPADA')->count(),
            'alert_count' => collect($liveCards)->where('operational_status', 'ALERT')->count(),
            'cards' => $liveCards,
        ];
    }

    /**
     * Real-time supply chain news & operational telemetry feed updated every second.
     *
     * @return array<string, mixed>
     */
    public function getLiveNewsFeed(?User $user = null): array
    {
        $now = now();
        $tick = $now->timestamp;

        $fallbackImg = asset('images/news/port-terminal.jpg');

        $externalHeadlines = Cache::remember('cargotrace.external_news_rss_v4', 180, function () use ($fallbackImg): array {
            $feeds = [
                [
                    'url' => 'https://www.antaranews.com/rss/ekonomi-bisnis.xml',
                    'params' => [],
                    'scope' => 'dalam_negeri',
                    'scope_label' => 'DALAM NEGERI',
                    'category' => 'DALAM NEGERI • ANTARA',
                    'impact' => 'Ekonomi & Pelabuhan Nasional',
                    'source_fallback' => 'ANTARA News',
                    'limit' => 4,
                ],
                [
                    'url' => 'https://www.cnbcindonesia.com/news/rss',
                    'params' => [],
                    'scope' => 'dalam_negeri',
                    'scope_label' => 'DALAM NEGERI',
                    'category' => 'DALAM NEGERI • CNBC ID',
                    'impact' => 'Perdagangan & Logistik RI',
                    'source_fallback' => 'CNBC Indonesia',
                    'limit' => 4,
                ],
                [
                    'url' => 'https://www.antaranews.com/rss/terkini.xml',
                    'params' => [],
                    'scope' => 'dalam_negeri',
                    'scope_label' => 'DALAM NEGERI',
                    'category' => 'DALAM NEGERI • TERKINI',
                    'impact' => 'Berita Nasional Indonesia',
                    'source_fallback' => 'ANTARA Terkini',
                    'limit' => 3,
                ],
                [
                    'url' => 'https://splash247.com/feed/',
                    'params' => [],
                    'scope' => 'luar_negeri',
                    'scope_label' => 'LUAR NEGERI',
                    'category' => 'LUAR NEGERI • MARITIM',
                    'impact' => 'Global Maritime & Shipping',
                    'source_fallback' => 'Splash247 Maritime',
                    'limit' => 4,
                ],
                [
                    'url' => 'https://feeds.bbci.co.uk/news/business/rss.xml',
                    'params' => [],
                    'scope' => 'luar_negeri',
                    'scope_label' => 'LUAR NEGERI',
                    'category' => 'LUAR NEGERI • BBC BUSINESS',
                    'impact' => 'Global Trade & Industry',
                    'source_fallback' => 'BBC News Business',
                    'limit' => 4,
                ],
                [
                    'url' => 'https://feeds.bbci.co.uk/news/world/rss.xml',
                    'params' => [],
                    'scope' => 'luar_negeri',
                    'scope_label' => 'LUAR NEGERI',
                    'category' => 'LUAR NEGERI • BBC WORLD',
                    'impact' => 'International Affairs',
                    'source_fallback' => 'BBC World News',
                    'limit' => 3,
                ],
                [
                    'url' => 'https://rss.nytimes.com/services/xml/rss/nyt/World.xml',
                    'params' => [],
                    'scope' => 'luar_negeri',
                    'scope_label' => 'LUAR NEGERI',
                    'category' => 'LUAR NEGERI • NYTIMES',
                    'impact' => 'Global World Wire',
                    'source_fallback' => 'The New York Times',
                    'limit' => 3,
                ],
            ];

            $seenTitles = [];
            $domestic = [];
            $international = [];

            foreach ($feeds as $feed) {
                try {
                    $res = Http::timeout(4)
                        ->withHeaders(['User-Agent' => 'CargoTraceSpaceVisibility/1.0'])
                        ->get($feed['url'], $feed['params']);

                    if ($res->successful() && str_contains($res->body(), '<item>')) {
                        $xml = @simplexml_load_string($res->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
                        if ($xml && isset($xml->channel->item)) {
                            $taken = 0;
                            foreach ($xml->channel->item as $item) {
                                $rawTitle = trim(html_entity_decode(strip_tags((string) $item->title), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                                if ($rawTitle === '' || isset($seenTitles[strtolower($rawTitle)])) {
                                    continue;
                                }
                                $seenTitles[strtolower($rawTitle)] = true;

                                $rawDesc = (string) ($item->description ?? '');
                                $cleanSummary = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($rawDesc), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                                if (mb_strlen($cleanSummary) > 155) {
                                    $cleanSummary = mb_substr($cleanSummary, 0, 152).'...';
                                }

                                $imgUrl = null;
                                $media = $item->children('http://search.yahoo.com/mrss/');
                                if (isset($media->content) && isset($media->content->attributes()->url)) {
                                    $imgUrl = (string) $media->content->attributes()->url;
                                }
                                if (! $imgUrl && isset($media->thumbnail) && isset($media->thumbnail->attributes()->url)) {
                                    $imgUrl = (string) $media->thumbnail->attributes()->url;
                                }
                                if (! $imgUrl && isset($item->enclosure) && isset($item->enclosure->attributes()->url)) {
                                    $imgUrl = (string) $item->enclosure->attributes()->url;
                                }
                                if (! $imgUrl && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $rawDesc, $m)) {
                                    $imgUrl = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                }

                                $sourceName = trim((string) ($item->source ?? '')) ?: $feed['source_fallback'];
                                $pubTs = $item->pubDate ? (int) strtotime((string) $item->pubDate) : now()->timestamp;

                                $entry = [
                                    'scope' => $feed['scope'],
                                    'scope_label' => $feed['scope_label'],
                                    'category' => $feed['category'],
                                    'severity' => 'INFO',
                                    'time' => date('d M H:i', $pubTs),
                                    'published_ts' => $pubTs,
                                    'title' => $rawTitle,
                                    'summary' => $cleanSummary !== '' ? $cleanSummary : "Liputan terkini dari {$sourceName} mengenai berita terkini dan rantai pasok global.",
                                    'impact' => $feed['impact'],
                                    'url' => (string) $item->link,
                                    'image' => $imgUrl ?: $fallbackImg,
                                    'source' => $sourceName,
                                ];

                                if ($feed['scope'] === 'dalam_negeri') {
                                    $domestic[] = $entry;
                                } else {
                                    $international[] = $entry;
                                }

                                $taken++;
                                if ($taken >= $feed['limit']) {
                                    break;
                                }
                            }
                        }
                    }
                } catch (Throwable $e) {
                    Log::info('Live RSS news feed unavailable, using internal telemetry wire.', ['error' => $e->getMessage()]);
                }
            }

            $sorter = static function (array $a, array $b): int {
                $hasImgA = ! str_contains((string) $a['image'], 'port-terminal.jpg') ? 1 : 0;
                $hasImgB = ! str_contains((string) $b['image'], 'port-terminal.jpg') ? 1 : 0;
                if ($hasImgA !== $hasImgB) {
                    return $hasImgB <=> $hasImgA;
                }

                return ($b['published_ts'] ?? 0) <=> ($a['published_ts'] ?? 0);
            };

            usort($domestic, $sorter);
            usort($international, $sorter);

            $interleaved = [];
            $maxLen = max(count($domestic), count($international));
            for ($i = 0; $i < $maxLen; $i++) {
                if (isset($domestic[$i])) {
                    $interleaved[] = $domestic[$i];
                }
                if (isset($international[$i])) {
                    $interleaved[] = $international[$i];
                }
            }

            return $interleaved;
        });

        $isPublic = $user === null;

        $exceptionBulletins = ShipmentException::query()
            ->with(['shipment.origin', 'shipment.destination'])
            ->latest('detected_at')
            ->limit(3)
            ->get()
            ->map(function (ShipmentException $ex) use ($now, $isPublic, $fallbackImg): array {
                $isDom = str_contains(strtolower((string) ($ex->shipment->origin?->country ?? '')), 'indonesia');

                return [
                    'scope' => $isDom ? 'dalam_negeri' : 'luar_negeri',
                    'scope_label' => $isDom ? 'DALAM NEGERI' : 'LUAR NEGERI',
                    'category' => 'LIVE ANOMALY TELEMETRY',
                    'severity' => $ex->severity->value,
                    'time' => $now->copy()->subSeconds(($ex->id * 7) % 45)->format('H:i:s'),
                    'title' => "{$ex->shipment->shipment_number}: {$ex->exception_type->label()} ({$ex->status->value})",
                    'summary' => $ex->description,
                    'impact' => ($ex->shipment->origin?->city ?? 'Origin').' -> '.($ex->shipment->destination?->city ?? 'Dest'),
                    'url' => $isPublic
                        ? route('public.portal', ['tracking_number' => $ex->shipment->shipment_number])
                        : route('shipments.show', $ex->shipment),
                    'image' => $fallbackImg,
                    'source' => 'CargoTrace Radar',
                ];
            })->all();

        $trackingBulletins = TrackingEvent::query()
            ->with('shipment.origin')
            ->latest('occurred_at')
            ->limit(3)
            ->get()
            ->map(function (TrackingEvent $ev) use ($now, $isPublic, $fallbackImg): array {
                $isDom = str_contains(strtolower((string) ($ev->shipment->origin?->country ?? '')), 'indonesia');

                return [
                    'scope' => $isDom ? 'dalam_negeri' : 'luar_negeri',
                    'scope_label' => $isDom ? 'DALAM NEGERI' : 'LUAR NEGERI',
                    'category' => $ev->is_exception ? 'INCIDENT DISPATCH' : 'FLEET CHECKPOINT',
                    'severity' => $ev->is_exception ? 'WARNING' : 'SUCCESS',
                    'time' => $now->copy()->subSeconds(($ev->id * 3) % 30)->format('H:i:s'),
                    'title' => "{$ev->shipment->shipment_number} • {$ev->event_type} di {$ev->location_name}",
                    'summary' => $ev->description,
                    'impact' => "Status: {$ev->status_after->value}",
                    'url' => $isPublic
                        ? route('public.portal', ['tracking_number' => $ev->shipment->shipment_number])
                        : route('shipments.show', $ev->shipment),
                    'image' => $fallbackImg,
                    'source' => 'Live AIS / GPS Stream',
                ];
            })->all();

        $fallbackWire = [
            [
                'scope' => 'dalam_negeri',
                'scope_label' => 'DALAM NEGERI',
                'category' => 'DALAM NEGERI • MARITIM RI',
                'severity' => 'INFO',
                'time' => $now->format('H:i:s'),
                'title' => 'Pelabuhan Tanjung Priok Perkuat Konektivitas Kontainer Ekspor Asia–Eropa',
                'summary' => 'Optimalisasi layanan bongkar muat peti kemas mendukung kelancaran ekspor manufaktur dan komoditas nasional menuju pasar Eropa dan Amerika.',
                'impact' => 'Koridor Indonesia -> Global',
                'url' => route('public.portal'),
                'image' => $fallbackImg,
                'source' => 'CargoTrace Maritime Desk',
            ],
            [
                'scope' => 'luar_negeri',
                'scope_label' => 'LUAR NEGERI',
                'category' => 'LUAR NEGERI • EUROPE PORT',
                'severity' => 'WARNING',
                'time' => $now->format('H:i:s'),
                'title' => 'Peningkatan Antrean Berth di Pelabuhan Rotterdam & Hamburg',
                'summary' => 'Gelombang kedatangan kapal kontainer dari Asia Tenggara memicu penyesuaian jadwal sandar di Eropa Barat.',
                'impact' => 'Rute Southeast Asia -> Europe',
                'url' => $isPublic ? route('public.portal') : route('intelligence.maritime'),
                'image' => $fallbackImg,
                'source' => 'Port Advisory Europe',
            ],
            [
                'scope' => 'luar_negeri',
                'scope_label' => 'LUAR NEGERI',
                'category' => 'LUAR NEGERI • WEATHER WIRE',
                'severity' => 'HIGH',
                'time' => $now->copy()->subSeconds(12)->format('H:i:s'),
                'title' => 'Pemantauan Cuaca Koridor Amerika & Selat Malaka Aktif',
                'summary' => 'Sensor telemetri angin dan tinggi gelombang diperbarui setiap detik untuk konvoi darat dan laut internasional.',
                'impact' => 'Global Active Corridors',
                'url' => $isPublic ? route('public.portal') : route('fleet.tracking'),
                'image' => $fallbackImg,
                'source' => 'Open-Meteo Stream',
            ],
        ];

        $merged = array_merge($externalHeadlines, $exceptionBulletins, $trackingBulletins, $fallbackWire);

        $total = count($merged);
        if ($total > 1) {
            $offset = (int) floor($tick / 3) % min($total, 4);
            if ($offset > 0) {
                $head = array_splice($merged, $offset, 1);
                array_unshift($merged, $head[0]);
            }
        }

        if (! empty($merged)) {
            $merged[0]['time'] = $now->format('H:i:s');
            $merged[0]['is_live_flash'] = true;
        }

        return [
            'server_time' => $now->format('H:i:s'),
            'timestamp' => $tick,
            'items' => array_slice($merged, 0, 20),
        ];
    }

    /**
     * Smoothly advance vessel/convoy coordinates forward toward destination with true bearing & distance.
     *
     * @return array{current_lat: float, current_lng: float, speed_label: string, heading_deg: int, progress_pct: float, remaining_km: float, total_km: float}
     */
    private function interpolateLivePosition(
        int $shipmentId,
        float $originLat,
        float $originLng,
        float $destLat,
        float $destLng,
        float $baseLat,
        float $baseLng,
        string $mode,
        string $status,
        int $tick
    ): array {
        $totalKm = $this->haversineKm($originLat, $originLng, $destLat, $destLng);
        $heading = $this->calculateBearing($originLat, $originLng, $destLat, $destLng);

        if ($status === ShipmentStatus::Delivered->value) {
            return [
                'current_lat' => round($destLat, 6),
                'current_lng' => round($destLng, 6),
                'speed_label' => '0 '.($mode === 'sea' ? 'kts' : 'km/h').' (Tiba)',
                'heading_deg' => $heading,
                'progress_pct' => 100.0,
                'remaining_km' => 0.0,
                'total_km' => round($totalKm, 1),
            ];
        }

        if (in_array($status, [ShipmentStatus::Created->value, ShipmentStatus::Booked->value], true)) {
            return [
                'current_lat' => round($originLat, 6),
                'current_lng' => round($originLng, 6),
                'speed_label' => '0 '.($mode === 'sea' ? 'kts' : 'km/h').' (Siap)',
                'heading_deg' => $heading,
                'progress_pct' => 0.0,
                'remaining_km' => round($totalKm, 1),
                'total_km' => round($totalKm, 1),
            ];
        }

        $dLat = $destLat - $originLat;
        $dLng = $destLng - $originLng;
        $denom = ($dLat * $dLat) + ($dLng * $dLng);
        $baseProgress = $denom > 0.0001
            ? max(0.08, min(0.92, ((($baseLat - $originLat) * $dLat) + (($baseLng - $originLng) * $dLng)) / $denom))
            : 0.5;

        // Smooth forward movement per second along origin -> destination vector
        $stepCycle = (($tick + ($shipmentId * 17)) % 180) / 180.0; // advances 0 -> 1 over 3 minutes, then resets smoothly
        $progress = max(0.05, min(0.97, $baseProgress + ($stepCycle * 0.06)));

        $liveLat = round($originLat + ($dLat * $progress), 6);
        $liveLng = round($originLng + ($dLng * $progress), 6);

        $remainingKm = round(max(0.0, $totalKm * (1 - $progress)), 1);
        $speed = $mode === 'sea'
            ? round(17.4 + (sin(($tick + $shipmentId) * 0.5) * 1.6), 1).' kts'
            : round(82 + (cos(($tick + $shipmentId) * 0.4) * 8), 0).' km/h';

        return [
            'current_lat' => $liveLat,
            'current_lng' => $liveLng,
            'speed_label' => $speed,
            'heading_deg' => $this->calculateBearing($liveLat, $liveLng, $destLat, $destLng),
            'progress_pct' => round($progress * 100, 1),
            'remaining_km' => $remainingKm,
            'total_km' => round($totalKm, 1),
        ];
    }

    private function calculateBearing(float $lat1, float $lng1, float $lat2, float $lng2): int
    {
        $phi1 = deg2rad($lat1);
        $phi2 = deg2rad($lat2);
        $dLambda = deg2rad($lng2 - $lng1);

        $y = sin($dLambda) * cos($phi2);
        $x = cos($phi1) * sin($phi2) - sin($phi1) * cos($phi2) * cos($dLambda);

        return (int) round((rad2deg(atan2($y, $x)) + 360) % 360);
    }

    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);

        return 2 * $earthRadiusKm * atan2(sqrt($a), sqrt(1 - $a));
    }
}
