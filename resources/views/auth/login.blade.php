@extends('layouts.guest')

@section('title', 'Masuk — CINTRACE Space Visibility')

@section('content')
<div class="flex-1 flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-md cosmic-card rounded-3xl p-7 sm:p-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-purple-500 via-violet-500 to-cyan-400 shadow-[0_0_24px_rgba(168,85,247,0.45)] flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" stroke-opacity="0.45"/>
                    <circle cx="12" cy="12" r="5" stroke-opacity="0.75"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l5.5-5.5"/>
                    <circle cx="12" cy="12" r="1.5" fill="currentColor"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold text-white leading-none">CINTRACE</h1>
                <p class="text-[10px] font-semibold tracking-[0.18em] text-purple-300/80 uppercase mt-1">CARGO SPACE VISIBILITY</p>
            </div>
        </div>

        <h2 class="text-lg font-bold text-white">Masuk ke Command Center</h2>
        <p class="text-xs text-slate-400 mt-1">Pantau rute pengiriman global, pelacakan satelit HD, dan analitik SLA.</p>

        @if($errors->any())
            <div class="mt-4 px-3.5 py-2.5 rounded-xl bg-rose-500/15 border border-rose-400/30 text-xs text-rose-200">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Email</label>
                <input id="loginEmail" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="off" class="cosmic-input w-full px-3.5 py-2.5 text-xs" placeholder="Masukkan email Anda">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Kata Sandi</label>
                <div class="relative">
                    <input id="loginPassword" type="password" name="password" required autocomplete="new-password" class="cosmic-input w-full pl-3.5 pr-10 py-2.5 text-xs" placeholder="Masukkan kata sandi">
                    <button type="button" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-cyan-300 transition">
                        <svg id="eyeOpenIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg id="eyeClosedIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-300 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-white/10 border-white/20 text-sky-500">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('public.portal') }}" class="text-cyan-400 hover:text-cyan-300">Portal Publik &rarr;</a>
            </div>
            <button type="submit" class="btn-cosmic-primary w-full py-2.5 rounded-xl text-xs font-bold text-white">
                Masuk ke Dashboard
            </button>
        </form>

        {{-- Quick Demo Role Switcher --}}
        <div class="mt-6 pt-5 border-t border-white/10">
            <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2.5">Akun Demo Cepat (Password: password123)</div>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="fillDemo('admin@cintrace.io')" class="px-2.5 py-2 rounded-xl bg-purple-500/15 hover:bg-purple-500/25 border border-purple-400/30 text-[11px] font-semibold text-purple-200 transition">
                    Admin (CT)
                </button>
                <button type="button" onclick="fillDemo('operator@cargotrace.io')" class="px-2.5 py-2 rounded-xl bg-sky-500/15 hover:bg-sky-500/25 border border-sky-400/30 text-[11px] font-semibold text-sky-200 transition">
                    Operator
                </button>
                <button type="button" onclick="fillDemo('customer@cargotrace.io')" class="px-2.5 py-2 rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-400/30 text-[11px] font-semibold text-emerald-200 transition">
                    Customer
                </button>
            </div>
        </div>

        <div class="mt-5 text-center text-xs text-slate-400">
            Belum punya akun customer? <a href="{{ route('register') }}" class="text-sky-400 hover:underline font-semibold">Daftar di sini</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function fillDemo(email) {
    document.getElementById('loginEmail').value = email;
    document.getElementById('loginPassword').value = 'password123';
}
function togglePassword() {
    const input = document.getElementById('loginPassword');
    const openIcon = document.getElementById('eyeOpenIcon');
    const closedIcon = document.getElementById('eyeClosedIcon');
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    openIcon.classList.toggle('hidden', isHidden);
    closedIcon.classList.toggle('hidden', !isHidden);
}
</script>
@endpush
