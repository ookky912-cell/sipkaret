@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('header_title', 'Dashboard Administrator SIPKaret')

@section('subcontent')
<div class="w-full space-y-4">
    <!-- Top Welcome Banner Ringkas & Motif Batik Daun Karet -->
    <div id="tour-admin-hero" class="relative overflow-hidden p-4 sm:p-5 rounded-2xl bg-gradient-to-r from-[#0D2E2B] via-[#144842] to-primary bg-batik-daun text-white shadow-sm border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
        <div class="min-w-0">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-accent/20 text-[#D9EF1A] text-[10px] font-bold uppercase tracking-wider mb-1.5 border border-accent/30">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Panel Administrator</span>
            </span>
            <h2 class="text-lg sm:text-xl font-extrabold tracking-tight truncate">
                Selamat Datang, {{ auth()->user()->nama_lengkap }}
            </h2>
            <p class="text-xs text-emerald-100/90 mt-0.5">
                Ringkasan statistik aktivitas platform SIPKaret secara real-time.
            </p>
        </div>

        <a href="{{ route('admin.users') }}" class="shrink-0 inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-accent hover:bg-[#b2c50a] text-[#0D2E2B] font-extrabold text-xs shadow-xs transition-colors">
            <i class="fa-solid fa-users-gear"></i>
            <span>Kelola Pengguna</span>
        </a>
    </div>

    <!-- 6 Metrik Global Platform (Padat & Fokus Ringkasan Admin) -->
    <div id="tour-admin-stats" class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-3.5">
        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center justify-between gap-2.5">
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Petani Terdaftar</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5 block">{{ $totalPetani }}</span>
            </div>
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-sm sm:text-base shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center justify-between gap-2.5">
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Pengepul Terdaftar</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5 block">{{ $totalPengepul }}</span>
            </div>
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-sm sm:text-base shrink-0">
                <i class="fa-solid fa-store"></i>
            </div>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center justify-between gap-2.5">
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Lapak Aktif Buka</span>
                <span class="text-xl sm:text-2xl font-extrabold text-emerald-700 mt-0.5 block">{{ $totalPengepulAktif }}</span>
            </div>
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 text-primary flex items-center justify-center text-sm sm:text-base shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center justify-between gap-2.5">
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Pengguna Online</span>
                <span class="text-xl sm:text-2xl font-extrabold text-emerald-700 mt-0.5 block">{{ $totalPenggunaOnline }}</span>
                <span class="text-[11px] text-slate-500 block truncate">Aktif di web saat ini</span>
            </div>
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm sm:text-base shrink-0">
                <i class="fa-solid fa-signal"></i>
            </div>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center justify-between gap-2.5">
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Wilayah Terjangkau</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5 block">{{ $totalWilayahAktif }}</span>
                <span class="text-[11px] text-slate-500 block truncate">Kabupaten / daerah</span>
            </div>
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] flex items-center justify-center text-sm sm:text-base shrink-0">
                <i class="fa-solid fa-location-dot"></i>
            </div>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center justify-between gap-2.5">
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Obrolan Aktif</span>
                <span class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5 block">{{ $totalChatAktif }}</span>
                <span class="text-[11px] text-slate-500 block truncate">{{ $totalPesanChat }} pesan</span>
            </div>
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-sm sm:text-base shrink-0">
                <i class="fa-solid fa-comments"></i>
            </div>
        </div>
    </div>
</div>
@endsection
