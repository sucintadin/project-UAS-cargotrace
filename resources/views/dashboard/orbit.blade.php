@extends('layouts.app')

@section('title', 'Radar Rute Orbit — CargoTrace')
@section('page_title', 'Radar Rute Orbit')

@section('content')
<div class="space-y-5">
    {{-- Top Mode Cards (Sea & Road) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        {{-- Kargo Laut (Sea) --}}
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
                    <span class="text-3xl font-extrabold text-white tracking-tight">{{ $metrics['sea_active'] }}</span>
                    <span class="text-xs font-medium text-slate-400">aktif</span>
                </div>
                <p class="text-xs text-cyan-400 mt-1.5">Busur maritim bezier padat</p>
            </div>
        </div>

        {{-- Kargo Darat (Road) --}}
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
                    <span class="text-3xl font-extrabold text-white tracking-tight">{{ $metrics['road_active'] }}</span>
                    <span class="text-xs font-medium text-slate-400">aktif</span>
                </div>
                <p class="text-xs text-emerald-400 mt-1.5">Jalur angkut darat langsung</p>
            </div>
        </div>
    </div>

    {{-- 5 KPI Row --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        {{-- Total pengiriman --}}
        <div class="cosmic-card rounded-2xl p-4.5 p-5">
            <div class="text-xs font-medium text-slate-300">Total pengiriman</div>
            <div class="text-3xl font-extrabold text-white mt-3">{{ $metrics['total_shipments'] }}</div>
            <div class="text-[11px] text-slate-400 mt-3">{{ $metrics['in_transit'] }} aktif di semua moda</div>
        </div>

        {{-- Dalam perjalanan --}}
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-xs font-medium text-slate-300">Dalam perjalanan</div>
            <div class="text-3xl font-extrabold text-sky-400 mt-3">{{ $metrics['in_transit'] }}</div>
            <div class="text-[11px] text-slate-400 mt-3">Pengiriman yang sedang bergerak di rute</div>
        </div>

        {{-- Terkirim --}}
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-xs font-medium text-slate-300">Terkirim</div>
            <div class="text-3xl font-extrabold text-emerald-400 mt-3">{{ $metrics['delivered'] }}</div>
            <div class="text-[11px] text-emerald-400/90 mt-3">{{ $metrics['delivered_pct'] }}% terkirim sesuai jadwal</div>
        </div>

        {{-- Terlambat --}}
        <div class="cosmic-card rounded-2xl p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-300">Terlambat</span>
                <span class="px-2 py-0.5 rounded-full bg-amber-500/15 border border-amber-400/30 text-[10px] font-bold text-amber-300">{{ $metrics['delay_rate_pct'] }}%</span>
            </div>
            <div class="text-3xl font-extrabold text-amber-400 mt-3">{{ $metrics['delayed'] }}</div>
            <div class="text-[11px] text-amber-400/90 mt-3">Tingkat lambat: {{ $metrics['delay_rate_pct'] }}% dari {{ $metrics['in_transit'] }} aktif</div>
        </div>

        {{-- Pengecualian terbuka --}}
        <div class="cosmic-card rounded-2xl p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-300">Pengecualian terbuka</span>
                <span class="px-2 py-0.5 rounded-full bg-rose-500/15 border border-rose-400/30 text-[10px] font-bold text-rose-300">{{ $metrics['exception_rate_pct'] }}%</span>
            </div>
            <div class="text-3xl font-extrabold text-rose-400 mt-3">{{ $metrics['open_exceptions'] }}</div>
            <div class="text-[11px] text-rose-400/90 mt-3">Tingkat pengecualian: {{ $metrics['exception_rate_pct'] }}% dari {{ $metrics['in_transit'] }} aktif</div>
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
                        Live Telemetri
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

        {{-- 3D Cosmic Globe Canvas --}}
        <div id="globeWrapper" class="mt-4 relative rounded-2xl overflow-hidden border border-purple-500/20 bg-[#050414] h-[440px]">
            <canvas id="cosmicGlobeCanvas" class="w-full h-full cursor-grab active:cursor-grabbing"></canvas>
            <div id="globeTooltip" class="hidden absolute z-20 pointer-events-auto cosmic-card rounded-xl p-3 text-xs max-w-xs"></div>
            <div class="absolute bottom-3 left-4 text-[11px] text-slate-400 pointer-events-none">
                Seret bola dunia untuk memutar orbit • Klik titik kapal/truk untuk detail pengiriman
            </div>
        </div>

        {{-- Leaflet Satellite HD Map (toggled when Peta Satelit Zoom HD is clicked) --}}
        <div id="satelliteWrapper" class="mt-4 hidden relative rounded-2xl overflow-hidden border border-purple-500/25 h-[440px]">
            <div id="orbitSatelliteMap" class="w-full h-full"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const orbitRoutes = @json($metrics['routes']);
let activeFilter = 'all';
let radarMode = 'globe';
let globeSpinning = true;
let rotLon = 100; // Centered toward Asia-Pacific / Europe initially
let rotLat = 15;
let isDragging = false;
let lastX = 0, lastY = 0;
let orbitMap = null;
let orbitLayerGroup = null;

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
    document.getElementById('btnToggleSpin').innerHTML = globeSpinning ? '&#8635; Jeda Putar' : '&#9654; Lanjut Putar';
}

function resetRadarCenter() {
    rotLon = 100;
    rotLat = 15;
    if (orbitMap) orbitMap.setView([18, 60], 2);
}

// --- 3D Cosmic Globe Engine (Canvas 3D Projection with Bezier Arcs) ---
const canvas = document.getElementById('cosmicGlobeCanvas');
const ctx = canvas.getContext('2d');
let projectedMarkers = [];

function resizeGlobe() {
    const rect = canvas.parentElement.getBoundingClientRect();
    canvas.width = rect.width * window.devicePixelRatio;
    canvas.height = rect.height * window.devicePixelRatio;
    ctx.setTransform(window.devicePixelRatio, 0, 0, window.devicePixelRatio, 0, 0);
}
window.addEventListener('resize', resizeGlobe);
resizeGlobe();

function project3D(lat, lon, radius, cx, cy) {
    const phi = (90 - lat) * (Math.PI / 180);
    const theta = (lon + rotLon) * (Math.PI / 180);
    const x0 = -radius * Math.sin(phi) * Math.cos(theta);
    const y0 = radius * Math.cos(phi);
    const z0 = radius * Math.sin(phi) * Math.sin(theta);

    const tilt = rotLat * (Math.PI / 180);
    const y1 = y0 * Math.cos(tilt) - z0 * Math.sin(tilt);
    const z1 = y0 * Math.sin(tilt) + z0 * Math.cos(tilt);

    return { x: cx + x0, y: cy - y1, z: z1, visible: z1 > -radius * 0.08 };
}

function drawGlobe() {
    const w = canvas.clientWidth;
    const h = canvas.clientHeight;
    const cx = w / 2;
    const cy = h / 2;
    const R = Math.min(w, h) * 0.39;

    ctx.clearRect(0, 0, w, h);

    // Outer atmosphere glow
    const atmGrad = ctx.createRadialGradient(cx, cy, R * 0.85, cx, cy, R * 1.25);
    atmGrad.addColorStop(0, 'rgba(56, 189, 248, 0.22)');
    atmGrad.addColorStop(0.5, 'rgba(139, 92, 246, 0.14)');
    atmGrad.addColorStop(1, 'rgba(5, 4, 20, 0)');
    ctx.fillStyle = atmGrad;
    ctx.beginPath();
    ctx.arc(cx, cy, R * 1.25, 0, Math.PI * 2);
    ctx.fill();

    // Globe sphere base
    const sphereGrad = ctx.createRadialGradient(cx - R * 0.35, cy - R * 0.35, R * 0.1, cx, cy, R);
    sphereGrad.addColorStop(0, '#1b1749');
    sphereGrad.addColorStop(0.55, '#0e0b2b');
    sphereGrad.addColorStop(1, '#060416');
    ctx.fillStyle = sphereGrad;
    ctx.beginPath();
    ctx.arc(cx, cy, R, 0, Math.PI * 2);
    ctx.fill();

    ctx.strokeStyle = 'rgba(168, 85, 247, 0.35)';
    ctx.lineWidth = 1.4;
    ctx.stroke();

    // Latitude / Longitude graticule grid
    ctx.strokeStyle = 'rgba(148, 163, 184, 0.11)';
    ctx.lineWidth = 0.8;
    for (let lat = -60; lat <= 60; lat += 30) {
        ctx.beginPath();
        let started = false;
        for (let lon = -180; lon <= 180; lon += 6) {
            const p = project3D(lat, lon, R, cx, cy);
            if (p.z > 0) {
                if (!started) { ctx.moveTo(p.x, p.y); started = true; } else { ctx.lineTo(p.x, p.y); }
            } else { started = false; }
        }
        ctx.stroke();
    }
    for (let lon = -180; lon < 180; lon += 30) {
        ctx.beginPath();
        let started = false;
        for (let lat = -85; lat <= 85; lat += 5) {
            const p = project3D(lat, lon, R, cx, cy);
            if (p.z > 0) {
                if (!started) { ctx.moveTo(p.x, p.y); started = true; } else { ctx.lineTo(p.x, p.y); }
            } else { started = false; }
        }
        ctx.stroke();
    }

    // Draw routes & live vessel/truck points
    projectedMarkers = [];
    const routes = filteredRoutes();
    routes.forEach(r => {
        const p1 = project3D(r.origin_lat, r.origin_lng, R, cx, cy);
        const p2 = project3D(r.dest_lat, r.dest_lng, R, cx, cy);
        const pc = project3D(r.current_lat, r.current_lng, R, cx, cy);

        if (p1.visible && p2.visible) {
            const midLat = (r.origin_lat + r.dest_lat) / 2;
            const midLon = (r.origin_lng + r.dest_lng) / 2;
            const arcLift = r.mode === 'sea' ? R * 1.18 : R * 1.07;
            const pm = project3D(midLat, midLon, arcLift, cx, cy);

            ctx.beginPath();
            ctx.moveTo(p1.x, p1.y);
            ctx.quadraticCurveTo(pm.x, pm.y, p2.x, p2.y);
            ctx.strokeStyle = r.mode === 'sea' ? 'rgba(56, 189, 248, 0.52)' : 'rgba(52, 211, 153, 0.52)';
            ctx.lineWidth = r.mode === 'sea' ? 1.6 : 1.3;
            if (r.mode === 'road') ctx.setLineDash([4, 4]); else ctx.setLineDash([]);
            ctx.stroke();
            ctx.setLineDash([]);
        }

        if (pc.z > 0) {
            const dotColor = r.has_exception ? '#fb7185' : (r.is_delayed ? '#fbbf24' : '#34d399');
            ctx.beginPath();
            ctx.arc(pc.x, pc.y, 4.2, 0, Math.PI * 2);
            ctx.fillStyle = dotColor;
            ctx.fill();
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 1;
            ctx.stroke();

            projectedMarkers.push({ x: pc.x, y: pc.y, route: r });
        }
    });

    if (globeSpinning && !isDragging) {
        rotLon = (rotLon + 0.14) % 360;
    }
    requestAnimationFrame(drawGlobe);
}
requestAnimationFrame(drawGlobe);

canvas.addEventListener('mousedown', e => { isDragging = true; lastX = e.clientX; lastY = e.clientY; });
window.addEventListener('mouseup', () => { isDragging = false; });
window.addEventListener('mousemove', e => {
    if (!isDragging) return;
    rotLon += (e.clientX - lastX) * 0.35;
    rotLat = Math.max(-55, Math.min(55, rotLat + (e.clientY - lastY) * 0.25));
    lastX = e.clientX; lastY = e.clientY;
});

canvas.addEventListener('click', e => {
    const rect = canvas.getBoundingClientRect();
    const mx = e.clientX - rect.left;
    const my = e.clientY - rect.top;
    const tip = document.getElementById('globeTooltip');
    const hit = projectedMarkers.find(m => Math.hypot(m.x - mx, m.y - my) < 10);

    if (!hit) { tip.classList.add('hidden'); return; }
    const r = hit.route;
    tip.style.left = Math.min(rect.width - 240, Math.max(12, hit.x + 10)) + 'px';
    tip.style.top = Math.min(rect.height - 120, Math.max(12, hit.y - 20)) + 'px';
    tip.innerHTML = `
        <div class="font-bold text-white">${r.shipment_number}</div>
        <div class="text-slate-300 mt-0.5">${r.origin_name} &rarr; ${r.destination_name}</div>
        <div class="text-cyan-400 mt-1">${r.carrier} • ${r.mode.toUpperCase()}</div>
        <a href="${r.url}" class="inline-block mt-2 text-sky-400 hover:underline font-semibold">Buka Timeline &rarr;</a>
    `;
    tip.classList.remove('hidden');
});

function initOrbitSatelliteMap() {
    if (!orbitMap) {
        orbitMap = L.map('orbitSatelliteMap', { center: [20, 40], zoom: 2 });
        const googleSat = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 20, attribution: '&copy; Google Satellite Hybrid'
        });
        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
        });
        const esri = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19, attribution: '&copy; Esri World Imagery'
        });
        googleSat.addTo(orbitMap);
        L.control.layers({ 'Google Satelit HD': googleSat, 'OpenStreetMap': osm, 'Esri Aerial': esri }).addTo(orbitMap);
        orbitLayerGroup = L.layerGroup().addTo(orbitMap);
    }
    setTimeout(() => { orbitMap.invalidateSize(); renderOrbitSatelliteRoutes(); }, 100);
}

