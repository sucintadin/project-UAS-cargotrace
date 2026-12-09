@extends('layouts.guest')

@section('title', 'CINTRACE — Space Visibility & Global Logistics Platform')

@section('content')
{{-- Top Announcement Strip matching reference structure in soft-pink cosmic cargo style --}}
<div class="w-full bg-gradient-to-r from-indigo-950/90 via-purple-900/75 to-pink-400/40 border-b border-pink-200/20 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2 flex flex-col sm:flex-row items-center justify-between gap-1 text-[11px] text-pink-50/95">
        <div class="flex items-center gap-2 font-medium">
            <svg class="w-3.5 h-3.5 text-cyan-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-4.35 7-11a7 7 0 10-14 0c0 6.65 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
            <span>CINTRACE Global Hub: Pelabuhan Tanjung Priok, Jakarta &amp; Koridor Maritim Dunia</span>
        </div>
        <div class="flex items-center gap-3 text-pink-100/90">
            <span class="inline-flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Operasional Real-Time 24/7 WIB
            </span>
            <span class="hidden sm:inline text-pink-200/40">|</span>
            <span>Email: dispatch@CINTRACE.io</span>
        </div>
    </div>
</div>

{{-- Public Navigation Header --}}
<header class="w-full border-b border-white/10 bg-[#0b0920]/45 backdrop-blur-md sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 via-violet-500 to-cyan-400 shadow-[0_0_22px_rgba(168,85,247,0.45)] flex items-center justify-center group-hover:scale-105 transition">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" stroke-opacity="0.45"/>
                    <circle cx="12" cy="12" r="5" stroke-opacity="0.75"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l5.5-5.5"/>
                    <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                </svg>
            </div>
            <div>
                <div class="text-lg font-extrabold text-white leading-none tracking-tight">CINTRACE</div>
                <div class="text-[10px] font-semibold tracking-[0.18em] text-purple-300/85 uppercase mt-1">CARGO SPACE VISIBILITY</div>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-7 text-xs font-semibold text-slate-300">
            <a href="#armada-aktif" class="inline-flex items-center gap-1.5 hover:text-white transition">
                <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h4v4H3V7zm7 0h4v4h-4V7zm7 0h4v4h-4V7zM3 14h4v4H3v-4zm7 0h4v4h-4v-4zm7 0h4v4h-4v-4z"/></svg>
                Katalog Rute &amp; Armada
            </a>
            <a href="#berita-logistik" class="inline-flex items-center gap-1.5 hover:text-white transition">
                <svg class="w-4 h-4 text-pink-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/></svg>
                Berita Logistik
            </a>
            <a href="#profil-hub" class="inline-flex items-center gap-1.5 hover:text-white transition">
                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg>
                Profil Jaringan &amp; Hub
            </a>
        </nav>

        <div class="flex items-center gap-2.5">
            @auth
                <a href="{{ route('public.portal') }}" class="px-4 py-2 rounded-full border border-purple-400/35 bg-white/5 hover:bg-white/10 text-xs font-semibold text-slate-100 transition">
                    Portal Resi
                </a>
                <a href="{{ route('dashboard') }}" class="btn-cosmic-magenta px-4 py-2 rounded-full text-xs font-bold text-white inline-flex items-center gap-1.5">
                    Buka Command Center
                </a>
            @else
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-full border border-purple-400/40 bg-white/5 hover:bg-white/10 text-xs font-semibold text-purple-100 inline-flex items-center gap-1.5 transition">
                    <svg class="w-3.5 h-3.5 text-cyan-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Daftar Akun
                </a>
                <a href="{{ route('login') }}" class="btn-cosmic-magenta px-4 py-2 rounded-full text-xs font-bold text-white inline-flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                    Masuk (Login)
                </a>
            @endauth
        </div>
    </div>
