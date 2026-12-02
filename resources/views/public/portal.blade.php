@extends('layouts.guest')

@section('title', 'Portal Publik Pelacakan — CargoTrace')

@section('content')
<div class="max-w-5xl w-full mx-auto px-4 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-fuchsia-500 via-purple-500 to-cyan-500 flex items-center justify-center shadow-[0_0_20px_rgba(168,85,247,0.4)]">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17l1.5-5h15l1.5 5M5 12V7a2 2 0 012-2h10a2 2 0 012 2v5"/></svg>
            </div>
            <div>
                <div class="text-lg font-bold text-white leading-none">CargoTrace</div>
                <div class="text-[10px] tracking-[0.2em] text-purple-300/80 uppercase mt-1">PORTAL PELACAKAN PUBLIK</div>
            </div>
        </div>
        @auth
            <a href="{{ route('dashboard') }}" class="btn-cosmic-primary px-4 py-2 rounded-xl text-xs font-semibold text-white">&larr; Kembali ke Radar Orbit</a>
        @else
            <a href="{{ route('login') }}" class="btn-cosmic-primary px-4 py-2 rounded-xl text-xs font-semibold text-white">Masuk Command Center</a>
        @endauth
    </div>

    <div class="cosmic-card rounded-2xl p-6">
        <h1 class="text-xl font-bold text-white">Lacak Nomor Resi / Shipment</h1>
        <p class="text-xs text-slate-400 mt-1">Masukkan nomor pengiriman untuk melihat status terkini, rute peta, dan kronologi perjalanan.</p>

        <form method="GET" action="{{ route('public.portal') }}" class="mt-4 flex flex-col sm:flex-row gap-3">
            <input type="text" name="tracking_number" value="{{ $queryNumber }}" placeholder="Contoh: SHP-2026-001284" class="cosmic-input flex-1 px-4 py-2.5 text-sm font-mono">
            <button type="submit" class="btn-cosmic-magenta px-6 py-2.5 rounded-xl text-xs font-bold text-white">Lacak Pengiriman</button>
        </form>

        @if(!empty($sampleNumbers))
            <div class="mt-3 flex flex-wrap items-center gap-2 text-xs">
                <span class="text-slate-400">Contoh resi:</span>
                @foreach($sampleNumbers as $sample)
                    <a href="{{ route('public.portal', ['tracking_number' => $sample]) }}" class="px-2.5 py-1 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 font-mono text-cyan-300">{{ $sample }}</a>
                @endforeach
            </div>
        @endif
    </div>

    @if($queryNumber !== '' && ! $shipment)
        <div class="cosmic-card rounded-2xl p-6 text-center text-sm text-rose-300">
            Pengiriman dengan nomor <span class="font-mono font-bold text-white">{{ $queryNumber }}</span> tidak ditemukan.
        </div>
    @elseif($shipment)
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <div class="lg:col-span-5 cosmic-card rounded-2xl p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-xs text-slate-400">Shipment Number</div>
                        <div class="text-lg font-bold font-mono text-white">{{ $shipment->shipment_number }}</div>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-sky-500/20 border border-sky-400/30 text-xs font-bold text-sky-300">{{ $shipment->current_status->value }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-black/30 border border-white/5 text-xs space-y-1.5">
                    <div><span class="text-slate-400">Rute:</span> <strong class="text-white">{{ $shipment->origin?->city }} &rarr; {{ $shipment->destination?->city }}</strong></div>
                    <div><span class="text-slate-400">Mitra Ekspedisi:</span> <strong class="text-cyan-300">{{ $shipment->carrier?->name }}</strong></div>
                    <div><span class="text-slate-400">Lokasi Terkini:</span> <strong class="text-white">{{ $shipment->current_location_name }}</strong></div>
                    <div><span class="text-slate-400">Target ETA:</span> <strong class="text-slate-200">{{ $shipment->expected_arrival_at?->format('d M Y H:i') }} UTC</strong></div>
                    @if($shipment->is_delayed)
                        <div class="text-amber-300 font-semibold">Terlambat +{{ $shipment->delay_hours }} jam ({{ $shipment->delay_severity->value }})</div>
                    @endif
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Timeline Perjalanan</h3>
                    <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                        @foreach($shipment->trackingEvents->sortByDesc('occurred_at') as $ev)
                            <div class="p-3 rounded-xl bg-white/5 border {{ $ev->is_exception ? 'border-rose-400/40' : 'border-white/10' }} text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold {{ $ev->is_exception ? 'text-rose-300' : 'text-cyan-300' }}">{{ $ev->event_type }}</span>
                                    <span class="font-mono text-[11px] text-slate-400">{{ $ev->occurred_at?->format('Y-m-d H:i') }}</span>
                                </div>
                                <div class="text-white font-medium mt-1">{{ $ev->location_name }}</div>
                                <div class="text-slate-300 mt-0.5">{{ $ev->description }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 cosmic-card rounded-2xl p-5">
                <h3 class="text-sm font-bold text-white mb-3">Peta Rute &amp; Posisi Terkini</h3>
                <div id="publicRouteMap" class="w-full h-[420px] rounded-xl overflow-hidden border border-white/10"></div>
            </div>
        </div>
    @endif
</div>
@endsection

@if($shipment)
@push('scripts')
<script>
const map = L.map('publicRouteMap').setView([{{ $shipment->current_latitude ?? 0 }}, {{ $shipment->current_longitude ?? 0 }}], 4);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19, attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);
const pts = [
    [{{ $shipment->origin->latitude }}, {{ $shipment->origin->longitude }}],
    [{{ $shipment->current_latitude ?? $shipment->origin->latitude }}, {{ $shipment->current_longitude ?? $shipment->origin->longitude }}],
    [{{ $shipment->destination->latitude }}, {{ $shipment->destination->longitude }}]
];
L.polyline(pts, { color: '#ec4899', weight: 3, dashArray: '6, 6' }).addTo(map);
L.marker(pts[0]).addTo(map).bindPopup('Origin: {{ $shipment->origin->name }}');
L.marker(pts[1]).addTo(map).bindPopup('Current: {{ $shipment->current_location_name }}').openPopup();
L.marker(pts[2]).addTo(map).bindPopup('Destination: {{ $shipment->destination->name }}');
map.fitBounds(pts, { padding: [40, 40] });
</script>
@endpush
@endif
