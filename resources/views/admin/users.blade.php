@extends('layouts.dashboard')

@section('title', 'Kelola Pengguna')
@section('header_title', 'Manajemen Pengguna SIPKaret')

@section('subcontent')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Pengguna Sistem</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Kelola akun Petani, Pembeli, dan Administrator</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <span class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-bold">
                Petani: {{ $petaniCount }}
            </span>
            <span class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold">
                Pembeli: {{ $pengepulCount }}
            </span>
            <span class="px-3 py-1.5 rounded-xl bg-purple-50 text-purple-800 border border-purple-200 text-xs font-bold">
                Admin: {{ $adminCount }}
            </span>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <form action="{{ route('admin.users') }}" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-6">
            <label for="q" class="block text-xs font-bold text-slate-700 mb-1">Cari Nama / Email / Lapak / Kabupaten</label>
            <input type="text" id="q" name="q" value="{{ $cari }}" placeholder="Ketik kata kunci..."
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
        <div class="sm:col-span-3">
            <label for="role" class="block text-xs font-bold text-slate-700 mb-1">Filter Peran</label>
            <select id="role" name="role" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Peran</option>
                <option value="petani" {{ $roleFilter === 'petani' ? 'selected' : '' }}>Petani</option>
                <option value="pengepul" {{ $roleFilter === 'pengepul' ? 'selected' : '' }}>Pembeli</option>
                <option value="admin" {{ $roleFilter === 'admin' ? 'selected' : '' }}>Administrator</option>
            </select>
        </div>
        <div class="sm:col-span-3 flex items-center gap-2">
            <button type="submit" class="sip-btn flex-1 py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold transition-colors">
                <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
            </button>
            @if($cari !== '' || $roleFilter !== '')
                <a href="{{ route('admin.users') }}" class="py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition-colors">Ulang</a>
            @endif
        </div>
    </form>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-circle-check text-base text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm font-semibold flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-circle-xmark text-base text-rose-600 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                <thead class="bg-slate-50 text-xs font-bold text-slate-600 uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Email &amp; Daerah</th>
                        <th class="px-5 py-3.5">Peran (Role)</th>
                        <th class="px-5 py-3.5">Info Kebun / Lapak</th>
                        <th class="px-5 py-3.5 text-right">Aksi Pengelolaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr>
                            <td class="px-5 py-3.5">
                                <span class="font-bold text-slate-900">{{ $user->nama_lengkap }}</span>
                                <span class="text-xs text-slate-500 block">#{{ $user->id_user }}</span>
                                @if(auth()->id() === $user->id_user)
                                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full bg-primary/10 text-primary text-xs font-bold">Akun Anda</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="text-slate-800 block">{{ $user->email }}</span>
                                <span class="text-xs text-slate-600">{{ $user->kabupaten ?: 'Wilayah belum diisi' }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($user->role === 'admin')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-purple-100 text-purple-800 font-extrabold text-xs uppercase tracking-wide">
                                        <i class="fa-solid fa-shield-halved"></i> Admin
                                    </span>
                                @elseif($user->role === 'pengepul')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 font-bold text-xs uppercase tracking-wide">
                                        <i class="fa-solid fa-store"></i> Pembeli
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-xs uppercase tracking-wide">
                                        <i class="fa-solid fa-leaf"></i> Petani
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">
                                @if($user->role === 'admin')
                                    <span class="text-xs text-slate-500 italic">Akun Administrator</span>
                                @elseif($user->role === 'pengepul')
                                    <span class="font-semibold text-slate-900 block">{{ $user->nama_usaha ?: 'Lapak Pembeli' }}</span>
                                    <span class="text-xs text-emerald-800 font-bold block">
                                        {{ $user->harga_beli_per_kg ? 'Rp '.number_format($user->harga_beli_per_kg, 0, ',', '.').'/Kg' : 'Harga belum dipasang' }}
                                        &middot; {{ ($user->status_beli_aktif ?? true) ? 'Buka' : 'Tutup' }}
                                    </span>
                                @else
                                    {{ $user->luas_lahan ? number_format($user->luas_lahan, 2).' Ha' : 'Belum diisi' }}
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if(auth()->id() !== $user->id_user)
                                    <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                        <!-- Ubah Peran Pengguna -->
                                        <form action="{{ route('admin.users.role', $user->id_user) }}" method="POST" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" aria-label="Ubah peran {{ $user->nama_lengkap }}"
                                                class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary">
                                                <option value="petani" {{ $user->isPetani() ? 'selected' : '' }}>Petani</option>
                                                <option value="pengepul" {{ $user->isPengepul() ? 'selected' : '' }}>Pembeli</option>
                                                <option value="admin" {{ $user->isAdmin() ? 'selected' : '' }}>Admin</option>
                                            </select>
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-primary text-slate-800 hover:text-white font-bold text-xs transition-colors">
                                                Simpan
                                            </button>
                                        </form>

                                        @if($user->isPengepul())
                                            <form action="{{ route('admin.users.toggle-lapak', $user->id_user) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg {{ ($user->status_beli_aktif ?? true) ? 'bg-amber-50 hover:bg-amber-100 text-amber-800' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800' }} font-bold text-xs transition-colors">
                                                    {{ ($user->status_beli_aktif ?? true) ? 'Tutup Lapak' : 'Buka Lapak' }}
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($user->nama_lengkap) }}? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white font-bold text-xs transition-colors inline-flex items-center gap-1">
                                                <i class="fa-solid fa-trash text-[11px]"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-600 italic">Sedang Login</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-600 text-sm">
                                Tidak ada pengguna yang cocok dengan pencarian Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
