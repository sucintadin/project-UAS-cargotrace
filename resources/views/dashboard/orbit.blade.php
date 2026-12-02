@extends('layouts.app')

@section('title', 'Radar Rute Orbit — CargoTrace')
@section('page_title', 'Radar Rute Orbit')

@section('content')
<div class="space-y-5">
    {{-- Live Breaking Supply Chain & Telemetry Ticker (Updates every 1 second) --}}
    <div class="cosmic-card rounded-2xl px-4 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-cyan-400/25">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-500/20 border border-rose-400/40 text-[10px] font-bold tracking-wider text-rose-300 shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-rose-400 animate-ping"></span>
                LIVE 1s WIRE
            </span>
            <a id="orbitLiveNewsLink" href="{{ $headline['url'] ?? route('intelligence.news') }}" class="text-xs text-slate-200 hover:text-cyan-300 truncate transition">
                <strong class="text-cyan-400">[{{ $headline['category'] ?? 'TELEMETRI' }}]</strong>
                <span id="orbitLiveNewsTitle">{{ $headline['title'] ?? 'Sinkronisasi telemetri global aktif...' }}</span>
            </a>
        </div>
        <div class="text-[11px] font-mono text-emerald-300 shrink-0">
            SYNC: <span id="orbitClock">{{ $serverTime }}</span> UTC+7
        </div>
    </div>

    {{-- Top Mode Cards (Sea & Road) --}}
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
                    <span id="kpiSeaActive" class="text-3xl font-extrabold text-white tracking-tight">{{ $metrics['sea_active'] }}</span>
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
                    <span id="kpiRoadActive" class="text-3xl font-extrabold text-white tracking-tight">{{ $metrics['road_active'] }}</span>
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
            <div id="kpiTotal" class="text-3xl font-extrabold text-white mt-3">{{ $metrics['total_shipments'] }}</div>
            <div class="text-[11px] text-slate-400 mt-3"><span id="kpiInTransitSub">{{ $metrics['in_transit'] }}</span> aktif di semua moda</div>
        </div>

        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-xs font-medium text-slate-300">Dalam perjalanan</div>
            <div id="kpiInTransit" class="text-3xl font-extrabold text-sky-400 mt-3">{{ $metrics['in_transit'] }}</div>
            <div class="text-[11px] text-slate-400 mt-3">Pengiriman yang sedang bergerak di rute</div>
        </div>

        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-xs font-medium text-slate-300">Terkirim</div>
            <div id="kpiDelivered" class="text-3xl font-extrabold text-emerald-400 mt-3">{{ $metrics['delivered'] }}</div>
            <div class="text-[11px] text-emerald-400/90 mt-3"><span id="kpiDeliveredPct">{{ $metrics['delivered_pct'] }}</span>% terkirim sesuai jadwal</div>
        </div>

        <div class="cosmic-card rounded-2xl p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-300">Terlambat</span>
                <span id="kpiDelayBadge" class="px-2 py-0.5 rounded-full bg-amber-500/15 border border-amber-400/30 text-[10px] font-bold text-amber-300">{{ $metrics['delay_rate_pct'] }}%</span>
            </div>
            <div id="kpiDelayed" class="text-3xl font-extrabold text-amber-400 mt-3">{{ $metrics['delayed'] }}</div>
            <div class="text-[11px] text-amber-400/90 mt-3">Tingkat lambat: <span id="kpiDelaySub">{{ $metrics['delay_rate_pct'] }}%</span> dari {{ $metrics['in_transit'] }} aktif</div>
        </div>

        <div class="cosmic-card rounded-2xl p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-300">Pengecualian terbuka</span>
                <span id="kpiExcBadge" class="px-2 py-0.5 rounded-full bg-rose-500/15 border border-rose-400/30 text-[10px] font-bold text-rose-300">{{ $metrics['exception_rate_pct'] }}%</span>
            </div>
            <div id="kpiExceptions" class="text-3xl font-extrabold text-rose-400 mt-3">{{ $metrics['open_exceptions'] }}</div>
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
                <p class="text-xs text-slate-400 mt-1.5">Beralih antara Bola Dunia 3D Kosmik dan Peta Satelit HD untuk zoom detail hingga atap rumah, perumahan, dan dermaga.</p>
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
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-[2px] bg-sky-400"></span> Laut</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-3 h-[2px] bg-emerald-400"></span> Darat</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Tepat waktu</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400"></span> Terlambat</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Pengecualian</span>
            </div>
        </div>

        {{-- 3D Earth Cosmic Globe (Globe.gl WebGL) --}}
        <div id="globeWrapper" class="mt-4 relative rounded-2xl overflow-hidden border border-purple-500/20 bg-gradient-to-b from-[#07051a] via-[#040312] to-[#08051c] h-[490px]">
            <div id="globe3dContainer" class="w-full h-full"></div>

            {{-- Floating Selected Shipment Telemetry Overlay --}}
            <div id="globeInspector" class="hidden absolute top-4 left-4 z-20 cosmic-card rounded-2xl p-4 w-72 text-xs">
                <div class="flex items-center justify-between">
                    <span id="giNumber" class="font-bold font-mono text-white text-sm"></span>
                    <button onclick="document.getElementById('globeInspector').classList.add('hidden')" class="text-slate-400 hover:text-white text-base">&times;</button>
                </div>
                <div id="giRoute" class="text-slate-300 mt-1"></div>
                <div id="giMeta" class="text-cyan-300 mt-1 font-medium"></div>
                <div id="giCoords" class="text-[11px] font-mono text-slate-400 mt-1"></div>
                <div class="mt-3 flex items-center gap-2">
                    <button id="giZoomBtn" type="button" class="btn-cosmic-primary flex-1 py-1.5 px-2.5 rounded-lg text-[11px] font-semibold text-white">
                        Zoom Atap Rumah (19)
                    </button>
                    <a id="giLink" href="#" class="px-2.5 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-[11px] font-semibold text-white">Detail</a>
                </div>
            </div>

            <div class="absolute bottom-3 left-4 text-[11px] text-slate-400 pointer-events-none">
                Seret bola bumi untuk memutar 360&deg; • Scroll untuk zoom • Klik beacon kapal/truk untuk Zoom Atap Rumah HD
            </div>
        </div>

        {{-- Leaflet Satellite HD Map (Zoom Level 1-21 Rooftop Detail) --}}
        <div id="satelliteWrapper" class="mt-4 hidden relative rounded-2xl overflow-hidden border border-purple-500/25 h-[490px]">
            <div class="absolute top-3 left-14 z-[500] flex flex-wrap items-center gap-1.5">
                <button onclick="setOrbitZoomLevel(2)" class="px-2.5 py-1 rounded-lg bg-[#0b0920]/90 border border-white/15 text-[11px] text-slate-200 hover:bg-sky-500/30">Dunia (2)</button>
                <button onclick="setOrbitZoomLevel(12)" class="px-2.5 py-1 rounded-lg bg-[#0b0920]/90 border border-white/15 text-[11px] text-slate-200 hover:bg-sky-500/30">Kota (12)</button>
                <button onclick="setOrbitZoomLevel(18)" class="px-2.5 py-1 rounded-lg bg-[#0b0920]/90 border border-white/15 text-[11px] text-slate-200 hover:bg-sky-500/30">Perumahan (18)</button>
                <button onclick="setOrbitZoomLevel(19)" class="px-2.5 py-1 rounded-lg bg-fuchsia-600/90 border border-fuchsia-300/40 text-[11px] font-semibold text-white">Atap Rumah HD (19)</button>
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

