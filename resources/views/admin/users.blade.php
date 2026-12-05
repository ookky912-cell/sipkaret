@extends('layouts.dashboard')

@section('title', 'Kelola Pengguna')
@section('header_title', 'Manajemen Pengguna SIPKaret')

@section('subcontent')
<div class="space-y-4" x-data="{ selectedUser: null }" @keydown.escape.window="selectedUser = null">
    <!-- Header Ringkas + Ringkasan Jumlah -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
        <div class="min-w-0">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">Daftar Pengguna Sistem</h2>
            <p class="text-xs text-slate-500 truncate">Kelola peran dan status akun Petani, Pengepul, dan Administrator</p>
        </div>
        <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-bold">
            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200">Petani: {{ $petaniCount }}</span>
            <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-200">Pengepul: {{ $pengepulCount }}</span>
            <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-800 border border-purple-200">Admin: {{ $adminCount }}</span>
        </div>
    </div>

    <!-- Bar Pencarian & Filter Peran 1 Baris -->
    <form action="{{ route('admin.users') }}" method="GET" class="bg-white p-2.5 sm:p-3 rounded-2xl border border-slate-200/90 shadow-2xs flex flex-wrap sm:flex-nowrap items-center gap-2">
        <div class="relative flex-1 min-w-[160px]">
            <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" id="q" name="q" value="{{ $cari }}" placeholder="Cari nama, email, lapak..."
                class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/40">
        </div>
        <select id="role" name="role" aria-label="Filter Peran" class="px-2.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
            <option value="">Semua Peran</option>
            <option value="petani" {{ $roleFilter === 'petani' ? 'selected' : '' }}>Petani</option>
            <option value="pengepul" {{ $roleFilter === 'pengepul' ? 'selected' : '' }}>Pengepul</option>
            <option value="admin" {{ $roleFilter === 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        <button type="submit" class="px-3.5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold transition-colors shrink-0">
            Cari
        </button>
        @if($cari !== '' || $roleFilter !== '')
            <a href="{{ route('admin.users') }}" class="px-2.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors shrink-0" title="Reset">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        @endif
    </form>

    @if(session('success'))
        <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-xmark text-rose-600 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        @if($users->isEmpty())
            <div class="p-8 text-center text-slate-500 text-sm">
                Tidak ada pengguna yang cocok dengan pencarian Anda.
            </div>
        @else
            <!-- Tampilan Mobile: List Ramping + Klik / Titik 3 Modal Kelola -->
            <div class="md:hidden divide-y divide-slate-100">
                @foreach($users as $user)
                    @php
                        $isSelf = auth()->id() === $user->id_user;
                        $roleKey = $user->isAdmin() ? 'admin' : ($user->isPengepul() ? 'pengepul' : 'petani');
                        $infoRingkas = $user->isAdmin()
                            ? 'Akun Administrator'
                            : ($user->isPengepul()
                                ? ($user->nama_usaha ?: 'Lapak Pengepul').' · '.($user->harga_beli_per_kg ? 'Rp '.number_format($user->harga_beli_per_kg, 0, ',', '.').'/Kg' : 'Belum pasang harga')
                                : ($user->luas_lahan ? number_format($user->luas_lahan, 2).' Ha' : 'Luas kebun belum diisi'));
                        $userDetail = [
                            'id' => (int) $user->id_user,
                            'nama' => (string) $user->nama_lengkap,
                            'email' => (string) $user->email,
                            'kabupaten' => $user->kabupaten ?: 'Wilayah belum diisi',
                            'role' => $roleKey,
                            'is_self' => $isSelf,
                            'is_protected' => $user->isProtectedAccount(),
                            'is_pengepul' => $user->isPengepul(),
                            'is_buka' => (bool) ($user->status_beli_aktif ?? true),
                            'info' => $infoRingkas,
                            'role_url' => route('admin.users.role', $user->id_user),
                            'toggle_url' => route('admin.users.toggle-lapak', $user->id_user),
                            'delete_url' => route('admin.users.destroy', $user->id_user),
                        ];
                    @endphp
                    <div class="flex items-center justify-between gap-2.5 px-3.5 py-3 hover:bg-slate-50/80 transition-colors">
                        <button type="button"
                            data-user="{{ json_encode($userDetail, JSON_UNESCAPED_UNICODE) }}"
                            @click="selectedUser = JSON.parse($el.dataset.user)"
                            class="flex-1 min-w-0 flex items-center gap-2.5 text-left focus:outline-none">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center text-xs shrink-0 {{ $user->isAdmin() ? 'bg-purple-100 text-purple-800' : ($user->isPengepul() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                <i class="fa-solid {{ $user->isAdmin() ? 'fa-shield-halved' : ($user->isPengepul() ? 'fa-store' : 'fa-leaf') }}"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-sm font-bold text-slate-900 truncate">{{ $user->nama_lengkap }}</span>
                                    @if($isSelf)
                                        <span class="px-1.5 py-0.5 rounded-md bg-primary/10 text-primary text-[10px] font-bold shrink-0">Anda</span>
                                    @endif
                                </div>
                                <span class="text-xs text-slate-500 block truncate">{{ $user->kabupaten ?: 'Wilayah belum diisi' }} &bull; {{ $infoRingkas }}</span>
                            </div>
                        </button>
                        <div class="flex items-center gap-1 shrink-0">
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase {{ $user->isAdmin() ? 'bg-purple-100 text-purple-800' : ($user->isPengepul() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ $user->isAdmin() ? 'Admin' : ($user->isPengepul() ? 'Pengepul' : 'Petani') }}
                            </span>
                            <button type="button"
                                data-user="{{ json_encode($userDetail, JSON_UNESCAPED_UNICODE) }}"
                                @click="selectedUser = JSON.parse($el.dataset.user)"
                                class="w-8 h-8 rounded-xl text-slate-500 hover:bg-slate-100 flex items-center justify-center"
                                aria-label="Kelola {{ $user->nama_lengkap }}">
                                <i class="fa-solid fa-ellipsis-vertical text-sm"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tampilan Desktop: Tabel Ringkas -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                    <thead class="bg-slate-50 text-xs font-bold text-slate-600 uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Email &amp; Daerah</th>
                            <th class="px-4 py-3">Peran</th>
                            <th class="px-4 py-3">Info Kebun / Lapak</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($users as $user)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3">
                                    <span class="font-bold text-slate-900">{{ $user->nama_lengkap }}</span>
                                    <span class="text-xs text-slate-500 block">#{{ $user->id_user }}</span>
                                    @if(auth()->id() === $user->id_user)
                                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full bg-primary/10 text-primary text-[10px] font-bold">Akun Anda</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-slate-800 block text-xs">{{ $user->email }}</span>
                                    <span class="text-xs text-slate-500">{{ $user->kabupaten ?: 'Wilayah belum diisi' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($user->role === 'admin')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-purple-100 text-purple-800 font-extrabold text-[11px] uppercase">
                                            <i class="fa-solid fa-shield-halved"></i> Admin
                                        </span>
                                    @elseif($user->role === 'pengepul')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-amber-100 text-amber-800 font-bold text-[11px] uppercase">
                                            <i class="fa-solid fa-store"></i> Pengepul
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-emerald-100 text-emerald-800 font-bold text-[11px] uppercase">
                                            <i class="fa-solid fa-leaf"></i> Petani
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-700">
                                    @if($user->role === 'admin')
                                        <span class="text-slate-500 italic">Akun Administrator</span>
                                    @elseif($user->role === 'pengepul')
                                        <span class="font-semibold text-slate-900 block">{{ $user->nama_usaha ?: 'Lapak Pengepul' }}</span>
                                        <span class="text-emerald-800 font-bold block">
                                            {{ $user->harga_beli_per_kg ? 'Rp '.number_format($user->harga_beli_per_kg, 0, ',', '.').'/Kg' : 'Harga belum dipasang' }}
                                            &middot; {{ ($user->status_beli_aktif ?? true) ? 'Buka' : 'Tutup' }}
                                        </span>
                                    @else
                                        {{ $user->luas_lahan ? number_format($user->luas_lahan, 2).' Ha' : 'Belum diisi' }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    @if($user->isProtectedAccount() && auth()->id() !== $user->id_user)
                                        <span class="inline-flex items-center gap-1 text-xs text-slate-500 italic"><i class="fa-solid fa-lock text-[10px]"></i> Akun dilindungi</span>
                                    @elseif(auth()->id() !== $user->id_user)
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                            <form action="{{ route('admin.users.role', $user->id_user) }}" method="POST" class="inline-flex items-center gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <select name="role" aria-label="Ubah peran {{ $user->nama_lengkap }}"
                                                    class="px-2 py-1 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-800">
                                                    <option value="petani" {{ $user->isPetani() ? 'selected' : '' }}>Petani</option>
                                                    <option value="pengepul" {{ $user->isPengepul() ? 'selected' : '' }}>Pengepul</option>
                                                    <option value="admin" {{ $user->isAdmin() ? 'selected' : '' }}>Admin</option>
                                                </select>
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-primary text-slate-800 hover:text-white font-bold text-xs transition-colors">
                                                    Simpan
                                                </button>
                                            </form>

                                            @if($user->isPengepul())
                                                <form action="{{ route('admin.users.toggle-lapak', $user->id_user) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-2.5 py-1 rounded-lg {{ ($user->status_beli_aktif ?? true) ? 'bg-amber-50 hover:bg-amber-100 text-amber-800' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800' }} font-bold text-xs transition-colors">
                                                        {{ ($user->status_beli_aktif ?? true) ? 'Tutup Lapak' : 'Buka Lapak' }}
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" class="inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($user->nama_lengkap) }}? Tindakan ini tidak dapat dibatalkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white font-bold text-xs transition-colors inline-flex items-center gap-1">
                                                    <i class="fa-solid fa-trash text-[10px]"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-500 italic">Sedang Login</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if($users->hasPages())
            <div class="p-3.5 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Kelola Pengguna (Tampil langsung pas di tengah layar tanpa perlu scroll) -->
    <div x-show="selectedUser !== null" x-cloak class="fixed inset-0 z-[60] bg-slate-900/55 flex items-center justify-center p-4" @click.self="selectedUser = null">
        <div x-show="selectedUser !== null" class="w-full max-w-md bg-white rounded-3xl border border-slate-200 shadow-2xl p-5 space-y-4 max-h-[85dvh] overflow-y-auto">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base font-extrabold text-slate-900 truncate" x-text="selectedUser?.nama"></h3>
                    <p class="text-xs text-slate-500 truncate" x-text="selectedUser?.email"></p>
                </div>
                <button type="button" @click="selectedUser = null" class="w-8 h-8 rounded-full text-slate-400 hover:bg-slate-100 flex items-center justify-center" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs space-y-1">
                <p><span class="text-slate-500">Daerah:</span> <strong class="text-slate-800" x-text="selectedUser?.kabupaten"></strong></p>
                <p><span class="text-slate-500">Info:</span> <strong class="text-slate-800" x-text="selectedUser?.info"></strong></p>
            </div>

            <template x-if="selectedUser && !selectedUser.is_self && !selectedUser.is_protected">
                <div class="space-y-3 pt-2 border-t border-slate-100">
                    <form :action="selectedUser.role_url" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="role" :value="selectedUser.role" class="flex-1 px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-800">
                            <option value="petani">Petani</option>
                            <option value="pengepul">Pengepul</option>
                            <option value="admin">Admin</option>
                        </select>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white text-xs font-bold">Ubah Peran</button>
                    </form>

                    <div class="flex items-center gap-2">
                        <template x-if="selectedUser.is_pengepul">
                            <form :action="selectedUser.toggle_url" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="w-full py-2 px-3 rounded-xl text-xs font-bold"
                                    :class="selectedUser.is_buka ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200'"
                                    x-text="selectedUser.is_buka ? 'Tutup Lapak' : 'Buka Lapak'"></button>
                            </form>
                        </template>

                        <form :action="selectedUser.delete_url" method="POST" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun ini? Tindakan ini tidak dapat dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2 px-3 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold inline-flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-trash text-[11px]"></i> Hapus Akun
                            </button>
                        </form>
                    </div>
                </div>
            </template>

            <template x-if="selectedUser && selectedUser.is_protected && !selectedUser.is_self">
                <p class="text-xs text-slate-500 italic text-center pt-1">Akun dilindungi, tidak dapat diubah atau dihapus.</p>
            </template>

            <template x-if="selectedUser && selectedUser.is_self">
                <p class="text-xs text-slate-500 italic text-center pt-1">Akun sedang login.</p>
            </template>
        </div>
    </div>
</div>
@endsection
