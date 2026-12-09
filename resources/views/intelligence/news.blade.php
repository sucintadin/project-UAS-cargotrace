@extends('layouts.app')

@section('title', 'Warta Supply Chain — CargoTrace')
@section('page_title', 'Warta Supply Chain')

@section('content')
<div class="space-y-5">
    <div class="cosmic-card rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="px-3 py-1 rounded-full bg-sky-500/15 border border-sky-400/30 text-[11px] font-bold text-sky-300 uppercase">DALAM &amp; LUAR NEGERI</span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-400/25 text-[11px] font-semibold text-emerald-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                    LIVE WIRE • <span id="newsClock" class="font-mono">{{ $serverTime }}</span>
                </span>
            </div>
            <h2 class="text-xl font-bold text-white mt-2">Warta &amp; Berita Terkini Dalam dan Luar Negeri</h2>
            <p class="text-xs text-slate-400 mt-1">Berita nasional (ANTARA, CNBC Indonesia), internasional (Splash247, BBC World/Business, NYTimes), dan telemetri armada diperbarui langsung.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <button type="button" onclick="filterDashNews('all')" data-dash-news-tab="all" class="dash-news-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-sky-500 text-white">Semua</button>
            <button type="button" onclick="filterDashNews('dalam_negeri')" data-dash-news-tab="dalam_negeri" class="dash-news-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/15 text-pink-200">Dalam Negeri</button>
            <button type="button" onclick="filterDashNews('luar_negeri')" data-dash-news-tab="luar_negeri" class="dash-news-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/15 text-cyan-200">Luar Negeri</button>
        </div>
    </div>

    <div id="newsFeedGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($bulletins as $item)
            <div data-dash-scope="{{ $item['scope'] ?? 'luar_negeri' }}" class="cosmic-card cosmic-card-hover rounded-2xl overflow-hidden flex flex-col justify-between {{ !empty($item['is_live_flash']) ? 'border-cyan-400/50' : '' }}">
                <div>
                    <div class="relative h-44 w-full overflow-hidden bg-[#0a0820]">
                        <img src="{{ $item['image'] ?? asset('images/news/port-terminal.jpg') }}"
                             onerror="this.onerror=null;this.src='{{ asset('images/news/port-terminal.jpg') }}';"
                             alt="{{ $item['title'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#09071a] via-[#09071a]/25 to-transparent"></div>
                        <div class="absolute bottom-2.5 left-4 right-4 flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold tracking-wider text-cyan-300 uppercase">{{ $item['category'] }}</span>
                            <span class="font-mono text-[11px] text-emerald-300 bg-black/55 px-2 py-0.5 rounded">{{ $item['time'] }}</span>
                        </div>
                    </div>
                    <div class="p-5 pb-3">
                        <h3 class="text-base font-bold text-white">{{ $item['title'] }}</h3>
                        <p class="text-xs text-slate-300 mt-2 leading-relaxed">{{ $item['summary'] }}</p>
                    </div>
                </div>
                <div class="px-5 pb-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs gap-2">
                    <span class="text-slate-400 truncate">Dampak: <strong class="text-slate-200">{{ $item['impact'] }}</strong></span>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2.5 py-0.5 rounded-full bg-white/5 border border-white/10 text-[10px] font-bold text-purple-300">{{ $item['severity'] }}</span>
                        @if(!empty($item['url']))
                            <a href="{{ $item['url'] }}" target="{{ str_starts_with($item['url'], 'http') ? '_blank' : '_self' }}" class="text-sky-400 hover:underline font-semibold">Buka &rarr;</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
const fallbackDashNewsImg = @json(asset('images/news/port-terminal.jpg'));
let lastDashNewsSig = '';
let activeDashScope = 'all';

function filterDashNews(scope) {
    activeDashScope = scope;
    document.querySelectorAll('.dash-news-tab').forEach(btn => {
        const active = btn.dataset.dashNewsTab === scope;
        btn.className = active
            ? 'dash-news-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-sky-500 text-white'
            : 'dash-news-tab px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-white/15 text-slate-200';
    });
    document.querySelectorAll('#newsFeedGrid [data-dash-scope]').forEach(card => {
        const show = scope === 'all' || card.dataset.dashScope === scope;
        card.classList.toggle('hidden', !show);
    });
}
function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m]));
}

let newsInFlight = false;
setInterval(async () => {
    if (newsInFlight) return;
    newsInFlight = true;
    try {
        const res = await fetch('{{ route("realtime.news") }}', { headers: { 'Accept': 'application/json' } });
        if (!res.ok) return;
        const data = await res.json();
        document.getElementById('newsClock').textContent = data.server_time;

        const sig = (data.items || []).map(x => x.title).join('|');
        if (sig === lastDashNewsSig) return;
        lastDashNewsSig = sig;

        const grid = document.getElementById('newsFeedGrid');
        grid.innerHTML = data.items.map(item => {
            const sc = item.scope || 'luar_negeri';
            const hideCls = (activeDashScope !== 'all' && activeDashScope !== sc) ? ' hidden' : '';
            return `
            <div data-dash-scope="${escapeHtml(sc)}" class="cosmic-card cosmic-card-hover rounded-2xl overflow-hidden flex flex-col justify-between ${item.is_live_flash ? 'border-cyan-400/50' : ''}${hideCls}">
                <div>
                    <div class="relative h-44 w-full overflow-hidden bg-[#0a0820]">
                        <img src="${escapeHtml(item.image || fallbackDashNewsImg)}" onerror="this.onerror=null;this.src='${escapeHtml(fallbackDashNewsImg)}';" alt="${escapeHtml(item.title)}" loading="lazy" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#09071a] via-[#09071a]/25 to-transparent"></div>
                        <div class="absolute bottom-2.5 left-4 right-4 flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold tracking-wider text-cyan-300 uppercase">${escapeHtml(item.category)}</span>
                            <span class="font-mono text-[11px] text-emerald-300 bg-black/55 px-2 py-0.5 rounded">${escapeHtml(item.time)}</span>
                        </div>
                    </div>
                    <div class="p-5 pb-3">
                        <h3 class="text-base font-bold text-white">${escapeHtml(item.title)}</h3>
                        <p class="text-xs text-slate-300 mt-2 leading-relaxed">${escapeHtml(item.summary)}</p>
                    </div>
                </div>
                <div class="px-5 pb-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs gap-2">
                    <span class="text-slate-400 truncate">Dampak: <strong class="text-slate-200">${escapeHtml(item.impact)}</strong></span>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="px-2.5 py-0.5 rounded-full bg-white/5 border border-white/10 text-[10px] font-bold text-purple-300">${escapeHtml(item.severity)}</span>
                        ${item.url ? `<a href="${escapeHtml(item.url)}" target="${String(item.url).startsWith('http') ? '_blank' : '_self'}" class="text-sky-400 hover:underline font-semibold">Buka &rarr;</a>` : ''}
                    </div>
                </div>
            </div>
        `;
        }).join('');
    } catch (e) {
        // Silent retry
    } finally {
        newsInFlight = false;
    }
}, 2000);
</script>
@endpush