</header>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-7 space-y-6">
    {{-- Hero Card with Interactive 3D Earth Globe Showcase --}}
    <section class="cosmic-card rounded-3xl p-6 sm:p-10 relative overflow-hidden">
        {{-- Subtle orbital watermark behind text --}}
        <svg class="absolute -bottom-16 -right-12 w-72 h-72 text-purple-400/10 pointer-events-none" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <circle cx="100" cy="100" r="88" stroke="currentColor" stroke-width="1.5" stroke-dasharray="6 6"/>
            <ellipse cx="100" cy="100" rx="88" ry="34" transform="rotate(-22 100 100)" stroke="currentColor" stroke-width="1.5"/>
        </svg>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            {{-- Left Copy & CTAs --}}
            <div class="lg:col-span-6 space-y-5">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-gradient-to-r from-pink-300/75 via-purple-400/75 to-cyan-400/75 border border-pink-200/35 text-[11px] font-bold tracking-wide text-white shadow-[0_0_18px_rgba(244,180,212,0.3)] [text-shadow:0_1px_2px_rgba(12,10,34,0.4)]">
                    <span class="w-1.5 h-1.5 rounded-full bg-pink-100 animate-ping"></span>
                    PLATFORM VISIBILITAS KARGO GLOBAL • SPACE VISIBILITY
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-[1.12] text-white">
                    Kendali Penuh
                    <span class="block bg-gradient-to-r from-cyan-300 via-purple-200 to-pink-200 bg-clip-text text-transparent mt-1">
                        Pengiriman Laut &amp; Darat
                    </span>
                </h1>

                <p class="text-sm sm:text-[15px] leading-relaxed text-slate-300 max-w-xl">
                    Pusat pemantauan kontainer maritim lintas samudra, armada truk darat, deteksi anomali pelabuhan, dan pelacakan posisi real-time berbasis <strong class="text-cyan-300">Bola Dunia 3D</strong> serta <strong class="text-pink-200">Peta Satelit HD</strong>.
                </p>

                <div class="pt-1 flex flex-col items-start gap-3">
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#cari-resi" class="btn-cosmic-magenta px-5 py-3 rounded-full text-xs sm:text-sm font-bold text-white inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                            Lacak Pengiriman Sekarang
                        </a>
                        <a href="#profil-hub" class="px-5 py-3 rounded-full border border-pink-200/35 bg-white/5 hover:bg-white/10 text-xs sm:text-sm font-semibold text-pink-50 inline-flex items-center gap-2 transition">
                            <svg class="w-4 h-4 text-cyan-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg>
                            Profil Jaringan &amp; Hub
                        </a>
                    </div>

                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full border border-cyan-400/40 bg-cyan-500/10 hover:bg-cyan-500/20 text-xs font-semibold text-cyan-200 inline-flex items-center gap-2 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm10 8h8V11h-8v10zM3 21h8v-6H3v6zm10-18v6h8V3h-8z"/></svg>
                            Masuk ke Radar Orbit Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full border border-pink-200/30 bg-white/5 hover:bg-white/10 text-xs font-semibold text-pink-100 inline-flex items-center gap-2 transition">
                            <svg class="w-4 h-4 text-pink-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                            Masuk ke Command Center (Login)
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Right Column: Live 3D Globe Grounding the Landing Page --}}
            <div class="lg:col-span-6 flex flex-col items-center">
                <div class="relative w-full max-w-[440px]">
                    <div class="rounded-3xl border border-pink-200/25 bg-[#070618]/55 backdrop-blur-sm shadow-[0_0_50px_rgba(244,180,212,0.18)] overflow-hidden relative">
                        <div class="absolute top-3 left-3 right-3 z-10 flex items-center justify-between pointer-events-none">
                            <span class="px-2.5 py-1 rounded-full bg-[#0b0920]/75 border border-cyan-400/30 text-[10px] font-bold text-cyan-200 inline-flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                LIVE 3D EARTH GLOBE
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-[#0b0920]/75 border border-pink-200/30 text-[10px] font-mono text-pink-100">
                                {{ $stats['active_count'] }} Rute Aktif
                            </span>
                        </div>

                        <div id="landingGlobe3d" class="w-full h-[330px] sm:h-[370px] cursor-grab active:cursor-grabbing"></div>
                    </div>

                    {{-- Floating Badge matching reference photo badge --}}
                    <div class="relative -mt-5 mx-auto w-fit z-20 px-4 py-2 rounded-full bg-[#0d0b26]/95 border border-pink-200/35 shadow-[0_8px_28px_rgba(0,0,0,0.55)] flex items-center gap-2 text-xs font-bold text-white">
                        <span class="w-4 h-4 rounded-full bg-gradient-to-r from-cyan-300 to-pink-300 flex items-center justify-center text-[10px] text-slate-950 font-extrabold">&#10003;</span>
                        <span>100% Telemetri Satelit &amp; Rute Global 24/7</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Search & Mode Filter Bar directly below Hero (matching reference screenshot) --}}
    <section id="cari-resi" class="cosmic-card rounded-2xl p-4 sm:p-5">
        <form method="GET" action="{{ route('home') }}#armada-aktif" class="flex flex-col md:flex-row items-stretch md:items-center gap-3">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nomor resi (contoh: SHP-2026-001284), pelabuhan, kota, atau mitra ekspedisi..." class="cosmic-input w-full pl-10 pr-4 py-3 text-xs sm:text-sm">
            </div>

            <select name="mode" class="cosmic-input md:w-64 px-3.5 py-3 text-xs sm:text-sm">
                <option value="all" {{ $mode === 'all' ? 'selected' : '' }}>-- Semua Moda Pengiriman --</option>
                <option value="sea" {{ $mode === 'sea' ? 'selected' : '' }}>Pengiriman Laut (Ocean Freight)</option>
                <option value="road" {{ $mode === 'road' ? 'selected' : '' }}>Pengiriman Darat (Inland Trucking)</option>
            </select>

            <button type="submit" class="btn-cosmic-magenta px-6 py-3 rounded-xl text-xs sm:text-sm font-bold text-white inline-flex items-center justify-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18l-7 8v6l-4 2v-8L3 4z"/></svg>
                Filter &amp; Lacak
            </button>
        </form>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400">
            <div class="flex flex-wrap items-center gap-2">
                <span>Pencarian cepat resi:</span>
                <a href="{{ route('public.portal', ['tracking_number' => 'SHP-2026-001284']) }}" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 font-mono text-cyan-300">SHP-2026-001284</a>
                <a href="{{ route('public.portal', ['tracking_number' => 'SHP-2026-001280']) }}" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 font-mono text-purple-300">SHP-2026-001280</a>
                @if($search !== '' || $mode !== 'all')
                    <a href="{{ route('home') }}#armada-aktif" class="px-2.5 py-1 rounded-lg bg-rose-500/15 border border-rose-400/30 text-rose-200">Reset Filter</a>
                @endif
            </div>
            <a href="{{ route('public.portal') }}" class="text-cyan-300 hover:text-cyan-200 font-semibold">Buka Portal Pelacakan Resi Lengkap &rarr;</a>
        </div>
    </section>

    {{-- Live Global Network KPI Strip --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="cosmic-card rounded-2xl p-4 sm:p-5">
            <div class="text-xs text-slate-400">Total Pengiriman Terdaftar</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $stats['total_shipments'] }}</div>
            <div class="text-[11px] text-cyan-300 mt-1">Koridor Laut &amp; Darat Global</div>
        </div>
        <div class="cosmic-card rounded-2xl p-4 sm:p-5">
            <div class="text-xs text-slate-400">Kargo Laut (Kapal Aktif)</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-sky-300 mt-1">{{ $stats['sea_active'] }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Kontainer &amp; Kargo Maritim</div>
        </div>
        <div class="cosmic-card rounded-2xl p-4 sm:p-5">
            <div class="text-xs text-slate-400">Kargo Darat (Truk Aktif)</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-emerald-300 mt-1">{{ $stats['road_active'] }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Armada Distribusi Lintas Kota</div>
        </div>
        <div class="cosmic-card rounded-2xl p-4 sm:p-5">
            <div class="text-xs text-slate-400">Jaringan Pelabuhan &amp; Hub</div>
            <div class="text-2xl sm:text-3xl font-extrabold text-purple-300 mt-1">{{ $stats['hub_count'] }}</div>
            <div class="text-[11px] text-slate-400 mt-1">{{ $stats['carrier_count'] }} Mitra Ekspedisi Resmi</div>
        </div>
    </section>

    {{-- Searchable / Filterable Active Cargo Grid --}}
    <section id="armada-aktif" class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-white">Katalog Rute &amp; Pengiriman Aktif</h2>
                <p class="text-xs text-slate-400">Klik nomor resi manapun untuk melacak posisi kapal atau truk secara real-time di peta satelit HD.</p>
            </div>
            <a href="{{ route('public.portal') }}" class="text-xs font-semibold text-cyan-300 hover:underline">Lihat Portal Publik &rarr;</a>
        </div>

        @if($shipments->isEmpty())
            <div class="cosmic-card rounded-2xl p-8 text-center text-sm text-slate-300">
                Tidak ada pengiriman yang cocok dengan pencarian <span class="font-mono text-white">"{{ $search }}"</span>.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($shipments as $item)
                    @php $isSea = $item->transport_mode === 'sea'; @endphp
                    <div class="cosmic-card rounded-2xl p-5 flex flex-col justify-between gap-4 hover:border-purple-400/50 transition">
                        <div class="space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center border {{ $isSea ? 'bg-sky-500/20 border-sky-400/40 text-sky-300' : 'bg-emerald-500/20 border-emerald-400/40 text-emerald-300' }}">
                                        @if($isSea)
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M20 21c-1.39 0-2.78-.47-4-1.32-2.44 1.71-5.56 1.71-8 0C6.78 20.53 5.39 21 4 21H2v2h2c1.38 0 2.74-.35 4-.99 2.52 1.29 5.48 1.29 8 0 1.26.65 2.62.99 4 .99h2v-2h-2zM3.95 19H4c1.6 0 3.02-.88 4-2 .98 1.12 2.4 2 4 2s3.02-.88 4-2c.98 1.12 2.4 2 4 2h.05l1.89-6.68c.08-.26.06-.54-.06-.78s-.34-.42-.6-.5L20 10.62V6c0-1.1-.9-2-2-2h-3V1H9v3H6c-1.1 0-2 .9-2 2v4.62l-1.29.42c-.26.08-.48.26-.6.5s-.15.52-.06.78L3.95 19zM6 6h12v3.97L12 8 6 9.97V6z"/></svg>
                                        @else
                                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold font-mono text-white">{{ $item->shipment_number }}</div>
                                        <div class="text-[11px] {{ $isSea ? 'text-sky-300' : 'text-emerald-300' }}">
                                            {{ $isSea ? 'Kargo Laut (Kapal)' : 'Kargo Darat (Truk)' }}
                                        </div>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $item->is_delayed ? 'bg-amber-500/15 border-amber-400/35 text-amber-300' : 'bg-cyan-500/15 border-cyan-400/30 text-cyan-200' }}">
                                    {{ $item->current_status->value }}
                                </span>
                            </div>

                            <div class="p-3 rounded-xl bg-black/25 border border-white/10 text-xs space-y-1.5">
                                <div class="text-white font-semibold">
                                    {{ $item->origin?->city }} ({{ $item->origin?->country }}) &rarr; {{ $item->destination?->city }} ({{ $item->destination?->country }})
                                </div>
                                <div class="text-[11px] text-slate-300">
                                    <span class="text-slate-400">Dari PT:</span> <strong class="text-cyan-200">{{ $item->shipper_company ?? $item->customer?->company_name ?? 'PT Nusantara Logistik' }}</strong>
                                </div>
                                <div class="text-[11px] text-slate-300">
                                    <span class="text-slate-400">Tujuan PT:</span> <strong class="text-emerald-300">{{ $item->consignee_company ?? ($item->destination?->city.' Industrial Corp.') }}</strong>
                                </div>
                                <div class="text-[11px] text-slate-300">
                                    <span class="text-slate-400">Muatan:</span> <strong class="text-white">{{ $item->cargo_type }}</strong> ({{ number_format($item->total_weight_kg, 0, ',', '.') }} kg)
                                </div>
                                <div class="text-[11px] text-pink-200/95 truncate" title="{{ $item->route_corridor }}">
                                    <span class="text-slate-400">Jalur:</span> {{ $item->route_corridor ?? ($isSea ? 'Jalur Laut Internasional' : 'Jalur Darat Kontinental') }}
                                </div>
                                <div class="text-[11px] text-slate-400 truncate">
                                    Armada: {{ $item->vessel_or_fleet_name ?? $item->carrier?->name }} • {{ $item->carrier?->name }}
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('public.portal', ['tracking_number' => $item->shipment_number]) }}" class="w-full py-2 rounded-xl bg-white/5 hover:bg-purple-500/20 border border-white/10 hover:border-purple-400/40 text-center text-xs font-semibold text-cyan-200 transition">
                            Lacak di Peta Satelit HD &rarr;
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Berita & Warta Logistik Terkini Section --}}
    <section id="berita-logistik" class="space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-lg sm:text-xl font-bold text-white">Berita Terkini Dalam &amp; Luar Negeri</h2>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-400/30 text-[10px] font-bold text-emerald-300">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                        LIVE FEED • <span id="publicNewsClock" class="font-mono">{{ $newsServerTime ?? now()->format('H:i:s') }}</span>
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full bg-pink-300/15 border border-pink-300/30 text-[10px] font-bold text-pink-200">{{ count($newsItems ?? []) }} Berita Aktif</span>
                </div>
                <p class="text-xs text-slate-400 mt-1">Liputan terkini nasional (ANTARA, CNBC Indonesia) serta maritim &amp; ekonomi internasional (Splash247, BBC World/Business, NYTimes).</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="filterPublicNews('all')" data-news-tab="all" class="news-tab-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-sky-500 text-white shadow-[0_0_12px_rgba(14,165,233,0.35)]">Semua Berita</button>
                <button type="button" onclick="filterPublicNews('dalam_negeri')" data-news-tab="dalam_negeri" class="news-tab-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/15 text-pink-200 hover:bg-pink-300/15">Dalam Negeri (ID)</button>
                <button type="button" onclick="filterPublicNews('luar_negeri')" data-news-tab="luar_negeri" class="news-tab-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/15 text-cyan-200 hover:bg-cyan-500/15">Luar Negeri (Global)</button>
            </div>
        </div>

        <div id="publicNewsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach(($newsItems ?? []) as $news)
                @php
                    $isExternal = str_starts_with((string) ($news['url'] ?? ''), 'http');
                    $scope = $news['scope'] ?? 'luar_negeri';
                    $isDom = $scope === 'dalam_negeri';
                    $catColor = $isDom
                        ? 'text-pink-100 bg-pink-400/25 border-pink-300/40'
                        : 'text-cyan-100 bg-cyan-500/25 border-cyan-400/40';
                    $thumb = $news['image'] ?? asset('images/news/port-terminal.jpg');
                @endphp
                <article data-news-scope="{{ $scope }}" class="cosmic-card cosmic-card-hover rounded-2xl overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 w-full overflow-hidden bg-[#0a0820]">
                            <img src="{{ $thumb }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/news/port-terminal.jpg') }}';"
                                 alt="{{ $news['title'] ?? 'Berita CINTRACE' }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition duration-300 hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#09071a] via-[#09071a]/20 to-transparent"></div>
                            <div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full border backdrop-blur-md text-[10px] font-bold tracking-wider uppercase {{ $catColor }}">
                                    {{ $news['category'] ?? 'MARITIME WIRE' }}
                                </span>
                                <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-black/55 text-slate-200">{{ $news['time'] ?? '' }}</span>
                            </div>
                        </div>
                        <div class="p-5 pb-3 space-y-2">
                            <h3 class="text-sm font-bold text-white leading-snug line-clamp-2">{{ $news['title'] ?? '' }}</h3>
                            <p class="text-xs text-slate-300 leading-relaxed line-clamp-3">{{ $news['summary'] ?? '' }}</p>
                        </div>
                    </div>
                    <div class="px-5 pb-4 pt-3 border-t border-white/10 flex items-center justify-between gap-2 text-[11px]">
                        <span class="text-slate-400 truncate">Sumber: <strong class="text-slate-200">{{ $news['source'] ?? 'CINTRACE' }}</strong></span>
                        @if(!empty($news['url']))
                            <a href="{{ $news['url'] }}" target="{{ $isExternal ? '_blank' : '_self' }}" rel="noopener noreferrer" class="text-cyan-300 hover:text-cyan-200 font-semibold shrink-0">
                                Baca Berita &rarr;
                            </a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Profil Jaringan & Layanan Section --}}
    <section id="profil-hub" class="cosmic-card rounded-3xl p-6 sm:p-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="text-[11px] font-bold tracking-widest uppercase text-purple-300">PROFIL JARINGAN &amp; KAPABILITAS</div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-white mt-1">Ekosistem Visibilitas Kargo Terpadu</h2>
                <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-2xl">Dirancang untuk operator logistik, manajemen armada, dan pelanggan guna memantau rute global tanpa titik buta.</p>
            </div>
            @guest
                <a href="{{ route('login') }}" class="btn-cosmic-primary px-5 py-2.5 rounded-xl text-xs font-bold text-white w-fit">Masuk Command Center &rarr;</a>
            @endguest
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 space-y-2">
                <div class="text-xs font-bold text-cyan-300">01 • Pelacakan Globe 3D</div>
                <div class="text-sm font-bold text-white">Bola Dunia Interaktif</div>
                <p class="text-xs text-slate-400 leading-relaxed">Visualisasi koridor maritim dan rute darat lintas benua dengan kurva orbit solid real-time.</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 space-y-2">
                <div class="text-xs font-bold text-sky-300">02 • Peta Satelit Zoom HD</div>
                <div class="text-sm font-bold text-white">Resolusi Hingga Atap</div>
                <p class="text-xs text-slate-400 leading-relaxed">Beralih mulus ke peta jalan &amp; satelit HD dengan ikon khusus kapal laut dan truk darat.</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 space-y-2">
                <div class="text-xs font-bold text-purple-300">03 • Radar Cuaca &amp; Anomali</div>
                <div class="text-sm font-bold text-white">Peringatan Dini SLA</div>
                <p class="text-xs text-slate-400 leading-relaxed">Deteksi badai maritim, kemacetan pelabuhan, dan kendala bea cukai sebelum keterlambatan meluas.</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 space-y-2">
                <div class="text-xs font-bold text-pink-200">04 • Akses Multi-Peran</div>
                <div class="text-sm font-bold text-white">Admin, Operator &amp; Klien</div>
                <p class="text-xs text-slate-400 leading-relaxed">Portal publik bebas login untuk lacak resi serta Command Center penuh bagi tim operasional.</p>
            </div>
        </div>
    </section>
