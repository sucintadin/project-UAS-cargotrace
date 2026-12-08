@extends('layouts.app')

@section('title', 'Valuta & Devisa Dunia — CargoTrace')
@section('page_title', 'Valuta & Devisa')

@section('content')
@php
    $metaMap = $fx['meta'] ?? [];
    $allCodes = array_unique(array_merge([$fx['base']], array_keys($fx['rates']), array_keys($metaMap)));
    $sourceLabel = match ($fx['source'] ?? 'fallback_reference') {
        'open_er_api_live' => 'Open ExchangeRate Global Live Feed (160+ Mata Uang)',
        'frankfurter_live' => 'Frankfurter Live ECB + Cross-Rate Global Feed',
        default => 'Referensi Global Terakhir (Offline Fallback)',
    };
@endphp

<div class="space-y-5">
    {{-- Top Header & Base Currency Selector --}}
    <div class="cosmic-card rounded-2xl p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-3 py-1 rounded-full bg-purple-500/15 border border-purple-400/30 text-[11px] font-bold text-purple-300 uppercase">FREIGHT FX INTELIJEN GLOBAL</span>
                <span class="px-2.5 py-1 rounded-full bg-cyan-500/15 border border-cyan-400/30 text-[11px] font-semibold text-cyan-200">{{ count($fx['rates']) }} Mata Uang Dunia</span>
            </div>
            <h2 class="text-xl font-bold text-white mt-2">Kurs Valuta Seluruh Dunia &amp; Kalkulator Kepabeanan</h2>
            <p class="text-xs text-slate-400 mt-1">Sumber: {{ $sourceLabel }} • Tanggal: {{ $fx['date'] }}</p>
        </div>

        <form method="GET" action="{{ route('intelligence.currency') }}" class="flex flex-wrap items-center gap-2">
            <select name="base" class="cosmic-input px-3 py-2 text-xs max-w-[260px]">
                @foreach($allCodes as $curr)
                    @php
                        $cInfo = $metaMap[$curr] ?? null;
                        $cDesc = $cInfo ? "{$curr} — {$cInfo['name']} ({$cInfo['country']})" : $curr;
                    @endphp
                    <option value="{{ $curr }}" @selected($fx['base'] === $curr)>Base: {{ $cDesc }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-cosmic-primary px-4 py-2 rounded-xl text-xs font-semibold text-white shrink-0">Perbarui Kurs</button>
        </form>
    </div>

    {{-- Interactive Multi-Currency Calculator --}}
    <div class="cosmic-card rounded-2xl p-6">
        <h3 class="text-sm font-bold text-white mb-4">Kalkulator Nilai Deklarasi Kargo Antar Negara</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs text-slate-300 mb-1.5">Nominal ({{ $fx['base'] }})</label>
                <input id="fxAmount" type="number" step="any" value="10000" oninput="calcFx()" class="cosmic-input w-full px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs text-slate-300 mb-1.5">Mata Uang Negara Tujuan ({{ count($fx['rates']) }} Pilihan)</label>
                <select id="fxTarget" onchange="calcFx()" class="cosmic-input w-full px-3.5 py-2.5 text-sm">
                    @foreach($fx['rates'] as $code => $rate)
                        @php
                            $tInfo = $metaMap[$code] ?? null;
                            $tLabel = $tInfo ? "{$code} — {$tInfo['name']} ({$tInfo['country']})" : $code;
                            $isDefaultTarget = ($fx['base'] !== 'IDR' && $code === 'IDR') || ($fx['base'] === 'IDR' && $code === 'USD');
                        @endphp
                        <option value="{{ $rate }}" data-code="{{ $code }}" @selected($isDefaultTarget)>{{ $tLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="p-3 rounded-xl bg-black/30 border border-white/10">
                <div class="text-[11px] text-slate-400">Hasil Konversi</div>
                <div id="fxResult" class="text-xl font-extrabold text-emerald-400 font-mono mt-0.5">-</div>
            </div>
        </div>
    </div>

    {{-- Search Bar + All World Currency Cards --}}
    <div class="cosmic-card rounded-2xl p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold text-white">Daftar Kurs Mata Uang Dunia (Base: 1 {{ $fx['base'] }})</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Klik kartu mata uang manapun untuk langsung memilihnya di kalkulator konversi di atas.</p>
            </div>
            <div class="relative w-full sm:w-80">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                <input id="fxSearchInput" type="text" oninput="filterCurrencies()" placeholder="Cari negara atau kode (mis. IDR, Riyal, Won, Euro, Brasil)..." class="cosmic-input w-full pl-9 pr-3 py-2 text-xs">
            </div>
        </div>

        <div id="fxGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($fx['rates'] as $code => $rate)
                @php
                    $info = $metaMap[$code] ?? ['name' => $code, 'country' => 'Internasional'];
                    $searchText = strtolower($code.' '.$info['name'].' '.$info['country']);
                    $decimals = $rate >= 100 ? 0 : ($rate >= 1 ? 4 : 6);
                @endphp
                <button type="button"
                        onclick="selectTargetCurrency('{{ $code }}')"
                        data-fx-card
                        data-search="{{ $searchText }}"
                        class="text-left cosmic-card cosmic-card-hover rounded-2xl p-3.5 hover:border-cyan-400/50 transition">
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-xs font-bold text-cyan-400">1 {{ $fx['base'] }} &rarr; {{ $code }}</span>
                    </div>
                    <div class="text-base font-extrabold text-white mt-1.5 font-mono truncate">{{ number_format($rate, $decimals) }}</div>
                    <div class="text-[11px] text-slate-300 font-medium truncate mt-1">{{ $info['country'] }}</div>
                    <div class="text-[10px] text-slate-400 truncate">{{ $info['name'] }}</div>
                </button>
            @endforeach
        </div>

        <div id="fxEmptyState" class="hidden py-6 text-center text-xs text-slate-400">
            Tidak ada mata uang yang cocok dengan pencarian Anda.
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function calcFx() {
    const amt = parseFloat(document.getElementById('fxAmount').value) || 0;
    const sel = document.getElementById('fxTarget');
    if (!sel || sel.selectedIndex < 0) return;
    const rate = parseFloat(sel.value) || 1;
    const code = sel.options[sel.selectedIndex].dataset.code;
    document.getElementById('fxResult').textContent = (amt * rate).toLocaleString('id-ID', { maximumFractionDigits: 4 }) + ' ' + code;
}

function selectTargetCurrency(code) {
    const sel = document.getElementById('fxTarget');
    for (let i = 0; i < sel.options.length; i++) {
        if (sel.options[i].dataset.code === code) {
            sel.selectedIndex = i;
            calcFx();
            sel.scrollIntoView({ behavior: 'smooth', block: 'center' });
            break;
        }
    }
}

function filterCurrencies() {
    const q = (document.getElementById('fxSearchInput').value || '').trim().toLowerCase();
    const cards = document.querySelectorAll('[data-fx-card]');
    let visible = 0;
    cards.forEach(card => {
        const hay = card.dataset.search || '';
        const match = q === '' || hay.includes(q);
        card.classList.toggle('hidden', !match);
        if (match) visible++;
    });
    document.getElementById('fxEmptyState').classList.toggle('hidden', visible > 0);
}

calcFx();
</script>
@endpush
