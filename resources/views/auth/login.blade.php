@extends('layouts.app')

@section('title', 'Masuk Akun')
@section('body_class', 'bg-[#0D2E2B]')

@section('content')
<div class="relative w-full min-h-screen flex items-center justify-center p-4 sm:p-6 overflow-hidden bg-gradient-to-br from-[#0D2E2B] via-[#134540] to-[#0F3E38] bg-batik-daun">
    <!-- Split Card Ala Portal Polbeng (Kiri Foto Kebun Karet HD, Kanan Form Masuk) -->
    <div class="relative z-10 w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-12 border border-white/15 my-auto sip-enter">

        <!-- Sisi Kiri: Banner Foto Kebun Karet HD + Teks Selamat Datang -->
        <div class="hidden md:flex md:col-span-6 relative flex-col justify-end p-8 text-white overflow-hidden min-h-[540px]">
            <img src="{{ asset('images/kebun-karet.jpg') }}?v=3" alt="Kebun Karet SIPKaret" decoding="async" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-[#081F1D]/95 via-[#0D2E2B]/45 to-[#0D2E2B]/30"></div>

            <!-- Teks Selamat Datang di pojok kiri bawah (gaya Polbeng) -->
            <div class="relative z-10 space-y-2.5">
                <div class="inline-block">
                    <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-accent block">SELAMAT DATANG</span>
                    <span class="block w-16 h-[2.5px] bg-accent mt-1.5 rounded-full"></span>
                </div>
                <h1 class="text-2xl lg:text-3xl font-light tracking-tight leading-snug text-white">
                    Sistem Informasi <br>
                    <strong class="font-extrabold">Petani Karet (SIPKaret)</strong>
                </h1>
                <p class="text-xs text-emerald-100/80 leading-relaxed max-w-xs">
                    Catat hasil sadapan, pantau harga getah daerah, dan kelola pembukuan kebun Anda dari satu akun.
                </p>
            </div>
        </div>

        <!-- Sisi Kanan: Form Masuk Akun -->
        <div class="md:col-span-6 p-7 sm:p-9 lg:p-10 flex flex-col justify-center bg-white">
            <!-- Logo SIPKaret -->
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
                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Masuk Akun</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Masukkan email dan kata sandi akun petani atau pengepul Anda</p>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-base text-emerald-600 flex-shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 p-3 rounded-xl bg-teal-50 border border-teal-200 text-primary-dark text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-base text-primary flex-shrink-0"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <!-- Social Login di Atas (gaya Portal Polbeng) -->
            <div class="grid grid-cols-2 gap-3 mb-4">
                <a href="{{ route('auth.social', 'google') }}" class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-slate-200 hover:border-primary/40 hover:bg-emerald-50/40 text-slate-700 text-xs font-bold transition-all shadow-2xs group">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24Z"/>
                        <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.98 0 12s.45 3.82 1.25 5.42l4.03-3.15Z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98Z"/>
                    </svg>
                    <span class="group-hover:text-slate-900">Google</span>
                </a>

                <a href="{{ route('auth.social', 'facebook') }}" class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl border border-slate-200 hover:border-primary/40 hover:bg-emerald-50/40 text-slate-700 text-xs font-bold transition-all shadow-2xs group">
                    <svg class="w-4 h-4 shrink-0 text-[#1877F2] fill-current" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    <span class="group-hover:text-slate-900">Facebook</span>
                </a>
            </div>

            <div class="relative my-4 flex items-center justify-center">
                <div class="border-t border-slate-200 w-full"></div>
                <span class="bg-white px-3 text-[11px] font-semibold text-slate-500 shrink-0">atau lanjutkan dengan</span>
                <div class="border-t border-slate-200 w-full"></div>
            </div>

            <!-- Form Login -->
            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Email <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="contoh@email.com"
                        class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('login') || $errors->has('email') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                            placeholder="Masukkan kata sandi"
                            class="w-full px-3.5 pr-10 py-2.5 rounded-xl border {{ $errors->has('login') || $errors->has('password') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Tampilkan sandi">
                            <i id="eye-icon" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror

                    <div class="flex items-center justify-between mt-2.5">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#1A5A54] focus:ring-[#1A5A54] border-slate-300">
                            <span class="text-xs text-slate-600 font-medium">Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#1A5A54] hover:text-[#134540] hover:underline transition-colors">
                            Lupa kata sandi?
                        </a>
                    </div>
                </div>

                <button type="submit" class="sip-btn w-full py-3 rounded-xl bg-[#1A5A54] hover:bg-[#134540] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-[#1A5A54]/20 transition-all">
                    MASUK
                    <span class="sr-only">Masuk ke Beranda</span>
                </button>

                @if($errors->has('login'))
                    <div class="mt-3 p-2.5 rounded-xl bg-[#FFF1F2] border border-[#FECDD3] text-[#BE123C] text-xs font-semibold text-center flex items-center justify-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-sm flex-shrink-0"></i>
                        <span>{{ $errors->first('login') }}</span>
                    </div>
                @endif
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center text-xs text-slate-600">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="font-bold text-[#1A5A54] hover:underline ml-1">Daftar sekarang</a>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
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