function filteredRoutes() {
    return orbitRoutes.filter(r => {
        if (activeFilter === 'sea') return r.mode === 'sea';
        if (activeFilter === 'road') return r.mode === 'road';
        if (activeFilter === 'delayed') return r.is_delayed;
        if (activeFilter === 'exception') return r.has_exception;
        return true;
    });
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

function toggleGlobeSpin() {
    globeSpinning = !globeSpinning;
    if (globeInstance) {
        globeInstance.controls().autoRotate = globeSpinning;
    }
    document.getElementById('btnToggleSpin').innerHTML = globeSpinning ? '&#8635; Jeda Putar' : '&#9654; Lanjut Putar';
}

function resetRadarCenter() {
    if (globeInstance) {
        globeInstance.pointOfView({ lat: 12, lng: 95, altitude: 2.05 }, 900);
    }
    if (orbitMap) {
        orbitMap.setView([15, 75], 2);
    }
}

function setOrbitZoomLevel(z) {
    if (orbitMap) orbitMap.setZoom(z);
}

function zoomToRooftopFromGlobe(route) {
    setRadarMode('satellite');
    setTimeout(() => {
        if (orbitMap) {
            orbitMap.flyTo([route.current_lat, route.current_lng], 19, { duration: 1.4 });
            const marker = orbitMarkerMap[route.id];
            if (marker) marker.openPopup();
        }
    }, 180);
}

// --- Real 3D Earth Globe via Globe.gl ---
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
        .atmosphereColor('#8b5cf6')
        .atmosphereAltitude(0.24)
        .arcStartLat(d => d.origin_lat)
        .arcStartLng(d => d.origin_lng)
        .arcEndLat(d => d.dest_lat)
        .arcEndLng(d => d.dest_lng)
        .arcColor(d => d.has_exception
            ? ['#fb7185', '#f43f5e']
            : (d.mode === 'sea' ? ['#38bdf8', '#818cf8'] : ['#34d399', '#10b981']))
        .arcAltitudeAutoScale(0.38)
        .arcStroke(d => d.mode === 'sea' ? 0.65 : 0.45)
        .arcDashLength(0.42)
        .arcDashGap(0.22)
        .arcDashAnimateTime(1700)
        .pointLat(d => d.current_lat)
        .pointLng(d => d.current_lng)
        .pointColor(d => d.has_exception ? '#fb7185' : (d.is_delayed ? '#fbbf24' : '#34d399'))
        .pointAltitude(0.03)
        .pointRadius(0.55)
        .ringLat(d => d.current_lat)
        .ringLng(d => d.current_lng)
        .ringColor(d => d.has_exception ? '#fb7185' : (d.is_delayed ? '#fbbf24' : '#38bdf8'))
        .ringMaxRadius(2.8)
        .ringPropagationSpeed(2.2)
        .ringRepeatPeriod(950)
        .pointLabel(d => `
            <div style="background:rgba(11,9,32,0.92);border:1px solid rgba(168,85,247,0.45);padding:8px 10px;border-radius:10px;font-family:Plus Jakarta Sans,sans-serif;font-size:11px;color:#fff;">
                <div style="font-weight:700;color:#38bdf8;">${d.shipment_number}</div>
                <div>${d.origin_name} &rarr; ${d.destination_name}</div>
                <div style="color:#94a3b8;margin-top:2px;">${d.carrier} • ${d.speed_label || 'Active'}</div>
            </div>
        `)
        .onPointClick(d => {
            const box = document.getElementById('globeInspector');
            document.getElementById('giNumber').textContent = d.shipment_number;
            document.getElementById('giRoute').textContent = `${d.origin_name} → ${d.destination_name}`;
            document.getElementById('giMeta').textContent = `${d.carrier} (${d.mode.toUpperCase()}) • ${d.speed_label || ''}`;
            document.getElementById('giCoords').textContent = `GPS: ${Number(d.current_lat).toFixed(5)}, ${Number(d.current_lng).toFixed(5)}`;
            document.getElementById('giLink').href = d.url;
            document.getElementById('giZoomBtn').onclick = () => zoomToRooftopFromGlobe(d);
            box.classList.remove('hidden');
            globeInstance.pointOfView({ lat: d.current_lat, lng: d.current_lng, altitude: 1.25 }, 800);
        });

    globeInstance.controls().autoRotate = true;
    globeInstance.controls().autoRotateSpeed = 0.55;
    globeInstance.pointOfView({ lat: 14, lng: 90, altitude: 2.05 });

    updateGlobeData();

    window.addEventListener('resize', () => {
        if (globeInstance && container.clientWidth > 0) {
            globeInstance.width(container.clientWidth).height(container.clientHeight);
        }
    });
}

