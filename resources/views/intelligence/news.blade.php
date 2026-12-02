@extends('layouts.app')

@section('title', 'Warta Supply Chain — CargoTrace')
@section('page_title', 'Warta Supply Chain')

@section('content')
<div class="space-y-5">
    <div class="cosmic-card rounded-2xl p-6">
        <span class="px-3 py-1 rounded-full bg-sky-500/15 border border-sky-400/30 text-[11px] font-bold text-sky-300 uppercase">OPERATIONAL ADVISORIES</span>
        <h2 class="text-xl font-bold text-white mt-2">Warta &amp; Buletin Rantai Pasok Global</h2>
        <p class="text-xs text-slate-400 mt-1">Ringkasan kondisi koridor maritim, kepabeanan, dan gangguan cuaca utama.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @foreach($bulletins as $item)
            <div class="cosmic-card cosmic-card-hover rounded-2xl p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold tracking-wider text-cyan-400 uppercase">{{ $item['category'] }}</span>
                        <span class="text-[11px] text-slate-400">{{ $item['time'] }}</span>
                    </div>
                    <h3 class="text-base font-bold text-white mt-2">{{ $item['title'] }}</h3>
                    <p class="text-xs text-slate-300 mt-2 leading-relaxed">{{ $item['summary'] }}</p>
                </div>
                <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                    <span class="text-slate-400">Dampak: <strong class="text-slate-200">{{ $item['impact'] }}</strong></span>
                    <span class="px-2.5 py-0.5 rounded-full bg-white/5 border border-white/10 text-[10px] font-bold text-purple-300">{{ $item['severity'] }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
