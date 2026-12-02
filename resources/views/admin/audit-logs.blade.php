@extends('layouts.app')

@section('title', 'Log Audit — CargoTrace')
@section('page_title', 'Log Audit Sistem')

@section('content')
<div class="cosmic-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-white/10 text-[11px] font-bold tracking-wider text-slate-400 uppercase bg-white/[0.02]">
                    <th class="px-5 py-3.5">Waktu</th>
                    <th class="px-4 py-3.5">Aktor</th>
                    <th class="px-4 py-3.5">Aksi</th>
                    <th class="px-4 py-3.5">Entitas</th>
                    <th class="px-5 py-3.5">Deskripsi Perubahan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach($logs as $log)
                    <tr class="hover:bg-white/[0.03]">
                        <td class="px-5 py-3.5 font-mono text-[11px] text-slate-400">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                        <td class="px-4 py-3.5 text-white font-semibold">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="px-4 py-3.5"><span class="px-2 py-0.5 rounded-md bg-purple-500/20 text-purple-200 font-mono text-[11px]">{{ $log->action }}</span></td>
                        <td class="px-4 py-3.5 text-cyan-300">{{ $log->entity_type }} #{{ $log->entity_id ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-300">{{ $log->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="px-5 py-3 border-t border-white/10">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