function updateGlobeData() {
    if (!globeInstance) return;
    const routes = filteredRoutes();
    globeInstance.arcsData(routes).pointsData(routes).ringsData(routes.slice(0, 24));
}

function initOrbitSatelliteMap() {
    if (!orbitMap) {
        orbitMap = L.map('orbitSatelliteMap', { center: [15, 75], zoom: 3, maxZoom: 21 });
        const googleSat = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxNativeZoom: 20, maxZoom: 21, attribution: '&copy; Google Satellite Hybrid HD'
        });
        const googleStreets = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxNativeZoom: 20, maxZoom: 21, attribution: '&copy; Google Peta Perumahan'
        });
        const esri = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxNativeZoom: 19, maxZoom: 21, attribution: '&copy; Esri World Imagery'
        });
        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxNativeZoom: 19, maxZoom: 21, attribution: '&copy; OpenStreetMap contributors'
        });

        googleSat.addTo(orbitMap);
        L.control.layers({
            'Google Satelit HD (Zoom 21)': googleSat,
            'Google Peta Perumahan': googleStreets,
            'Esri Aerial': esri,
            'OpenStreetMap': osm
        }).addTo(orbitMap);

        orbitArcLayer = L.layerGroup().addTo(orbitMap);
    }
    setTimeout(() => { orbitMap.invalidateSize(); renderOrbitSatelliteRoutes(); }, 100);
}

