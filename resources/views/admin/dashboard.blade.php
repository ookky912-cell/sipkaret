@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('header_title', 'Dashboard Administrator SIPKaret')

@section('subcontent')
<div class="space-y-6">
    <!-- Top Welcome Banner -->
    <div class="p-6 sm:p-7 rounded-3xl bg-gradient-to-r from-[#0D2E2B] via-[#144842] to-primary bg-batik-daun text-white shadow-xl relative overflow-hidden border border-white/10">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-accent/20 text-[#D9EF1A] text-xs font-bold uppercase tracking-wider mb-2.5 border border-accent/30">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Panel Administrator</span>
                </span>
                <h2 class="text-xl sm:text-2xl lg:text-3xl font-extrabold tracking-tight">
                    Selamat Datang, {{ auth()->user()->nama_lengkap }}!
                </h2>
                <p class="text-xs sm:text-sm text-emerald-100/90 mt-1.5 max-w-2xl leading-relaxed">
                    Kelola akun petani dan pembeli serta pantau aktivitas sadapan dan obrolan dari satu halaman. Harga getah diatur langsung oleh masing-masing pembeli sesuai daerahnya.
                </p>
            </div>

            <!-- Pintasan Aksi Cepat Admin -->
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.users') }}" class="sip-btn inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-accent hover:bg-[#b2c50a] text-[#0D2E2B] font-extrabold text-xs sm:text-sm shadow-md">
                    <i class="fa-solid fa-users-gear"></i>
                    <span>Kelola Pengguna</span>
                </a>
            </div>
        </div>
        <div class="absolute -right-10 -bottom-10 w-56 h-56 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
    </div>

    <!-- 6 Metrik Global Platform -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3.5 sm:gap-4">
        <!-- Total Petani -->
        <a href="{{ route('admin.users', ['role' => 'petani']) }}" class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block truncate">Petani Terdaftar</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $totalPetani }}</span>
                <span class="text-xs text-emerald-700 font-semibold mt-0.5 block truncate">Lihat akun petani &rarr;</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
        </a>

        <!-- Total Pembeli -->
        <a href="{{ route('admin.users', ['role' => 'pengepul']) }}" class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block truncate">Pembeli Terdaftar</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $totalPengepul }}</span>
                <span class="text-xs text-amber-800 font-semibold mt-0.5 block truncate">{{ $totalPengepulAktif }} lapak aktif buka</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-store"></i>
            </div>
        </a>

        <!-- Total Sadapan Dicatat -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block truncate">Getah Dicatat</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block truncate">{{ number_format($totalSadapanKg, 1, ',', '.') }} <span class="text-xs font-bold text-slate-600">Kg</span></span>
                <span class="text-xs text-emerald-700 font-semibold mt-0.5 block truncate">Akumulasi panen petani</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-[#A1B307]/15 text-[#647004] flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>
        </div>

        <!-- Total Transaksi Penjualan -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block truncate">Total Penjualan</span>
                <span class="text-lg sm:text-2xl font-extrabold text-slate-900 mt-1 block truncate">Rp {{ number_format($totalPenjualanRp, 0, ',', '.') }}</span>
                <span class="text-xs text-teal-800 font-semibold mt-0.5 block truncate">Tercatat petani</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
        </div>

        <!-- Chat Petani <-> Pengepul -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block truncate">Obrolan Terhubung</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $totalChatAktif }}</span>
                <span class="text-xs text-slate-600 font-semibold mt-0.5 block truncate">{{ $totalPesanChat }} pesan terkirim</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-comments"></i>
            </div>
        </div>

        <!-- Lapak Pembeli Aktif -->
        <a href="{{ route('admin.users', ['role' => 'pengepul']) }}" class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block truncate">Lapak Aktif Buka</span>
                <span class="text-2xl font-extrabold text-slate-900 mt-1 block">{{ $totalPengepulAktif }}</span>
                <span class="text-xs text-emerald-700 font-semibold mt-0.5 block truncate">Moderasi status lapak &rarr;</span>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-primary flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-shop-check fa-circle-check"></i>
            </div>
        </a>
    </div>

    <!-- Baris Tabel Petani & Pembeli/Pengepul -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Daftar Petani Terdaftar Terbaru -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Petani Terdaftar</h3>
                    <p class="text-xs text-slate-600">Daftar pengguna dengan peran Petani &amp; total hasil sadapan</p>
                </div>
                <a href="{{ route('admin.users', ['role' => 'petani']) }}" class="text-xs font-bold text-primary hover:underline shrink-0">
                    Kelola Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                    <thead class="bg-slate-50 text-xs font-bold text-slate-600 uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3">Nama &amp; Daerah</th>
                            <th class="px-5 py-3">Email</th>
                            <th class="px-5 py-3">Getah Terkumpul</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($daftarPetani as $petani)
                            <tr>
                                <td class="px-5 py-3">
                                    <span class="font-bold text-slate-900 block">{{ $petani->nama_lengkap }}</span>
                                    <span class="text-xs text-slate-600">{{ $petani->kabupaten ?: 'Wilayah belum diisi' }}</span>
                                </td>
                                <td class="px-5 py-3 text-xs sm:text-sm text-slate-700">
                                    {{ $petani->email }}
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold text-xs">
                                        {{ number_format((float) ($petani->total_sadapan_kg ?? 0), 1, ',', '.') }} Kg ({{ $petani->hasil_sadapan_count }}x)
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-6 text-center text-slate-600 text-sm">
                                    Belum ada data petani terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Daftar Pembeli -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Pembeli Getah</h3>
                    <p class="text-xs text-slate-600">Pantau harga beli &amp; status buka lapak</p>
                </div>
                <a href="{{ route('admin.users', ['role' => 'pengepul']) }}" class="text-xs font-bold text-primary hover:underline shrink-0">
                    Kelola &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($daftarPengepul as $pengepul)
                    <div class="p-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-slate-900 truncate">{{ $pengepul->displayName() }}</p>
                            <p class="text-xs text-slate-600 truncate mt-0.5">
                                {{ $pengepul->nama_lengkap }} &bull; {{ $pengepul->kabupaten ?: 'Wilayah belum diisi' }}
                            </p>
                            <p class="text-xs font-bold text-primary mt-1">
                                {{ $pengepul->harga_beli_per_kg ? 'Rp '.number_format($pengepul->harga_beli_per_kg, 0, ',', '.').'/Kg' : 'Harga belum dipasang' }}
                            </p>
                        </div>
                        <div class="flex flex-col items-end gap-1.5 shrink-0">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ ($pengepul->status_beli_aktif ?? true) ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                {{ ($pengepul->status_beli_aktif ?? true) ? 'Buka' : 'Tutup' }}
                            </span>
                            <span class="text-xs text-slate-600">{{ $pengepul->pengepul_conversations_count }} chat</span>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-600 text-sm">
                        Belum ada akun Pembeli terdaftar.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
