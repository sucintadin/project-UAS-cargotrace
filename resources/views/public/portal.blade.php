@extends('layouts.guest')

@section('title', 'Portal Publik Pelacakan — CINTRACE')

@section('content')
<div class="max-w-5xl w-full mx-auto px-4 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 via-violet-500 to-cyan-400 flex items-center justify-center shadow-[0_0_20px_rgba(168,85,247,0.45)]">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" stroke-opacity="0.45"/>
                    <circle cx="12" cy="12" r="5" stroke-opacity="0.75"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l5.5-5.5"/>
                    <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                </svg>
            </div>
            <div>
                <div class="text-lg font-bold text-white leading-none">CINTRACE</div>
                <div class="text-[10px] tracking-[0.2em] text-purple-300/80 uppercase mt-1">PORTAL PELACAKAN PUBLIK</div>
            </div>
        </div>
        @auth
            <a href="{{ route('dashboard') }}" class="btn-cosmic-primary px-4 py-2 rounded-xl text-xs font-semibold text-white">&larr; Kembali ke Radar Orbit</a>
        @else
            <a href="{{ route('login') }}" class="btn-cosmic-primary px-4 py-2 rounded-xl text-xs font-semibold text-white">Masuk Command Center</a>
        @endauth
    </div>

    <div class="cosmic-card rounded-2xl p-6">
        <h1 class="text-xl font-bold text-white">Lacak Nomor Resi / Shipment</h1>
        <p class="text-xs text-slate-400 mt-1">Masukkan nomor pengiriman untuk melihat status terkini, rute peta padat Asal &rarr; Tujuan, dan posisi real-time setiap detik.</p>

        <form method="GET" action="{{ route('public.portal') }}" class="mt-4 flex flex-col sm:flex-row gap-3">
            <input type="text" name="tracking_number" value="{{ $queryNumber }}" placeholder="Contoh: SHP-2026-001284" class="cosmic-input flex-1 px-4 py-2.5 text-sm font-mono">
            <button type="submit" class="btn-cosmic-magenta px-6 py-2.5 rounded-xl text-xs font-bold text-white">Lacak Pengiriman</button>
        </form>

        @if(!empty($sampleNumbers))
            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                <span class="text-slate-400">Contoh resi:</span>
                @foreach($sampleNumbers as $sample)
                    <a href="{{ route('public.portal', ['tracking_number' => $sample]) }}" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 font-mono text-cyan-300">{{ $sample }}</a>
                @endforeach
            </div>
        @endif
    </div>

    @if($queryNumber !== '' && ! $shipment)
        <div class="cosmic-card rounded-2xl p-6 text-center text-sm text-rose-300">
            Pengiriman dengan nomor <span class="font-mono font-bold text-white">{{ $queryNumber }}</span> tidak ditemukan.
        </div>
    @elseif($shipment)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-5 cosmic-card rounded-2xl p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-400">Shipment Number</div>
                        <div class="text-lg font-bold font-mono text-white">{{ $shipment->shipment_number }}</div>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-sky-500/20 border border-sky-400/30 text-xs font-bold text-sky-300">{{ $shipment->current_status->value }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-black/25 border border-white/10 text-xs space-y-2">
                    <div><span class="text-slate-400">Dari Perusahaan (Asal):</span> <strong class="text-cyan-200 block sm:inline">{{ $shipment->shipper_company ?? $shipment->customer?->company_name ?? 'PT Eksportir Resmi' }}</strong></div>
                    <div><span class="text-slate-400">Pelabuhan / Hub Asal:</span> <strong class="text-white">{{ $shipment->origin?->name }} — {{ $shipment->origin?->city }}, {{ $shipment->origin?->country }}</strong></div>
                    <div class="pt-1 border-t border-white/10"><span class="text-slate-400">Tujuan Perusahaan:</span> <strong class="text-emerald-300 block sm:inline">{{ $shipment->consignee_company ?? 'Perusahaan Penerima' }}</strong></div>
                    <div><span class="text-slate-400">Pelabuhan / Hub Tujuan:</span> <strong class="text-white">{{ $shipment->destination?->name }} — {{ $shipment->destination?->city }}, {{ $shipment->destination?->country }}</strong></div>
                    <div class="pt-1 border-t border-white/10"><span class="text-slate-400">Barang yang Dibawa:</span> <strong class="text-white">{{ $shipment->cargo_manifest ?? $shipment->cargo_type }}</strong></div>
                    @if($shipment->items->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5 pt-0.5">
                            @foreach($shipment->items as $cargoItem)
                                <span class="px-2 py-0.5 rounded bg-white/5 border border-white/10 text-[10px] text-slate-200">{{ $cargoItem->description }} ({{ $cargoItem->quantity }} {{ $cargoItem->unit }})</span>
                            @endforeach
                        </div>
                    @endif
                    <div class="pt-1 border-t border-white/10"><span class="text-slate-400">Jalur &amp; Moda:</span> <strong class="text-pink-200">{{ $shipment->route_corridor ?? ($shipment->transport_mode === 'sea' ? 'Jalur Laut Internasional' : 'Jalur Darat Kontinental') }}</strong></div>
                    <div><span class="text-slate-400">Armada / Kapal:</span> <strong class="text-white">{{ $shipment->vessel_or_fleet_name ?? $shipment->carrier?->name }}</strong></div>
                    <div><span class="text-slate-400">Mitra Ekspedisi Resmi:</span> <strong class="text-cyan-300">{{ $shipment->carrier?->name }}</strong></div>
                    <div><span class="text-slate-400">Lokasi Terkini:</span> <strong class="text-white">{{ $shipment->current_location_name }}</strong></div>
                    <div><span class="text-slate-400">Progress Rute:</span> <strong id="pubProgress" class="text-emerald-300 font-mono">{{ $initialPulse['progress_pct'] ?? 0 }}%</strong> (Sisa <strong id="pubRemKm" class="font-mono text-white">{{ $initialPulse['remaining_km'] ?? 0 }}</strong> km)</div>
                    <div><span class="text-slate-400">Target ETA:</span> <strong class="text-slate-200">{{ $shipment->expected_arrival_at?->format('d M Y H:i') }} UTC</strong></div>
                    @if($shipment->is_delayed)
                        <div class="text-amber-300 font-semibold">Terlambat +{{ $shipment->delay_hours }} jam ({{ $shipment->delay_severity->value }})</div>
                    @endif
                </div>

                @if(!empty($liveWeather))
                    <div class="p-3 rounded-xl bg-sky-500/5 border border-sky-400/25 text-[11px] space-y-1.5">
                        <div class="font-bold text-cyan-300 uppercase tracking-wider text-[10px]">Data Cuaca Real-Time Pelabuhan (Open-Meteo API)</div>
                        @foreach($liveWeather as $wx)
                            <div class="flex items-center justify-between gap-2 text-slate-200">
                                <span class="truncate">{{ $wx['name'] }} ({{ $wx['country'] }})</span>
                                <span class="font-mono text-cyan-200 shrink-0">{{ $wx['temperature_c'] }}&deg;C • Angin {{ $wx['wind_kmh'] }} km/j • {{ $wx['condition'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Timeline Perjalanan</h3>
                    <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                        @foreach($shipment->trackingEvents->sortByDesc('occurred_at') as $ev)
                            <div class="p-3 rounded-xl bg-white/5 border {{ $ev->is_exception ? 'border-rose-400/40' : 'border-white/10' }} text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold {{ $ev->is_exception ? 'text-rose-300' : 'text-cyan-300' }}">{{ $ev->event_type }}</span>
                                    <span class="font-mono text-[11px] text-slate-400">{{ $ev->occurred_at?->format('Y-m-d H:i') }}</span>
                                </div>
                                <div class="text-white font-medium mt-1">{{ $ev->location_name }}</div>
                                <div class="text-slate-300 mt-0.5">{{ $ev->description }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 cosmic-card rounded-2xl p-5 flex flex-col">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-white">Peta Rute &amp; Posisi Real-Time</h3>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-[10px] font-bold text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                            LIVE <span id="pubClock" class="font-mono">{{ now()->format('H:i:s') }}</span>
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="switchPubBase('street')" id="pubBtnStreet" class="px-2.5 py-1 rounded-lg bg-sky-600/90 text-[11px] font-semibold text-white">Peta Jalan Asli</button>
                        <button type="button" onclick="switchPubBase('sat')" id="pubBtnSat" class="px-2.5 py-1 rounded-lg bg-white/5 border border-white/15 text-[11px] text-slate-200">Satelit HD</button>
                        <button type="button" onclick="pubMap.flyTo(pubVehicle.getLatLng(), 19, {duration:1.1})" class="px-2.5 py-1 rounded-lg bg-pink-400/80 hover:bg-pink-300 text-[11px] font-semibold text-slate-950">Zoom Atap (19)</button>
                    </div>
                </div>
                <div id="publicRouteMap" class="w-full h-[430px] rounded-xl overflow-hidden border border-white/10"></div>
            </div>
        </div>
    @endif
</div>
@endsection

@if($shipment)
@push('scripts')
<script>
let isPubInteracting = false;
const pubMap = L.map('publicRouteMap', {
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
pubMap.on('dragstart zoomstart', () => { isPubInteracting = true; });
pubMap.on('dragend zoomend', () => { setTimeout(() => { isPubInteracting = false; }, 250); });
const pubBaseLayers = {
    street: L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', { maxNativeZoom: 20, maxZoom: 21, keepBuffer: 4, updateWhenIdle: false, attribution: '&copy; Google Maps' }),
    sat: L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', { maxNativeZoom: 20, maxZoom: 21, keepBuffer: 4, updateWhenIdle: false, attribution: '&copy; Google Satellite Hybrid' })
};
pubBaseLayers.street.addTo(pubMap);

function switchPubBase(key) {
    Object.values(pubBaseLayers).forEach(l => { if (pubMap.hasLayer(l)) pubMap.removeLayer(l); });
    pubBaseLayers[key].addTo(pubMap);
    document.getElementById('pubBtnStreet').className = key === 'street' ? 'px-2.5 py-1 rounded-lg bg-sky-600/90 text-[11px] font-semibold text-white' : 'px-2.5 py-1 rounded-lg bg-white/5 border border-white/15 text-[11px] text-slate-200';
    document.getElementById('pubBtnSat').className = key === 'sat' ? 'px-2.5 py-1 rounded-lg bg-sky-600/90 text-[11px] font-semibold text-white' : 'px-2.5 py-1 rounded-lg bg-white/5 border border-white/15 text-[11px] text-slate-200';
}

const pOrigin = [{{ $shipment->origin->latitude }}, {{ $shipment->origin->longitude }}];
const pDest = [{{ $shipment->destination->latitude }}, {{ $shipment->destination->longitude }}];
let pCur = [{{ $initialPulse['current_lat'] ?? $shipment->origin->latitude }}, {{ $initialPulse['current_lng'] ?? $shipment->origin->longitude }}];

const pubDoneLine = L.polyline([pOrigin, pCur], { color: '#38bdf8', weight: 4.5, opacity: 0.95, className: 'leaflet-glow-track', interactive: false }).addTo(pubMap);
const pubRemLine = L.polyline([pCur, pDest], { color: '#f4a8ce', weight: 3, opacity: 0.85, className: 'leaflet-glow-track', interactive: false }).addTo(pubMap);
const pubFlowLine = L.polyline([pOrigin, pCur, pDest], { color: '#ffffff', weight: 2.5, opacity: 0.9, dashArray: '14 50', className: 'leaflet-flow-pulse', interactive: false }).addTo(pubMap);

L.circleMarker(pOrigin, { radius: 8, color: '#fff', weight: 2, fillColor: '#0ea5e9', fillOpacity: 1 })
    .addTo(pubMap)
    .bindTooltip('ASAL: {{ $shipment->origin->name }}', { permanent: true, direction: 'top' })
    .bindPopup(@json('<div class="text-xs space-y-1"><div class="font-bold text-cyan-300">Pelabuhan / Hub Asal</div><div class="font-semibold text-white">'.($shipment->origin?->name ?? '').' ('.($shipment->origin?->city ?? '').', '.($shipment->origin?->country ?? '').')</div><div class="text-slate-300">Dari PT: <b>'.($shipment->shipper_company ?? $shipment->customer?->company_name ?? 'PT Eksportir').'</b></div></div>'), { autoPan: false });

L.circleMarker(pDest, { radius: 8, color: '#fff', weight: 2, fillColor: '#10b981', fillOpacity: 1 })
    .addTo(pubMap)
    .bindTooltip('TUJUAN: {{ $shipment->destination->name }}', { permanent: true, direction: 'top' })
    .bindPopup(@json('<div class="text-xs space-y-1"><div class="font-bold text-emerald-300">Pelabuhan / Hub Tujuan</div><div class="font-semibold text-white">'.($shipment->destination?->name ?? '').' ('.($shipment->destination?->city ?? '').', '.($shipment->destination?->country ?? '').')</div><div class="text-slate-300">Tujuan PT: <b>'.($shipment->consignee_company ?? 'Perusahaan Penerima').'</b></div></div>'), { autoPan: false });

function makePubIcon(deg) {
    const isSea = @json($shipment->transport_mode === 'sea');
    const bg = isSea ? 'linear-gradient(135deg,#0284c7,#06b6d4)' : 'linear-gradient(135deg,#059669,#10b981)';
    const svgIcon = isSea
        ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.5-5h15l1.5 5M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5M2 20c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0"/></svg>'
        : '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1"/></svg>';
    return L.divIcon({
        html: `<div style="position:relative;width:36px;height:36px;display:flex;align-items:center;justify-content:center;cursor:pointer;">
            <div style="position:absolute;inset:-4px;transform:rotate(${deg}deg);pointer-events:none;">
                <div style="width:0;height:0;margin:0 auto;border-left:5px solid transparent;border-right:5px solid transparent;border-bottom:7px solid #fff;"></div>
            </div>
            <div style="width:32px;height:32px;border-radius:9999px;background:${bg};border:2px solid #fff;display:flex;align-items:center;justify-content:center;color:#fff;box-shadow:0 0 14px ${isSea ? 'rgba(56,189,248,0.85)' : 'rgba(16,185,129,0.85)'};">
                ${svgIcon}
            </div>
        </div>`,
        className: '', iconSize: [36, 36], iconAnchor: [18, 18]
    });
}

@php
    $pubMeta = [
        'shipment_number' => $shipment->shipment_number,
        'mode_label' => $shipment->transport_mode === 'sea' ? 'Kapal Laut (Ocean Freight)' : 'Truk Darat (Inland Trucking)',
        'shipper' => $shipment->shipper_company ?? $shipment->customer?->company_name ?? 'PT Eksportir Resmi',
        'consignee' => $shipment->consignee_company ?? 'Perusahaan Penerima',
        'origin' => ($shipment->origin?->city ?? '').', '.($shipment->origin?->country ?? ''),
        'destination' => ($shipment->destination?->city ?? '').', '.($shipment->destination?->country ?? ''),
        'cargo' => $shipment->cargo_manifest ?? $shipment->cargo_type,
        'corridor' => $shipment->route_corridor ?? ($shipment->transport_mode === 'sea' ? 'Jalur Laut Internasional' : 'Jalur Darat Kontinental'),
        'fleet' => $shipment->vessel_or_fleet_name ?? $shipment->carrier?->name ?? 'CINTRACE Fleet',
        'carrier' => $shipment->carrier?->name ?? '-',
        'status' => $shipment->current_status->value,
    ];
@endphp
const pubMeta = @json($pubMeta);

function buildPubVehiclePopup(p) {
    const pct = p?.progress_pct ?? {{ $initialPulse['progress_pct'] ?? 0 }};
    const rem = p?.remaining_km ?? {{ $initialPulse['remaining_km'] ?? 0 }};
    const spd = p?.speed_label ?? @json($initialPulse['speed_label'] ?? 'Active');
    const deg = p?.heading_deg ?? {{ $initialPulse['heading_deg'] ?? 0 }};
    const lat = Number(p?.current_lat ?? pCur[0]).toFixed(5);
    const lng = Number(p?.current_lng ?? pCur[1]).toFixed(5);
    return `
        <div class="text-xs min-w-[255px] space-y-1">
            <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-white text-sm">${pubMeta.shipment_number}</span>
                <span class="px-2 py-0.5 rounded bg-sky-500/20 text-cyan-300 text-[10px] font-bold">${pubMeta.status}</span>
            </div>
            <div class="text-[11px] text-slate-300">${pubMeta.mode_label}</div>
            <div class="text-cyan-200"><b>Dari PT:</b> ${pubMeta.shipper}</div>
            <div class="text-emerald-300"><b>Tujuan PT:</b> ${pubMeta.consignee}</div>
            <div class="text-slate-200"><b>Rute:</b> ${pubMeta.origin} &rarr; ${pubMeta.destination}</div>
            <div class="text-pink-200"><b>Muatan:</b> ${pubMeta.cargo}</div>
            <div class="text-slate-300"><b>Jalur:</b> ${pubMeta.corridor}</div>
            <div class="text-slate-400"><b>Armada:</b> ${pubMeta.fleet} (${pubMeta.carrier})</div>
            <div class="pt-1 border-t border-white/10 text-cyan-300">Progress: <b>${pct}%</b> • Sisa ${rem} km</div>
            <div class="text-emerald-300 font-mono text-[11px]">${spd} • Arah ${deg}&deg;</div>
            <div class="text-slate-400 font-mono text-[10px]">GPS: ${lat}, ${lng}</div>
        </div>
    `;
}

const pubVehicle = L.marker(pCur, { icon: makePubIcon({{ $initialPulse['heading_deg'] ?? 0 }}), zIndexOffset: 2000 })
    .addTo(pubMap)
    .bindPopup(buildPubVehiclePopup(null), { autoPan: false });
pubMap.fitBounds([pOrigin, pDest], { padding: [55, 55] });

setInterval(async () => {
    try {
        const res = await fetch('{{ route("public.portal.pulse", $shipment->shipment_number) }}', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const p = await res.json();
        pCur = [p.current_lat, p.current_lng];
        document.getElementById('pubClock').textContent = p.server_time;
        document.getElementById('pubProgress').textContent = p.progress_pct + '%';
        document.getElementById('pubRemKm').textContent = p.remaining_km;
        if (!isPubInteracting) {
            pubVehicle.setLatLng(pCur);
            if (pubVehicle.isPopupOpen()) {
                pubVehicle.setPopupContent(buildPubVehiclePopup(p));
            }
            pubDoneLine.setLatLngs([pOrigin, pCur]);
            pubRemLine.setLatLngs([pCur, pDest]);
            pubFlowLine.setLatLngs([pOrigin, pCur, pDest]);
        }
    } catch (e) {}
}, 1000);
</script>
@endpush
@endif
