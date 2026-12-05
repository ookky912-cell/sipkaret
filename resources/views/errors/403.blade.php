@extends('layouts.app')

@section('title', 'Akses Terbatas')
@section('body_class', 'bg-[#0D2E2B]')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#0D2E2B] via-[#134540] to-[#0F3E38] bg-batik-daun flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-7 sm:p-9 border border-white/15 text-center sip-enter">
        <!-- Logo SIPKaret -->
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 mb-5 group">
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#A1B307] to-[#B5C70B] flex items-center justify-center shadow-md shadow-[#A1B307]/25">
                <i class="fa-solid fa-leaf text-white text-lg"></i>
            </div>
            <div class="text-left">
                <span class="text-xl font-extrabold tracking-tight text-[#1A5A54] block leading-tight">SIP<span class="text-slate-900">Karet</span></span>
                <span class="text-[9px] font-bold text-slate-400 tracking-[0.18em] uppercase block">PETANI KARET</span>
            </div>
        </a>

        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-4 text-2xl border border-amber-200/70">
            <i class="fa-solid fa-lock"></i>
        </div>

        <span class="inline-block px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-bold mb-3">
            Akses Terbatas
        </span>

        <h1 class="text-xl font-extrabold text-slate-900 mb-2">
            Halaman Tidak Dapat Diakses
        </h1>

        <p class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed">
            Halaman ini khusus untuk peran pengguna lain. Misalnya, menu khusus Petani (seperti Catat Hasil atau Beranda Petani) tidak dibuka dengan akun Pengepul, dan sebaliknya.
        </p>

        @auth
            @php
                $statusAkses = match (true) {
                    auth()->user()->isAdmin() => 'Administrator',
                    auth()->user()->isPengepul() => auth()->user()->hasTwoFactorEnabled() ? 'Pengepul Terverifikasi' : 'Pengepul',
                    default => auth()->user()->hasTwoFactorEnabled() ? 'Petani Terverifikasi' : 'Petani',
                };
                $berandaUrl = match (true) {
                    auth()->user()->isAdmin() => route('admin.dashboard'),
                    auth()->user()->isPengepul() => route('pengepul.dashboard'),
                    default => route('beranda'),
                };
                $berandaLabel = match (true) {
                    auth()->user()->isAdmin() => 'Kembali ke Panel Admin',
                    auth()->user()->isPengepul() => 'Kembali ke Beranda Pengepul',
                    default => 'Kembali ke Beranda Petani',
                };
            @endphp
            <p class="text-xs text-slate-600 bg-slate-50 border border-slate-200/80 rounded-xl px-3 py-2 mb-6">
                Status akses aktif: <strong class="text-slate-900">{{ $statusAkses }}</strong>
            </p>
        @endauth

        <div class="space-y-2.5">
            @auth
                <a href="{{ $berandaUrl }}" class="w-full py-3 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-xs uppercase tracking-wider block transition-all shadow-md shadow-[#144842]/20">
                    {{ $berandaLabel }}
                </a>
                <a href="{{ route('akun') }}" class="w-full py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs block transition-colors">
                    Buka Pengaturan Akun
                </a>
            @else
                <a href="{{ route('login') }}" class="w-full py-3 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-xs uppercase tracking-wider block transition-all shadow-md shadow-[#144842]/20">
                    Masuk ke Akun
                </a>
                <a href="{{ route('landing') }}" class="w-full py-2.5 rounded-xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold text-xs block transition-colors">
                    Kembali ke Halaman Utama
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
