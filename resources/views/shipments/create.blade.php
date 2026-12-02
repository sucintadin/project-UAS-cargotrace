@extends('layouts.app')

@section('title', 'Buat Pengiriman Baru — CargoTrace')
@section('page_title', 'Buat Pengiriman Baru')

@section('content')
<div class="max-w-3xl cosmic-card rounded-2xl p-6">
    <form method="POST" action="{{ route('shipments.store') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Customer</label>
                <select name="customer_id" required class="cosmic-input w-full px-3 py-2 text-xs">
                    @foreach($customers as $cust)
                        <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->company_name ?? $cust->email }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Mitra Ekspedisi</label>
                <select name="carrier_id" required class="cosmic-input w-full px-3 py-2 text-xs">
                    @foreach($carriers as $car)
                        <option value="{{ $car->id }}">{{ $car->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Origin</label>
                <select name="origin_location_id" required class="cosmic-input w-full px-3 py-2 text-xs">
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->name }} — {{ $loc->city }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Destination</label>
                <select name="destination_location_id" required class="cosmic-input w-full px-3 py-2 text-xs">
                    @foreach($locations->reverse() as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->name }} — {{ $loc->city }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Moda</label>
                <select name="transport_mode" required class="cosmic-input w-full px-3 py-2 text-xs">
                    <option value="sea">Sea</option>
                    <option value="road">Road</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Cargo Type</label>
                <input type="text" name="cargo_type" required class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Expected Departure</label>
                <input type="datetime-local" name="expected_departure_at" required value="{{ now()->format('Y-m-d\TH:i') }}" class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Expected Arrival</label>
                <input type="datetime-local" name="expected_arrival_at" required value="{{ now()->addDays(7)->format('Y-m-d\TH:i') }}" class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-white/10">
            <a href="{{ route('shipments.index') }}" class="px-4 py-2 rounded-xl bg-white/5 text-xs text-slate-300">Batal</a>
            <button type="submit" class="btn-cosmic-primary px-5 py-2 rounded-xl text-xs font-semibold text-white">Simpan</button>
        </div>
    </form>
</div>
@endsection