function renderOrbitSatelliteRoutes() {
    if (!orbitLayerGroup) return;
    orbitLayerGroup.clearLayers();
    filteredRoutes().forEach(r => {
        const lineColor = r.mode === 'sea' ? '#38bdf8' : '#34d399';
        L.polyline([[r.origin_lat, r.origin_lng], [r.dest_lat, r.dest_lng]], {
            color: lineColor, weight: 2, dashArray: '5, 6', opacity: 0.7
        }).addTo(orbitLayerGroup);

        const dotColor = r.has_exception ? '#fb7185' : (r.is_delayed ? '#fbbf24' : '#34d399');
        L.circleMarker([r.current_lat, r.current_lng], {
            radius: 6, color: '#fff', weight: 1.5, fillColor: dotColor, fillOpacity: 0.95
        }).bindPopup(`
            <div class="text-xs">
                <div class="font-bold text-white">${r.shipment_number}</div>
                <div class="text-slate-300">${r.origin_name} &rarr; ${r.destination_name}</div>
                <div class="mt-1 text-cyan-300">${r.current_location}</div>
                <a href="${r.url}" class="inline-block mt-1.5 text-sky-400 font-semibold">Detail Pengiriman &rarr;</a>
            </div>
        `).addTo(orbitLayerGroup);
    });
}
</script>
@endpush
