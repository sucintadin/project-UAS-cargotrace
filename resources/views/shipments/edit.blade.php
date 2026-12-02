@extends('layouts.app')

@section('title', 'Edit ' . $shipment->shipment_number . ' — CargoTrace')
@section('page_title', 'Edit Pengiriman ' . $shipment->shipment_number)

@section('content')
<div class="max-w-3xl cosmic-card rounded-2xl p-6 space-y-6">
    <form method="POST" action="{{ route('shipments.update', $shipment) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Customer</label>
                <select name="customer_id" class="cosmic-input w-full px-3 py-2 text-xs">
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}" @selected($shipment->customer_id === $cust->id)>{{ $cust->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Mitra Ekspedisi</label>
                <select name="carrier_id" class="cosmic-input w-full px-3 py-2 text-xs">
                    @foreach($carriers as $car)
                        <option value="{{ $car->id }}" @selected($shipment->carrier_id === $car->id)>{{ $car->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Jenis Muatan</label>
                <input type="text" name="cargo_type" value="{{ $shipment->cargo_type }}" class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Moda</label>
                <select name="transport_mode" class="cosmic-input w-full px-3 py-2 text-xs">
                    <option value="sea" @selected($shipment->transport_mode === 'sea')>Sea</option>
                    <option value="road" @selected($shipment->transport_mode === 'road')>Road</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Expected Arrival</label>
                <input type="datetime-local" name="expected_arrival_at" value="{{ $shipment->expected_arrival_at?->format('Y-m-d\TH:i') }}" class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Estimated Arrival (ETA)</label>
                <input type="datetime-local" name="estimated_arrival_at" value="{{ $shipment->estimated_arrival_at?->format('Y-m-d\TH:i') }}" class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
        </div>
        <div class="flex items-center justify-between pt-4 border-t border-white/10">
            <button type="submit" class="btn-cosmic-primary px-5 py-2 rounded-xl text-xs font-semibold text-white">Simpan Perubahan</button>
            <a href="{{ route('shipments.show', $shipment) }}" class="text-xs text-slate-400 hover:text-white">Kembali ke Detail</a>
        </div>
    </form>

    <form method="POST" action="{{ route('shipments.destroy', $shipment) }}" onsubmit="return confirm('Hapus pengiriman ini?')" class="pt-4 border-t border-white/10">
        @csrf
        @method('DELETE')
        <button type="submit" class="px-4 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-400/30 text-xs font-semibold text-rose-300">Hapus Pengiriman</button>
    </form>
</div>
@endsection
