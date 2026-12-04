@extends('layouts.dashboard')

@section('title', 'Beranda Pembeli')
@section('header_title', 'Beranda Pembeli Getah')

@section('subcontent')
@php
    $isLapakBuka = $user->status_beli_aktif ?? true;
    $avatarUrl = $user->avatarUrl();
@endphp

<div class="max-w-4xl space-y-4">
    <!-- Ringkasan Singkat Identitas Lapak + Motif Batik Daun Karet + Tombol Kotak Chat Kompak -->
    <div class="relative overflow-hidden bg-gradient-to-r from-[#0D2E2B] via-[#144842] to-[#1A5A54] bg-batik-daun rounded-2xl p-4 sm:p-5 text-white border border-emerald-500/20 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
        <div class="flex items-center gap-3.5 min-w-0">
            <a href="{{ route('akun') }}" class="w-12 h-12 rounded-full overflow-hidden bg-white/10 border border-white/20 flex items-center justify-center text-accent shrink-0 shadow-xs" title="Ubah foto profil">
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="Foto {{ $user->displayName() }}" class="w-full h-full object-cover">
                @else
                    <i class="fa-solid fa-store text-lg"></i>
                @endif
            </a>
            <div class="min-w-0 space-y-1">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $isLapakBuka ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/30' : 'bg-amber-500/20 text-amber-200 border border-amber-400/30' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $isLapakBuka ? 'bg-[#D9EF1A]' : 'bg-amber-300' }}"></span>
                        <span>{{ $isLapakBuka ? 'Lapak Buka' : 'Lapak Tutup' }}</span>
                    </span>
                    <span class="text-[11px] text-emerald-100/85 truncate">
                        <i class="fa-solid fa-location-dot text-accent text-[10px] mr-0.5"></i>{{ $user->kabupaten ?: 'Wilayah belum diatur' }}
                    </span>
                </div>
                <h2 class="text-lg sm:text-xl font-extrabold tracking-tight truncate">{{ $user->displayName() }}</h2>
                <p class="text-xs text-emerald-100/90 truncate">
                    Pemilik: <span class="font-semibold text-white">{{ $user->nama_lengkap }}</span>
                    @if($user->alamat_lapak)
                        &bull; {{ $user->alamat_lapak }}
                    @endif
                </p>
            </div>
        </div>

        <a href="{{ route('chat.index') }}" class="shrink-0 inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-accent hover:bg-[#b2c50a] text-[#0D2E2B] font-extrabold text-xs shadow-xs transition-colors">
            <i class="fa-solid fa-comments text-xs"></i>
            <span>Kotak Chat</span>
            @if($totalPesanBelumDibaca > 0)
                <span class="px-1.5 py-0.5 rounded-full bg-[#0D2E2B] text-white text-[10px] leading-none">{{ $totalPesanBelumDibaca }}</span>
            @endif
        </a>
    </div>

    <!-- Ringkasan 4 Indikator Utama Pembeli (Ringan & Fokus 1 Layar) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <!-- 1. Harga Beli Aktif -->
        <a href="{{ route('pengepul.harga') }}" class="bg-white rounded-2xl p-3.5 sm:p-4 border border-slate-200/90 shadow-2xs hover:border-primary/40 transition-colors block">
            <div class="flex items-center justify-between gap-2 mb-2">
                <span class="text-[11px] font-bold text-slate-500">Harga Beli Aktif</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-primary flex items-center justify-center text-xs shrink-0">
                    <i class="fa-solid fa-tags"></i>
                </span>
            </div>
            @if($user->harga_beli_per_kg)
                <p class="text-base sm:text-lg font-extrabold text-primary leading-tight">Rp {{ number_format((float) $user->harga_beli_per_kg, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">per Kg &bull; Ubah di Harga</p>
            @else
                <p class="text-sm font-extrabold text-amber-700 leading-tight">Belum diatur</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Ketuk untuk atur harga</p>
            @endif
        </a>

        <!-- 2. Status Lapak -->
        <a href="{{ route('pengepul.harga') }}" class="bg-white rounded-2xl p-3.5 sm:p-4 border border-slate-200/90 shadow-2xs hover:border-primary/40 transition-colors block">
            <div class="flex items-center justify-between gap-2 mb-2">
                <span class="text-[11px] font-bold text-slate-500">Status Lapak</span>
                <span class="w-7 h-7 rounded-lg {{ $isLapakBuka ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }} flex items-center justify-center text-xs shrink-0">
                    <i class="fa-solid fa-store"></i>
                </span>
            </div>
            <p class="text-base sm:text-lg font-extrabold {{ $isLapakBuka ? 'text-emerald-700' : 'text-amber-700' }} leading-tight">
                {{ $isLapakBuka ? 'Buka' : 'Tutup' }}
            </p>
            <p class="text-[11px] text-slate-500 truncate mt-0.5">{{ $user->kabupaten ?: 'Belum pilih kabupaten' }}</p>
        </a>

        <!-- 3. Pesan Belum Dibaca -->
        <a href="{{ route('chat.index') }}" class="bg-white rounded-2xl p-3.5 sm:p-4 border border-slate-200/90 shadow-2xs hover:border-primary/40 transition-colors block">
            <div class="flex items-center justify-between gap-2 mb-2">
                <span class="text-[11px] font-bold text-slate-500">Pesan Masuk</span>
                <span class="w-7 h-7 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center text-xs shrink-0">
                    <i class="fa-solid fa-comments"></i>
                </span>
            </div>
            <p class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">
                {{ $totalPesanBelumDibaca }} <span class="text-xs font-bold text-slate-500">baru</span>
            </p>
            <p class="text-[11px] text-slate-500 mt-0.5">{{ $totalPercakapan }} percakapan aktif</p>
        </a>

        <!-- 4. Petani Terdaftar -->
        <a href="{{ route('pengepul.petani') }}" class="bg-white rounded-2xl p-3.5 sm:p-4 border border-slate-200/90 shadow-2xs hover:border-primary/40 transition-colors block">
            <div class="flex items-center justify-between gap-2 mb-2">
                <span class="text-[11px] font-bold text-slate-500">Petani Karet</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-primary flex items-center justify-center text-xs shrink-0">
                    <i class="fa-solid fa-people-group"></i>
                </span>
            </div>
            <p class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">{{ number_format($totalPetaniTerdaftar, 0, ',', '.') }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Lihat direktori petani</p>
        </a>
    </div>

    <!-- Catatan Singkat Lapak (Hanya Ringkasan, Tanpa Mencampur Menu Lain) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 flex items-start gap-3">
        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-primary flex items-center justify-center text-xs shrink-0 mt-0.5">
            <i class="fa-solid fa-circle-info"></i>
        </span>
        <div class="min-w-0 text-xs text-slate-600 leading-relaxed">
            @if($user->catatan_pembelian)
                <p class="font-bold text-slate-900">Syarat Pembelian Lapak Anda</p>
                <p class="mt-0.5">{{ $user->catatan_pembelian }}</p>
            @else
                <p class="font-bold text-slate-900">Tips Pembeli Harian</p>
                <p class="mt-0.5">Perbarui harga beli setiap pagi di menu <strong>Harga &amp; Lapak</strong> agar lapak Anda selalu tampil di urutan atas petani sekitar.</p>
            @endif
        </div>
    </div>
</div>
@endsection
