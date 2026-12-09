@extends('layouts.app')

@section('title', 'Pelacakan Satelit HD — CargoTrace')
@section('page_title', 'Fleet Tracking')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
    {{-- Left Global Fleet Radar Map --}}
    <div class="xl:col-span-8 cosmic-card rounded-2xl p-5 flex flex-col">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-base font-bold text-white">Global Fleet Radar</h2>
                    <span class="px-3 py-1 rounded-full bg-purple-500/15 border border-purple-400/35 text-[11px] font-medium text-purple-200">
                        Peta Jalan Asli &amp; Satelit HD Zoom 21
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-400/30 text-[10px] font-bold text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                        LIVE <span id="fleetLiveClock" class="font-mono">{{ $serverTime }}</span>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Garis padat menunjukkan rute Asal &rarr; Posisi Saat Ini (Cyan) &rarr; Tujuan (Ungu) beserta arah panah hidup.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-300">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-500 border border-white"></span> &#128674; Laut</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 border border-white"></span> &#128667; Darat</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-[3px] bg-sky-400 rounded"></span> Sudah Ditempuh</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-[3px] bg-pink-300 rounded"></span> Menuju Tujuan</span>
            </div>
        </div>

        {{-- Map Layer & Quick Zoom Toolbar --}}
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <button type="button" onclick="switchFleetBase('street')" id="fleetBtnStreet" class="px-2.5 py-1 rounded-lg bg-sky-600/90 border border-sky-300/40 text-[11px] font-semibold text-white">Peta Jalan Asli</button>
                <button type="button" onclick="switchFleetBase('sat')" id="fleetBtnSat" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/15 text-[11px] text-slate-200">Satelit HD + Label</button>
                <button type="button" onclick="switchFleetBase('osm')" id="fleetBtnOsm" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/15 text-[11px] text-slate-200">OpenStreetMap</button>
                <span class="text-slate-600 mx-0.5">|</span>
                <button type="button" onclick="fleetMap.setZoom(2)" class="px-2 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] text-slate-200">Dunia</button>
                <button type="button" onclick="fleetMap.setZoom(12)" class="px-2 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] text-slate-200">Kota</button>
                <button type="button" onclick="zoomSelectedToRooftop()" class="px-2.5 py-1 rounded-lg bg-pink-300/85 hover:bg-pink-200 border border-pink-200/40 text-[11px] font-semibold text-slate-950">Atap Rumah (19)</button>
            </div>
            <label class="inline-flex items-center gap-2 text-[11px] text-slate-300 cursor-pointer">
                <input id="followTargetToggle" type="checkbox" checked class="rounded bg-white/10 border-white/20 text-sky-500">
                <span>Ikuti Pergerakan Target (1s)</span>
            </label>
        </div>

        <div class="relative rounded-2xl overflow-hidden border border-white/10 h-[535px]">
            <div id="fleetSatelliteMap" class="w-full h-full"></div>
        </div>
    </div>

    {{-- Right Active Vessels & Convoys Panel --}}
    <div class="xl:col-span-4 cosmic-card rounded-2xl p-5 flex flex-col max-h-[690px]">
        <div class="mb-3">
            <h2 class="text-base font-bold text-white">Active Vessels &amp; Convoys</h2>
            <p class="text-xs text-slate-400 mt-0.5">Klik pengiriman untuk melihat rute penuh Asal &rarr; Tujuan &amp; zoom lokasi terkini</p>
        </div>

        <div class="flex-1 overflow-y-auto space-y-2.5 pr-1" id="fleetListContainer">
            @foreach($fleetData as $idx => $item)
                <div onclick="focusFleetShipment({{ $item['id'] }}, this)"
                     data-shipment-id="{{ $item['id'] }}"
                     class="fleet-card cursor-pointer rounded-xl p-3.5 bg-white/[0.04] hover:bg-white/[0.08] border transition {{ $idx === 0 ? 'border-pink-300/65 bg-pink-300/10 shadow-[0_0_20px_rgba(244,180,212,0.2)]' : 'border-white/10' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-white">{{ $item['shipment_number'] }}</span>
                        @if($item['is_delayed'])
                            <span class="px-2 py-0.5 rounded-md bg-rose-500/20 border border-rose-400/35 text-[10px] font-bold text-rose-300">
                                DELAYED (+{{ rtrim(rtrim(number_format($item['delay_hours'], 1), '0'), '.') }}h)
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-md bg-sky-500/15 border border-sky-400/30 text-[10px] font-bold text-sky-300">
                                {{ str_replace('_', ' ', $item['status']) }}
                            </span>
                        @endif
                    </div>
                    <div class="text-xs text-slate-200 font-semibold mt-1.5 truncate">
                        {{ $item['origin_city'] }} ({{ $item['origin_country'] ?? '' }}) &rarr; {{ $item['dest_city'] }} ({{ $item['dest_country'] ?? '' }})
                    </div>
                    <div class="text-[11px] text-cyan-200/90 mt-1 truncate">
                        Dari: {{ $item['shipper_company'] ?? '-' }}
                    </div>
                    <div class="text-[11px] text-emerald-300/90 truncate">
                        Tujuan: {{ $item['consignee_company'] ?? '-' }}
                    </div>
                    <div class="text-[11px] text-pink-200/90 truncate">
                        Bawa: {{ $item['cargo_type'] ?? '-' }} • {{ $item['mode'] === 'sea' ? 'Jalur Laut (Kapal)' : 'Jalur Darat (Truk)' }}
                    </div>
                    <div class="mt-2 w-full h-1.5 rounded-full bg-white/10 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-cyan-400 to-emerald-400" data-prog-bar="{{ $item['id'] }}" style="width: {{ $item['progress_pct'] }}%"></div>
                    </div>
                    <div class="flex items-center justify-between mt-2 text-[11px]">
                        <span class="text-slate-400 truncate max-w-[160px]">{{ $item['carrier'] }} • <span class="font-mono text-emerald-300" data-speed-id="{{ $item['id'] }}">{{ $item['speed_label'] }}</span></span>
                        <span class="text-sky-400 font-semibold shrink-0" data-rem-id="{{ $item['id'] }}">{{ $item['progress_pct'] }}% • {{ $item['remaining_km'] }} km</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let fleetItems = @json($fleetData);
