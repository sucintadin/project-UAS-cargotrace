@extends('layouts.app')

@section('title', 'Mitra Ekspedisi — CargoTrace')
@section('page_title', 'Mitra Ekspedisi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="{{ auth()->user()->isAdmin() ? 'lg:col-span-8' : 'lg:col-span-12' }} grid grid-cols-1 md:grid-cols-2 gap-4 content-start">
        @foreach($carriers as $carrier)
            <div class="cosmic-card cosmic-card-hover rounded-2xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-md bg-purple-500/20 border border-purple-400/30 text-[10px] font-bold text-purple-200 font-mono">{{ $carrier->code }}</span>
                            <h3 class="text-base font-bold text-white mt-2">{{ $carrier->name }}</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-cyan-500/15 border border-cyan-400/30 text-[10px] font-bold text-cyan-300 uppercase">{{ $carrier->transport_mode }}</span>
                    </div>
                    <div class="mt-3 text-xs text-slate-300 space-y-1">
                        <div>Email: {{ $carrier->contact_email ?? '-' }}</div>
                        <div>Telp: {{ $carrier->contact_phone ?? '-' }}</div>
                        <div>Target SLA: <strong class="text-emerald-400">{{ $carrier->on_time_target_pct }}%</strong></div>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                    <span class="text-slate-400">{{ $carrier->shipments_count }} pengiriman tercatat</span>
                    @if(auth()->user()->isAdmin() && $carrier->shipments_count === 0)
                        <form method="POST" action="{{ route('carriers.destroy', $carrier) }}" onsubmit="return confirm('Hapus mitra ekspedisi?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:underline font-semibold">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    @if(auth()->user()->isAdmin())
        <div class="lg:col-span-4 cosmic-card rounded-2xl p-5 h-fit">
            <h3 class="text-sm font-bold text-white mb-3">Tambah Mitra Ekspedisi</h3>
            <form method="POST" action="{{ route('carriers.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Nama Carrier</label>
                    <input type="text" name="name" required class="cosmic-input w-full px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-300 mb-1">Kode</label>
                        <input type="text" name="code" required placeholder="e.g. MSK" class="cosmic-input w-full px-3 py-2 text-xs uppercase">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-300 mb-1">Moda</label>
                        <select name="transport_mode" required class="cosmic-input w-full px-3 py-2 text-xs">
                            <option value="sea">Sea</option>
                            <option value="road">Road</option>
                            <option value="multimodal">Multimodal</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Email Kontak</label>
                    <input type="email" name="contact_email" class="cosmic-input w-full px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Target SLA (%)</label>
                    <input type="number" step="0.1" name="on_time_target_pct" value="92.0" class="cosmic-input w-full px-3 py-2 text-xs">
                </div>
                <button type="submit" class="btn-cosmic-primary w-full py-2 rounded-xl text-xs font-semibold text-white">Simpan Mitra</button>
            </form>
        </div>
    @endif
</div>
@endsection
