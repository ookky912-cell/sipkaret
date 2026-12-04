@extends('layouts.dashboard')

@section('title', 'Beranda')
@section('header_title', 'Beranda Petani Karet')

@section('subcontent')
@php
    $rekomendasi = $cuacaHariIni?->rekomendasiNgaret?->rekomendasi ?? 'sadap';
    $isSadap = $rekomendasi === 'sadap';
@endphp

<div class="max-w-5xl space-y-4">
    <!-- 1. Banner Sambutan Ringkas & Motif Batik Daun Karet -->
    <div id="tour-dash-hero" class="relative overflow-hidden rounded-2xl p-4 sm:p-6 text-white shadow-sm border border-emerald-500/20 bg-gradient-to-r from-[#0D2E2B] via-[#144842] to-[#1A5A54] bg-batik-daun flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
        <div class="min-w-0 space-y-1">
            <p class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider">
                {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }} &bull; {{ $user->kabupaten ?: 'Riau' }}
            </p>
            <h2 class="text-lg sm:text-2xl font-extrabold tracking-tight text-white truncate">
                Selamat Datang, {{ $user->nama_lengkap }}
            </h2>
            <p class="text-xs text-emerald-100/90">
                Ringkasan kondisi kebun karet Anda hari ini.
            </p>
        </div>

        <a href="{{ route('chat.index') }}" class="shrink-0 inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-accent hover:bg-[#b2c50a] text-[#0D2E2B] font-extrabold text-xs shadow-xs transition-colors">
            <i class="fa-solid fa-comments text-xs"></i>
            <span>Kotak Chat</span>
        </a>
    </div>

    <!-- 2. Strip Status Saran Sadap Hari Ini (Ringkas 1 Baris) -->
    <div id="tour-dash-cuaca-summary" class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-3.5 sm:p-4 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl {{ $isSadap ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }} flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid {{ $isSadap ? 'fa-cloud-sun' : 'fa-cloud-showers-heavy' }}"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Saran Sadap Hari Ini</span>
                <p class="text-sm font-extrabold text-slate-900 truncate">
                    {{ ucfirst($cuacaHariIni->kondisi_cuaca ?? 'Cerah') }} &bull; {{ $cuacaHariIni->suhu ?? 28 }}&deg;C
                </p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider shrink-0 {{ $isSadap ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
            {{ $isSadap ? 'Waktu Baik' : 'Tunda' }}
        </span>
    </div>

    <!-- 3. Ringkasan 4 Angka Utama Kebun (Padat 2x2 di HP, 4 Kolom di Desktop) -->
    <div id="tour-dash-stats" class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3.5">
        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 truncate">Sadapan Hari Ini</span>
                <i class="fa-solid fa-calendar-check text-primary text-xs"></i>
            </div>
            <p class="text-base sm:text-xl font-extrabold {{ $sadapanHariIni ? 'text-emerald-700' : 'text-slate-700' }} truncate">
                {{ $sadapanHariIni ? number_format($sadapanHariIni->jumlah_kg, 1, ',', '.').' Kg' : 'Belum Ada' }}
            </p>
            <p class="text-[11px] text-slate-500 truncate">{{ $sadapanHariIni ? ($sadapanHariIni->catatan ?: 'Tersimpan') : date('d/m/Y') }}</p>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 truncate">Panen Bulan Ini</span>
                <i class="fa-solid fa-scale-balanced text-primary text-xs"></i>
            </div>
            <p class="text-base sm:text-xl font-extrabold text-slate-900 truncate">
                {{ number_format($totalGetahBulanIni, 1, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Kg</span>
            </p>
            <p class="text-[11px] text-slate-500 truncate">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM Y') }}</p>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 truncate">Harga Terkini</span>
                <i class="fa-solid fa-tag text-primary text-xs"></i>
            </div>
            <p class="text-base sm:text-xl font-extrabold text-primary truncate">
                {{ $hargaTerkini ? 'Rp '.number_format($hargaTerkini->harga_per_kg, 0, ',', '.') : 'Belum Ada' }}
            </p>
            <p class="text-[11px] text-slate-500 truncate">{{ $hargaTerkini ? ($hargaTerkini->sumber_harga ?: 'Pembeli') : 'Menunggu pembeli' }}</p>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 truncate">Luas Kebun</span>
                <i class="fa-solid fa-tree text-primary text-xs"></i>
            </div>
            <p class="text-base sm:text-xl font-extrabold text-slate-900 truncate">
                {{ $user->luas_lahan ? number_format((float) $user->luas_lahan, 1, ',', '.').' Ha' : 'Belum Diatur' }}
            </p>
            <p class="text-[11px] text-slate-500 truncate">{{ $user->kabupaten ?: 'Wilayah Riau' }}</p>
        </div>
    </div>

    <!-- 4. Tips Singkat Lapangan (Ringan, 1 Baris) -->
    <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 text-xs text-emerald-950 flex items-start gap-2.5">
        <i class="fa-solid fa-lightbulb text-[#8c9c06] mt-0.5 shrink-0"></i>
        <span><strong>Tips Kebun:</strong> Irisan sadap miring 30&deg; pada pagi hari (07.00 &ndash; 11.30 WIB) menghasilkan aliran getah lebih optimal.</span>
    </div>
</div>
@endsection
