@extends('layouts.app')

@section('title', $shipment->shipment_number . ' — CargoTrace')
@section('page_title', 'Detail Pengiriman ' . $shipment->shipment_number)

@section('content')
@php
    $steps = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
    $currentIdx = array_search($shipment->current_status->value, $steps, true);
@endphp

<div class="space-y-5">
    {{-- Top Summary & Lifecycle Progress --}}
    <div class="cosmic-card rounded-2xl p-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-white/10">
            <div>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-xl font-extrabold font-mono text-white">{{ $shipment->shipment_number }}</span>
                    <span class="px-3 py-1 rounded-full bg-sky-500/15 border border-sky-400/35 text-xs font-bold text-sky-300">{{ $shipment->current_status->value }}</span>
                    @if($shipment->is_delayed)
                        <span class="px-3 py-1 rounded-full bg-rose-500/20 border border-rose-400/40 text-xs font-bold text-rose-300">DELAYED +{{ $shipment->delay_hours }}h ({{ $shipment->delay_severity->value }})</span>
                    @endif
                </div>
                <p class="text-xs text-slate-400 mt-1.5">
                    {{ $shipment->origin?->name }} ({{ $shipment->origin?->code }}) &rarr; {{ $shipment->destination?->name }} ({{ $shipment->destination?->code }})
                    • Carrier: <strong class="text-slate-200">{{ $shipment->carrier?->name }}</strong>
                    • Customer: <strong class="text-slate-200">{{ $shipment->customer?->company_name ?? $shipment->customer?->name }}</strong>
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('shipments.index') }}" class="px-3.5 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 hover:text-white">&larr; Daftar Muatan</a>
                @if(auth()->user()->isStaff())
                    <a href="{{ route('shipments.edit', $shipment) }}" class="px-3.5 py-2 rounded-xl bg-purple-500/15 border border-purple-400/30 text-xs font-semibold text-purple-200">Edit Data</a>
                @endif
            </div>
        </div>

        {{-- Lifecycle Stepper --}}
        <div class="mt-5 grid grid-cols-5 gap-2">
            @foreach($steps as $idx => $step)
                @php
                    $done = $currentIdx !== false && $idx <= $currentIdx;
                @endphp
                <div class="flex flex-col items-center text-center">
                    <div class="w-full h-1.5 rounded-full {{ $done ? 'bg-gradient-to-r from-cyan-400 to-purple-500' : 'bg-white/10' }}"></div>
                    <span class="mt-2 text-[10px] sm:text-xs font-bold tracking-wider {{ $done ? 'text-cyan-300' : 'text-slate-500' }}">{{ $step }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ETA Rule Evaluation + Route Map --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-5 space-y-5">
            {{-- Deterministic ETA & Delay Rule Card --}}
            <div class="cosmic-card rounded-2xl p-5">
                <h3 class="text-sm font-bold text-white">Evaluasi ETA &amp; Aturan Keterlambatan</h3>
                <div class="mt-3 p-3.5 rounded-xl bg-black/30 border {{ $shipment->is_delayed ? 'border-rose-400/35' : 'border-emerald-400/25' }} text-xs space-y-1.5">
                    <div><span class="text-slate-400">Expected Arrival:</span> <strong class="font-mono text-white">{{ $shipment->expected_arrival_at?->format('Y-m-d H:i') }} UTC</strong></div>
                    <div><span class="text-slate-400">Projected / Actual ETA:</span> <strong class="font-mono text-cyan-300">{{ ($shipment->actual_arrival_at ?? $shipment->estimated_arrival_at)?->format('Y-m-d H:i') }} UTC</strong></div>
                    <div><span class="text-slate-400">Varians Delay:</span> <strong class="{{ $shipment->is_delayed ? 'text-rose-400' : 'text-emerald-400' }}">{{ $shipment->delay_hours }} jam ({{ $shipment->delay_severity->value }})</strong></div>
                    <p class="text-[11px] text-slate-300 pt-1 border-t border-white/10">{{ $shipment->delay_reason }}</p>
                </div>

                <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                    <div class="p-2.5 rounded-xl bg-white/5">
                        <div class="text-[10px] text-slate-400 uppercase">Moda</div>
                        <div class="font-bold text-white uppercase mt-0.5">{{ $shipment->transport_mode }}</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-white/5">
                        <div class="text-[10px] text-slate-400 uppercase">Berat</div>
                        <div class="font-bold text-white mt-0.5">{{ number_format($shipment->total_weight_kg, 0) }} kg</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-white/5">
                        <div class="text-[10px] text-slate-400 uppercase">Volume</div>
                        <div class="font-bold text-white mt-0.5">{{ $shipment->total_volume_cbm }} m&sup3;</div>
                    </div>
                </div>
            </div>

            {{-- Cargo Items --}}
            <div class="cosmic-card rounded-2xl p-5">
                <h3 class="text-sm font-bold text-white mb-3">Detail Barang (Shipment Items)</h3>
                <div class="space-y-2">
                    @forelse($shipment->items as $item)
                        <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-xs flex items-center justify-between gap-3">
                            <div>
                                <div class="font-semibold text-white">{{ $item->description }}</div>
                                <div class="text-[11px] text-slate-400">SKU: {{ $item->sku ?? '-' }} • HS: {{ $item->hs_code ?? '-' }}</div>
                            </div>
                            <div class="text-right font-mono text-cyan-300 font-semibold">
                                {{ $item->quantity }} {{ $item->unit }}
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400">Jenis muatan: {{ $shipment->cargo_type }}</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Leaflet Route & Tracking Points Map --}}
        <div class="lg:col-span-7 cosmic-card rounded-2xl p-5">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-white">Peta Rute &amp; Titik Pelacakan</h3>
                    <p class="text-[11px] text-slate-400">Origin, destination, serta seluruh titik historis tracking event (Zoom hingga level 21)</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-cyan-300 font-medium">{{ $shipment->current_location_name }}</span>
                    <button type="button" onclick="detailMap.flyTo([{{ $shipment->current_latitude ?? $shipment->origin->latitude }}, {{ $shipment->current_longitude ?? $shipment->origin->longitude }}], 19, {duration:1.2})" class="px-2.5 py-1 rounded-lg bg-fuchsia-600/85 hover:bg-fuchsia-500 text-[11px] font-semibold text-white">Zoom Atap (19)</button>
                </div>
            </div>
            <div id="shipmentDetailMap" class="w-full h-[380px] rounded-xl overflow-hidden border border-white/10"></div>
        </div>
    </div>

    {{-- Timeline + Staff Action Forms --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="{{ auth()->user()->isStaff() ? 'lg:col-span-7' : 'lg:col-span-12' }} cosmic-card rounded-2xl p-6">
            <h3 class="text-base font-bold text-white mb-4">Timeline Riwayat Perjalanan</h3>
            <div class="space-y-3">
                @foreach($shipment->trackingEvents->sortByDesc('occurred_at') as $ev)
                    <div class="p-4 rounded-xl bg-white/[0.04] border {{ $ev->is_exception ? 'border-rose-400/45 bg-rose-500/5' : 'border-white/10' }}">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $ev->is_exception ? 'bg-rose-500/20 text-rose-300' : 'bg-cyan-500/20 text-cyan-300' }}">
                                    {{ $ev->event_type }}
                                </span>
                                <span class="text-xs font-semibold text-white">{{ $ev->location_name }}</span>
                            </div>
                            <span class="font-mono text-[11px] text-slate-400">{{ $ev->occurred_at?->format('Y-m-d H:i') }} UTC</span>
                        </div>
                        <p class="text-xs text-slate-300 mt-2">{{ $ev->description }}</p>
                        <div class="text-[10px] text-slate-500 mt-1.5">
                            Status setelah event: <strong class="text-slate-300">{{ $ev->status_after->value }}</strong>
                            @if($ev->creator) • Dicatat oleh {{ $ev->creator->name }} @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        @if(auth()->user()->isStaff())
            <div class="lg:col-span-5 space-y-5">
                {{-- Add Historical Tracking Event Form --}}
                <div class="cosmic-card rounded-2xl p-5">
                    <h3 class="text-sm font-bold text-white mb-1">Tambah Tracking Event</h3>
                    <p class="text-[11px] text-slate-400 mb-3">Event baru bersifat historis dan memvalidasi transisi status serta urutan waktu.</p>

                    @if($shipment->current_status->isTerminal())
                        <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-400/25 text-xs text-amber-200">
                            Pengiriman berstatus terminal (<strong>{{ $shipment->current_status->value }}</strong>) dan tidak dapat dikembalikan ke status awal.
                        </div>
                    @else
                        <form method="POST" action="{{ route('shipments.tracking.store', $shipment) }}" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Status Berikutnya</label>
                                <select name="status_after" required class="cosmic-input w-full px-3 py-2 text-xs">
                                    <option value="{{ $shipment->current_status->value }}">Tetap: {{ $shipment->current_status->value }}</option>
                                    @foreach($allowedTransitions as $next)
                                        <option value="{{ $next->value }}">Transisi &rarr; {{ $next->value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Lokasi / Hub</label>
                                <input type="text" name="location_name" required placeholder="e.g. Suez Canal Transit Checkpoint" class="cosmic-input w-full px-3 py-2 text-xs">
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Latitude (opsional)</label>
                                    <input type="number" step="0.000001" name="latitude" value="{{ $shipment->current_latitude }}" class="cosmic-input w-full px-3 py-2 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Longitude (opsional)</label>
                                    <input type="number" step="0.000001" name="longitude" value="{{ $shipment->current_longitude }}" class="cosmic-input w-full px-3 py-2 text-xs">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Perbarui Proyeksi ETA (opsional)</label>
                                <input type="datetime-local" name="estimated_arrival_at" class="cosmic-input w-full px-3 py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Deskripsi Event</label>
                                <textarea name="description" rows="2" required placeholder="Catatan pergerakan / checkpoint..." class="cosmic-input w-full px-3 py-2 text-xs"></textarea>
                            </div>
                            <button type="submit" class="btn-cosmic-primary w-full py-2 rounded-xl text-xs font-semibold text-white">Simpan Tracking Event</button>
                        </form>
                    @endif
                </div>

                {{-- Report Exception Form --}}
                <div class="cosmic-card rounded-2xl p-5">
                    <h3 class="text-sm font-bold text-rose-300 mb-1">Laporkan Anomali / Exception</h3>
                    <p class="text-[11px] text-slate-400 mb-3">Mencatat insiden dan menghitung ulang dampak ETA pengiriman.</p>
                    <form method="POST" action="{{ route('shipments.exceptions.store', $shipment) }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Jenis Exception</label>
                                <select name="exception_type" required class="cosmic-input w-full px-3 py-2 text-xs">
                                    @foreach(\App\Enums\ExceptionType::cases() as $exType)
                                        <option value="{{ $exType->value }}">{{ $exType->value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Severity</label>
                                <select name="severity" required class="cosmic-input w-full px-3 py-2 text-xs">
                                    <option value="LOW">LOW</option>
                                    <option value="MEDIUM" selected>MEDIUM</option>
                                    <option value="HIGH">HIGH</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Estimasi Tambahan Delay (jam)</label>
                            <input type="number" name="delay_impact_hours" min="0" value="14" class="cosmic-input w-full px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Deskripsi Insiden</label>
                            <textarea name="description" rows="2" required placeholder="Detail kendala operasional..." class="cosmic-input w-full px-3 py-2 text-xs"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2 rounded-xl bg-rose-600 hover:bg-rose-500 text-xs font-semibold text-white transition">Laporkan Exception</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
const detailMap = L.map('shipmentDetailMap', { maxZoom: 21 }).setView([{{ $shipment->current_latitude ?? 0 }}, {{ $shipment->current_longitude ?? 0 }}], 4);
const satLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', { maxNativeZoom: 20, maxZoom: 21, attribution: 'Google Satellite Hybrid HD' });
const streetLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', { maxNativeZoom: 20, maxZoom: 21, attribution: 'Google Peta Perumahan' });
const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxNativeZoom: 19, maxZoom: 21, attribution: '&copy; OpenStreetMap contributors' });
satLayer.addTo(detailMap);
L.control.layers({ 'Google Satelit HD (Zoom 21)': satLayer, 'Google Peta Perumahan': streetLayer, 'OpenStreetMap': osmLayer }).addTo(detailMap);

const originPt = [{{ $shipment->origin->latitude }}, {{ $shipment->origin->longitude }}];
const destPt = [{{ $shipment->destination->latitude }}, {{ $shipment->destination->longitude }}];
const eventPts = @json($shipment->trackingEvents->filter(fn($e) => $e->latitude && $e->longitude)->map(fn($e) => [
    'lat' => $e->latitude,
    'lng' => $e->longitude,
    'title' => $e->event_type,
    'loc' => $e->location_name,
    'time' => $e->occurred_at?->format('Y-m-d H:i'),
    'exc' => $e->is_exception
])->values());

L.polyline([originPt, ...eventPts.map(p => [p.lat, p.lng]), destPt], { color: '#ec4899', weight: 3, dashArray: '6, 6' }).addTo(detailMap);

L.circleMarker(originPt, { radius: 8, color: '#fff', fillColor: '#38bdf8', fillOpacity: 1 }).addTo(detailMap).bindPopup('<b>Origin:</b> {{ $shipment->origin->name }}');
L.circleMarker(destPt, { radius: 8, color: '#fff', fillColor: '#34d399', fillOpacity: 1 }).addTo(detailMap).bindPopup('<b>Destination:</b> {{ $shipment->destination->name }}');

eventPts.forEach(p => {
    L.circleMarker([p.lat, p.lng], {
        radius: 6, color: '#fff', fillColor: p.exc ? '#fb7185' : '#a855f7', fillOpacity: 0.95
    }).addTo(detailMap).bindPopup(`<b>${p.title}</b><br>${p.loc}<br><small>${p.time}</small>`);
});

detailMap.fitBounds([originPt, destPt], { padding: [50, 50] });
</script>
@endpush