let selectedShipmentId = fleetItems.length ? fleetItems[0].id : null;
let isFleetInteracting = false;

const fleetMap = L.map('fleetSatelliteMap', {
    center: [24, -15],
    zoom: 2,
    minZoom: 2,
    maxZoom: 21,
    inertia: false,
    bounceAtZoomLimits: false,
    worldCopyJump: true,
    maxBounds: [[-85, -1800], [85, 1800]],
    maxBoundsViscosity: 1.0,
    zoomSnap: 0.5
});

fleetMap.on('dragstart', () => {
    isFleetInteracting = true;
    const tog = document.getElementById('followTargetToggle');
    if (tog && tog.checked) tog.checked = false;
});
fleetMap.on('zoomstart', () => { isFleetInteracting = true; });
fleetMap.on('dragend zoomend', () => { setTimeout(() => { isFleetInteracting = false; }, 250); });

const fleetBaseLayers = {
    street: L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxNativeZoom: 20, maxZoom: 21, keepBuffer: 4, updateWhenIdle: false, attribution: '&copy; Google Maps (Peta Jalan Asli)'
    }),
    sat: L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
        maxNativeZoom: 20, maxZoom: 21, keepBuffer: 4, updateWhenIdle: false, attribution: '&copy; Google Satellite Hybrid HD'
    }),
    osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxNativeZoom: 19, maxZoom: 21, keepBuffer: 4, updateWhenIdle: false, attribution: '&copy; OpenStreetMap contributors'
    })
};

fleetBaseLayers.sat.addTo(fleetMap);

function switchFleetBase(key) {
    Object.values(fleetBaseLayers).forEach(l => { if (fleetMap.hasLayer(l)) fleetMap.removeLayer(l); });
    fleetBaseLayers[key].addTo(fleetMap);
    ['street', 'sat', 'osm'].forEach(k => {
        const el = document.getElementById('fleetBtn' + k.charAt(0).toUpperCase() + k.slice(1));
        if (el) {
            el.className = k === key
                ? 'px-2.5 py-1 rounded-lg bg-sky-600/90 border border-sky-300/40 text-[11px] font-semibold text-white'
                : 'px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/15 text-[11px] text-slate-200';
        }
    });
}
switchFleetBase('sat');

const markerMap = {};
const completedLineMap = {};
const remainingLineMap = {};
const endpointLayer = L.layerGroup().addTo(fleetMap);

