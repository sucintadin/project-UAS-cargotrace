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
                        Satelit HD Zoom Level 18-21 (Lihat Perumahan &amp; Atap Rumah)
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-400/30 text-[10px] font-bold text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                        LIVE <span id="fleetLiveClock" class="font-mono">{{ $serverTime }}</span>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Beralih layer di pojok kanan atas: Google Satelit HD, Google Peta Perumahan, atau Esri Aerial</p>
            </div>
            <div class="flex items-center gap-4 text-xs text-slate-300">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span> In Transit</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Delayed</span>
            </div>
        </div>

        {{-- Quick Zoom Level Toolbar --}}
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="text-[11px] text-slate-400 mr-1">Level Zoom:</span>
                <button type="button" onclick="fleetMap.setZoom(2)" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] text-slate-200">Dunia (2)</button>
                <button type="button" onclick="fleetMap.setZoom(12)" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] text-slate-200">Kota (12)</button>
                <button type="button" onclick="fleetMap.setZoom(18)" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] text-slate-200">Perumahan (18)</button>
                <button type="button" onclick="zoomSelectedToRooftop()" class="px-3 py-1 rounded-lg bg-fuchsia-600/85 hover:bg-fuchsia-500 border border-fuchsia-300/40 text-[11px] font-semibold text-white">Atap Rumah HD (19)</button>
                <button type="button" onclick="fleetMap.setZoom(20)" class="px-2.5 py-1 rounded-lg bg-sky-500/20 hover:bg-sky-500/35 border border-sky-400/30 text-[11px] text-sky-200">Ultra HD (20)</button>
            </div>
            <label class="inline-flex items-center gap-2 text-[11px] text-slate-300 cursor-pointer">
                <input id="followTargetToggle" type="checkbox" class="rounded bg-white/10 border-white/20 text-sky-500">
                <span>Ikuti Pergerakan Target (1s)</span>
            </label>
        </div>

        <div class="relative rounded-2xl overflow-hidden border border-white/10 h-[535px]">
            <div id="fleetSatelliteMap" class="w-full h-full"></div>
        </div>
    </div>

    {{-- Right Active Vessels & Convoys Panel --}}
    <div class="xl:col-span-4 cosmic-card rounded-2xl p-5 flex flex-col max-h-[680px]">
        <div class="mb-3">
            <h2 class="text-base font-bold text-white">Active Vessels &amp; Convoys</h2>
            <p class="text-xs text-slate-400 mt-0.5">Klik pengiriman untuk zoom langsung ke atap rumah / dermaga (Level 19)</p>
        </div>

        <div class="flex-1 overflow-y-auto space-y-2.5 pr-1" id="fleetListContainer">
            @foreach($fleetData as $idx => $item)
                <div onclick="focusFleetShipment({{ $item['id'] }}, this)"
                     data-shipment-id="{{ $item['id'] }}"
                     class="fleet-card cursor-pointer rounded-xl p-3.5 bg-white/[0.03] hover:bg-white/[0.06] border transition {{ $idx === 0 ? 'border-fuchsia-400/70 bg-fuchsia-500/10 shadow-[0_0_20px_rgba(217,70,239,0.2)]' : 'border-white/10' }}">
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
                    <div class="text-xs text-slate-200 font-medium mt-1.5 truncate">
                        {{ $item['origin_city'] }} &rarr; {{ $item['dest_city'] }}
                    </div>
                    <div class="flex items-center justify-between mt-2 text-[11px]">
                        <span class="text-slate-400">{{ $item['carrier'] }} • <span class="font-mono text-emerald-300" data-speed-id="{{ $item['id'] }}">{{ $item['speed_label'] }}</span></span>
                        <span class="text-sky-400 font-semibold">Zoom Atap (19) &rarr;</span>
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

const fleetMap = L.map('fleetSatelliteMap', { center: [24, -15], zoom: 2, maxZoom: 21 });

const googleSatHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
    maxNativeZoom: 20, maxZoom: 21, attribution: 'Google Satellite Hybrid HD'
});
const googleStreets = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
    maxNativeZoom: 20, maxZoom: 21, attribution: 'Google Peta Perumahan'
});
const esriAerial = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    maxNativeZoom: 19, maxZoom: 21, attribution: 'Esri World Imagery'
});
const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxNativeZoom: 19, maxZoom: 21, attribution: '&copy; OpenStreetMap contributors'
});

