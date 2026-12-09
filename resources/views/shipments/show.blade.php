@extends('layouts.app')

@section('title', $shipment->shipment_number . ' — CargoTrace')
@section('page_title', 'Detail Pengiriman ' . $shipment->shipment_number)

@section('content')
@php
    $steps = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
    $currentIdx = array_search($shipment->current_status->value, $steps, true);
@endphp

<div class="space-y-5">
    {{-- Top Summary & Lifecycle Progress --}}
    <div class="cosmic-card rounded-2xl p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-white/10">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xl font-extrabold font-mono text-white">{{ $shipment->shipment_number }}</span>
                    <span class="px-3 py-1 rounded-full bg-sky-500/15 border border-sky-400/35 text-xs font-bold text-sky-300">{{ $shipment->current_status->value }}</span>
                    @if($shipment->is_delayed)
                        <span class="px-3 py-1 rounded-full bg-rose-500/20 border border-rose-400/40 text-xs font-bold text-rose-300">DELAYED +{{ $shipment->delay_hours }}h ({{ $shipment->delay_severity->value }})</span>
                    @endif
                </div>
                <p class="text-xs text-slate-400 mt-1.5">
                    <strong class="text-cyan-200">{{ $shipment->shipper_company ?? $shipment->customer?->company_name ?? $shipment->customer?->name }}</strong>
                    ({{ $shipment->origin?->city }}, {{ $shipment->origin?->country }})
                    &rarr;
                    <strong class="text-emerald-300">{{ $shipment->consignee_company ?? ($shipment->destination?->city.' Industrial Corp.') }}</strong>
                    ({{ $shipment->destination?->city }}, {{ $shipment->destination?->country }})
                    • Ekspedisi: <strong class="text-slate-200">{{ $shipment->carrier?->name }}</strong>
                </p>
                <p class="text-[11px] text-pink-200 mt-1">
                    <strong>Jalur:</strong> {{ $shipment->route_corridor ?? ($shipment->transport_mode === 'sea' ? 'Jalur Laut Internasional' : 'Jalur Darat Kontinental') }}
                    • <strong>Armada:</strong> {{ $shipment->vessel_or_fleet_name ?? $shipment->carrier?->name }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('shipments.index') }}" class="px-3.5 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 hover:text-white">&larr; Daftar Muatan</a>
                @if(auth()->user()->isStaff())
                    <a href="{{ route('shipments.edit', $shipment) }}" class="px-3.5 py-2 rounded-xl bg-purple-500/15 border border-purple-400/30 text-xs font-semibold text-purple-200">Edit Data</a>
                @endif
            </div>
        </div>

        {{-- Lifecycle Stepper --}}
        <div class="mt-5 grid grid-cols-5 gap-2">
            @foreach($steps as $idx => $step)
                @php
                    $done = $currentIdx !== false && $idx <= $currentIdx;
                @endphp
                <div class="flex flex-col items-center text-center">
                    <div class="w-full h-1.5 rounded-full {{ $done ? 'bg-gradient-to-r from-cyan-400 to-purple-500' : 'bg-white/10' }}"></div>
                    <span class="mt-2 text-[10px] sm:text-xs font-bold tracking-wider {{ $done ? 'text-cyan-300' : 'text-slate-500' }}">{{ $step }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ETA Rule Evaluation + Route Map --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-5 space-y-5">
            {{-- Deterministic ETA & Delay Rule Card --}}
            <div class="cosmic-card rounded-2xl p-5">
                <h3 class="text-sm font-bold text-white">Evaluasi ETA &amp; Aturan Keterlambatan</h3>
                <div class="mt-3 p-3.5 rounded-xl bg-black/30 border {{ $shipment->is_delayed ? 'border-rose-400/35' : 'border-emerald-400/25' }} text-xs space-y-1.5">
                    <div><span class="text-slate-400">Expected Arrival:</span> <strong class="font-mono text-white">{{ $shipment->expected_arrival_at?->format('Y-m-d H:i') }} UTC</strong></div>
                    <div><span class="text-slate-400">Projected / Actual ETA:</span> <strong class="font-mono text-cyan-300">{{ ($shipment->actual_arrival_at ?? $shipment->estimated_arrival_at)?->format('Y-m-d H:i') }} UTC</strong></div>
                    <div><span class="text-slate-400">Varians Delay:</span> <strong class="{{ $shipment->is_delayed ? 'text-rose-400' : 'text-emerald-400' }}">{{ $shipment->delay_hours }} jam ({{ $shipment->delay_severity->value }})</strong></div>
                    <p class="text-[11px] text-slate-300 pt-1 border-t border-white/10">{{ $shipment->delay_reason }}</p>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                    <div class="p-2.5 rounded-xl bg-white/5">
                        <div class="text-[10px] text-slate-400 uppercase">Moda</div>
                        <div class="font-bold text-white uppercase mt-0.5">{{ $shipment->transport_mode }}</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-white/5">
                        <div class="text-[10px] text-slate-400 uppercase">Berat</div>
                        <div class="font-bold text-white mt-0.5">{{ number_format($shipment->total_weight_kg, 0) }} kg</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-white/5">
                        <div class="text-[10px] text-slate-400 uppercase">Volume</div>
                        <div class="font-bold text-white mt-0.5">{{ $shipment->total_volume_cbm }} m&sup3;</div>
                    </div>
                </div>
            </div>

            {{-- Cargo Items & Real Port Weather --}}
            <div class="cosmic-card rounded-2xl p-5 space-y-3">
                <h3 class="text-sm font-bold text-white">Detail Barang &amp; Rute Pengiriman</h3>
                <div class="p-3 rounded-xl bg-black/25 border border-white/10 text-xs space-y-1">
                    <div><span class="text-slate-400">Ringkasan Muatan:</span> <strong class="text-white">{{ $shipment->cargo_manifest ?? $shipment->cargo_type }}</strong></div>
                    <div><span class="text-slate-400">Nilai Kargo:</span> <strong class="text-emerald-300 font-mono">USD {{ number_format($shipment->declared_value_usd, 0, ',', '.') }}</strong></div>
                </div>
                <div class="space-y-2">
                    @forelse($shipment->items as $item)
                        <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-xs flex items-center justify-between gap-3">
                            <div>
                                <div class="font-semibold text-white">{{ $item->description }}</div>
                                <div class="text-[11px] text-slate-400">SKU: {{ $item->sku ?? '-' }} • HS: {{ $item->hs_code ?? '-' }}</div>
                            </div>
                            <div class="text-right font-mono text-cyan-300 font-semibold">
                                {{ $item->quantity }} {{ $item->unit }}
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400">Jenis muatan: {{ $shipment->cargo_type }}</div>
                    @endforelse
                </div>

                @if(!empty($liveWeather))
                    <div class="p-3 rounded-xl bg-sky-500/5 border border-sky-400/25 text-[11px] space-y-1.5">
                        <div class="font-bold text-cyan-300 uppercase tracking-wider text-[10px]">Cuaca Real-Time Pelabuhan (Open-Meteo API)</div>
                        @foreach($liveWeather as $wx)
                            <div class="flex items-center justify-between gap-2 text-slate-200">
                                <span class="truncate">{{ $wx['name'] }} ({{ $wx['country'] }})</span>
                                <span class="font-mono text-cyan-200 shrink-0">{{ $wx['temperature_c'] }}&deg;C • {{ $wx['wind_kmh'] }} km/j • {{ $wx['condition'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Leaflet Route & Tracking Points Map (Real-time 1s + Solid Lines + Real Map Switcher) --}}
        <div class="lg:col-span-7 cosmic-card rounded-2xl p-5 flex flex-col">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-white">Peta Pelacakan Rute Real-Time</h3>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-[10px] font-bold text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                            LIVE 1s • <span id="sdClock" class="font-mono">{{ now()->format('H:i:s') }}</span>
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-0.5">Garis padat cyan (sudah ditempuh) &rarr; garis ungu (menuju tujuan) • Arah panah menunjukkan tujuan pengiriman</p>
                </div>
                <span class="text-xs text-cyan-300 font-medium">{{ $shipment->current_location_name }}</span>
            </div>

            {{-- Live Progress & Telemetry Strip --}}
            <div class="mb-3 p-3 rounded-xl bg-black/25 border border-white/10 text-xs">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                    <span class="text-slate-300">Posisi: <strong id="sdProgressPct" class="text-emerald-300 font-mono">0%</strong> • Sisa <strong id="sdRemainingKm" class="text-white font-mono">-</strong> km</span>
                    <span class="font-mono text-[11px] text-cyan-300"><span id="sdSpeed">-</span> • Arah <span id="sdHeading">0</span>&deg; • GPS <span id="sdCoords">-</span></span>
                </div>
                <div class="w-full h-2 rounded-full bg-white/10 overflow-hidden">
                    <div id="sdProgressBar" class="h-full bg-gradient-to-r from-sky-400 to-emerald-400 transition-all duration-500" style="width: 50%"></div>
                </div>
            </div>

            {{-- Map Layer & Zoom Toolbar --}}
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" onclick="switchDetailBase('street')" id="sdBtnStreet" class="px-2.5 py-1 rounded-lg bg-sky-600/90 border border-sky-300/40 text-[11px] font-semibold text-white">Peta Jalan Asli</button>
                    <button type="button" onclick="switchDetailBase('sat')" id="sdBtnSat" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/15 text-[11px] text-slate-200">Satelit HD + Label</button>
                    <button type="button" onclick="switchDetailBase('osm')" id="sdBtnOsm" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/15 text-[11px] text-slate-200">OpenStreetMap</button>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="fitFullRoute()" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/15 text-[11px] text-slate-200">Lihat Penuh</button>
                    <button type="button" onclick="zoomDetailRooftop()" class="px-2.5 py-1 rounded-lg bg-pink-300/85 hover:bg-pink-200 text-[11px] font-semibold text-slate-950">Zoom Atap (19)</button>
                </div>
            </div>

            <div id="shipmentDetailMap" class="w-full h-[360px] rounded-xl overflow-hidden border border-white/10"></div>
        </div>
    </div>

    {{-- Timeline + Staff Action Forms --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="{{ auth()->user()->isStaff() ? 'lg:col-span-7' : 'lg:col-span-12' }} cosmic-card rounded-2xl p-6">
            <h3 class="text-base font-bold text-white mb-4">Timeline Riwayat Perjalanan</h3>
            <div class="space-y-3">
                @foreach($shipment->trackingEvents->sortByDesc('occurred_at') as $ev)
                    <div class="p-4 rounded-xl bg-white/[0.04] border {{ $ev->is_exception ? 'border-rose-400/45 bg-rose-500/5' : 'border-white/10' }}">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $ev->is_exception ? 'bg-rose-500/20 text-rose-300' : 'bg-cyan-500/20 text-cyan-300' }}">
                                    {{ $ev->event_type }}
                                </span>
                                <span class="text-xs font-semibold text-white">{{ $ev->location_name }}</span>
                            </div>
                            <span class="font-mono text-[11px] text-slate-400">{{ $ev->occurred_at?->format('Y-m-d H:i') }} UTC</span>
                        </div>
                        <p class="text-xs text-slate-300 mt-2">{{ $ev->description }}</p>
                        <div class="text-[10px] text-slate-500 mt-1.5">
                            Status setelah event: <strong class="text-slate-300">{{ $ev->status_after->value }}</strong>
                            @if($ev->creator) • Dicatat oleh {{ $ev->creator->name }} @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if(auth()->user()->isStaff())
            <div class="lg:col-span-5 space-y-5">
                {{-- Add Historical Tracking Event Form --}}
                <div class="cosmic-card rounded-2xl p-5">
                    <h3 class="text-sm font-bold text-white mb-1">Tambah Tracking Event</h3>
                    <p class="text-[11px] text-slate-400 mb-3">Event baru bersifat historis dan memvalidasi transisi status serta urutan waktu.</p>

                    @if($shipment->current_status->isTerminal())
                        <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-400/25 text-xs text-amber-200">
                            Pengiriman berstatus terminal (<strong>{{ $shipment->current_status->value }}</strong>) dan tidak dapat dikembalikan ke status awal.
                        </div>
                    @else
                        <form method="POST" action="{{ route('shipments.tracking.store', $shipment) }}" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Status Berikutnya</label>
                                <select name="status_after" required class="cosmic-input w-full px-3 py-2 text-xs">
                                    <option value="{{ $shipment->current_status->value }}">Tetap: {{ $shipment->current_status->value }}</option>
                                    @foreach($allowedTransitions as $next)
                                        <option value="{{ $next->value }}">Transisi &rarr; {{ $next->value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Lokasi / Hub</label>
                                <input type="text" name="location_name" required placeholder="e.g. Suez Canal Transit Checkpoint" class="cosmic-input w-full px-3 py-2 text-xs">
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Latitude (opsional)</label>
                                    <input type="number" step="0.000001" name="latitude" value="{{ $shipment->current_latitude }}" class="cosmic-input w-full px-3 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Longitude (opsional)</label>
                                    <input type="number" step="0.000001" name="longitude" value="{{ $shipment->current_longitude }}" class="cosmic-input w-full px-3 py-2 text-xs">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Perbarui Proyeksi ETA (opsional)</label>
                                <input type="datetime-local" name="estimated_arrival_at" class="cosmic-input w-full px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Deskripsi Event</label>
                                <textarea name="description" rows="2" required placeholder="Catatan pergerakan / checkpoint..." class="cosmic-input w-full px-3 py-2 text-xs"></textarea>
                            </div>
                            <button type="submit" class="btn-cosmic-primary w-full py-2 rounded-xl text-xs font-semibold text-white">Simpan Tracking Event</button>
                        </form>
                    @endif
                </div>

                {{-- Report Exception Form --}}
                <div class="cosmic-card rounded-2xl p-5">
                    <h3 class="text-sm font-bold text-rose-300 mb-1">Laporkan Anomali / Exception</h3>
                    <p class="text-[11px] text-slate-400 mb-3">Mencatat insiden dan menghitung ulang dampak ETA pengiriman.</p>
                    <form method="POST" action="{{ route('shipments.exceptions.store', $shipment) }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Jenis Exception</label>
                                <select name="exception_type" required class="cosmic-input w-full px-3 py-2 text-xs">
                                    @foreach(\App\Enums\ExceptionType::cases() as $exType)
                                        <option value="{{ $exType->value }}">{{ $exType->value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Severity</label>
                                <select name="severity" required class="cosmic-input w-full px-3 py-2 text-xs">
                                    <option value="LOW">LOW</option>
                                    <option value="MEDIUM" selected>MEDIUM</option>
                                    <option value="HIGH">HIGH</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Estimasi Tambahan Delay (jam)</label>
                            <input type="number" name="delay_impact_hours" min="0" value="14" class="cosmic-input w-full px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Deskripsi Insiden</label>
                            <textarea name="description" rows="2" required placeholder="Detail kendala operasional..." class="cosmic-input w-full px-3 py-2 text-xs"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-xs font-semibold text-white transition">Laporkan Exception</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
let isDetailInteracting = false;
const detailMap = L.map('shipmentDetailMap', {
    center: [{{ $shipment->current_latitude ?? 0 }}, {{ $shipment->current_longitude ?? 0 }}],
    zoom: 4,
    minZoom: 2,
    maxZoom: 21,
    inertia: false,
    bounceAtZoomLimits: false,
    worldCopyJump: true,
    maxBounds: [[-85, -1800], [85, 1800]],
    maxBoundsViscosity: 1.0,
    zoomSnap: 0.5
});
detailMap.on('dragstart zoomstart', () => { isDetailInteracting = true; });
detailMap.on('dragend zoomend', () => { setTimeout(() => { isDetailInteracting = false; }, 250); });
const detailBaseLayers = {
    street: L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', { maxNativeZoom: 20, maxZoom: 21, keepBuffer: 4, updateWhenIdle: false, attribution: '&copy; Google Maps (Peta Jalan Asli)' }),
    sat: L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', { maxNativeZoom: 20, maxZoom: 21, keepBuffer: 4, updateWhenIdle: false, attribution: '&copy; Google Satellite Hybrid HD' }),
    osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxNativeZoom: 19, maxZoom: 21, keepBuffer: 4, updateWhenIdle: false, attribution: '&copy; OpenStreetMap contributors' })
};
detailBaseLayers.street.addTo(detailMap);

function switchDetailBase(key) {
    Object.values(detailBaseLayers).forEach(l => { if (detailMap.hasLayer(l)) detailMap.removeLayer(l); });
    detailBaseLayers[key].addTo(detailMap);
    ['street', 'sat', 'osm'].forEach(k => {
        const el = document.getElementById('sdBtn' + k.charAt(0).toUpperCase() + k.slice(1));
        if (el) {
            el.className = k === key
                ? 'px-2.5 py-1 rounded-lg bg-sky-600/90 border border-sky-300/40 text-[11px] font-semibold text-white'
                : 'px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/15 text-[11px] text-slate-200';
        }
    });
}
switchDetailBase('street');

const originPt = [{{ $shipment->origin?->latitude ?? 0 }}, {{ $shipment->origin?->longitude ?? 0 }}];
const destPt = [{{ $shipment->destination?->latitude ?? 0 }}, {{ $shipment->destination?->longitude ?? 0 }}];
let curPt = [{{ $shipment->current_latitude ?? $shipment->origin?->latitude ?? 0 }}, {{ $shipment->current_longitude ?? $shipment->origin?->longitude ?? 0 }}];

@php
    $eventPtsData = $shipment->trackingEvents
        ->filter(fn ($e) => $e->latitude && $e->longitude)
        ->map(fn ($e) => [
            'lat' => $e->latitude,
            'lng' => $e->longitude,
            'title' => $e->event_type,
            'loc' => $e->location_name,
            'time' => $e->occurred_at?->format('Y-m-d H:i'),
            'exc' => $e->is_exception,
        ])
        ->values();
@endphp
const eventPts = @json($eventPtsData);

// Solid glowing continuous polylines + animated flowing light stream
const completedRouteLine = L.polyline([originPt, curPt], { color: '#38bdf8', weight: 4.5, opacity: 0.95, className: 'leaflet-glow-track', interactive: false }).addTo(detailMap);
const remainingRouteLine = L.polyline([curPt, destPt], { color: '#f4a8ce', weight: 3, opacity: 0.85, className: 'leaflet-glow-track', interactive: false }).addTo(detailMap);
const flowRouteLine = L.polyline([originPt, curPt, destPt], { color: '#ffffff', weight: 2.5, opacity: 0.9, dashArray: '14 50', className: 'leaflet-flow-pulse', interactive: false }).addTo(detailMap);

L.circleMarker(originPt, { radius: 8, color: '#fff', weight: 2, fillColor: '#0ea5e9', fillOpacity: 1 })
    .addTo(detailMap)
    .bindTooltip('ASAL: {{ $shipment->origin->name }}', { permanent: true, direction: 'top' })
    .bindPopup('<b>Origin:</b> {{ $shipment->origin->name }}');

L.circleMarker(destPt, { radius: 8, color: '#fff', weight: 2, fillColor: '#10b981', fillOpacity: 1 })
    .addTo(detailMap)
    .bindTooltip('TUJUAN: {{ $shipment->destination->name }}', { permanent: true, direction: 'top' })
    .bindPopup('<b>Destination:</b> {{ $shipment->destination->name }}');

eventPts.forEach(p => {
    L.circleMarker([p.lat, p.lng], {
        radius: 5, color: '#fff', fillColor: p.exc ? '#fb7185' : '#a855f7', fillOpacity: 0.9
    }).addTo(detailMap).bindPopup(`<b>${p.title}</b><br>${p.loc}<br><small>${p.time}</small>`);
});

function makeLiveArrowIcon(deg) {
    const isSea = @json($shipment->transport_mode === 'sea');
    const bg = isSea ? 'linear-gradient(135deg,#0284c7,#06b6d4)' : 'linear-gradient(135deg,#059669,#10b981)';
    const svgIcon = isSea
        ? '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.5-5h15l1.5 5M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5M2 20c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0"/></svg>'
        : '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1"/></svg>';
    return L.divIcon({
        html: `<div style="position:relative;width:36px;height:36px;display:flex;align-items:center;justify-content:center;">
            <div style="position:absolute;inset:-4px;transform:rotate(${deg}deg);pointer-events:none;">
                <div style="width:0;height:0;margin:0 auto;border-left:5px solid transparent;border-right:5px solid transparent;border-bottom:8px solid #fff;"></div>
            </div>
            <div style="width:32px;height:32px;border-radius:9999px;background:${bg};border:2px solid #fff;display:flex;align-items:center;justify-content:center;color:#fff;box-shadow:0 0 16px ${isSea ? 'rgba(56,189,248,0.9)' : 'rgba(16,185,129,0.9)'};">
                ${svgIcon}
            </div>
        </div>`,
        className: '',
        iconSize: [36, 36],
        iconAnchor: [18, 18]
    });
}

const liveVehicleMarker = L.marker(curPt, { icon: makeLiveArrowIcon(0), zIndexOffset: 2000 }).addTo(detailMap);
liveVehicleMarker.bindPopup(@json('<div class="text-xs space-y-1"><div class="font-bold text-white">'.$shipment->shipment_number.'</div><div class="text-cyan-200"><b>Dari PT:</b> '.($shipment->shipper_company ?? 'PT Eksportir').'</div><div class="text-emerald-300"><b>Tujuan PT:</b> '.($shipment->consignee_company ?? 'Perusahaan Penerima').'</div><div class="text-pink-200"><b>Muatan:</b> '.($shipment->cargo_manifest ?? $shipment->cargo_type).'</div><div class="text-slate-300"><b>Jalur:</b> '.($shipment->route_corridor ?? $shipment->transport_mode).'</div></div>'), { autoPan: false });

function fitFullRoute() {
    detailMap.fitBounds([originPt, destPt], { padding: [55, 55] });
}

function zoomDetailRooftop() {
    detailMap.flyTo(liveVehicleMarker.getLatLng(), 19, { duration: 1.2 });
    liveVehicleMarker.openPopup();
}

fitFullRoute();

// --- Real-Time 1-Second Delivery Tracking Poll ---
let sdInFlight = false;
async function pollShipmentPulse() {
    if (sdInFlight) return;
    sdInFlight = true;
    try {
        const res = await fetch('{{ route("realtime.shipment", $shipment) }}', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const p = await res.json();

        curPt = [p.current_lat, p.current_lng];
        document.getElementById('sdClock').textContent = p.server_time;
        document.getElementById('sdProgressPct').textContent = p.progress_pct + '%';
        document.getElementById('sdRemainingKm').textContent = p.remaining_km;
        document.getElementById('sdSpeed').textContent = p.speed_label;
        document.getElementById('sdHeading').textContent = p.heading_deg;
        document.getElementById('sdCoords').textContent = `${Number(p.current_lat).toFixed(5)}, ${Number(p.current_lng).toFixed(5)}`;
        document.getElementById('sdProgressBar').style.width = p.progress_pct + '%';

        if (!isDetailInteracting) {
            liveVehicleMarker.setLatLng(curPt);
            completedRouteLine.setLatLngs([originPt, curPt]);
            remainingRouteLine.setLatLngs([curPt, destPt]);
            flowRouteLine.setLatLngs([originPt, curPt, destPt]);

            if (liveVehicleMarker.isPopupOpen()) {
                liveVehicleMarker.setPopupContent(`
                    <div class="text-xs">
                        <div class="font-bold text-white">${p.shipment_number}</div>
                        <div class="text-slate-200 mt-1">${p.origin_city} &rarr; ${p.dest_city}</div>
                        <div class="text-emerald-300 mt-1">Sudah sampai: <b>${p.progress_pct}%</b> (Sisa ${p.remaining_km} km)</div>
                        <div class="text-cyan-300 font-mono text-[11px] mt-0.5">${p.speed_label} • Arah ${p.heading_deg}&deg;</div>
                    </div>
                `);
            }
        }
    } catch (e) {
        // Silent retry next second
    } finally {
        sdInFlight = false;
    }
}
pollShipmentPulse();
setInterval(pollShipmentPulse, 1000);
</script>
@endpush
