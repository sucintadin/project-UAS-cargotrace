@extends('layouts.app')

@section('title', 'Peringatan Anomali — CargoTrace')
@section('page_title', 'Peringatan Anomali')

@section('content')
<div class="space-y-4">
    {{-- Quick Filter Strip --}}
    <div class="cosmic-card rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('exceptions.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. shipment, jenis anomali..." class="cosmic-input px-3.5 py-2 text-xs w-64">
            <select name="status" class="cosmic-input px-3 py-2 text-xs">
                <option value="">Semua Status Aktif</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->value }}</option>
                @endforeach
            </select>
            <select name="severity" class="cosmic-input px-3 py-2 text-xs">
                <option value="">Semua Severity</option>
                <option value="HIGH" @selected(request('severity') === 'HIGH')>HIGH</option>
                <option value="MEDIUM" @selected(request('severity') === 'MEDIUM')>MEDIUM</option>
                <option value="LOW" @selected(request('severity') === 'LOW')>LOW</option>
            </select>
            <button type="submit" class="btn-cosmic-primary px-4 py-2 rounded-xl text-xs font-semibold text-white">Filter</button>
            @if(request()->anyFilled(['search', 'status', 'severity']))
                <a href="{{ route('exceptions.index') }}" class="px-3 py-2 rounded-xl bg-white/5 text-xs text-slate-300 hover:text-white">Reset</a>
            @endif
        </form>
        <div class="text-xs text-slate-400">Menampilkan <span class="text-white font-semibold">{{ $exceptions->total() }}</span> insiden</div>
    </div>

    {{-- Exception List Table (Matching Screenshot 2) --}}
    <div class="cosmic-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[920px]">
                <tbody class="divide-y divide-white/10">
                    @forelse($exceptions as $ex)
                        @php
                            $sevColor = match($ex->severity->value) {
                                'HIGH' => 'bg-rose-500/20 border-rose-400/40 text-rose-300',
                                'MEDIUM' => 'bg-amber-500/20 border-amber-400/40 text-amber-300',
                                default => 'bg-sky-500/20 border-sky-400/40 text-sky-300',
                            };
                            $statColor = match($ex->status->value) {
                                'OPEN' => 'bg-rose-500/15 border-rose-400/40 text-rose-300',
                                'INVESTIGATING' => 'bg-amber-500/15 border-amber-400/40 text-amber-300',
                                default => 'bg-emerald-500/15 border-emerald-400/40 text-emerald-300',
                            };
                        @endphp
                        <tr class="hover:bg-white/[0.03] transition">
                            <td class="px-5 py-4 w-48">
                                <a href="{{ route('shipments.show', $ex->shipment) }}" class="text-[13px] font-bold text-white hover:text-cyan-400 transition block">
                                    {{ $ex->shipment->shipment_number }}
                                </a>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $ex->shipment->carrier?->name ?? 'Carrier' }}</div>
                            </td>
                            <td class="px-4 py-4 w-56">
                                <span class="text-[13px] font-bold tracking-wide text-white uppercase">{{ $ex->exception_type->label() }}</span>
                            </td>
                            <td class="px-4 py-4 w-28">
                                <span class="inline-flex px-2.5 py-1 rounded-full border text-[10px] font-bold tracking-wider {{ $sevColor }}">
                                    {{ $ex->severity->value }}
                                </span>
                            </td>
                            <td class="px-4 py-4 w-32">
                                <span class="inline-flex px-2.5 py-1 rounded-full border text-[10px] font-bold tracking-wider {{ $statColor }}">
                                    {{ $ex->status->value }}
                                </span>
                            </td>
                            <td class="px-4 py-4 w-44 font-mono text-xs text-slate-300">
                                {{ $ex->detected_at?->format('Y-m-d H:i') }}
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-300 max-w-md">
                                <div class="truncate" title="{{ $ex->description }}">{{ $ex->description }}</div>
                                @if($ex->resolution_notes)
                                    <div class="text-[11px] text-emerald-400 mt-1">Catatan: {{ $ex->resolution_notes }}</div>
                                @endif
                            </td>
                            @if(auth()->user()->isStaff())
                                <td class="px-4 py-4 text-right whitespace-nowrap">
                                    @if($ex->status->value !== 'RESOLVED')
                                        <form method="POST" action="{{ route('exceptions.update', $ex) }}" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            @if($ex->status->value === 'OPEN')
                                                <input type="hidden" name="status" value="INVESTIGATING">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-amber-500/15 hover:bg-amber-500/30 border border-amber-400/30 text-[11px] font-semibold text-amber-200 transition">Investigasi</button>
                                            @else
                                                <input type="hidden" name="status" value="RESOLVED">
                                                <input type="hidden" name="resolution_notes" value="Cleared by fleet operations.">
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-500/15 hover:bg-emerald-500/30 border border-emerald-400/30 text-[11px] font-semibold text-emerald-200 transition">Selesaikan</button>
                                            @endif
                                        </form>
                                    @else
                                        <span class="text-[11px] text-slate-500">Resolved</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-400">Tidak ada pengecualian / anomali ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($exceptions->hasPages())
            <div class="px-5 py-3 border-t border-white/10">
                {{ $exceptions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
