<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CINTRACE — Space Visibility')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="cosmic-bg min-h-screen text-slate-100 antialiased selection:bg-purple-500/30">
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
        <svg class="w-full h-full opacity-100" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <radialGradient id="guestPlanet" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#e9d5ff" stop-opacity="0.82"/>
                    <stop offset="45%" stop-color="#9333ea" stop-opacity="0.62"/>
                    <stop offset="100%" stop-color="#1e1b4b" stop-opacity="0.22"/>
                </radialGradient>
                <radialGradient id="guestPlanetBlue" cx="35%" cy="35%" r="70%">
                    <stop offset="0%" stop-color="#7dd3fc" stop-opacity="0.52"/>
                    <stop offset="55%" stop-color="#2563eb" stop-opacity="0.32"/>
                    <stop offset="100%" stop-color="#0f172a" stop-opacity="0.1"/>
                </radialGradient>
                <linearGradient id="guestRing" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#f9a8d4" stop-opacity="0.18"/>
                    <stop offset="30%" stop-color="#c084fc" stop-opacity="0.72"/>
                    <stop offset="70%" stop-color="#38bdf8" stop-opacity="0.62"/>
                    <stop offset="100%" stop-color="#f472b6" stop-opacity="0.14"/>
                </linearGradient>
            </defs>
            @for ($s = 0; $s < 110; $s++)
                @php
                    $cx = (($s * 197 + 31) % 98) + 1;
                    $cy = (($s * 131 + 17) % 96) + 2;
                    $r = ($s % 5 === 0) ? 2.0 : (($s % 2 === 0) ? 1.2 : 0.9);
                    $op = ($s % 3 === 0) ? 0.92 : 0.55;
                    $dur = 2.0 + ($s % 5) * 0.7;
                    $delay = ($s % 10) * 0.35;
                @endphp
                <circle class="star-twinkle" style="animation-duration: {{ $dur }}s; animation-delay: {{ $delay }}s;" cx="{{ $cx }}%" cy="{{ $cy }}%" r="{{ $r }}" fill="{{ $s % 7 === 0 ? '#a5f3fc' : ($s % 11 === 0 ? '#f9a8d4' : '#f1f5f9') }}" fill-opacity="{{ $op }}"/>
            @endfor
            <circle class="star-twinkle" style="animation-duration: 2.2s;" cx="84%" cy="19%" r="2.6" fill="#ffffff" fill-opacity="0.98"/>
            <circle class="star-twinkle" style="animation-duration: 2.8s; animation-delay: 0.6s;" cx="67%" cy="14%" r="2.2" fill="#c4b5fd" fill-opacity="0.95"/>
            <circle class="star-twinkle" style="animation-duration: 3.1s; animation-delay: 1.2s;" cx="38%" cy="22%" r="2.0" fill="#bae6fd" fill-opacity="0.9"/>
        </svg>

        <div class="shooting-star absolute top-28 right-[34%] w-32 h-[2px] bg-gradient-to-r from-white via-purple-300 to-transparent rounded-full opacity-0"></div>

        <svg class="absolute -right-8 top-12 w-[500px] h-[330px] opacity-95" viewBox="0 0 440 290" fill="none">
            <ellipse cx="235" cy="145" rx="185" ry="52" transform="rotate(-12 235 145)" stroke="url(#guestRing)" stroke-width="2.5"/>
            <ellipse cx="235" cy="145" rx="158" ry="42" transform="rotate(-12 235 145)" stroke="#c084fc" stroke-opacity="0.32" stroke-width="1.2"/>
            <circle cx="235" cy="145" r="76" fill="url(#guestPlanet)"/>
        </svg>

        <svg class="absolute left-8 bottom-8 w-[240px] h-[180px] opacity-75" viewBox="0 0 220 160" fill="none">
            <ellipse cx="110" cy="80" rx="92" ry="26" transform="rotate(14 110 80)" stroke="#38bdf8" stroke-opacity="0.35" stroke-width="1.5"/>
            <circle cx="110" cy="80" r="36" fill="url(#guestPlanetBlue)"/>
        </svg>
    </div>

    <div class="relative z-10 min-h-screen flex flex-col">
        @yield('content')
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @stack('scripts')
</body>
</html>