</main>

<footer class="border-t border-white/10 bg-[#070618]/60 backdrop-blur-md py-5 mt-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
        <div>&copy; {{ date('Y') }} <strong class="text-white">CINTRACE — Space Visibility</strong>. Global Maritime &amp; Inland Freight Platform.</div>
        <div class="flex items-center gap-4">
            <a href="{{ route('public.portal') }}" class="hover:text-cyan-300">Portal Publik</a>
            <a href="{{ route('login') }}" class="hover:text-purple-300">Masuk</a>
            <a href="{{ route('register') }}" class="hover:text-pink-200">Daftar Akun</a>
        </div>
    </div>
</footer>
@endsection

@push('scripts')
<script src="https://unpkg.com/globe.gl@2.32.1/dist/globe.gl.min.js" crossorigin=""></script>
<script>
(function () {
    const routes = @json($globeRoutes);
    const container = document.getElementById('landingGlobe3d');
    if (!container || typeof Globe === 'undefined') {
        if (container) {
            container.innerHTML = '<div class="h-full flex items-center justify-center text-xs text-slate-400 px-6 text-center">Bola Dunia 3D interaktif aktif saat terhubung ke internet.</div>';
        }
        return;
    }

    const dualArcs = [];
    routes.forEach(r => {
        dualArcs.push({ ...r, _isPulse: false });
        dualArcs.push({ ...r, _isPulse: true });
    });

    const globe = Globe()(container)
        .width(container.clientWidth)
        .height(container.clientHeight)
        .backgroundColor('rgba(0,0,0,0)')
        .globeImageUrl('https://unpkg.com/three-globe/example/img/earth-blue-marble.jpg')
        .bumpImageUrl('https://unpkg.com/three-globe/example/img/earth-topology.png')
        .showAtmosphere(true)
        .atmosphereColor('#a855f7')
        .atmosphereAltitude(0.24)
        .arcsData(dualArcs)
        .arcStartLat(d => Number(d.origin_lat))
        .arcStartLng(d => Number(d.origin_lng))
        .arcEndLat(d => Number(d.dest_lat))
        .arcEndLng(d => Number(d.dest_lng))
        .arcColor(d => {
            if (d._isPulse) {
                if (d.is_delayed) return ['rgba(252, 231, 243, 0.15)', '#f9a8d4', '#ffffff'];
                return d.mode === 'sea'
                    ? ['rgba(224, 242, 254, 0.15)', '#7dd3fc', '#ffffff']
                    : ['rgba(209, 250, 229, 0.15)', '#6ee7b7', '#ffffff'];
            }
            if (d.is_delayed) return 'rgba(249, 168, 212, 0.48)';
            return d.mode === 'sea' ? 'rgba(56, 189, 248, 0.44)' : 'rgba(52, 211, 153, 0.44)';
        })
        .arcAltitude(d => (d.mode === 'sea' ? 0.16 : 0.09) + (d._isPulse ? 0.004 : 0))
        .arcCurveResolution(72)
        .arcStroke(d => d._isPulse ? 0.65 : 0.30)
        .arcDashLength(d => d._isPulse ? 0.25 : 1)
        .arcDashGap(d => d._isPulse ? 0.75 : 0)
        .arcDashInitialGap(d => d._isPulse ? ((Number(d.id) % 10) * 0.1) : 0)
        .arcDashAnimateTime(d => d._isPulse ? (2100 + (Number(d.id) % 5) * 320) : 0)
        .pointsData(routes)
        .pointLat(d => Number(d.current_lat))
        .pointLng(d => Number(d.current_lng))
        .pointColor(d => d.mode === 'sea' ? '#38bdf8' : '#34d399')
        .pointAltitude(0.007)
        .pointRadius(0.30)
        .pointLabel(d => `<div style="background:rgba(11,9,32,0.94);border:1px solid rgba(56,189,248,0.45);padding:8px 11px;border-radius:10px;font-size:11px;color:#fff;max-width:260px;"><b>${d.shipment_number}</b> (${d.mode === 'sea' ? 'Jalur Laut • Kapal' : 'Jalur Darat • Truk'})<br><span style="color:#a5f3fc;">Dari:</span> ${d.shipper_company || d.origin_name}<br><span style="color:#6ee7b7;">Tujuan:</span> ${d.consignee_company || d.destination_name}<br><span style="color:#fbcfe8;">Muatan:</span> ${d.cargo_type || 'Kargo'}<br><span style="color:#cbd5e1;">${d.origin_name} &rarr; ${d.destination_name} (${d.carrier})</span></div>`)
        .ringsData(routes.slice(0, 12))
        .ringLat(d => Number(d.current_lat))
        .ringLng(d => Number(d.current_lng))
        .ringColor(d => d.mode === 'sea' ? '#38bdf8' : '#a855f7')
        .ringMaxRadius(2.0)
        .ringPropagationSpeed(1.8)
        .ringRepeatPeriod(1200);

    const mat = globe.globeMaterial();
    if (mat) {
        mat.shininess = 18;
        mat.bumpScale = 2.0;
        if (mat.emissive) {
            mat.emissive.set('#1e1b4b');
            mat.emissiveIntensity = 0.28;
        }
    }

    if (typeof globe.lights === 'function') {
        globe.lights().forEach(l => {
            if (l.isAmbientLight) l.intensity = 2.6;
            if (l.isDirectionalLight) l.intensity = 0.55;
        });
    }

    const controls = globe.controls();
    controls.autoRotate = true;
    controls.autoRotateSpeed = 0.55;
    controls.enableZoom = false;

    globe.pointOfView({ lat: 8, lng: 105, altitude: 2.05 }, 0);

    window.addEventListener('resize', () => {
        if (container.clientWidth > 0) {
            globe.width(container.clientWidth).height(container.clientHeight);
        }
    });
})();