googleSatHybrid.addTo(fleetMap);
L.control.layers({
    'Google Satelit HD (Zoom 21)': googleSatHybrid,
    'Google Peta Perumahan': googleStreets,
    'Esri Aerial': esriAerial,
    'OpenStreetMap': osmLayer
}).addTo(fleetMap);

const markerMap = {};

function buildPopupHtml(item) {
    return `
        <div class="text-xs min-w-[220px]">
            <div class="font-bold text-white text-sm">${item.shipment_number}</div>
            <div class="text-slate-300 mt-1">${item.origin_city} &rarr; ${item.dest_city}</div>
            <div class="text-cyan-300 mt-1">${item.current_location}</div>
            <div class="text-emerald-300 font-mono text-[11px] mt-1">${item.speed_label || ''} • HDG ${item.heading_deg || 0}&deg;</div>
            <div class="text-slate-400 font-mono text-[10px] mt-0.5">${Number(item.current_lat).toFixed(6)}, ${Number(item.current_lng).toFixed(6)}</div>
            <div class="mt-2 flex items-center gap-2">
                <button onclick="fleetMap.flyTo([${item.current_lat}, ${item.current_lng}], 19, {duration:1.1})" class="px-2 py-1 rounded bg-fuchsia-600 text-white text-[11px] font-semibold">Zoom Atap (19)</button>
                <a href="${item.url}" class="text-sky-400 font-semibold hover:underline">Timeline &rarr;</a>
            </div>
        </div>
    `;
}

fleetItems.forEach(item => {
    L.polyline([[item.origin_lat, item.origin_lng], [item.dest_lat, item.dest_lng]], {
        color: '#ec4899',
        weight: 2,
        dashArray: '6, 6',
        opacity: 0.72
    }).addTo(fleetMap);

    const iconHtml = `
        <div style="width:30px;height:30px;border-radius:9999px;background:${item.is_delayed ? 'linear-gradient(135deg,#f43f5e,#9333ea)' : 'linear-gradient(135deg,#a855f7,#ec4899)'};border:2px solid #fff;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;box-shadow:0 0 14px rgba(236,72,153,0.8);">
            ${item.mode === 'sea' ? '&#9875;' : '&#128666;'}
        </div>
    `;

    const customIcon = L.divIcon({
        html: iconHtml,
        className: '',
        iconSize: [30, 30],
        iconAnchor: [15, 15]
    });

    const marker = L.marker([item.current_lat, item.current_lng], { icon: customIcon }).addTo(fleetMap);
    marker.bindPopup(buildPopupHtml(item));
    markerMap[item.id] = marker;
});

function focusFleetShipment(id, cardEl) {
    selectedShipmentId = id;
    document.querySelectorAll('.fleet-card').forEach(el => {
        el.className = 'fleet-card cursor-pointer rounded-xl p-3.5 bg-white/[0.03] hover:bg-white/[0.06] border border-white/10 transition';
    });
    if (cardEl) {
        cardEl.className = 'fleet-card cursor-pointer rounded-xl p-3.5 bg-fuchsia-500/10 border border-fuchsia-400/70 shadow-[0_0_20px_rgba(217,70,239,0.2)] transition';
    }
    const marker = markerMap[id];
    if (marker) {
        fleetMap.flyTo(marker.getLatLng(), 19, { duration: 1.3 });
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

        const follow = document.getElementById('followTargetToggle').checked;

        data.items.forEach(item => {
            const marker = markerMap[item.id];
            if (marker) {
                marker.setLatLng([item.current_lat, item.current_lng]);
                if (marker.isPopupOpen()) {
                    marker.setPopupContent(buildPopupHtml(item));
                }
                if (follow && selectedShipmentId === item.id) {
                    fleetMap.panTo([item.current_lat, item.current_lng], { animate: true });
                }
            }
            const speedEl = document.querySelector(`[data-speed-id="${item.id}"]`);
            if (speedEl) speedEl.textContent = item.speed_label;
        });
    } catch (e) {
        // Silent retry next second
    } finally {
        fleetInFlight = false;
    }
}, 1000);
</script>
@endpush
