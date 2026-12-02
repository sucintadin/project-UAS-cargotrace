@extends('layouts.app')

@section('title', 'Valuta & Devisa — CargoTrace')
@section('page_title', 'Valuta & Devisa')

@section('content')
<div class="space-y-5">
    <div class="cosmic-card rounded-2xl p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="px-3 py-1 rounded-full bg-purple-500/15 border border-purple-400/30 text-[11px] font-bold text-purple-300 uppercase">FREIGHT FX INTELIJEN</span>
            <h2 class="text-xl font-bold text-white mt-2">Kurs Valuta &amp; Kalkulator Biaya Kepabeanan</h2>
            <p class="text-xs text-slate-400 mt-1">Sumber: {{ $fx['source'] === 'frankfurter_live' ? 'Frankfurter Live ECB Feed' : 'Referensi Terakhir (Offline Fallback)' }} • Tanggal: {{ $fx['date'] }}</p>
        </div>
        <form method="GET" action="{{ route('intelligence.currency') }}" class="flex items-center gap-2">
            <select name="base" class="cosmic-input px-3 py-2 text-xs">
                @foreach(['USD', 'EUR', 'SGD', 'IDR'] as $curr)
                    <option value="{{ $curr }}" @selected($fx['base'] === $curr)>Base: {{ $curr }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-cosmic-primary px-4 py-2 rounded-xl text-xs font-semibold text-white">Perbarui Kurs</button>
        </form>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
        @foreach($fx['rates'] as $code => $rate)
            <div class="cosmic-card rounded-2xl p-4">
                <div class="text-xs font-bold text-cyan-400">1 {{ $fx['base'] }} &rarr; {{ $code }}</div>
                <div class="text-lg font-extrabold text-white mt-2 font-mono">{{ number_format($rate, $rate > 100 ? 0 : 4) }}</div>
            </div>
        @endforeach
    </div>

    <div class="cosmic-card rounded-2xl p-6">
        <h3 class="text-sm font-bold text-white mb-4">Kalkulator Nilai Deklarasi Kargo</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs text-slate-300 mb-1.5">Nominal ({{ $fx['base'] }})</label>
                <input id="fxAmount" type="number" value="10000" oninput="calcFx()" class="cosmic-input w-full px-3.5 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs text-slate-300 mb-1.5">Mata Uang Tujuan</label>
                <select id="fxTarget" onchange="calcFx()" class="cosmic-input w-full px-3.5 py-2 text-sm">
                    @foreach($fx['rates'] as $code => $rate)
                        <option value="{{ $rate }}" data-code="{{ $code }}">{{ $code }}</option>
                    @endforeach
                </select>
            </div>
            <div class="p-3 rounded-xl bg-black/30 border border-white/10">
                <div class="text-[11px] text-slate-400">Hasil Konversi</div>
                <div id="fxResult" class="text-xl font-extrabold text-emerald-400 font-mono mt-0.5">-</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function calcFx() {
    const amt = parseFloat(document.getElementById('fxAmount').value) || 0;
    const sel = document.getElementById('fxTarget');
    const rate = parseFloat(sel.value) || 1;
    const code = sel.options[sel.selectedIndex].dataset.code;
    document.getElementById('fxResult').textContent = (amt * rate).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' ' + code;
}
calcFx();
</script>
@endpush