function makeFleetIcon(item) {
    const isSea = item.mode === 'sea';
    const bg = isSea ? 'linear-gradient(135deg,#0284c7,#06b6d4)' : 'linear-gradient(135deg,#059669,#10b981)';
    const borderColor = item.is_delayed ? '#fb7185' : '#ffffff';
    const deg = item.heading_deg || 0;
    const svgIcon = isSea
        ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.5-5h15l1.5 5M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5M2 20c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0"/></svg>'
        : '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1"/></svg>';
    return L.divIcon({
        html: `<div style="position:relative;width:34px;height:34px;display:flex;align-items:center;justify-content:center;">
            <div style="position:absolute;inset:-4px;transform:rotate(${deg}deg);pointer-events:none;">
                <div style="width:0;height:0;margin:0 auto;border-left:5px solid transparent;border-right:5px solid transparent;border-bottom:7px solid ${borderColor};"></div>
            </div>
            <div style="width:30px;height:30px;border-radius:9999px;background:${bg};border:2px solid ${borderColor};display:flex;align-items:center;justify-content:center;color:#fff;box-shadow:0 0 14px ${item.is_delayed ? 'rgba(251,113,133,0.85)' : (isSea ? 'rgba(56,189,248,0.85)' : 'rgba(16,185,129,0.85)')};">
                ${svgIcon}
            </div>
        </div>`,
        className: '',
        iconSize: [34, 34],
        iconAnchor: [17, 17]
    });
}

function buildPopupHtml(item) {
    return `
        <div class="text-xs min-w-[250px] space-y-1">
            <div class="font-bold text-white text-sm">${item.shipment_number}</div>
            <div class="text-cyan-200"><b>Dari PT:</b> ${item.shipper_company || item.origin_city}</div>
            <div class="text-emerald-300"><b>Tujuan PT:</b> ${item.consignee_company || item.dest_city}</div>
            <div class="text-slate-200"><b>Rute:</b> ${item.origin_city} (${item.origin_country || ''}) &rarr; ${item.dest_city} (${item.dest_country || ''})</div>
            <div class="text-pink-200"><b>Muatan:</b> ${item.cargo_manifest || item.cargo_type || '-'}</div>
            <div class="text-slate-300"><b>Jalur:</b> ${item.route_corridor || item.mode}</div>
            <div class="text-slate-400"><b>Armada:</b> ${item.vessel_or_fleet_name || item.carrier} (${item.carrier})</div>
            <div class="text-cyan-300 mt-1.5">Sudah sampai: <b>${item.progress_pct}%</b> (Sisa ${item.remaining_km} km)</div>
            <div class="text-emerald-300 font-mono text-[11px] mt-0.5">${item.speed_label || ''} • Arah ${item.heading_deg || 0}&deg;</div>
            <div class="text-slate-400 font-mono text-[10px] mt-0.5">GPS: ${Number(item.current_lat).toFixed(5)}, ${Number(item.current_lng).toFixed(5)}</div>
            <div class="mt-2 flex items-center gap-2">
                <button onclick="fleetMap.flyTo([${item.current_lat}, ${item.current_lng}], 19, {duration:1.1})" class="px-2 py-1 rounded bg-pink-300 text-slate-950 text-[11px] font-semibold">Zoom Atap (19)</button>
                <a href="${item.url}" class="text-sky-400 font-semibold hover:underline">Detail &rarr;</a>
            </div>
        </div>
    `;
}

const pulseLineMap = {};

fleetItems.forEach(item => {
    const completedLine = L.polyline([[item.origin_lat, item.origin_lng], [item.current_lat, item.current_lng]], {
        color: '#38bdf8', weight: 3.5, opacity: 0.92, className: 'leaflet-glow-track', interactive: false
    }).addTo(fleetMap);

    const remainingLine = L.polyline([[item.current_lat, item.current_lng], [item.dest_lat, item.dest_lng]], {
        color: item.is_delayed ? '#fb7185' : '#f4a8ce', weight: 2.5, opacity: 0.78, className: 'leaflet-glow-track', interactive: false
    }).addTo(fleetMap);

    const pulseLine = L.polyline([[item.origin_lat, item.origin_lng], [item.current_lat, item.current_lng], [item.dest_lat, item.dest_lng]], {
        color: '#ffffff', weight: 2.4, opacity: 0.88, dashArray: '14 50', className: 'leaflet-flow-pulse', interactive: false
    }).addTo(fleetMap);

    const marker = L.marker([item.current_lat, item.current_lng], { icon: makeFleetIcon(item), zIndexOffset: 2000 }).addTo(fleetMap);
    marker.bindPopup(buildPopupHtml(item), { autoPan: false });

    completedLineMap[item.id] = completedLine;
    remainingLineMap[item.id] = remainingLine;
    pulseLineMap[item.id] = pulseLine;
    markerMap[item.id] = marker;
});

