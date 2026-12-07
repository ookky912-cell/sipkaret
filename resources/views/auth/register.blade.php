@extends('layouts.app')

@section('title', 'Pendaftaran Petani')
@section('body_class', 'bg-[#0D2E2B]')

@section('content')
<div class="relative w-full min-h-screen flex items-center justify-center p-4 sm:p-6 overflow-hidden bg-gradient-to-br from-[#0D2E2B] via-[#134540] to-[#0F3E38] bg-batik-daun">
    <!-- Split Card Ala Portal Polbeng (Kiri Foto Kebun Karet HD, Kanan Form Pendaftaran) -->
    <div class="relative z-10 w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-12 border border-white/15 my-6 sip-enter">

        <!-- Sisi Kiri: Banner Foto Kebun Karet HD -->
        <div class="hidden md:flex md:col-span-5 relative flex-col justify-end p-8 text-white overflow-hidden">
            <img src="{{ asset('images/kebun-karet.jpg') }}?v=3" alt="Kebun Karet SIPKaret" decoding="async" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-[#081F1D]/95 via-[#0D2E2B]/45 to-[#0D2E2B]/30"></div>

            <div class="relative z-10 space-y-2.5">
                <div class="inline-block">
                    <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-accent block">BERGABUNG GRATIS</span>
                    <span class="block w-16 h-[2.5px] bg-accent mt-1.5 rounded-full"></span>
                </div>
                <h1 class="text-2xl font-light tracking-tight leading-snug text-white">
                    Akun Digital <br>
                    <strong class="font-extrabold">Petani Karet Indonesia</strong>
                </h1>
                <p class="text-xs text-emerald-100/80 leading-relaxed">
                    Kelola catatan sadapan harian, transaksi pengepul, dan perbandingan harga daerah dalam satu tempat.
                </p>
            </div>
        </div>

        <!-- Sisi Kanan: Form Registrasi -->
        <div class="md:col-span-7 p-6 sm:p-8 lg:p-9 bg-white" x-data="{ jenisAkun: '{{ old('jenis_akun', request()->query('role') === 'pengepul' ? 'pengepul' : 'petani') }}' }">
            <div class="text-center mb-5">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 mb-2.5 group">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#A1B307] to-[#B5C70B] flex items-center justify-center shadow-md shadow-[#A1B307]/25 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-leaf text-white text-base"></i>
                    </div>
                    <div class="text-left">
                        <span class="text-lg font-extrabold tracking-tight text-[#1A5A54] block leading-tight">SIP<span class="text-slate-900">Karet</span></span>
                        <span class="text-[9px] font-bold text-slate-400 tracking-[0.18em] uppercase block">PETANI &amp; PENGEPUL</span>
                    </div>
                </a>
                <h2 class="text-xl font-extrabold text-slate-900 tracking-tight" x-text="jenisAkun === 'pengepul' ? 'Pendaftaran Akun Pengepul' : 'Pendaftaran Akun Petani'">Pendaftaran Akun Petani</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Pilih jenis akun dan isi data singkat di bawah ini</p>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-3.5">
                @csrf

                <!-- Pemilih Jenis Akun: Petani Karet atau Pengepul -->
                <div>
                    <span class="block text-xs font-bold text-slate-700 mb-1.5">
                        Daftar Sebagai <span class="text-rose-500">*</span>
                    </span>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="relative flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
                            :class="jenisAkun === 'petani' ? 'border-[#1A5A54] bg-emerald-50/70 ring-2 ring-[#1A5A54]/20' : 'border-slate-300 hover:border-slate-400 bg-white'">
                            <input type="radio" name="jenis_akun" value="petani" x-model="jenisAkun" class="sr-only">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-xs shrink-0"
                                :class="jenisAkun === 'petani' ? 'bg-[#1A5A54] text-white' : 'bg-slate-100 text-slate-600'">
                                <i class="fa-solid fa-seedling"></i>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-xs sm:text-sm font-extrabold text-slate-900 leading-tight">Petani Karet</span>
                                <span class="block text-[11px] text-slate-600">Catat sadapan &amp; jual</span>
                            </span>
                        </label>

                        <label class="relative flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition-all"
                            :class="jenisAkun === 'pengepul' ? 'border-[#1A5A54] bg-emerald-50/70 ring-2 ring-[#1A5A54]/20' : 'border-slate-300 hover:border-slate-400 bg-white'">
                            <input type="radio" name="jenis_akun" value="pengepul" x-model="jenisAkun" class="sr-only">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center text-xs shrink-0"
                                :class="jenisAkun === 'pengepul' ? 'bg-[#1A5A54] text-white' : 'bg-slate-100 text-slate-600'">
                                <i class="fa-solid fa-store"></i>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-xs sm:text-sm font-extrabold text-slate-900 leading-tight">Pengepul</span>
                                <span class="block text-[11px] text-slate-600">Pasang harga &amp; chat</span>
                            </span>
                        </label>
                    </div>
                    @error('jenis_akun')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="nama_lengkap" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required autofocus
                            placeholder="Nama lengkap Anda"
                            class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('nama_lengkap') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                        @error('nama_lengkap')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="contoh@email.com"
                            class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                        @error('email')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Field Khusus Petani vs Pengepul -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 items-end">
                    <div x-show="jenisAkun === 'petani'">
                        <label for="luas_lahan" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Luas Lahan <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.1" id="luas_lahan" name="luas_lahan" value="{{ old('luas_lahan') }}"
                                placeholder="0.0"
                                class="w-full pl-3.5 pr-12 py-2.5 rounded-xl border {{ $errors->has('luas_lahan') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                                Ha
                            </span>
                        </div>
                        @error('luas_lahan')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="jenisAkun === 'pengepul'" x-cloak>
                        <label for="nama_usaha" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Nama Lapak / Usaha <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                        </label>
                        <input type="text" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha') }}"
                            placeholder="Contoh: Lapak Karet Sumber Makmur"
                            class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('nama_usaha') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                        @error('nama_usaha')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kabupaten" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            <span x-text="jenisAkun === 'pengepul' ? 'Kabupaten Operasional' : 'Kabupaten Kebun'">Kabupaten Kebun</span>
                            <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                        </label>
                        <select id="kabupaten" name="kabupaten"
                            class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('kabupaten') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                            <option value="">-- Pilih Kabupaten --</option>
                            @foreach($daftarKabupaten ?? [] as $provinsi => $kabupatenList)
                                <optgroup label="{{ $provinsi }}">
                                    @foreach($kabupatenList as $kab)
                                        <option value="{{ $kab }}" {{ old('kabupaten') === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('kabupaten')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Harga Beli & Alamat Lapak (Muncul jika memilih Pengepul) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 items-end" x-show="jenisAkun === 'pengepul'" x-cloak>
                    <div>
                        <label for="harga_beli_per_kg" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Harga Beli Awal <span class="text-slate-400 font-normal lowercase">(Rp/Kg)</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">Rp</span>
                            <input type="number" step="100" min="1000" id="harga_beli_per_kg" name="harga_beli_per_kg" value="{{ old('harga_beli_per_kg') }}"
                                placeholder="Contoh: 12500"
                                class="w-full pl-9 pr-12 py-2.5 rounded-xl border {{ $errors->has('harga_beli_per_kg') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">/Kg</span>
                        </div>
                        @error('harga_beli_per_kg')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat_lapak" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Lokasi / Alamat Lapak <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                        </label>
                        <input type="text" id="alamat_lapak" name="alamat_lapak" value="{{ old('alamat_lapak') }}"
                            placeholder="Contoh: Kec. Bantan, Bengkalis"
                            class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('alamat_lapak') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                        @error('alamat_lapak')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="password" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Kata Sandi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                placeholder="Minimal 8 karakter"
                                class="w-full px-3.5 pr-10 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                            <button type="button" onclick="togglePasswordVisibility('password', 'eye-icon-reg1')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Tampilkan sandi">
                                <i id="eye-icon-reg1" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                            Konfirmasi Sandi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                placeholder="Ulangi kata sandi"
                                class="w-full px-3.5 pr-10 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'eye-icon-reg2')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none" title="Tampilkan sandi">
                                <i id="eye-icon-reg2" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#1A5A54] hover:bg-[#134540] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-[#1A5A54]/20 transition-all mt-2 transform active:scale-98" x-text="jenisAkun === 'pengepul' ? 'Daftar Akun Pengepul' : 'Daftar Akun Petani'">
                    Daftar Akun Petani
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-slate-100 text-center text-xs text-slate-600">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-bold text-[#1A5A54] hover:underline ml-1">Masuk di sini</a>
            </div>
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
