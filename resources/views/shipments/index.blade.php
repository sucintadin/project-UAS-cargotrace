@extends('layouts.app')

@section('title', 'Manajemen Muatan — CargoTrace')
@section('page_title', 'Manajemen Muatan')

@section('content')
<div class="space-y-5">
    {{-- Search & Filter Panel (PPT Slide 10) --}}
    <div class="cosmic-card rounded-2xl p-5">
        <form method="GET" action="{{ route('shipments.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-3 items-end">
            <div class="xl:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Cari Resi / Cargo</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="SHP-2026-..., referensi, muatan..." class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Status</label>
                <select name="status" class="cosmic-input w-full px-3 py-2 text-xs">
                    <option value="">Semua Status</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->value }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Carrier</label>
                <select name="carrier_id" class="cosmic-input w-full px-3 py-2 text-xs">
                    <option value="">Semua Carrier</option>
                    @foreach($carriers as $car)
                        <option value="{{ $car->id }}" @selected(request('carrier_id') == $car->id)>{{ $car->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Moda</label>
                <select name="mode" class="cosmic-input w-full px-3 py-2 text-xs">
                    <option value="">Semua Moda</option>
                    <option value="sea" @selected(request('mode') === 'sea')>Laut (Sea)</option>
                    <option value="road" @selected(request('mode') === 'road')>Darat (Road)</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-400 uppercase mb-1">Filter Delay</label>
                <select name="delayed" class="cosmic-input w-full px-3 py-2 text-xs">
                    <option value="">Semua</option>
                    <option value="1" @selected(request('delayed') === '1')>Hanya Terlambat</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="btn-cosmic-primary flex-1 py-2 rounded-xl text-xs font-semibold text-white">Terapkan</button>
                <a href="{{ route('shipments.index') }}" class="px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 hover:text-white">Reset</a>
            </div>
        </form>
    </div>

    {{-- Shipments Table --}}
    <div class="cosmic-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[980px]">
                <thead>
                    <tr class="border-b border-white/10 text-[11px] font-bold tracking-wider text-slate-400 uppercase bg-white/[0.02]">
                        <th class="px-5 py-3.5">No. Shipment</th>
                        <th class="px-4 py-3.5">Customer &amp; Muatan</th>
                        <th class="px-4 py-3.5">Rute (Origin &rarr; Dest)</th>
                        <th class="px-4 py-3.5">Carrier / Moda</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Target ETA &amp; Delay</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10 text-xs">
                    @forelse($shipments as $s)
                        @php
                            $statusClass = match($s->current_status->value) {
                                'DELIVERED' => 'bg-emerald-500/15 border-emerald-400/35 text-emerald-300',
                                'IN_TRANSIT' => 'bg-sky-500/15 border-sky-400/35 text-sky-300',
                                'CANCELLED' => 'bg-rose-500/15 border-rose-400/35 text-rose-300',
                                default => 'bg-purple-500/15 border-purple-400/35 text-purple-200',
                            };
                        @endphp
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-5 py-4">
                                <a href="{{ route('shipments.show', $s) }}" class="font-bold font-mono text-white hover:text-cyan-400 transition">
                                    {{ $s->shipment_number }}
                                </a>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $s->reference_code ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-semibold text-white">{{ $s->cargo_type }}</div>
                                <div class="text-[11px] text-cyan-200 mt-0.5">Dari: {{ $s->shipper_company ?? $s->customer?->company_name ?? $s->customer?->name }}</div>
                                <div class="text-[11px] text-emerald-300">Tujuan: {{ $s->consignee_company ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-slate-200 font-medium">{{ $s->origin?->city }} ({{ $s->origin?->country }}) &rarr; {{ $s->destination?->city }} ({{ $s->destination?->country }})</div>
                                <div class="text-[11px] text-pink-200/90 mt-0.5 truncate max-w-[240px]" title="{{ $s->route_corridor }}">{{ $s->route_corridor ?? $s->current_location_name }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-slate-200 font-medium">{{ $s->carrier?->name }}</div>
                                <div class="text-[11px] text-slate-400 truncate max-w-[180px]">{{ $s->vessel_or_fleet_name ?? '-' }}</div>
                                <div class="text-[11px] {{ $s->transport_mode === 'sea' ? 'text-cyan-400' : 'text-emerald-400' }} uppercase font-semibold mt-0.5">{{ $s->transport_mode === 'sea' ? 'JALUR LAUT (KAPAL)' : 'JALUR DARAT (TRUK)' }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full border text-[10px] font-bold tracking-wider {{ $statusClass }}">
                                    {{ $s->current_status->value }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-mono text-slate-200">{{ $s->expected_arrival_at?->format('Y-m-d H:i') }}</div>
                                @if($s->is_delayed)
                                    <div class="text-[11px] text-rose-400 font-semibold mt-0.5">Terlambat +{{ $s->delay_hours }}h ({{ $s->delay_severity->value }})</div>
                                @else
                                    <div class="text-[11px] text-emerald-400 mt-0.5">Sesuai Jadwal</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('shipments.show', $s) }}" class="px-3 py-1.5 rounded-lg bg-sky-500/15 hover:bg-sky-500/25 border border-sky-400/30 text-sky-300 font-semibold transition">Detail</a>
                                @if(auth()->user()->isStaff())
                                    <a href="{{ route('shipments.edit', $s) }}" class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-slate-200 font-semibold transition">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">Tidak ada pengiriman yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($shipments->hasPages())
            <div class="px-5 py-3.5 border-t border-white/10">
                {{ $shipments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
