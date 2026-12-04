@extends('layouts.app')

@section('title', 'Kata Sandi Berhasil Diubah')
@section('body_class', 'bg-[#134E48]')

@section('content')
<div class="relative w-full min-h-screen flex items-center justify-center p-4 overflow-hidden bg-gradient-to-br from-[#134E48] via-[#1A675C] to-[#0F3E38]">
    <!-- Ambient glow decorative circles (Terkunci dalam container overflow-hidden) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#23736B]/30 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#A1B307]/15 rounded-full blur-3xl"></div>
    </div>

    <!-- Floating White Card (Sesuai Figma 01f_Berhasil) -->
    <div class="relative z-10 w-full max-w-[390px] bg-white rounded-3xl shadow-2xl p-7 sm:p-8 border border-slate-100 text-center">
        <!-- Logo SIPKaret (Sesuai Figma) -->
        <div class="mb-5">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 mb-3 group">
                <div class="w-10 h-10 rounded-xl bg-[#A1B307] flex items-center justify-center shadow-md shadow-[#A1B307]/25 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-leaf text-white text-base"></i>
                </div>
                <div class="text-left">
                    <span class="text-lg font-extrabold tracking-tight text-[#1A5A54] block leading-tight">SIP<span class="text-slate-800">Karet</span></span>
                    <span class="text-[9px] font-bold text-slate-400 tracking-wider uppercase block">PETANI KARET</span>
                </div>
            </a>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Berhasil</h2>
            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                Kata sandi berhasil diubah. Silakan masuk kembali.
            </p>
        </div>

        <!-- Icon Check Berhasil (Sesuai Figma 01f) -->
        <div class="py-3">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#E6F4F1] border border-[#BCE3DB] flex items-center justify-center text-[#1A5A54] text-2xl shadow-xs">
                <i class="fa-solid fa-check"></i>
            </div>
        </div>

        <!-- Tombol MASUK (Sesuai Figma 01f) -->
        <div class="pt-2">
            <a href="{{ route('login') }}"
                class="w-full py-3 rounded-xl bg-[#1A5A54] hover:bg-[#134540] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-[#1A5A54]/20 transition-all flex items-center justify-center transform active:scale-98">
                MASUK
            </a>
        </div>
    </div>
</div>
@endsection
