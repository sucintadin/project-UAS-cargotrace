@extends('layouts.guest')

@section('title', 'Daftar Customer — CargoTrace')

@section('content')
<div class="flex-1 flex items-center justify-center p-4 sm:p-6">
    <div class="w-full max-w-md cosmic-card rounded-3xl p-7 sm:p-8">
        <h1 class="text-xl font-bold text-white">Registrasi Akun Customer</h1>
        <p class="text-xs text-slate-400 mt-1">Akses portal tracking khusus pengiriman perusahaan Anda.</p>

        @if($errors->any())
            <div class="mt-4 px-3.5 py-2.5 rounded-xl bg-rose-500/15 border border-rose-400/30 text-xs text-rose-200">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="mt-5 space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="cosmic-input w-full px-3.5 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Perusahaan</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" class="cosmic-input w-full px-3.5 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="cosmic-input w-full px-3.5 py-2 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Kata Sandi</label>
                    <input type="password" name="password" required class="cosmic-input w-full px-3.5 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Konfirmasi</label>
                    <input type="password" name="password_confirmation" required class="cosmic-input w-full px-3.5 py-2 text-xs">
                </div>
            </div>
            <button type="submit" class="btn-cosmic-primary w-full py-2.5 rounded-xl text-xs font-bold text-white mt-2">
                Buat Akun Customer
            </button>
        </form>

        <div class="mt-5 text-center text-xs text-slate-400">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-sky-400 hover:underline font-semibold">Masuk</a>
        </div>
    </div>
</div>
@endsection
