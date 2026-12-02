@extends('layouts.app')

@section('title', 'Pelacakan Satelit HD — CargoTrace')
@section('page_title', 'Fleet Tracking')

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-5">
    {{-- Left Global Fleet Radar Map (Matching Screenshot 5) --}}
    <div class="xl:col-span-8 cosmic-card rounded-2xl p-5 flex flex-col">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-base font-bold text-white">Global Fleet Radar</h2>
                    <span class="px-3 py-1 rounded-full bg-purple-500/15 border border-purple-400/35 text-[11px] font-medium text-purple-200">
                        Satelit HD Zoom Level 18-20 (Lihat Perumahan &amp; Atap Rumah)
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Beralih layer di pojok kanan atas: Google Satelit HD, Google Peta Perumahan, atau Esri Aerial</p>
            </div>
            <div class="flex items-center gap-4 text-xs text-slate-300">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span> In Transit</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Delayed</span>
            </div>
        </div>

        <div class="relative rounded-2xl overflow-hidden border border-white/10 h-[560px]">
            <div id="fleetSatelliteMap" class="w-full h-full"></div>
        </div>
    </div>

    {{-- Right Active Vessels & Convoys Panel --}}
    <div class="xl:col-span-4 cosmic-card rounded-2xl p-5 flex flex-col max-h-[670px]">
        <div class="mb-3">
            <h2 class="text-base font-bold text-white">Active Vessels &amp; Convoys</h2>
            <p class="text-xs text-slate-400 mt-0.5">Klik pengiriman untuk langsung fokus &amp; zoom ke posisinya</p>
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
                        <span class="text-slate-400">{{ $item['carrier'] }}</span>
                        <span class="text-sky-400 font-semibold">Fokus &amp; Zoom &rarr;</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const fleetItems = @json($fleetData);
const fleetMap = L.map('fleetSatelliteMap', { center: [24, -15], zoom: 2 });

const googleSatHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
    maxZoom: 20, attribution: 'Google Satellite Hybrid'
});
const googleStreets = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
    maxZoom: 20, attribution: 'Google Peta Perumahan'
});
const esriAerial = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
    maxZoom: 19, attribution: 'Esri World Imagery'
});
const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
});

googleSatHybrid.addTo(fleetMap);
L.control.layers({
    'Google Satelit HD': googleSatHybrid,
    'Google Peta Perumahan': googleStreets,
    'Esri Aerial': esriAerial,
    'OpenStreetMap': osmLayer
}).addTo(fleetMap);

const markerMap = {};

fleetItems.forEach(item => {
    L.polyline([[item.origin_lat, item.origin_lng], [item.dest_lat, item.dest_lng]], {
        color: '#ec4899',
        weight: 2,
        dashArray: '6, 6',
        opacity: 0.72
    }).addTo(fleetMap);

    const iconHtml = `
        <div style="width:28px;height:28px;border-radius:9999px;background:${item.is_delayed ? 'linear-gradient(135deg,#f43f5e,#9333ea)' : 'linear-gradient(135deg,#a855f7,#ec4899)'};border:2px solid #fff;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;box-shadow:0 0 12px rgba(236,72,153,0.75);">
            ${item.mode === 'sea' ? '&#9875;' : '&#128666;'}
        </div>
    `;

    const customIcon = L.divIcon({
        html: iconHtml,
        className: '',
        iconSize: [28, 28],
        iconAnchor: [14, 14]
    });

    const marker = L.marker([item.current_lat, item.current_lng], { icon: customIcon }).addTo(fleetMap);
    marker.bindPopup(`
        <div class="text-xs min-w-[200px]">
            <div class="font-bold text-white text-sm">${item.shipment_number}</div>
            <div class="text-slate-300 mt-1">${item.origin_city} &rarr; ${item.dest_city}</div>
            <div class="text-cyan-300 mt-1">${item.current_location}</div>
            <div class="text-slate-400 mt-1">Carrier: ${item.carrier} • Target: ${item.expected_arrival || '-'}</div>
            <a href="${item.url}" class="inline-block mt-2 text-sky-400 font-semibold hover:underline">Lihat Timeline Lengkap &rarr;</a>
        </div>
    `);
    markerMap[item.id] = marker;
});

function focusFleetShipment(id, cardEl) {
    document.querySelectorAll('.fleet-card').forEach(el => {
        el.className = 'fleet-card cursor-pointer rounded-xl p-3.5 bg-white/[0.03] hover:bg-white/[0.06] border border-white/10 transition';
    });
    if (cardEl) {
        cardEl.className = 'fleet-card cursor-pointer rounded-xl p-3.5 bg-fuchsia-500/10 border border-fuchsia-400/70 shadow-[0_0_20px_rgba(217,70,239,0.2)] transition';
    }
    const marker = markerMap[id];
    if (marker) {
        fleetMap.flyTo(marker.getLatLng(), 8, { duration: 1.1 });
        marker.openPopup();
    }
}
</script>
@endpush
