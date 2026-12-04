@extends('layouts.app')

@section('title', 'Sandi Baru')
@section('body_class', 'bg-[#134E48]')

@section('content')
<div class="relative w-full min-h-screen flex items-center justify-center p-4 overflow-hidden bg-gradient-to-br from-[#134E48] via-[#1A675C] to-[#0F3E38] bg-batik-daun">
    <!-- Ambient glow decorative circles (Terkunci dalam container overflow-hidden) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#23736B]/30 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#A1B307]/15 rounded-full blur-3xl"></div>
    </div>

    <!-- Floating White Card (Sesuai Figma 01e_Sandi_Baru) -->
    <div class="relative z-10 w-full max-w-[390px] bg-white rounded-3xl shadow-2xl p-7 sm:p-8 border border-slate-100">
        <!-- Logo SIPKaret Persis login.blade.php -->
        <div class="text-center mb-6">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 mb-3 group">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#A1B307] to-[#B5C70B] flex items-center justify-center shadow-md shadow-[#A1B307]/25 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-leaf text-white text-lg"></i>
                </div>
                <div class="text-left">
                    <span class="text-xl font-extrabold tracking-tight text-[#1A5A54] block leading-tight">SIP<span class="text-slate-900">Karet</span></span>
                    <span class="text-[9px] font-bold text-slate-400 tracking-[0.18em] uppercase block">PETANI KARET</span>
                </div>
            </a>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Sandi Baru</h2>
            <span class="sr-only">Buat Kata Sandi Baru</span>
            <p class="text-xs text-slate-500 mt-0.5">Buat kata sandi baru yang panjang dan mudah Anda ingat.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-2.5 rounded-xl bg-[#FFF1F2] border border-[#FECDD3] text-[#BE123C] text-xs font-semibold text-center flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-sm flex-shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Form Sandi Baru (Sesuai Figma 01e_Sandi_Baru) -->
        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Hidden Token & Email -->
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ old('email', $email) }}">

            @if(!$email)
                <div>
                    <label for="email" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                        EMAIL AKUN
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        placeholder="contoh@email.com"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                </div>
            @endif

            <!-- 1. KATA SANDI BARU -->
            <div>
                <label for="password" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                    KATA SANDI BARU
                </label>
                <div class="relative">
                    <input type="password" id="password" name="password" required autofocus
                        placeholder="Minimal 8 karakter"
                        class="w-full px-3.5 pr-10 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                    <button type="button" onclick="togglePasswordVisibility('password', 'eye-icon-1')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                        <i id="eye-icon-1" class="fa-regular fa-eye text-sm"></i>
                    </button>
                </div>
                <!-- Panduan berbasis panjang (boleh memakai spasi / passphrase) -->
                <p id="reset-strength-hint" class="text-[11px] text-slate-500 mt-1.5">Minimal 8 karakter (boleh memakai spasi dan mendukung tempel/password manager).</p>
                @error('password')
                    <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- 2. ULANGI KATA SANDI -->
            <div>
                <label for="password_confirmation" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1.5">
                    ULANGI KATA SANDI
                </label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        placeholder="Ulangi kata sandi"
                        class="w-full px-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                    <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'eye-icon-2')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none">
                        <i id="eye-icon-2" class="fa-regular fa-eye text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Tombol SIMPAN KATA SANDI (Sesuai Figma 01e) -->
            <button type="submit" class="w-full py-3 rounded-xl bg-[#1A5A54] hover:bg-[#134540] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-[#1A5A54]/20 transition-all flex items-center justify-center transform active:scale-98">
                SIMPAN KATA SANDI
            </button>
        </form>

        <div class="mt-5 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-[#1A5A54] hover:underline">
                Kembali ke Masuk
            </a>
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
