@extends('layouts.app')

@section('title', 'Masuk Akun')
@section('body_class', 'bg-[#F5F2EB] text-[#102822]')

@section('content')
<div class="w-full min-h-screen flex items-center justify-center p-4 sm:p-6 bg-[#F5F2EB]">
    <div class="w-full max-w-4xl bg-white rounded-xl border border-[#102822]/15 overflow-hidden grid grid-cols-1 md:grid-cols-12 my-auto">

        <!-- Sisi Kiri: Foto Kebun Karet & Editorial Caption -->
        <div class="hidden md:flex md:col-span-6 relative flex-col justify-between p-8 text-[#F5F2EB] overflow-hidden min-h-[540px] bg-[#0F2B24]">
            <img src="{{ asset('images/kebun-karet.jpg') }}?v=3" alt="Kebun Karet SIPKaret" decoding="async" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0A1E19]/92 via-[#0F2B24]/45 to-[#0A1E19]/35"></div>

            <a href="{{ route('landing') }}" class="relative z-10 inline-flex items-center gap-2 text-xs font-semibold text-[#F5F2EB]/85 hover:text-[#F5F2EB] transition-colors w-fit">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali ke beranda</span>
            </a>

            <div class="relative z-10 space-y-2.5">
                <h1 class="font-editorial text-3xl font-semibold leading-tight text-[#F5F2EB]">
                    Sistem Informasi Petani Karet
                </h1>
                <p class="text-sm text-[#F5F2EB]/80 leading-relaxed max-w-xs">
                    Catat hasil sadapan, pantau harga getah daerah, dan kelola pembukuan kebun Anda dari satu akun.
                </p>
            </div>
        </div>

        <!-- Sisi Kanan: Form Masuk -->
        <div class="md:col-span-6 p-6 sm:p-9 lg:p-10 flex flex-col justify-center bg-white">
            <div class="mb-6 space-y-1.5">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 mb-2">
                    <span class="w-8 h-8 rounded-lg bg-[#0F2B24] text-[#C6D918] flex items-center justify-center">
                        <i class="fa-solid fa-leaf text-sm"></i>
                    </span>
                    <span class="text-lg font-extrabold tracking-tight text-[#0F2B24]">SIP<span class="text-[#788705]">Karet</span></span>
                </a>
                <h2 class="font-editorial text-2xl font-semibold text-[#102822]">Masuk Akun</h2>
                <p class="text-sm text-[#4D625C]">Masukkan email dan kata sandi akun petani atau pengepul Anda.</p>
            </div>

            @if(session('success'))
                <div class="mb-4 p-3 rounded-lg bg-[#EEF6F2] border border-[#174B41]/25 text-[#174B41] text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 p-3 rounded-lg bg-[#F5F2EB] border border-[#102822]/15 text-[#102822] text-xs font-semibold">
                    {{ session('info') }}
                </div>
            @endif

            <!-- Login Google Resmi -->
            <div class="mb-4">
                <a href="{{ route('auth.social', 'google') }}" class="flex items-center justify-center gap-2.5 w-full py-2.5 px-4 rounded-lg border border-[#102822]/20 hover:bg-[#F5F2EB] text-[#102822] text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.25v3.15C3.26 21.36 7.33 24 12 24Z"/>
                        <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.25C.45 8.18 0 9.98 0 12s.45 3.82 1.25 5.42l4.03-3.15Z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.25 6.58l4.03 3.15c.95-2.83 3.6-4.98 6.72-4.98Z"/>
                    </svg>
                    <span>Masuk dengan Google</span>
                </a>
            </div>

            <div class="relative my-4 flex items-center justify-center">
                <div class="border-t border-[#102822]/12 w-full"></div>
                <span class="bg-white px-3 text-xs text-[#4D625C] shrink-0">atau dengan email</span>
                <div class="border-t border-[#102822]/12 w-full"></div>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#102822] mb-1.5">
                        Email <span class="text-[#B42336]">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="contoh@email.com"
                        class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has('login') || $errors->has('email') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                    @error('email')
                        <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#102822] mb-1.5">
                        Kata Sandi <span class="text-[#B42336]">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                            placeholder="Masukkan kata sandi"
                            class="w-full px-3.5 pr-10 py-2.5 rounded-lg border {{ $errors->has('login') || $errors->has('password') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#4D625C] hover:text-[#102822]" title="Tampilkan sandi" aria-label="Tampilkan sandi">
                            <i id="eye-icon" class="fa-regular fa-eye text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                    @enderror

                    <div class="flex items-center justify-between mt-2.5">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#0F2B24] border-[#102822]/30">
                            <span class="text-xs text-[#4D625C]">Ingat saya</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#174B41] hover:underline">
                            Lupa kata sandi?
                        </a>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-lg bg-[#0F2B24] hover:bg-[#174B41] text-[#F5F2EB] font-bold text-sm transition-colors">
                    Masuk
                    <span class="sr-only">Masuk ke Beranda</span>
                </button>

                @if($errors->has('login'))
                    <div class="mt-3 p-2.5 rounded-lg bg-[#FFF5F5] border border-[#B42336]/30 text-[#B42336] text-xs font-semibold text-center">
                        {{ $errors->first('login') }}
                    </div>
                @endif
            </form>

            <div class="mt-6 pt-4 border-t border-[#102822]/12 text-center text-xs text-[#4D625C]">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="font-semibold text-[#174B41] hover:underline ml-1">Daftar sekarang</a>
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
