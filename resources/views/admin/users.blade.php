@extends('layouts.app')

@section('title', 'Pengguna & Peran — CargoTrace')
@section('page_title', 'Pengguna & Peran')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <div class="lg:col-span-8 cosmic-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-white/10 text-[11px] font-bold tracking-wider text-slate-400 uppercase bg-white/[0.02]">
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-4 py-3.5">Perusahaan</th>
                        <th class="px-4 py-3.5">Role &amp; Status</th>
                        <th class="px-5 py-3.5 text-right">Simpan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10">
                    @foreach($users as $u)
                        <tr>
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-white">{{ $u->name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $u->email }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-slate-300">{{ $u->company_name ?? '-' }}</td>
                            <td colspan="2" class="px-4 py-3.5">
                                <form method="POST" action="{{ route('admin.users.update', $u) }}" class="flex items-center justify-end gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="cosmic-input px-2.5 py-1.5 text-xs">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->value }}" @selected($u->role === $role)>{{ $role->label() }}</option>
                                        @endforeach
                                    </select>
                                    <select name="is_active" class="cosmic-input px-2.5 py-1.5 text-xs">
                                        <option value="1" @selected($u->is_active)>Aktif</option>
                                        <option value="0" @selected(! $u->is_active)>Nonaktif</option>
                                    </select>
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-sky-500/20 border border-sky-400/30 text-sky-200 font-semibold">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-5 py-3 border-t border-white/10">{{ $users->links() }}</div>
        @endif
    </div>

    <div class="lg:col-span-4 cosmic-card rounded-2xl p-5 h-fit">
        <h3 class="text-sm font-bold text-white mb-3">Tambah Pengguna Baru</h3>
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Nama</label>
                <input type="text" name="name" required class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Email</label>
                <input type="email" name="email" required class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-300 mb-1">Perusahaan</label>
                <input type="text" name="company_name" class="cosmic-input w-full px-3 py-2 text-xs">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Role</label>
                    <select name="role" required class="cosmic-input w-full px-3 py-2 text-xs">
                        @foreach($roles as $role)
                            <option value="{{ $role->value }}">{{ $role->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Password</label>
                    <input type="password" name="password" required class="cosmic-input w-full px-3 py-2 text-xs">
                </div>
            </div>
            <button type="submit" class="btn-cosmic-primary w-full py-2 rounded-xl text-xs font-semibold text-white">Tambah Pengguna</button>
        </form>
    </div>
</div>
@endsection
