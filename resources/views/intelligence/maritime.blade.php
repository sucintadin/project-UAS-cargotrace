@extends('layouts.app')

@section('title', 'Kondisi Maritim — CargoTrace')
@section('page_title', 'Dashboard')

@section('content')
<div class="space-y-5">
    {{-- Top Radar Cuaca Maritim Hero Card (Matching Screenshot 4) --}}
    <div class="cosmic-card rounded-2xl p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-cyan-500/15 border border-cyan-400/30 text-[11px] font-bold tracking-wider text-cyan-300 uppercase">
                    &#127754; RADAR CUACA MARITIM
                </span>
                <span class="text-xs text-slate-400">Real-Time Telemetry Maritime</span>
            </div>
            <h2 class="text-2xl font-extrabold text-white mt-3">Kondisi Maritim &amp; Cuaca Pelabuhan</h2>
            <p class="text-xs text-slate-300 mt-1.5 max-w-2xl">
                Monitoring kondisi cuaca maritim, tinggi gelombang laut, jarak pandang udara, dan kecepatan angin di simpul logistik dunia.
            </p>
        </div>

        <form method="GET" action="{{ route('intelligence.maritime') }}" class="flex items-center gap-2 shrink-0">
            <input type="hidden" name="type" value="{{ $type }}">
            <div class="relative">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari pelabuhan / kota..." class="cosmic-input pl-9 pr-4 py-2 text-xs w-56 sm:w-64">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <button type="submit" class="btn-cosmic-primary px-4 py-2 rounded-xl text-xs font-semibold text-white">Filter</button>
        </form>
    </div>

    {{-- Filter Tabs --}}
    <div class="flex flex-wrap items-center gap-2.5">
        <a href="{{ route('intelligence.maritime', ['search' => $search]) }}" class="px-4 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2 {{ $type !== 'sea_port' ? 'btn-cosmic-primary text-white' : 'bg-white/5 border border-white/10 text-slate-300' }}">
            <span>&#127760;</span>
            <span>Semua Pelabuhan ({{ $totalNodes }})</span>
        </a>
        <a href="{{ route('intelligence.maritime', ['type' => 'sea_port', 'search' => $search]) }}" class="px-4 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2 {{ $type === 'sea_port' ? 'btn-cosmic-primary text-white' : 'bg-white/5 border border-white/10 text-slate-300' }}">
            <span>&#128674;</span>
            <span>Pelabuhan Laut</span>
        </a>
    </div>

    {{-- 4 KPI Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">TOTAL SIMPUL LOGISTIK</div>
            <div class="text-3xl font-extrabold text-white mt-2.5">{{ $totalNodes }}</div>
            <div class="text-[11px] text-slate-400 mt-2">Pelabuhan &amp; Hub Pantau</div>
        </div>
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">OPERASIONAL NORMAL</div>
            <div class="text-3xl font-extrabold text-emerald-400 mt-2.5">{{ $normalCount }}</div>
            <div class="text-[11px] text-emerald-400/90 mt-2">Jalur pelayaran aman</div>
        </div>
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">STATUS WASPADA</div>
            <div class="text-3xl font-extrabold text-amber-400 mt-2.5">{{ $waspadaCount }}</div>
            <div class="text-[11px] text-amber-400/90 mt-2">Angin &amp; ombak meningkat</div>
        </div>
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">PERINGATAN / ALERT</div>
            <div class="text-3xl font-extrabold text-rose-400 mt-2.5">{{ $alertCount }}</div>
            <div class="text-[11px] text-rose-400/90 mt-2">Kabut tebal / gelombang tinggi</div>
        </div>
    </div>

    {{-- 3-Column Port Weather Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
        @foreach($weatherCards as $port)
            @php
                $badgeStyle = match($port['operational_status']) {
                    'ALERT' => 'bg-rose-500/20 border-rose-400/40 text-rose-300',
                    'WASPADA' => 'bg-amber-500/20 border-amber-400/40 text-amber-300',
                    default => 'bg-emerald-500/15 border-emerald-400/35 text-emerald-300',
                };
            @endphp
            <div class="cosmic-card cosmic-card-hover rounded-2xl p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="text-[11px] font-bold tracking-wider text-cyan-400 uppercase flex items-center gap-1.5">
                            <span>&#9875;</span>
                            <span>{{ $port['city'] }}, {{ $port['country'] }}</span>
                        </div>
                        <h3 class="text-base font-bold text-white mt-1">{{ $port['name'] }}</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg border text-[10px] font-bold tracking-wider text-center leading-tight {{ $badgeStyle }}">
                        {{ $port['status_badge'] }}
                    </span>
                </div>

                <div class="mt-4 rounded-xl bg-black/30 border border-white/5 p-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-sky-500/15 flex items-center justify-center text-sky-400 text-xl">
                            @if($port['icon'] === 'sun') &#9728;
                            @elseif($port['icon'] === 'rain' || $port['icon'] === 'storm') &#127783;
                            @elseif($port['icon'] === 'fog') &#127787;
                            @else &#9925;
                            @endif
                        </div>
                        <div>
                            <div class="text-2xl font-extrabold text-white">{{ $port['temperature_c'] }}&deg;C</div>
                            <div class="text-xs text-slate-300">{{ $port['condition'] }}</div>
                        </div>
                    </div>

                    <div class="text-right text-[11px] text-slate-300 space-y-1">
                        <div>Tekanan: <span class="font-semibold text-white">{{ $port['pressure_hpa'] }} hPa</span></div>
                        <div>Kelembaban: <span class="font-semibold text-white">{{ $port['humidity_pct'] }}%</span></div>
                        <div>Angin: <span class="font-semibold text-cyan-300">{{ $port['wind_kmh'] }} km/j</span></div>
                    </div>
                </div>

                <div class="mt-3 flex items-center justify-between text-[11px] text-slate-400">
                    <span>Gelombang: <strong class="text-slate-200">{{ $port['wave_m'] }} m</strong> • Visibilitas: <strong class="text-slate-200">{{ $port['visibility_km'] }} km</strong></span>
                    <span class="uppercase text-[10px] text-slate-500">{{ $port['source'] === 'live' ? 'Open-Meteo Live' : 'Cached Telemetry' }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
