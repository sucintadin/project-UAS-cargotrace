@extends('layouts.app')

@section('title', 'Pelabuhan & Hub — CargoTrace')
@section('page_title', 'Pelabuhan & Hub')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="{{ auth()->user()->isAdmin() ? 'lg:col-span-8' : 'lg:col-span-12' }} cosmic-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/10 text-[11px] font-bold tracking-wider text-slate-400 uppercase bg-white/[0.02]">
                        <th class="px-5 py-3.5">Kode &amp; Nama Hub</th>
                        <th class="px-4 py-3.5">Kota / Negara</th>
                        <th class="px-4 py-3.5">Tipe</th>
                        <th class="px-4 py-3.5">Koordinat</th>
                        <th class="px-4 py-3.5">Cuaca</th>
                        @if(auth()->user()->isAdmin())
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach($locations as $loc)
                        <tr class="hover:bg-white/[0.03]">
                            <td class="px-5 py-3.5">
                                <span class="font-mono font-bold text-cyan-400">{{ $loc->code }}</span>
                                <div class="font-semibold text-white mt-0.5">{{ $loc->name }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-slate-300">{{ $loc->city }}, {{ $loc->country }}</td>
                            <td class="px-4 py-3.5 uppercase text-[11px] text-purple-300 font-semibold">{{ str_replace('_', ' ', $loc->type) }}</td>
                            <td class="px-4 py-3.5 font-mono text-[11px] text-slate-300">{{ $loc->latitude }}, {{ $loc->longitude }}</td>
                            <td class="px-4 py-3.5">
                                @if($loc->is_monitored)
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 text-[10px] font-bold">MONITORED</span>
                                @else
                                    <span class="text-slate-500 text-[11px]">-</span>
                                @endif
                            </td>
                            @if(auth()->user()->isAdmin())
                                <td class="px-5 py-3.5 text-right">
                                    <form method="POST" action="{{ route('locations.destroy', $loc) }}" onsubmit="return confirm('Hapus lokasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if(auth()->user()->isAdmin())
        <div class="lg:col-span-4 cosmic-card rounded-2xl p-5 h-fit space-y-4">
            <div>
                <h3 class="text-sm font-bold text-white">Tambah Pelabuhan / Hub Baru</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Gunakan Geocoding API OpenStreetMap untuk mengisi koordinat otomatis.</p>
            </div>

            <div class="p-3 rounded-xl bg-white/5 border border-white/10 space-y-2">
                <label class="block text-[11px] font-semibold text-cyan-300">Cari Koordinat via Geocoding API</label>
                <div class="flex gap-2">
                    <input id="geocodeQuery" type="text" placeholder="e.g. Port of Makassar" class="cosmic-input flex-1 px-3 py-1.5 text-xs">
                    <button type="button" onclick="lookupGeocode()" class="px-3 py-1.5 rounded-xl bg-cyan-500/20 border border-cyan-400/30 text-xs font-semibold text-cyan-200">Cari</button>
                </div>
                <div id="geocodeStatus" class="text-[11px] text-slate-400"></div>
            </div>

            <form method="POST" action="{{ route('locations.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-300 mb-1">Nama Lokasi</label>
                        <input id="locName" type="text" name="name" required class="cosmic-input w-full px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-300 mb-1">Kode</label>
                        <input type="text" name="code" required placeholder="IDMAK" class="cosmic-input w-full px-3 py-2 text-xs uppercase">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-300 mb-1">Kota</label>
                        <input id="locCity" type="text" name="city" required class="cosmic-input w-full px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-300 mb-1">Negara</label>
                        <input id="locCountry" type="text" name="country" required class="cosmic-input w-full px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Tipe Hub</label>
                    <select name="type" required class="cosmic-input w-full px-3 py-2 text-xs">
                        <option value="sea_port">Sea Port</option>
                        <option value="inland_hub">Inland Hub</option>
                        <option value="warehouse">Warehouse</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-300 mb-1">Latitude</label>
                        <input id="locLat" type="number" step="0.000001" name="latitude" required class="cosmic-input w-full px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-300 mb-1">Longitude</label>
                        <input id="locLng" type="number" step="0.000001" name="longitude" required class="cosmic-input w-full px-3 py-2 text-xs">
                    </div>
                </div>
                <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                    <input type="checkbox" name="is_monitored" value="1" class="rounded bg-white/10 border-white/20">
                    <span>Pantau di Radar Kondisi Maritim</span>
                </label>
                <button type="submit" class="btn-cosmic-primary w-full py-2 rounded-xl text-xs font-semibold text-white">Simpan Lokasi</button>
            </form>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
async function lookupGeocode() {
    const q = document.getElementById('geocodeQuery').value.trim();
    const status = document.getElementById('geocodeStatus');
    if (!q) return;
    status.textContent = 'Menghubungi Nominatim OpenStreetMap...';
    try {
        const res = await fetch(`{{ route('locations.geocode') }}?q=${encodeURIComponent(q)}`);
        const data = await res.json();
        if (data.ok && data.results.length > 0) {
            const first = data.results[0];
            document.getElementById('locName').value = q;
            document.getElementById('locCity').value = first.city || q;
            document.getElementById('locCountry').value = first.country || '';
            document.getElementById('locLat').value = first.latitude;
            document.getElementById('locLng').value = first.longitude;
            status.textContent = `Ditemukan: ${first.display_name}`;
        } else {
            status.textContent = data.error || 'Koordinat tidak ditemukan.';
        }
    } catch (e) {
        status.textContent = 'Gagal menghubungi layanan geocoding.';
    }
}
</script>
@endpush
