@extends('layouts.app')

@section('title', 'Laporan Kinerja — CargoTrace')
@section('page_title', 'Laporan Kinerja')

@section('content')
<div class="space-y-5">
    {{-- Date Range Filter Bar (Matching Screenshot 3) --}}
    <div class="cosmic-card rounded-2xl p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form method="GET" action="{{ route('analytics') }}" class="flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold tracking-wider text-slate-300 uppercase">DATE RANGE:</span>
            <input type="date" name="date_from" value="{{ $analytics['date_from'] }}" class="cosmic-input px-3 py-2 text-xs">
            <span class="text-xs text-slate-400">to</span>
            <input type="date" name="date_to" value="{{ $analytics['date_to'] }}" class="cosmic-input px-3 py-2 text-xs">
            <button type="submit" class="btn-cosmic-magenta px-4 py-2 rounded-xl text-xs font-semibold text-white">Filter Analytics</button>
        </form>
        <div class="text-xs text-slate-400">Window: <span class="text-slate-200 font-medium">{{ $analytics['window_label'] }}</span></div>
    </div>

    {{-- 5 KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">ON-TIME RATE</div>
            <div class="text-3xl font-extrabold text-emerald-400 mt-3">{{ $analytics['on_time_rate'] }}%</div>
            <div class="text-[11px] text-slate-400 mt-3">Scheduled SLA target</div>
        </div>
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">TOTAL VOLUME</div>
            <div class="text-3xl font-extrabold text-white mt-3">{{ $analytics['total_volume'] }}</div>
            <div class="text-[11px] text-slate-400 mt-3">Tracked consignments</div>
        </div>
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">DELIVERED</div>
            <div class="text-3xl font-extrabold text-sky-400 mt-3">{{ $analytics['delivered'] }}</div>
            <div class="text-[11px] text-slate-400 mt-3">Completed legs</div>
        </div>
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">DELAYED</div>
            <div class="text-3xl font-extrabold text-rose-400 mt-3">{{ $analytics['delayed'] }}</div>
            <div class="text-[11px] text-slate-400 mt-3">&gt; {{ $analytics['threshold_hours'] }}h threshold</div>
        </div>
        <div class="cosmic-card rounded-2xl p-5">
            <div class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">AVG DELAY</div>
            <div class="text-3xl font-extrabold text-purple-300 mt-3">{{ $analytics['avg_delay_hours'] }}h</div>
            <div class="text-[11px] text-slate-400 mt-3">Per delayed shipment</div>
        </div>
    </div>

    {{-- Two Side-by-Side Charts (Matching Screenshot 3) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 cosmic-card rounded-2xl p-6">
            <h2 class="text-base font-bold text-white">Carrier On-Time Performance (%)</h2>
            <p class="text-xs text-slate-400 mt-1">Comparison of carrier SLA adherence within selected date window</p>
            <div class="mt-5 h-[300px]">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-5 cosmic-card rounded-2xl p-6">
            <h2 class="text-base font-bold text-white">Incident Category Distribution</h2>
            <p class="text-xs text-slate-400 mt-1">Historical exception breakdown</p>
            <div class="mt-5 h-[300px] flex items-center justify-center">
                <canvas id="incidentChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const carrierStats = @json($analytics['carrier_performance']);
const incidentStats = @json($analytics['exception_distribution']);

new Chart(document.getElementById('carrierChart'), {
    type: 'bar',
    data: {
        labels: carrierStats.map(c => c.name),
        datasets: [{
            label: 'On-Time (%)',
            data: carrierStats.map(c => c.on_time_pct),
            backgroundColor: '#b77cff',
            borderRadius: 8,
            barThickness: 56,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                min: 0, max: 100,
                grid: { color: 'rgba(255,255,255,0.06)' },
                ticks: { color: '#94a3b8', callback: v => v + '%' }
            },
            x: {
                grid: { display: false },
                ticks: { color: '#e2e8f0', font: { size: 12 } }
            }
        }
    }
});

new Chart(document.getElementById('incidentChart'), {
    type: 'doughnut',
    data: {
        labels: incidentStats.map(i => i.type),
        datasets: [{
            data: incidentStats.map(i => i.count),
            backgroundColor: ['#f472b6', '#c084fc', '#38bdf8', '#818cf8', '#fb7185', '#34d399'],
            borderColor: '#0b0920',
            borderWidth: 3,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '52%',
        plugins: {
            legend: {
                position: 'right',
                labels: { color: '#cbd5e1', boxWidth: 10, padding: 14, font: { size: 11 } }
            }
        }
    }
});
</script>
@endpush
