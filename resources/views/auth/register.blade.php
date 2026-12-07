@extends('layouts.app')

@section('title', 'Pendaftaran Petani')
@section('body_class', 'bg-[#F5F2EB] text-[#102822]')

@section('content')
<div class="w-full min-h-screen flex items-center justify-center p-4 sm:p-6 bg-[#F5F2EB]">
    <div class="w-full max-w-4xl bg-white rounded-xl border border-[#102822]/15 overflow-hidden grid grid-cols-1 md:grid-cols-12 my-6">

        <!-- Sisi Kiri: Foto Kebun Karet & Editorial Caption -->
        <div class="hidden md:flex md:col-span-5 relative flex-col justify-between p-8 text-[#F5F2EB] overflow-hidden bg-[#0F2B24]">
            <img src="{{ asset('images/kebun-karet.jpg') }}?v=3" alt="Kebun Karet SIPKaret" decoding="async" fetchpriority="high" class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0A1E19]/92 via-[#0F2B24]/45 to-[#0A1E19]/35"></div>

            <a href="{{ route('landing') }}" class="relative z-10 inline-flex items-center gap-2 text-xs font-semibold text-[#F5F2EB]/85 hover:text-[#F5F2EB] transition-colors w-fit">
                <i class="fa-solid fa-arrow-left text-[11px]"></i>
                <span>Kembali ke beranda</span>
            </a>

            <div class="relative z-10 space-y-2.5">
                <h1 class="font-editorial text-3xl font-semibold leading-tight text-[#F5F2EB]">
                    Akun Digital Petani &amp; Pengepul Karet
                </h1>
                <p class="text-sm text-[#F5F2EB]/80 leading-relaxed">
                    Kelola catatan sadapan harian, transaksi pengepul, dan perbandingan harga daerah dalam satu tempat.
                </p>
            </div>
        </div>

        <!-- Sisi Kanan: Form Registrasi -->
        <div class="md:col-span-7 p-6 sm:p-8 lg:p-9 bg-white" x-data="{ jenisAkun: '{{ old('jenis_akun', request()->query('role') === 'pengepul' ? 'pengepul' : 'petani') }}' }">
            <div class="mb-5 space-y-1">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 mb-2">
                    <span class="w-8 h-8 rounded-lg bg-[#0F2B24] text-[#C6D918] flex items-center justify-center">
                        <i class="fa-solid fa-leaf text-sm"></i>
                    </span>
                    <span class="text-lg font-extrabold tracking-tight text-[#0F2B24]">SIP<span class="text-[#788705]">Karet</span></span>
                </a>
                <h2 class="font-editorial text-2xl font-semibold text-[#102822]" x-text="jenisAkun === 'pengepul' ? 'Pendaftaran Akun Pengepul' : 'Pendaftaran Akun Petani'">Pendaftaran Akun Petani</h2>
                <p class="text-sm text-[#4D625C]">Pilih jenis akun dan isi data singkat di bawah ini.</p>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Pemilih Jenis Akun -->
                <div>
                    <span class="block text-xs font-semibold text-[#102822] mb-1.5">
                        Daftar sebagai <span class="text-[#B42336]">*</span>
                    </span>
                    <div class="grid grid-cols-2 gap-2.5">
                        <label class="flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer transition-colors"
                            :class="jenisAkun === 'petani' ? 'border-[#0F2B24] bg-[#F5F2EB]' : 'border-[#102822]/15 hover:border-[#102822]/35 bg-white'">
                            <input type="radio" name="jenis_akun" value="petani" x-model="jenisAkun" class="mt-0.5 accent-[#0F2B24]">
                            <span class="min-w-0">
                                <span class="block text-sm font-bold text-[#102822] leading-tight">Petani Karet</span>
                                <span class="block text-xs text-[#4D625C] mt-0.5">Catat sadapan &amp; jual</span>
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer transition-colors"
                            :class="jenisAkun === 'pengepul' ? 'border-[#0F2B24] bg-[#F5F2EB]' : 'border-[#102822]/15 hover:border-[#102822]/35 bg-white'">
                            <input type="radio" name="jenis_akun" value="pengepul" x-model="jenisAkun" class="mt-0.5 accent-[#0F2B24]">
                            <span class="min-w-0">
                                <span class="block text-sm font-bold text-[#102822] leading-tight">Pengepul</span>
                                <span class="block text-xs text-[#4D625C] mt-0.5">Pasang harga &amp; chat</span>
                            </span>
                        </label>
                    </div>
                    @error('jenis_akun')
                        <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="nama_lengkap" class="block text-xs font-semibold text-[#102822] mb-1">
                            Nama lengkap <span class="text-[#B42336]">*</span>
                        </label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required autofocus
                            placeholder="Nama lengkap Anda"
                            class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has('nama_lengkap') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                        @error('nama_lengkap')
                            <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-[#102822] mb-1">
                            Email <span class="text-[#B42336]">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="contoh@email.com"
                            class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has('email') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                        @error('email')
                            <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Field Khusus Petani vs Pengepul -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 items-end">
                    <div x-show="jenisAkun === 'petani'">
                        <label for="luas_lahan" class="block text-xs font-semibold text-[#102822] mb-1">
                            Luas lahan <span class="text-[#4D625C] font-normal">(opsional)</span>
                        </label>
                        <div class="relative">
                            <input type="number" step="0.1" id="luas_lahan" name="luas_lahan" value="{{ old('luas_lahan') }}"
                                placeholder="0.0"
                                class="w-full pl-3.5 pr-12 py-2.5 rounded-lg border {{ $errors->has('luas_lahan') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs font-semibold text-[#4D625C]">
                                Ha
                            </span>
                        </div>
                        @error('luas_lahan')
                            <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="jenisAkun === 'pengepul'" x-cloak>
                        <label for="nama_usaha" class="block text-xs font-semibold text-[#102822] mb-1">
                            Nama lapak / usaha <span class="text-[#4D625C] font-normal">(opsional)</span>
                        </label>
                        <input type="text" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha') }}"
                            placeholder="Contoh: Lapak Karet Sumber Makmur"
                            class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has('nama_usaha') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                        @error('nama_usaha')
                            <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="kabupaten" class="block text-xs font-semibold text-[#102822] mb-1">
                            <span x-text="jenisAkun === 'pengepul' ? 'Kabupaten lapak' : 'Kabupaten kebun'">Kabupaten kebun</span>
                            <span class="text-[#4D625C] font-normal">(opsional)</span>
                        </label>
                        <select id="kabupaten" name="kabupaten"
                            class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has('kabupaten') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] focus:bg-white focus:border-[#174B41] transition-colors">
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
                            <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Harga Beli & Alamat Lapak (Pengepul) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 items-end" x-show="jenisAkun === 'pengepul'" x-cloak>
                    <div>
                        <label for="harga_beli_per_kg" class="block text-xs font-semibold text-[#102822] mb-1">
                            Harga beli awal <span class="text-[#4D625C] font-normal">(Rp/kg)</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-semibold text-[#4D625C]">Rp</span>
                            <input type="number" step="100" min="1000" id="harga_beli_per_kg" name="harga_beli_per_kg" value="{{ old('harga_beli_per_kg') }}"
                                placeholder="Contoh: 12500"
                                class="w-full pl-9 pr-12 py-2.5 rounded-lg border {{ $errors->has('harga_beli_per_kg') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs font-semibold text-[#4D625C]">/kg</span>
                        </div>
                        @error('harga_beli_per_kg')
                            <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat_lapak" class="block text-xs font-semibold text-[#102822] mb-1">
                            Alamat lapak <span class="text-[#4D625C] font-normal">(opsional)</span>
                        </label>
                        <input type="text" id="alamat_lapak" name="alamat_lapak" value="{{ old('alamat_lapak') }}"
                            placeholder="Contoh: Kec. Bantan, Bengkalis"
                            class="w-full px-3.5 py-2.5 rounded-lg border {{ $errors->has('alamat_lapak') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                        @error('alamat_lapak')
                            <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-[#102822] mb-1">
                            Kata sandi <span class="text-[#B42336]">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                placeholder="Minimal 8 karakter"
                                class="w-full px-3.5 pr-10 py-2.5 rounded-lg border {{ $errors->has('password') ? 'border-[#B42336] bg-[#FFF5F5]' : 'border-[#102822]/20 bg-[#FAF8F3]' }} text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                            <button type="button" onclick="togglePasswordVisibility('password', 'eye-icon-reg1')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#4D625C] hover:text-[#102822]" title="Tampilkan sandi" aria-label="Tampilkan sandi">
                                <i id="eye-icon-reg1" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-[#B42336] mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-[#102822] mb-1">
                            Konfirmasi sandi <span class="text-[#B42336]">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                placeholder="Ulangi kata sandi"
                                class="w-full px-3.5 pr-10 py-2.5 rounded-lg border border-[#102822]/20 bg-[#FAF8F3] text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'eye-icon-reg2')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-[#4D625C] hover:text-[#102822]" title="Tampilkan sandi" aria-label="Tampilkan sandi">
                                <i id="eye-icon-reg2" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 rounded-lg bg-[#0F2B24] hover:bg-[#174B41] text-[#F5F2EB] font-bold text-sm transition-colors mt-1" x-text="jenisAkun === 'pengepul' ? 'Daftar Akun Pengepul' : 'Daftar Akun Petani'">
                    Daftar Akun Petani
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-[#102822]/12 text-center text-xs text-[#4D625C]">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-semibold text-[#174B41] hover:underline ml-1">Masuk di sini</a>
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