function renderOrbitSatelliteRoutes() {
    if (!orbitMap || !orbitArcLayer) return;
    orbitArcLayer.clearLayers();
    orbitMarkerMap = {};

    filteredRoutes().forEach(r => {
        const lineColor = r.mode === 'sea' ? '#38bdf8' : '#34d399';
        L.polyline([[r.origin_lat, r.origin_lng], [r.dest_lat, r.dest_lng]], {
            color: lineColor, weight: 2, dashArray: '5, 6', opacity: 0.72
        }).addTo(orbitArcLayer);

        const dotColor = r.has_exception ? '#fb7185' : (r.is_delayed ? '#fbbf24' : '#34d399');
        const marker = L.circleMarker([r.current_lat, r.current_lng], {
            radius: 7, color: '#fff', weight: 1.5, fillColor: dotColor, fillOpacity: 0.95
        }).bindPopup(`
            <div class="text-xs min-w-[200px]">
                <div class="font-bold text-white">${r.shipment_number}</div>
                <div class="text-slate-300">${r.origin_name} &rarr; ${r.destination_name}</div>
                <div class="mt-1 text-cyan-300">${r.speed_label || 'Live'} • ${Number(r.current_lat).toFixed(5)}, ${Number(r.current_lng).toFixed(5)}</div>
                <div class="mt-2 flex gap-2">
                    <button onclick="orbitMap.flyTo([${r.current_lat}, ${r.current_lng}], 19, {duration:1.2})" class="px-2 py-1 rounded bg-fuchsia-600 text-white text-[11px] font-semibold">Zoom Atap (19)</button>
                    <a href="${r.url}" class="px-2 py-1 rounded bg-sky-600 text-white text-[11px] font-semibold">Timeline</a>
                </div>
            </div>
        `).addTo(orbitArcLayer);

        orbitMarkerMap[r.id] = marker;
    });
}

init3DGlobe();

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

        if (data.headline) {
            document.getElementById('orbitLiveNewsTitle').textContent = data.headline.title;
            document.getElementById('orbitLiveNewsLink').href = data.headline.url || '{{ route("intelligence.news") }}';
        }

        const m = data.metrics;
        document.getElementById('kpiSeaActive').textContent = m.sea_active;
        document.getElementById('kpiRoadActive').textContent = m.road_active;
        document.getElementById('kpiTotal').textContent = m.total_shipments;
        document.getElementById('kpiInTransit').textContent = m.in_transit;
        document.getElementById('kpiInTransitSub').textContent = m.in_transit;
        document.getElementById('kpiDelivered').textContent = m.delivered;
        document.getElementById('kpiDeliveredPct').textContent = m.delivered_pct;
        document.getElementById('kpiDelayed').textContent = m.delayed;
        document.getElementById('kpiDelayBadge').textContent = m.delay_rate_pct + '%';
        document.getElementById('kpiDelaySub').textContent = m.delay_rate_pct + '%';
        document.getElementById('kpiExceptions').textContent = m.open_exceptions;
        document.getElementById('kpiExcBadge').textContent = m.exception_rate_pct + '%';
        document.getElementById('kpiExcSub').textContent = m.exception_rate_pct + '%';

        orbitRoutes = m.routes;
        if (globeInstance) {
            const routes = filteredRoutes();
            globeInstance.pointsData(routes).ringsData(routes.slice(0, 24));
        }
        if (radarMode === 'satellite' && orbitMap) {
            filteredRoutes().forEach(r => {
                if (orbitMarkerMap[r.id]) {
                    orbitMarkerMap[r.id].setLatLng([r.current_lat, r.current_lng]);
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
