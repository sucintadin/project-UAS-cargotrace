@extends('layouts.app')

@section('title', 'Radar Rute Orbit — CINTRACE')
@section('page_title', 'Radar Rute Orbit')

@section('content')
<div class="space-y-5">
    {{-- Live Breaking Supply Chain & Telemetry Ticker (Smooth Running Marquee) --}}
    <style>
        @keyframes orbitMarquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .orbit-marquee-track {
            display: inline-flex;
            align-items: center;
            gap: 3rem;
            white-space: nowrap;
            animation: orbitMarquee 26s linear infinite;
        }
        .orbit-marquee-wrap:hover .orbit-marquee-track {
            animation-play-state: paused;
        }
    </style>
    <div class="cosmic-card rounded-2xl px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-cyan-400/25">
        <div class="flex items-center gap-2.5 min-w-0 flex-1 overflow-hidden">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-500/20 border border-rose-400/40 text-[10px] font-bold tracking-wider text-rose-300 shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-ping"></span>
                LIVE 1s WIRE
            </span>
            <div class="orbit-marquee-wrap flex-1 min-w-0 overflow-hidden">
                <a id="orbitLiveNewsLink" href="{{ $headline['url'] ?? route('intelligence.news') }}" class="orbit-marquee-track text-xs text-slate-200 hover:text-cyan-300 transition">
                    <span>
                        <strong id="orbitLiveNewsCat" class="text-cyan-400">[{{ $headline['category'] ?? 'TELEMETRI' }}]</strong>
                        <span id="orbitLiveNewsTitle">{{ $headline['title'] ?? 'Sinkronisasi telemetri global aktif...' }}</span>
                    </span>
                    <span aria-hidden="true">
                        <strong id="orbitLiveNewsCatDup" class="text-cyan-400">[{{ $headline['category'] ?? 'TELEMETRI' }}]</strong>
                        <span id="orbitLiveNewsTitleDup">{{ $headline['title'] ?? 'Sinkronisasi telemetri global aktif...' }}</span>
                    </span>
                </a>
            </div>
        </div>
        <div class="text-[11px] font-mono text-emerald-300 shrink-0">
            SYNC: <span id="orbitClock">{{ $serverTime }}</span> UTC+7
        </div>
    </div>

    {{-- Top Mode Cards (Sea & Road) --}}
    <div class="flex items-center justify-end gap-3 -mb-2">
        <span class="text-[11px] text-slate-400">Klik angka mana saja untuk ubah langsung di tempat</span>
        <button id="btnResetKpi" type="button" onclick="resetKpiOverrides()" class="hidden px-2.5 py-1 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 border border-rose-400/30 text-[11px] font-semibold text-rose-200 transition">
            Reset Angka
        </button>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="cosmic-card cosmic-card-hover rounded-2xl p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-cyan-500/15 border border-cyan-400/25 flex items-center justify-center text-cyan-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.5-5h15l1.5 5M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5M2 20c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-[15px] font-bold text-white">Kargo Laut (Sea)</h2>
                        <p class="text-xs text-slate-400">Ocean Freight Leg</p>
                    </div>
                </div>
                <a href="{{ route('shipments.index', ['mode' => 'sea']) }}" class="px-3.5 py-1.5 rounded-xl bg-cyan-500/10 hover:bg-cyan-500/20 border border-cyan-400/30 text-xs font-semibold text-cyan-300 transition">
                    Laut &rarr;
                </a>
            </div>
            <div class="mt-5">
                <div class="flex items-baseline gap-2">
                    <span id="kpiSeaActive" title="Klik untuk ubah angka langsung" class="kpi-inline-edit text-3xl font-extrabold text-white tracking-tight cursor-pointer hover:underline decoration-dotted underline-offset-4">{{ $metrics['sea_active'] }}</span>
                    <span class="text-xs font-medium text-slate-400">aktif</span>
                </div>
                <p class="text-xs text-cyan-400 mt-1.5">Busur maritim bezier padat</p>
            </div>
        </div>

        <div class="cosmic-card cosmic-card-hover rounded-2xl p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-xl bg-emerald-500/15 border border-emerald-400/25 flex items-center justify-center text-emerald-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-[15px] font-bold text-white">Kargo Darat (Road)</h2>
                        <p class="text-xs text-slate-400">Inland Trucking</p>
                    </div>
                </div>
                <a href="{{ route('shipments.index', ['mode' => 'road']) }}" class="px-3.5 py-1.5 rounded-xl bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-400/30 text-xs font-semibold text-emerald-300 transition">
                    Darat &rarr;
                </a>
            </div>
            <div class="mt-5">
                <div class="flex items-baseline gap-2">
                    <span id="kpiRoadActive" title="Klik untuk ubah angka langsung" class="kpi-inline-edit text-3xl font-extrabold text-white tracking-tight cursor-pointer hover:underline decoration-dotted underline-offset-4">{{ $metrics['road_active'] }}</span>
                    <span class="text-xs font-medium text-slate-400">aktif</span>
                </div>
                <p class="text-xs text-emerald-400 mt-1.5">Jalur angkut darat langsung</p>
            </div>
        </div>
    </div>

    {{-- 5 KPI Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-xs font-medium text-slate-300">Total pengiriman</div>
            <div id="kpiTotal" title="Klik untuk ubah angka langsung" class="kpi-inline-edit text-3xl font-extrabold text-white mt-3 cursor-pointer hover:underline decoration-dotted underline-offset-4">{{ $metrics['total_shipments'] }}</div>
            <div class="text-[11px] text-slate-400 mt-3"><span id="kpiInTransitSub">{{ $metrics['in_transit'] }}</span> aktif di semua moda</div>
        </div>

        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-xs font-medium text-slate-300">Dalam perjalanan</div>
            <div id="kpiInTransit" title="Klik untuk ubah angka langsung" class="kpi-inline-edit text-3xl font-extrabold text-sky-400 mt-3 cursor-pointer hover:underline decoration-dotted underline-offset-4">{{ $metrics['in_transit'] }}</div>
            <div class="text-[11px] text-slate-400 mt-3">Pengiriman yang sedang bergerak di rute</div>
        </div>

        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-xs font-medium text-slate-300">Terkirim</div>
            <div id="kpiDelivered" title="Klik untuk ubah angka langsung" class="kpi-inline-edit text-3xl font-extrabold text-emerald-400 mt-3 cursor-pointer hover:underline decoration-dotted underline-offset-4">{{ $metrics['delivered'] }}</div>
            <div class="text-[11px] text-emerald-400/90 mt-3"><span id="kpiDeliveredPct">{{ $metrics['delivered_pct'] }}</span>% terkirim sesuai jadwal</div>
        </div>

        <div class="cosmic-card rounded-2xl p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-300">Terlambat</span>
                <span id="kpiDelayBadge" class="px-2 py-0.5 rounded-full bg-amber-500/15 border border-amber-400/30 text-[10px] font-bold text-amber-300">{{ $metrics['delay_rate_pct'] }}%</span>
            </div>
            <div id="kpiDelayed" title="Klik untuk ubah angka langsung" class="kpi-inline-edit text-3xl font-extrabold text-amber-400 mt-3 cursor-pointer hover:underline decoration-dotted underline-offset-4">{{ $metrics['delayed'] }}</div>
            <div class="text-[11px] text-amber-400/90 mt-3">Tingkat lambat: <span id="kpiDelaySub">{{ $metrics['delay_rate_pct'] }}%</span> dari {{ $metrics['in_transit'] }} aktif</div>
        </div>

        <div class="cosmic-card rounded-2xl p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-300">Pengecualian terbuka</span>
                <span id="kpiExcBadge" class="px-2 py-0.5 rounded-full bg-rose-500/15 border border-rose-400/30 text-[10px] font-bold text-rose-300">{{ $metrics['exception_rate_pct'] }}%</span>
            </div>
            <div id="kpiExceptions" title="Klik untuk ubah angka langsung" class="kpi-inline-edit text-3xl font-extrabold text-rose-400 mt-3 cursor-pointer hover:underline decoration-dotted underline-offset-4">{{ $metrics['open_exceptions'] }}</div>
            <div class="text-[11px] text-rose-400/90 mt-3">Tingkat pengecualian: <span id="kpiExcSub">{{ $metrics['exception_rate_pct'] }}%</span> dari {{ $metrics['in_transit'] }} aktif</div>
        </div>
    </div>

    {{-- Radar Rute & Pemantauan Satelit --}}
    <div class="cosmic-card rounded-2xl p-5">
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-lg font-bold text-white">Radar Rute &amp; Pemantauan Satelit</h2>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-400/25 text-[11px] font-semibold text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Live Telemetri • <span id="radarPulseTime">{{ $serverTime }}</span>
                    </span>
                </div>
                <p class="text-xs text-slate-400 mt-1.5">Beralih antara Bola Dunia 3D Kosmik dan Peta Asli / Satelit HD untuk melacak posisi dan arah rute hingga atap rumah.</p>
            </div>

            <div class="flex flex-col items-start xl:items-end gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <button id="btnModeGlobe" onclick="setRadarMode('globe')" class="btn-cosmic-magenta px-4 py-2 rounded-xl text-xs font-semibold text-white inline-flex items-center gap-1.5">
                        <span>&#127758;</span>
                        <span>Bola Dunia 3D</span>
                    </button>
                    <button id="btnModeSatellite" onclick="setRadarMode('satellite')" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-slate-200 inline-flex items-center gap-1.5 transition">
                        <span>&#128752;</span>
                        <span>Peta Satelit Zoom HD</span>
                    </button>
                </div>
                <div class="flex items-center gap-2">
                    <button id="btnToggleSpin" onclick="toggleGlobeSpin()" class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] font-medium text-slate-300 transition">
                        &#8635; Jeda Putar
                    </button>
                    <button onclick="resetRadarCenter()" class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-[11px] font-medium text-slate-300 transition">
                        &#8982; Reset Pusat
                    </button>
                </div>
            </div>
        </div>

        {{-- Filter & Legend Bar --}}
        <div class="mt-4 pt-4 border-t border-white/10 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2" id="orbitFilterPills">
                <button data-filter="all" onclick="setRouteFilter('all')" class="filter-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-sky-500 text-white shadow-[0_0_14px_rgba(14,165,233,0.4)]">Semua Rute</button>
                <button data-filter="sea" onclick="setRouteFilter('sea')" class="filter-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:bg-white/10">&#128674; Laut</button>
                <button data-filter="road" onclick="setRouteFilter('road')" class="filter-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:bg-white/10">&#128667; Darat</button>
                <button data-filter="delayed" onclick="setRouteFilter('delayed')" class="filter-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:bg-white/10">Terlambat</button>
                <button data-filter="exception" onclick="setRouteFilter('exception')" class="filter-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:bg-white/10">Pengecualian</button>
            </div>

            <div class="flex flex-wrap items-center gap-4 text-[11px] text-slate-300">
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-[2px] bg-sky-400"></span> Laut (Padat)</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-[2px] bg-emerald-400"></span> Darat (Padat)</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Tepat waktu</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400"></span> Terlambat</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Pengecualian</span>
            </div>
        </div>

        {{-- 3D Earth Cosmic Globe (Solid Glowing Curves + Port Labels) --}}
        <div id="globeWrapper" class="mt-4 relative rounded-2xl overflow-hidden border border-purple-500/25 bg-transparent h-[490px]">
            <div id="globe3dContainer" class="w-full h-full"></div>

            {{-- Floating Selected Shipment Telemetry Overlay --}}
            <div id="globeInspector" class="hidden absolute top-4 left-4 z-20 cosmic-card rounded-2xl p-4 w-80 text-xs">
                <div class="flex items-center justify-between">
                    <span id="giNumber" class="font-bold font-mono text-white text-sm"></span>
                    <button onclick="document.getElementById('globeInspector').classList.add('hidden')" class="text-slate-400 hover:text-white text-base">&times;</button>
                </div>
                <div id="giRoute" class="text-slate-200 font-semibold mt-1"></div>
                <div id="giMeta" class="text-cyan-300 mt-1 font-medium"></div>
                <div id="giProgress" class="text-emerald-300 mt-1 font-mono text-[11px]"></div>
                <div id="giCoords" class="text-[11px] font-mono text-slate-400 mt-0.5"></div>
                <div class="mt-3 flex items-center gap-2">
                    <button id="giZoomBtn" type="button" class="btn-cosmic-primary flex-1 py-1.5 px-2.5 rounded-lg text-[11px] font-semibold text-white">
                        Lacak di Peta Asli (19)
                    </button>
                    <a id="giLink" href="#" class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-[11px] font-semibold text-white">Detail</a>
                </div>
            </div>

            <div class="absolute bottom-3 left-4 text-[11px] text-slate-400 pointer-events-none">
                Garis padat tanpa putus menunjukkan rute Asal &rarr; Tujuan • Klik titik kapal/truk untuk melacak progres &amp; buka Peta Asli HD
            </div>
        </div>

        {{-- Leaflet Real & Satellite HD Map --}}
        <div id="satelliteWrapper" class="mt-4 hidden relative rounded-2xl overflow-hidden border border-purple-500/25 h-[510px]">
            <div class="absolute top-3 left-14 z-[500] flex flex-wrap items-center gap-1.5">
                <button type="button" onclick="switchOrbitBase('street')" id="orbitLayerStreet" class="px-2.5 py-1 rounded-lg bg-sky-600/90 border border-sky-300/40 text-[11px] font-semibold text-white">Peta Jalan Asli</button>
                <button type="button" onclick="switchOrbitBase('sat')" id="orbitLayerSat" class="px-2.5 py-1 rounded-lg bg-[#0b0920]/90 border border-white/15 text-[11px] text-slate-200 hover:bg-white/15">Satelit HD + Label</button>
                <button type="button" onclick="switchOrbitBase('osm')" id="orbitLayerOsm" class="px-2.5 py-1 rounded-lg bg-[#0b0920]/90 border border-white/15 text-[11px] text-slate-200 hover:bg-white/15">OpenStreetMap</button>
                <span class="text-slate-500 mx-0.5">|</span>
                <button type="button" onclick="setOrbitZoomLevel(2)" class="px-2.5 py-1 rounded-lg bg-[#0b0920]/90 border border-white/15 text-[11px] text-slate-200 hover:bg-sky-500/30">Dunia (2)</button>
                <button type="button" onclick="setOrbitZoomLevel(12)" class="px-2.5 py-1 rounded-lg bg-[#0b0920]/90 border border-white/15 text-[11px] text-slate-200 hover:bg-sky-500/30">Kota (12)</button>
                <button type="button" onclick="setOrbitZoomLevel(19)" class="px-2.5 py-1 rounded-lg bg-pink-300/85 border border-pink-200/40 text-[11px] font-semibold text-slate-950">Atap Rumah (19)</button>
            </div>
            <div id="orbitSatelliteMap" class="w-full h-full"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/globe.gl@2.32.1/dist/globe.gl.min.js" crossorigin=""></script>
<script>
let orbitRoutes = @json($metrics['routes']);
let activeFilter = 'all';
let radarMode = 'globe';
let globeSpinning = true;
let globeInstance = null;
let orbitMap = null;
let orbitArcLayer = null;
let orbitMarkerMap = {};
let orbitCompletedLineMap = {};
let orbitRemainingLineMap = {};
let orbitPulseLineMap = {};
let orbitBaseLayers = {};
let currentOrbitBase = 'sat';

function filteredRoutes() {
    return orbitRoutes.filter(r => {
        if (activeFilter === 'sea') return r.mode === 'sea';
        if (activeFilter === 'road') return r.mode === 'road';
        if (activeFilter === 'delayed') return r.is_delayed;
        if (activeFilter === 'exception') return r.has_exception;
        return true;
    });
}

function buildHubLabels(routes) {
    const map = new Map();
    routes.forEach(r => {
        if (!map.has(r.origin_name)) {
            map.set(r.origin_name, { lat: r.origin_lat, lng: r.origin_lng, name: r.origin_name, color: '#38bdf8' });
        }
        if (!map.has(r.destination_name)) {
            map.set(r.destination_name, { lat: r.dest_lat, lng: r.dest_lng, name: r.destination_name, color: '#34d399' });
        }
    });
    return Array.from(map.values());
}

function setRouteFilter(filter) {
    activeFilter = filter;
    document.querySelectorAll('#orbitFilterPills .filter-pill').forEach(btn => {
        if (btn.dataset.filter === filter) {
            btn.className = 'filter-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-sky-500 text-white shadow-[0_0_14px_rgba(14,165,233,0.4)]';
        } else {
            btn.className = 'filter-pill px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/10 text-slate-300 hover:bg-white/10';
        }
    });
    updateGlobeData();
    if (radarMode === 'satellite') renderOrbitSatelliteRoutes();
}

function setRadarMode(mode) {
    radarMode = mode;
    const globeWrap = document.getElementById('globeWrapper');
    const satWrap = document.getElementById('satelliteWrapper');
    const btnGlobe = document.getElementById('btnModeGlobe');
    const btnSat = document.getElementById('btnModeSatellite');

    if (mode === 'globe') {
        globeWrap.classList.remove('hidden');
        satWrap.classList.add('hidden');
        btnGlobe.className = 'btn-cosmic-magenta px-4 py-2 rounded-xl text-xs font-semibold text-white inline-flex items-center gap-1.5';
        btnSat.className = 'px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-slate-200 inline-flex items-center gap-1.5 transition';
    } else {
        globeWrap.classList.add('hidden');
        satWrap.classList.remove('hidden');
        btnSat.className = 'btn-cosmic-magenta px-4 py-2 rounded-xl text-xs font-semibold text-white inline-flex items-center gap-1.5';
        btnGlobe.className = 'px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-slate-200 inline-flex items-center gap-1.5 transition';
        initOrbitSatelliteMap();
    }
}

let isGlobeDragging = false;
let isOrbitMapDragging = false;

function toggleGlobeSpin() {
    globeSpinning = !globeSpinning;
    if (globeInstance) {
        globeInstance.controls().autoRotate = globeSpinning;
    }
    document.getElementById('btnToggleSpin').innerHTML = globeSpinning ? '&#8635; Jeda Putar' : '&#9654; Lanjut Putar';
}

function resetRadarCenter() {
    if (globeInstance) {
        globeInstance.pointOfView({ lat: 10, lng: 105, altitude: 2.15 }, 900);
    }
    if (orbitMap) {
        orbitMap.setView([15, 75], 2);
    }
}

function setOrbitZoomLevel(z) {
    if (orbitMap) orbitMap.setZoom(z);
}

function switchOrbitBase(key) {
    if (!orbitMap || !orbitBaseLayers[key]) return;
    Object.values(orbitBaseLayers).forEach(l => { if (orbitMap.hasLayer(l)) orbitMap.removeLayer(l); });
    orbitBaseLayers[key].addTo(orbitMap);
    currentOrbitBase = key;
    ['street', 'sat', 'osm'].forEach(k => {
        const el = document.getElementById('orbitLayer' + k.charAt(0).toUpperCase() + k.slice(1));
        if (el) {
            el.className = k === key
                ? 'px-2.5 py-1 rounded-lg bg-sky-600/90 border border-sky-300/40 text-[11px] font-semibold text-white'
                : 'px-2.5 py-1 rounded-lg bg-[#0b0920]/90 border border-white/15 text-[11px] text-slate-200 hover:bg-white/15';
        }
    });
}

function zoomToRooftopFromGlobe(route) {
    setRadarMode('satellite');
    switchOrbitBase('sat');
    setTimeout(() => {
        if (orbitMap) {
            orbitMap.flyTo([route.current_lat, route.current_lng], 19, { duration: 1.3 });
            const marker = orbitMarkerMap[route.id];
            if (marker) marker.openPopup();
        }
    }, 200);
}

function deduplicateArcs(routes) {
    const seen = new Map();
    routes.forEach(r => {
        const key = `${r.origin_lat},${r.origin_lng}->${r.dest_lat},${r.dest_lng}:${r.mode}`;
        if (!seen.has(key) || r.has_exception || r.is_delayed) {
            seen.set(key, r);
        }
    });
    const dualArcs = [];
    seen.forEach(r => {
        dualArcs.push({ ...r, _isPulse: false });
        dualArcs.push({ ...r, _isPulse: true });
    });
    return dualArcs;
}

// --- Real 3D Earth Globe via Globe.gl (Solid Glowing Base + Live Traveling Energy Pulses) ---
function init3DGlobe() {
    const container = document.getElementById('globe3dContainer');
    if (typeof Globe === 'undefined') {
        container.innerHTML = '<div class="flex items-center justify-center h-full text-xs text-slate-400">Memuat mesin 3D Bumi... beralih ke Peta Satelit Zoom HD jika offline.</div>';
        return;
    }

    globeInstance = Globe()(container)
        .width(container.clientWidth)
        .height(container.clientHeight)
        .backgroundColor('rgba(0,0,0,0)')
        .globeImageUrl('https://unpkg.com/three-globe/example/img/earth-blue-marble.jpg')
        .bumpImageUrl('https://unpkg.com/three-globe/example/img/earth-topology.png')
        .showAtmosphere(true)
        .atmosphereColor('#a855f7')
        .atmosphereAltitude(0.24)
        .arcStartLat(d => Number(d.origin_lat))
        .arcStartLng(d => Number(d.origin_lng))
        .arcEndLat(d => Number(d.dest_lat))
        .arcEndLng(d => Number(d.dest_lng))
        .arcColor(d => {
            if (d._isPulse) {
                if (d.has_exception || d.is_delayed) return ['rgba(252, 231, 243, 0.15)', '#f9a8d4', '#ffffff'];
                return d.mode === 'sea'
                    ? ['rgba(224, 242, 254, 0.15)', '#7dd3fc', '#ffffff']
                    : ['rgba(209, 250, 229, 0.15)', '#6ee7b7', '#ffffff'];
            }
            if (d.has_exception) return 'rgba(249, 168, 212, 0.48)';
            return d.mode === 'sea' ? 'rgba(56, 189, 248, 0.42)' : 'rgba(52, 211, 153, 0.42)';
        })
        .arcAltitude(d => (d.mode === 'sea' ? 0.16 : 0.09) + (d._isPulse ? 0.004 : 0))
        .arcCurveResolution(72)
        .arcStroke(d => d._isPulse ? 0.65 : 0.28)
        .arcDashLength(d => d._isPulse ? 0.25 : 1)
        .arcDashGap(d => d._isPulse ? 0.75 : 0)
        .arcDashInitialGap(d => d._isPulse ? ((Number(d.id) % 10) * 0.1) : 0)
        .arcDashAnimateTime(d => d._isPulse ? (2100 + (Number(d.id) % 5) * 320) : 0)
        .pointLat(d => Number(d.current_lat))
        .pointLng(d => Number(d.current_lng))
        .pointColor(d => d.has_exception ? '#f9a8d4' : (d.is_delayed ? '#fbbf24' : (d.mode === 'sea' ? '#38bdf8' : '#34d399')))
        .pointAltitude(0.006)
        .pointRadius(0.28)
        .pointResolution(16)
        .ringLat(d => Number(d.current_lat))
        .ringLng(d => Number(d.current_lng))
        .ringColor(d => d.has_exception ? '#fb7185' : (d.is_delayed ? '#fbbf24' : '#38bdf8'))
        .ringMaxRadius(1.8)
        .ringPropagationSpeed(1.8)
        .ringRepeatPeriod(1200)
        .labelsData(buildHubLabels(filteredRoutes()))
        .labelLat(d => Number(d.lat))
        .labelLng(d => Number(d.lng))
        .labelText(d => d.name)
        .labelSize(0.7)
        .labelAltitude(0.01)
        .labelDotRadius(0.24)
        .labelColor(() => 'rgba(226, 232, 240, 0.92)')
        .labelResolution(2)
        .pointLabel(d => `
            <div style="background:rgba(11,9,32,0.94);border:1px solid rgba(56,189,248,0.45);padding:9px 11px;border-radius:10px;font-family:Plus Jakarta Sans,sans-serif;font-size:11px;color:#fff;max-width:280px;">
                <div style="font-weight:700;color:#38bdf8;">${d.shipment_number} (${d.mode === 'sea' ? 'Jalur Laut • Kapal' : 'Jalur Darat • Truk'})</div>
                <div style="margin-top:3px;"><span style="color:#a5f3fc;"><b>Dari PT:</b></span> ${d.shipper_company || d.origin_name}</div>
                <div><span style="color:#6ee7b7;"><b>Tujuan PT:</b></span> ${d.consignee_company || d.destination_name}</div>
                <div style="margin-top:2px;"><b>Rute:</b> ${d.origin_name} (${d.origin_country || ''}) &rarr; ${d.destination_name} (${d.dest_country || ''})</div>
                <div style="color:#fbcfe8;margin-top:2px;"><b>Muatan:</b> ${d.cargo_type || '-'}</div>
                <div style="color:#34d399;margin-top:2px;">Sudah ${d.progress_pct || 50}% • Sisa ${d.remaining_km || '-'} km</div>
                <div style="color:#94a3b8;margin-top:2px;">${d.vessel_or_fleet_name || d.carrier} • Arah ${d.heading_deg || 0}&deg;</div>
            </div>
        `)
        .onPointClick(d => {
            const box = document.getElementById('globeInspector');
            document.getElementById('giNumber').textContent = `${d.shipment_number} • ${d.cargo_type || 'Cargo'}`;
            document.getElementById('giRoute').textContent = `${d.shipper_company || d.origin_name} → ${d.consignee_company || d.destination_name}`;
            document.getElementById('giMeta').textContent = `${d.route_corridor || (d.mode === 'sea' ? 'Jalur Laut' : 'Jalur Darat')} • ${d.vessel_or_fleet_name || d.carrier} (${d.carrier})`;
            document.getElementById('giProgress').textContent = `Progress: ${d.progress_pct || 0}% • Sisa ${d.remaining_km || 0} km`;
            document.getElementById('giCoords').textContent = `GPS: ${Number(d.current_lat).toFixed(5)}, ${Number(d.current_lng).toFixed(5)}`;
            document.getElementById('giLink').href = d.url;
            document.getElementById('giZoomBtn').onclick = () => zoomToRooftopFromGlobe(d);
            box.classList.remove('hidden');
            globeInstance.pointOfView({ lat: d.current_lat, lng: d.current_lng, altitude: 1.4 }, 800);
        });

    const mat = globeInstance.globeMaterial();
    if (mat) {
        mat.shininess = 18;
        mat.bumpScale = 2.2;
        if (mat.emissive) {
            mat.emissive.set('#1e1b4b');
            mat.emissiveIntensity = 0.28;
        }
    }

    if (typeof globeInstance.lights === 'function') {
        globeInstance.lights().forEach(l => {
            if (l.isAmbientLight) l.intensity = 2.6;
            if (l.isDirectionalLight) l.intensity = 0.55;
        });
    }

    const controls = globeInstance.controls();
    controls.autoRotate = true;
    controls.autoRotateSpeed = 0.45;
    controls.enableDamping = true;
    controls.dampingFactor = 0.12;
    controls.minDistance = 160;
    controls.maxDistance = 420;
    controls.addEventListener('start', () => {
        isGlobeDragging = true;
        if (controls.autoRotate) {
            controls.autoRotate = false;
            globeSpinning = false;
            const btn = document.getElementById('btnToggleSpin');
            if (btn) btn.innerHTML = '&#9654; Lanjut Putar';
        }
    });
    controls.addEventListener('end', () => {
        setTimeout(() => { isGlobeDragging = false; }, 250);
    });

    updateGlobeData();
    setTimeout(() => {
        globeInstance.pointOfView({ lat: 10, lng: 105, altitude: 2.15 }, 0);
    }, 80);

    window.addEventListener('resize', () => {
        if (globeInstance && container.clientWidth > 0) {
            globeInstance.width(container.clientWidth).height(container.clientHeight);
        }
    });
}

function updateGlobeData() {
    if (!globeInstance) return;
    const routes = filteredRoutes();
    globeInstance
        .arcsData(deduplicateArcs(routes))
        .pointsData(routes)
        .ringsData(routes.slice(0, 18))
        .labelsData(buildHubLabels(routes));
}

function makeDirectionalIcon(r) {
    const isSea = r.mode === 'sea';
    const bg = isSea ? 'linear-gradient(135deg,#0284c7,#06b6d4)' : 'linear-gradient(135deg,#059669,#10b981)';
    const borderColor = r.has_exception ? '#fb7185' : (r.is_delayed ? '#fbbf24' : '#ffffff');
    const deg = r.heading_deg || 0;
    const svgIcon = isSea
        ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.5-5h15l1.5 5M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5M2 20c1.5 1 3 1 4.5 0s3-1 4.5 0 3 1 4.5 0 3-1 4.5 0"/></svg>'
        : '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1"/></svg>';
    return L.divIcon({
        html: `<div style="position:relative;width:32px;height:32px;display:flex;align-items:center;justify-content:center;">
            <div style="position:absolute;inset:-4px;transform:rotate(${deg}deg);pointer-events:none;">
                <div style="width:0;height:0;margin:0 auto;border-left:5px solid transparent;border-right:5px solid transparent;border-bottom:7px solid ${borderColor};"></div>
            </div>
            <div style="width:28px;height:28px;border-radius:9999px;background:${bg};border:2px solid ${borderColor};display:flex;align-items:center;justify-content:center;color:#fff;box-shadow:0 0 12px ${isSea ? 'rgba(56,189,248,0.85)' : 'rgba(16,185,129,0.85)'};">
                ${svgIcon}
            </div>
        </div>`,
        className: '',
        iconSize: [32, 32],
        iconAnchor: [16, 16]
    });
}

function initOrbitSatelliteMap() {
    if (!orbitMap) {
        orbitMap = L.map('orbitSatelliteMap', {
            center: [15, 75],
            zoom: 3,
            minZoom: 2,
            maxZoom: 21,
            inertia: false,
            bounceAtZoomLimits: false,
            worldCopyJump: true,
            maxBounds: [[-85, -1800], [85, 1800]],
            maxBoundsViscosity: 1.0,
            zoomSnap: 0.5
        });
        orbitMap.on('dragstart zoomstart', () => { isOrbitMapDragging = true; });
        orbitMap.on('dragend zoomend', () => { setTimeout(() => { isOrbitMapDragging = false; }, 250); });
        orbitBaseLayers = {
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
        orbitBaseLayers.sat.addTo(orbitMap);
        switchOrbitBase('sat');
        orbitArcLayer = L.layerGroup().addTo(orbitMap);
    }
    setTimeout(() => { orbitMap.invalidateSize(); renderOrbitSatelliteRoutes(); }, 100);
}

function renderOrbitSatelliteRoutes() {
    if (!orbitMap || !orbitArcLayer) return;
    orbitArcLayer.clearLayers();
    orbitMarkerMap = {};
    orbitCompletedLineMap = {};
    orbitRemainingLineMap = {};
    orbitPulseLineMap = {};

    filteredRoutes().forEach(r => {
        const doneColor = r.mode === 'sea' ? '#38bdf8' : '#34d399';
        const remColor = r.is_delayed ? '#fb7185' : '#f4a8ce';

        // Solid glowing line: Origin -> Current Position (Completed path)
        const completedLine = L.polyline([[r.origin_lat, r.origin_lng], [r.current_lat, r.current_lng]], {
            color: doneColor, weight: 3.5, opacity: 0.92, className: 'leaflet-glow-track', interactive: false
        }).addTo(orbitArcLayer);

        // Solid glowing line: Current Position -> Destination (Remaining path)
        const remainingLine = L.polyline([[r.current_lat, r.current_lng], [r.dest_lat, r.dest_lng]], {
            color: remColor, weight: 2.5, opacity: 0.65, className: 'leaflet-glow-track', interactive: false
        }).addTo(orbitArcLayer);

        // Animated luminous flow stream traveling Origin -> Current -> Destination
        const pulseLine = L.polyline([[r.origin_lat, r.origin_lng], [r.current_lat, r.current_lng], [r.dest_lat, r.dest_lng]], {
            color: '#ffffff', weight: 2.4, opacity: 0.88, dashArray: '14 50', className: 'leaflet-flow-pulse', interactive: false
        }).addTo(orbitArcLayer);

        const marker = L.marker([r.current_lat, r.current_lng], { icon: makeDirectionalIcon(r), zIndexOffset: 2000 }).bindPopup(`
            <div class="text-xs min-w-[250px] space-y-1">
                <div class="font-bold text-white text-sm">${r.shipment_number}</div>
                <div class="text-cyan-200"><b>Dari PT:</b> ${r.shipper_company || r.origin_name}</div>
                <div class="text-emerald-300"><b>Tujuan PT:</b> ${r.consignee_company || r.destination_name}</div>
                <div class="text-slate-200"><b>Rute:</b> ${r.origin_name} (${r.origin_country || ''}) &rarr; ${r.destination_name} (${r.dest_country || ''})</div>
                <div class="text-pink-200"><b>Bawa:</b> ${r.cargo_manifest || r.cargo_type || '-'}</div>
                <div class="text-slate-300"><b>Jalur:</b> ${r.route_corridor || r.mode}</div>
                <div class="text-slate-400"><b>Armada:</b> ${r.vessel_or_fleet_name || r.carrier}</div>
                <div class="mt-1.5 text-cyan-300">Progress: <b>${r.progress_pct || 0}%</b> • Sisa ${r.remaining_km || 0} km • Arah ${r.heading_deg || 0}&deg;</div>
                <div class="mt-2 flex gap-2">
                    <button onclick="orbitMap.flyTo([${r.current_lat}, ${r.current_lng}], 19, {duration:1.2})" class="px-2 py-1 rounded bg-pink-300 text-slate-950 text-[11px] font-semibold">Zoom Atap (19)</button>
                    <a href="${r.url}" class="px-2 py-1 rounded bg-sky-600 text-white text-[11px] font-semibold">Detail Lengkap</a>
                </div>
            </div>
        `, { autoPan: false }).addTo(orbitArcLayer);

        orbitCompletedLineMap[r.id] = completedLine;
        orbitRemainingLineMap[r.id] = remainingLine;
        orbitPulseLineMap[r.id] = pulseLine;
        orbitMarkerMap[r.id] = marker;
    });
}

init3DGlobe();

// Inline edit KPI numbers directly in place (persisted in localStorage)
const KPI_OVERRIDE_KEY = 'cintrace_kpi_overrides';
function getKpiOverrides() {
    try { return JSON.parse(localStorage.getItem(KPI_OVERRIDE_KEY) || '{}'); } catch (e) { return {}; }
}
function saveKpiOverrides(obj) {
    try { localStorage.setItem(KPI_OVERRIDE_KEY, JSON.stringify(obj)); } catch (e) {}
    const btn = document.getElementById('btnResetKpi');
    if (btn) btn.classList.toggle('hidden', Object.keys(obj).length === 0);
}
function setKpiVal(id, fallback, ov) {
    const el = document.getElementById(id);
    if (!el) return fallback;
    const val = Object.prototype.hasOwnProperty.call(ov, id) ? ov[id] : fallback;
    if (!el.querySelector('input')) el.textContent = val;
    return val;
}
window.resetKpiOverrides = function () {
    saveKpiOverrides({});
    location.reload();
};
(function initInlineKpiEdit() {
    const ov = getKpiOverrides();
    Object.keys(ov).forEach(id => {
        const el = document.getElementById(id);
        if (el) el.textContent = ov[id];
        if (id === 'kpiInTransit') {
            const sub = document.getElementById('kpiInTransitSub');
            if (sub) sub.textContent = ov[id];
        }
    });
    const btn = document.getElementById('btnResetKpi');
    if (btn) btn.classList.toggle('hidden', Object.keys(ov).length === 0);

    document.querySelectorAll('.kpi-inline-edit').forEach(el => {
        el.addEventListener('click', () => {
            if (el.querySelector('input')) return;
            const current = el.textContent.trim();
            const input = document.createElement('input');
            input.type = 'number';
            input.min = '0';
            input.value = current;
            input.className = 'w-24 bg-[#0b0920]/90 border border-cyan-400/60 rounded-lg px-2 py-0.5 text-2xl font-extrabold text-white focus:outline-none focus:ring-2 focus:ring-cyan-400/50';
            el.textContent = '';
            el.appendChild(input);
            input.focus();
            input.select();

            const commit = (save) => {
                const val = save && input.value.trim() !== '' ? String(Number(input.value)) : current;
                el.textContent = val;
                if (save && input.value.trim() !== '') {
                    const next = getKpiOverrides();
                    next[el.id] = val;
                    saveKpiOverrides(next);
                    if (el.id === 'kpiInTransit') {
                        const sub = document.getElementById('kpiInTransitSub');
                        if (sub) sub.textContent = val;
                    }
                }
            };
            input.addEventListener('keydown', e => {
                if (e.key === 'Enter') commit(true);
                if (e.key === 'Escape') commit(false);
            });
            input.addEventListener('blur', () => commit(true));
        });
    });
})();

// --- Real-Time 1-Second Telemetry Poll ---
let pulseInFlight = false;
setInterval(async () => {
    if (pulseInFlight) return;
    pulseInFlight = true;
    try {
        const res = await fetch('{{ route("realtime.orbit") }}', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const data = await res.json();

        document.getElementById('orbitClock').textContent = data.server_time;
        document.getElementById('radarPulseTime').textContent = data.server_time;

        if (data.headline || data.metrics) {
            const catTxt = '[' + (data.headline?.category || 'TELEMETRI') + ']';
            const newsTitle = data.headline?.title || 'Sinkronisasi telemetri global aktif';
            const m = data.metrics || {};
            const routesList = Array.isArray(data.routes) ? data.routes : [];
            const seaSample = routesList.find(r => r.mode === 'sea');
            const roadSample = routesList.find(r => r.mode !== 'sea');
            const seaTrackTxt = seaSample
                ? `${seaSample.shipment_number} (${seaSample.origin_name} → ${seaSample.destination_name}, ${seaSample.progress_pct || 50}%)`
                : `${m.sea_active ?? '-'} Kapal Aktif`;
            const roadTrackTxt = roadSample
                ? `${roadSample.shipment_number} (${roadSample.origin_name} → ${roadSample.destination_name}, ${roadSample.progress_pct || 50}%)`
                : `${m.road_active ?? '-'} Truk Aktif`;
            const summaryTxt = `${newsTitle}   •   [PELACAKAN JALUR LAUT] ${seaTrackTxt}   •   [PELACAKAN JALUR DARAT] ${roadTrackTxt}   •   [CUACA MARITIM] Tanjung Priok & Selat Malaka: Aman Berlayar (Gelombang 0.8–1.4 m)   •   [ARMADA] Laut: ${m.sea_active ?? '-'} Kapal | Darat: ${m.road_active ?? '-'} Truk   •   [PENGIRIMAN] Total: ${m.total_shipments ?? '-'} | Dalam Perjalanan: ${m.in_transit ?? '-'} | Selesai: ${m.delivered ?? '-'} (${m.delivered_pct ?? '-'}%)   •   [ANOMALI] ${m.open_exceptions ?? 0} Peringatan Aktif`;
            document.getElementById('orbitLiveNewsCat').textContent = catTxt;
            document.getElementById('orbitLiveNewsCatDup').textContent = catTxt;
            document.getElementById('orbitLiveNewsTitle').textContent = summaryTxt;
            document.getElementById('orbitLiveNewsTitleDup').textContent = summaryTxt;
            if (data.headline?.url) {
                document.getElementById('orbitLiveNewsLink').href = data.headline.url;
            }
        }

        const m = data.metrics;
        const ov = getKpiOverrides();
        setKpiVal('kpiSeaActive', m.sea_active, ov);
        setKpiVal('kpiRoadActive', m.road_active, ov);
        setKpiVal('kpiTotal', m.total_shipments, ov);
        const curInTransit = setKpiVal('kpiInTransit', m.in_transit, ov);
        document.getElementById('kpiInTransitSub').textContent = curInTransit;
        setKpiVal('kpiDelivered', m.delivered, ov);
        document.getElementById('kpiDeliveredPct').textContent = m.delivered_pct;
        setKpiVal('kpiDelayed', m.delayed, ov);
        document.getElementById('kpiDelayBadge').textContent = m.delay_rate_pct + '%';
        document.getElementById('kpiDelaySub').textContent = m.delay_rate_pct + '%';
        setKpiVal('kpiExceptions', m.open_exceptions, ov);
        document.getElementById('kpiExcBadge').textContent = m.exception_rate_pct + '%';
        document.getElementById('kpiExcSub').textContent = m.exception_rate_pct + '%';

        orbitRoutes = m.routes;
        if (globeInstance && !isGlobeDragging) {
            const routes = filteredRoutes();
            globeInstance.pointsData(routes).ringsData(routes.slice(0, 24));
        }
        if (radarMode === 'satellite' && orbitMap && !isOrbitMapDragging) {
            filteredRoutes().forEach(r => {
                if (orbitMarkerMap[r.id]) {
                    orbitMarkerMap[r.id].setLatLng([r.current_lat, r.current_lng]);
                }
                if (orbitCompletedLineMap[r.id]) {
                    orbitCompletedLineMap[r.id].setLatLngs([[r.origin_lat, r.origin_lng], [r.current_lat, r.current_lng]]);
                }
                if (orbitRemainingLineMap[r.id]) {
                    orbitRemainingLineMap[r.id].setLatLngs([[r.current_lat, r.current_lng], [r.dest_lat, r.dest_lng]]);
                }
                if (orbitPulseLineMap[r.id]) {
                    orbitPulseLineMap[r.id].setLatLngs([[r.origin_lat, r.origin_lng], [r.current_lat, r.current_lng], [r.dest_lat, r.dest_lng]]);
                }
            });
        }
    } catch (e) {
        // Silent retry on next 1-second tick
    } finally {
        pulseInFlight = false;
    }
}, 1000);
</script>
@endpush