(function () {
    const fallbackNewsImg = @json(asset('images/news/port-terminal.jpg'));
    let lastPubNewsSig = '';
    let activeNewsScope = 'all';

    window.filterPublicNews = function (scope) {
        activeNewsScope = scope;
        document.querySelectorAll('.news-tab-btn').forEach(btn => {
            const active = btn.dataset.newsTab === scope;
            btn.className = active
                ? 'news-tab-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-sky-500 text-white shadow-[0_0_12px_rgba(14,165,233,0.35)]'
                : 'news-tab-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/15 text-slate-200 hover:bg-white/10';
        });
        document.querySelectorAll('#publicNewsGrid [data-news-scope]').forEach(card => {
            const show = scope === 'all' || card.dataset.newsScope === scope;
            card.classList.toggle('hidden', !show);
        });
    };

    function esc(s) {
        return String(s || '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
    }
    setInterval(async () => {
        try {
            const res = await fetch('{{ route("realtime.public-news") }}', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            const clk = document.getElementById('publicNewsClock');
            if (clk) clk.textContent = data.server_time;
            const grid = document.getElementById('publicNewsGrid');
            if (!grid || !Array.isArray(data.items) || !data.items.length) return;
            const sig = data.items.map(n => n.title).join('|');
            if (sig === lastPubNewsSig) return;
            lastPubNewsSig = sig;
            grid.innerHTML = data.items.map(news => {
                const isExt = String(news.url || '').startsWith('http');
                const scope = news.scope || 'luar_negeri';
                const catColor = scope === 'dalam_negeri'
                    ? 'text-pink-100 bg-pink-400/25 border-pink-300/40'
                    : 'text-cyan-100 bg-cyan-500/25 border-cyan-400/40';
                const hiddenCls = (activeNewsScope !== 'all' && activeNewsScope !== scope) ? ' hidden' : '';
                const imgSrc = news.image || fallbackNewsImg;
                return `
                    <article data-news-scope="${esc(scope)}" class="cosmic-card cosmic-card-hover rounded-2xl overflow-hidden flex flex-col justify-between${hiddenCls}">
                        <div>
                            <div class="relative h-44 w-full overflow-hidden bg-[#0a0820]">
                                <img src="${esc(imgSrc)}" onerror="this.onerror=null;this.src='${esc(fallbackNewsImg)}';" alt="${esc(news.title)}" loading="lazy" class="w-full h-full object-cover transition duration-300 hover:scale-105">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#09071a] via-[#09071a]/20 to-transparent"></div>
                                <div class="absolute bottom-2.5 left-3 right-3 flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full border backdrop-blur-md text-[10px] font-bold tracking-wider uppercase ${catColor}">${esc(news.category)}</span>
                                    <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-black/55 text-slate-200">${esc(news.time)}</span>
                                </div>
                            </div>
                            <div class="p-5 pb-3 space-y-2">
                                <h3 class="text-sm font-bold text-white leading-snug line-clamp-2">${esc(news.title)}</h3>
                                <p class="text-xs text-slate-300 leading-relaxed line-clamp-3">${esc(news.summary)}</p>
                            </div>
                        </div>
                        <div class="px-5 pb-4 pt-3 border-t border-white/10 flex items-center justify-between gap-2 text-[11px]">
                            <span class="text-slate-400 truncate">Sumber: <strong class="text-slate-200">${esc(news.source || 'CINTRACE')}</strong></span>
                            ${news.url ? `<a href="${esc(news.url)}" target="${isExt ? '_blank' : '_self'}" rel="noopener noreferrer" class="text-cyan-300 hover:text-cyan-200 font-semibold shrink-0">Baca Berita &rarr;</a>` : ''}
                        </div>
                    </article>
                `;
            }).join('');
        } catch (e) {}
    }, 5000);
})();
</script>
@endpush
