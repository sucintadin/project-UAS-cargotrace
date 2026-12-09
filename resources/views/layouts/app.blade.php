<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CINTRACE — Space Visibility')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="cosmic-bg min-h-screen text-slate-100 antialiased selection:bg-purple-500/30">
    {{-- Cosmic Starfield & Ringed Planet Backdrop --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
        <svg class="w-full h-full opacity-100" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <radialGradient id="planetBody" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#e9d5ff" stop-opacity="0.85"/>
                    <stop offset="45%" stop-color="#9333ea" stop-opacity="0.65"/>
                    <stop offset="100%" stop-color="#1e1b4b" stop-opacity="0.28"/>
                </radialGradient>
                <radialGradient id="planetBlue" cx="35%" cy="35%" r="70%">
                    <stop offset="0%" stop-color="#7dd3fc" stop-opacity="0.55"/>
                    <stop offset="55%" stop-color="#2563eb" stop-opacity="0.35"/>
                    <stop offset="100%" stop-color="#0f172a" stop-opacity="0.1"/>
                </radialGradient>
                <linearGradient id="planetRing" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#f9a8d4" stop-opacity="0.18"/>
                    <stop offset="30%" stop-color="#c084fc" stop-opacity="0.78"/>
                    <stop offset="70%" stop-color="#38bdf8" stop-opacity="0.62"/>
                    <stop offset="100%" stop-color="#a855f7" stop-opacity="0.12"/>
                </linearGradient>
            </defs>
            {{-- Scattered twinkling stars --}}
            @for ($s = 0; $s < 110; $s++)
                @php
                    $cx = (($s * 197 + 31) % 98) + 1;
                    $cy = (($s * 131 + 17) % 96) + 2;
                    $r = ($s % 5 === 0) ? 1.8 : (($s % 2 === 0) ? 1.1 : 0.8);
                    $op = ($s % 3 === 0) ? 0.88 : 0.45;
                @endphp
                <circle cx="{{ $cx }}%" cy="{{ $cy }}%" r="{{ $r }}" fill="{{ $s % 7 === 0 ? '#a5f3fc' : '#f1f5f9' }}" fill-opacity="{{ $op }}"/>
            @endfor
            <circle cx="84%" cy="19%" r="2.4" fill="#ffffff" fill-opacity="0.95"/>
            <circle cx="67%" cy="14%" r="2.0" fill="#c4b5fd" fill-opacity="0.9"/>
            <circle cx="38%" cy="22%" r="1.8" fill="#bae6fd" fill-opacity="0.85"/>
        </svg>

        {{-- Shooting star streak --}}
        <div class="shooting-star absolute top-28 right-[34%] w-32 h-[2px] bg-gradient-to-r from-white via-purple-300 to-transparent rounded-full opacity-0"></div>

        {{-- Iconic Ringed Cosmic Planet in upper right --}}
        <svg class="absolute -right-6 top-12 w-[520px] h-[340px] opacity-100" viewBox="0 0 440 290" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="235" cy="145" rx="185" ry="52" transform="rotate(-12 235 145)" stroke="url(#planetRing)" stroke-width="2.5"/>
            <ellipse cx="235" cy="145" rx="158" ry="42" transform="rotate(-12 235 145)" stroke="#c084fc" stroke-opacity="0.32" stroke-width="1.2"/>
            <circle cx="235" cy="145" r="78" fill="url(#planetBody)"/>
            <path d="M 60 180 Q 235 230 410 112" stroke="url(#planetRing)" stroke-width="2.8" stroke-linecap="round"/>
        </svg>

        {{-- Secondary Cosmic Moon/Planet in lower-left so background shines behind lower cards too --}}
        <svg class="absolute left-[18%] bottom-6 w-[240px] h-[240px] opacity-65" viewBox="0 0 240 240" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="120" cy="120" r="68" fill="url(#planetBlue)"/>
            <ellipse cx="120" cy="120" rx="108" ry="26" transform="rotate(16 120 120)" stroke="#38bdf8" stroke-opacity="0.32" stroke-width="1.5"/>
        </svg>
    </div>

    <div class="relative z-10 flex min-h-screen">
        {{-- Mobile Sidebar Overlay --}}
        <div id="sidebarOverlay" onclick="toggleSidebar(false)" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden"></div>

        {{-- Left Fixed Sidebar --}}
        <aside id="appSidebar" class="cosmic-sidebar fixed lg:sticky top-0 left-0 z-50 h-screen w-[240px] shrink-0 flex flex-col justify-between transition-transform duration-200 -translate-x-full lg:translate-x-0">
            <div class="overflow-y-auto px-3.5 py-5">
                {{-- Brand Logo --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2 mb-6 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500 via-violet-500 to-cyan-400 shadow-[0_0_22px_rgba(168,85,247,0.45)] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-opacity="0.45"/>
                            <circle cx="12" cy="12" r="5" stroke-opacity="0.75"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l5.5-5.5"/>
                            <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-[18px] font-bold tracking-tight text-white leading-none">CINTRACE</div>
                        <div class="text-[9.5px] font-semibold tracking-[0.18em] text-purple-300/80 mt-1 uppercase">CARGO SPACE VISIBILITY</div>
                    </div>
                </a>

                {{-- MONITORING ARMADA --}}
                <div class="text-[10px] font-bold tracking-[0.14em] text-slate-400/80 uppercase px-2.5 mb-2">MONITORING ARMADA</div>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('dashboard') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/><path d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/>
                        </svg>
                        <span>Radar Rute Orbit</span>
                    </a>

                    <a href="{{ route('fleet.tracking') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('fleet.tracking') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('fleet.tracking') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M5.6 5.6l2.1 2.1m8.6 8.6l2.1 2.1m0-12.8l-2.1 2.1M7.7 16.3l-2.1 2.1"/>
                        </svg>
                        <span>Pelacakan Satelit HD</span>
                    </a>

                    <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('shipments.*') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('shipments.*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span>Manajemen Muatan</span>
                    </a>

                    <a href="{{ route('analytics') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('analytics') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('analytics') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 14l4-4 4 3 5-6"/>
                        </svg>
                        <span>Laporan Kinerja</span>
                    </a>

                    <a href="{{ route('exceptions.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('exceptions.*') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <span class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('exceptions.*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                            <span>Peringatan Anomali</span>
                        </span>
                        @if(($openExceptionsBadge ?? 0) > 0)
                            <span class="min-w-[20px] h-5 px-1.5 rounded-full bg-rose-600 text-white text-[11px] font-bold flex items-center justify-center shadow-[0_0_10px_rgba(225,29,72,0.55)]">
                                {{ $openExceptionsBadge }}
                            </span>
                        @endif
                    </a>
                </nav>

                {{-- RADAR INTELIJEN --}}
                <div class="text-[10px] font-bold tracking-[0.14em] text-slate-400/80 uppercase px-2.5 mt-6 mb-2">RADAR INTELIJEN</div>
                <nav class="space-y-1">
                    <a href="{{ route('intelligence.maritime') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('intelligence.maritime') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('intelligence.maritime') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999A5.002 5.002 0 006 9.5a4 4 0 00-3 5.5z"/>
                        </svg>
                        <span>Kondisi Maritim</span>
                    </a>

                    <a href="{{ route('intelligence.currency') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('intelligence.currency') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('intelligence.currency') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Valuta &amp; Devisa</span>
                    </a>

                    <a href="{{ route('intelligence.news') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('intelligence.news') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('intelligence.news') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2"/>
                        </svg>
                        <span>Warta Supply Chain</span>
                    </a>
                </nav>

                {{-- MASTER DATA --}}
                <div class="text-[10px] font-bold tracking-[0.14em] text-slate-400/80 uppercase px-2.5 mt-6 mb-2">MASTER DATA</div>
                <nav class="space-y-1">
                    <a href="{{ route('carriers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('carriers.*') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('carriers.*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1"/>
                        </svg>
                        <span>Mitra Ekspedisi</span>
                    </a>

                    <a href="{{ route('locations.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('locations.*') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('locations.*') ? 'text-cyan-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2a3 3 0 00-3 3c0 1.657 1.343 3 3 3s3-1.343 3-3a3 3 0 00-3-3zm0 6v14m0 0c-4.418 0-8-2.686-8-6h3m5 6c4.418 0 8-2.686 8-6h-3"/>
                        </svg>
                        <span>Pelabuhan &amp; Hub</span>
                    </a>
                </nav>

                {{-- TATA KELOLA --}}
                <div class="text-[10px] font-bold tracking-[0.14em] text-slate-400/80 uppercase px-2.5 mt-6 mb-2">TATA KELOLA</div>
                <nav class="space-y-1">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('admin.users*') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H4v-2a4 4 0 015-3.87m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Pengguna &amp; Peran</span>
                        </a>
                        <a href="{{ route('admin.audit-logs') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('admin.audit-logs') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>Log Audit</span>
                        </a>
                        <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-medium transition {{ request()->routeIs('admin.settings*') ? 'nav-pill-active' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                            <span>Konfigurasi SLA</span>
                        </a>
                    @else
                        <a href="{{ route('public.portal') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-[13px] font-medium text-slate-300 hover:bg-white/5 hover:text-white transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>Portal Publik</span>
                        </a>
                    @endif
                </nav>
            </div>

            {{-- Sidebar Footer Profile --}}
            <div class="border-t border-white/10 p-3.5 flex items-center justify-between gap-2 bg-black/20">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-gradient-to-br from-pink-300 to-indigo-400 flex items-center justify-center text-xs font-bold text-slate-950 shrink-0">
                        {{ auth()->user()->initials }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] font-semibold tracking-wider text-purple-300/80 uppercase">{{ auth()->user()->role->label() }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" class="p-2 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-white/5 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Shell --}}
        <div class="flex-1 min-w-0 flex flex-col">
            {{-- Top Header Bar --}}
            <header class="sticky top-0 z-30 h-[68px] px-4 lg:px-7 border-b border-white/10 bg-[#09071a]/15 backdrop-blur-sm flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-xl bg-white/5 border border-white/10 text-slate-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-lg sm:text-[21px] font-bold text-white tracking-tight truncate">@yield('page_title', 'Radar Rute Orbit')</h1>
                    <a href="{{ route('public.portal') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-medium text-slate-200 transition">
                        <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        <span>Portal Publik</span>
                    </a>
                </div>

                <div class="flex items-center gap-3">
                    @if(auth()->user()->isStaff())
                        <button type="button" onclick="CINTRACE.toggleModal('newShipmentModal', true)" class="btn-cosmic-primary inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl text-xs font-semibold text-white">
                            <span>+ Pengiriman Baru</span>
                        </button>
                    @endif

                    {{-- Notification Bell Dropdown --}}
                    <div class="relative">
                        <button type="button" onclick="toggleDropdown('notifDropdown')" class="relative w-9 h-9 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 flex items-center justify-center text-slate-200 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if(($unreadNotificationsCount ?? 0) > 0)
                                <span class="absolute -top-1 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-rose-600 text-[10px] font-bold text-white flex items-center justify-center">
                                    {{ $unreadNotificationsCount }}
                                </span>
                            @endif
                        </button>

                        <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 cosmic-card rounded-2xl p-3.5 z-50">
                            <div class="flex items-center justify-between pb-2 mb-2 border-b border-white/10">
                                <span class="text-xs font-bold text-white">Notifikasi Sistem</span>
                                <form method="POST" action="{{ route('notifications.read-all') }}">
                                    @csrf
                                    <button type="submit" class="text-[11px] text-cyan-400 hover:text-cyan-300">Tandai dibaca</button>
                                </form>
                            </div>
                            <div class="space-y-2 max-h-72 overflow-y-auto">
                                @forelse($headerNotifications ?? [] as $notif)
                                    <div class="p-2.5 rounded-xl bg-white/5 border border-white/5 {{ $notif->read_at ? 'opacity-65' : 'border-l-2 border-l-cyan-400' }}">
                                        <div class="text-xs font-semibold text-white">{{ $notif->title }}</div>
                                        <div class="text-[11px] text-slate-300 mt-0.5">{{ $notif->message }}</div>
                                        <div class="text-[10px] text-slate-500 mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                                    </div>
                                @empty
                                    <div class="text-xs text-slate-400 py-4 text-center">Belum ada notifikasi baru.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- User Pill --}}
                    <div class="relative">
                        <button type="button" onclick="toggleDropdown('userDropdown')" class="flex items-center gap-2.5 pl-1.5 pr-3 py-1 rounded-full bg-white/5 hover:bg-white/10 border border-white/10 transition">
                            <div class="w-7 h-7 rounded-full bg-gradient-to-br from-pink-300 to-indigo-400 flex items-center justify-center text-[11px] font-bold text-slate-950">
                                {{ auth()->user()->initials }}
                            </div>
                            <div class="hidden sm:block text-left leading-tight">
                                <div class="text-xs font-semibold text-white">{{ auth()->user()->name }}</div>
                                <div class="text-[9.5px] font-semibold tracking-wider text-purple-300/80 uppercase">{{ auth()->user()->role->label() }}</div>
                            </div>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div id="userDropdown" class="hidden absolute right-0 mt-2 w-56 cosmic-card rounded-2xl p-2 z-50">
                            <div class="px-3 py-2 border-b border-white/10 mb-1">
                                <div class="text-xs font-semibold text-white">{{ auth()->user()->name }}</div>
                                <div class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</div>
                            </div>
                            <a href="{{ route('shipments.index') }}" class="block px-3 py-2 rounded-xl text-xs text-slate-200 hover:bg-white/10">Manajemen Muatan</a>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.settings') }}" class="block px-3 py-2 rounded-xl text-xs text-slate-200 hover:bg-white/10">Konfigurasi SLA</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 pt-1 border-t border-white/10">
                                @csrf
                                <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-xs text-rose-400 hover:bg-rose-500/10">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Main Page Body --}}
            <main class="flex-1 p-4 lg:p-7 max-w-[1600px] w-full mx-auto">
                @if(session('success'))
                    <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-200 text-xs font-medium flex items-center justify-between">
                        <span>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-emerald-300 hover:text-white">&times;</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 px-4 py-3 rounded-xl bg-rose-500/15 border border-rose-400/30 text-rose-200 text-xs">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    {{-- Global Quick Create Shipment Modal for Staff --}}
    @if(auth()->user()->isStaff())
        <div id="newShipmentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 backdrop-blur-sm p-4">
            <div class="cosmic-card rounded-2xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-4 border-b border-white/10 mb-5">
                    <div>
                        <h3 class="text-base font-bold text-white">Buat Pengiriman Baru</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Registrasi shipment baru ke jaringan CINTRACE Space Visibility</p>
                    </div>
                    <button type="button" onclick="CINTRACE.toggleModal('newShipmentModal', false)" class="text-slate-400 hover:text-white text-xl leading-none">&times;</button>
                </div>

                <form method="POST" action="{{ route('shipments.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Customer</label>
                            <select name="customer_id" required class="cosmic-input w-full px-3 py-2 text-xs">
                                @foreach($modalCustomers ?? [] as $cust)
                                    <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->company_name ?? $cust->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Mitra Ekspedisi (Carrier)</label>
                            <select name="carrier_id" required class="cosmic-input w-full px-3 py-2 text-xs">
                                @foreach($modalCarriers ?? [] as $car)
                                    <option value="{{ $car->id }}">{{ $car->name }} ({{ strtoupper($car->transport_mode) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Asal (Origin Hub)</label>
                            <select name="origin_location_id" required class="cosmic-input w-full px-3 py-2 text-xs">
                                @foreach($modalLocations ?? [] as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }} — {{ $loc->city }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Tujuan (Destination Hub)</label>
                            <select name="destination_location_id" required class="cosmic-input w-full px-3 py-2 text-xs">
                                @foreach(($modalLocations ?? collect())->reverse() as $loc)
                                    <option value="{{ $loc->id }}">{{ $loc->name }} — {{ $loc->city }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Moda Transportasi</label>
                            <select name="transport_mode" required class="cosmic-input w-full px-3 py-2 text-xs">
                                <option value="sea">Kargo Laut (Sea Freight)</option>
                                <option value="road">Kargo Darat (Road Trucking)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Jenis Muatan (Cargo Type)</label>
                            <input type="text" name="cargo_type" required placeholder="e.g. Semiconductor Equipment" class="cosmic-input w-full px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Jadwal Berangkat</label>
                            <input type="datetime-local" name="expected_departure_at" required value="{{ now()->format('Y-m-d\TH:i') }}" class="cosmic-input w-full px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Target Tiba (Expected ETA)</label>
                            <input type="datetime-local" name="expected_arrival_at" required value="{{ now()->addDays(7)->format('Y-m-d\TH:i') }}" class="cosmic-input w-full px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Berat Total (kg)</label>
                            <input type="number" step="0.01" name="total_weight_kg" value="2500" class="cosmic-input w-full px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Volume (CBM)</label>
                            <input type="number" step="0.01" name="total_volume_cbm" value="18.5" class="cosmic-input w-full px-3 py-2 text-xs">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-white/10">
                        <button type="button" onclick="CINTRACE.toggleModal('newShipmentModal', false)" class="px-4 py-2 rounded-xl text-xs font-medium text-slate-300 hover:bg-white/5">Batal</button>
                        <button type="submit" class="btn-cosmic-primary px-5 py-2 rounded-xl text-xs font-semibold text-white">Simpan Pengiriman</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js" crossorigin=""></script>
    <script>
        function toggleSidebar(open) {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        function toggleDropdown(id) {
            const target = document.getElementById(id);
            ['notifDropdown', 'userDropdown'].forEach(elId => {
                if (elId !== id) {
                    document.getElementById(elId)?.classList.add('hidden');
                }
            });
            target?.classList.toggle('hidden');
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('.relative')) {
                document.getElementById('notifDropdown')?.classList.add('hidden');
                document.getElementById('userDropdown')?.classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