function showEndpointsFor(item) {
    endpointLayer.clearLayers();
    if (!item) return;
    L.circleMarker([item.origin_lat, item.origin_lng], {
        radius: 8, color: '#fff', weight: 2, fillColor: '#0ea5e9', fillOpacity: 1
    }).addTo(endpointLayer).bindTooltip(`ASAL: ${item.origin_name}`, { permanent: true, direction: 'top' });

    L.circleMarker([item.dest_lat, item.dest_lng], {
        radius: 8, color: '#fff', weight: 2, fillColor: '#10b981', fillOpacity: 1
    }).addTo(endpointLayer).bindTooltip(`TUJUAN: ${item.dest_name}`, { permanent: true, direction: 'top' });
}

function focusFleetShipment(id, cardEl) {
    selectedShipmentId = id;
    document.querySelectorAll('.fleet-card').forEach(el => {
        el.className = 'fleet-card cursor-pointer rounded-xl p-3.5 bg-white/[0.04] hover:bg-white/[0.08] border border-white/10 transition';
    });
    if (cardEl) {
        cardEl.className = 'fleet-card cursor-pointer rounded-xl p-3.5 bg-pink-300/10 border border-pink-300/65 shadow-[0_0_20px_rgba(244,180,212,0.2)] transition';
    }
    const item = fleetItems.find(x => x.id === id);
    showEndpointsFor(item);
    const marker = markerMap[id];
    if (marker) {
        fleetMap.flyTo(marker.getLatLng(), 14, { duration: 1.1 });
        marker.openPopup();
    }
}

function zoomSelectedToRooftop() {
    if (selectedShipmentId && markerMap[selectedShipmentId]) {
        fleetMap.flyTo(markerMap[selectedShipmentId].getLatLng(), 19, { duration: 1.2 });
        markerMap[selectedShipmentId].openPopup();
    } else {
        fleetMap.setZoom(19);
    }
}

if (fleetItems.length) showEndpointsFor(fleetItems[0]);

// --- Real-Time 1-Second Live Fleet Position Poll ---
let fleetInFlight = false;
setInterval(async () => {
    if (fleetInFlight) return;
    fleetInFlight = true;
    try {
        const res = await fetch('{{ route("realtime.fleet") }}', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const data = await res.json();
        document.getElementById('fleetLiveClock').textContent = data.server_time;
        fleetItems = data.items;

        const follow = document.getElementById('followTargetToggle').checked;

        data.items.forEach(item => {
            const marker = markerMap[item.id];
            if (marker && !isFleetInteracting) {
                marker.setLatLng([item.current_lat, item.current_lng]);
                if (marker.isPopupOpen()) {
                    marker.setPopupContent(buildPopupHtml(item));
                }
                if (follow && selectedShipmentId === item.id) {
                    fleetMap.panTo([item.current_lat, item.current_lng], { animate: false });
                }
            }
            if (!isFleetInteracting && completedLineMap[item.id]) {
                completedLineMap[item.id].setLatLngs([[item.origin_lat, item.origin_lng], [item.current_lat, item.current_lng]]);
            }
            if (!isFleetInteracting && remainingLineMap[item.id]) {
                remainingLineMap[item.id].setLatLngs([[item.current_lat, item.current_lng], [item.dest_lat, item.dest_lng]]);
            }
            if (!isFleetInteracting && pulseLineMap[item.id]) {
                pulseLineMap[item.id].setLatLngs([[item.origin_lat, item.origin_lng], [item.current_lat, item.current_lng], [item.dest_lat, item.dest_lng]]);
            }
            const speedEl = document.querySelector(`[data-speed-id="${item.id}"]`);
            if (speedEl) speedEl.textContent = item.speed_label;
            const remEl = document.querySelector(`[data-rem-id="${item.id}"]`);
            if (remEl) remEl.textContent = `${item.progress_pct}% • ${item.remaining_km} km`;
            const barEl = document.querySelector(`[data-prog-bar="${item.id}"]`);
            if (barEl) barEl.style.width = item.progress_pct + '%';
        });
    } catch (e) {
        // Silent retry next second
    } finally {
        fleetInFlight = false;
    }
}, 1000);
</script>
@endpush
