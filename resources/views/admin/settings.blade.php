@extends('layouts.app')

@section('title', 'Konfigurasi SLA — CargoTrace')
@section('page_title', 'Konfigurasi SLA & Threshold')

@section('content')
<div class="max-w-2xl cosmic-card rounded-2xl p-6 space-y-5">
    <div>
        <h2 class="text-base font-bold text-white">Parameter Kelompok &amp; Aturan Delay Deterministik</h2>
        <p class="text-xs text-slate-400 mt-1">Mengubah threshold keterlambatan akan mengevaluasi ulang seluruh status delay pengiriman secara otomatis.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Skenario Kelompok Aktif</label>
            <input type="text" name="group_scenario_name" value="{{ $groupScenario }}" required class="cosmic-input w-full px-3.5 py-2.5 text-xs">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-300 mb-1.5">Batas Toleransi Delay (Jam)</label>
            <input type="number" step="0.5" min="0" max="240" name="delay_threshold_hours" value="{{ $delayThreshold }}" required class="cosmic-input w-full px-3.5 py-2.5 text-sm font-mono">
            <p class="text-[11px] text-slate-400 mt-1.5">Rule Severity: 0–6 jam = LOW, &gt;6–24 jam = MEDIUM, &gt;24 jam = HIGH. Pengiriman dengan keterlambatan di atas threshold ini akan ditandai <strong class="text-rose-300">DELAYED</strong>.</p>
        </div>
        <button type="submit" class="btn-cosmic-primary px-5 py-2.5 rounded-xl text-xs font-semibold text-white">Simpan &amp; Hitung Ulang ETA</button>
    </form>
</div>
@endsection
