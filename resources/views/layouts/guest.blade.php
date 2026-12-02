<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CargoTrace — Space Visibility')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cosmic-bg min-h-screen text-slate-100 antialiased">
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0" aria-hidden="true">
        <svg class="absolute -right-8 top-12 w-[440px] h-[290px] opacity-80" viewBox="0 0 440 290" fill="none">
            <defs>
                <radialGradient id="guestPlanet" cx="35%" cy="30%" r="70%">
                    <stop offset="0%" stop-color="#c084fc" stop-opacity="0.55"/>
                    <stop offset="50%" stop-color="#7e22ce" stop-opacity="0.38"/>
                    <stop offset="100%" stop-color="#1e1b4b" stop-opacity="0.15"/>
                </radialGradient>
            </defs>
            <ellipse cx="235" cy="145" rx="185" ry="52" transform="rotate(-12 235 145)" stroke="#a855f7" stroke-opacity="0.35" stroke-width="2.2"/>
            <circle cx="235" cy="145" r="76" fill="url(#guestPlanet)"/>
        </svg>
    </div>

    <div class="relative z-10 min-h-screen flex flex-col">
        @yield('content')
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    @stack('scripts')
</body>
</html>
