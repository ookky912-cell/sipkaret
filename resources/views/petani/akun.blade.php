@extends('layouts.dashboard')

@section('title', 'Akun Saya')
@section('header_title', 'Pengaturan Akun & Profil')

@section('subcontent')
@php
    $defaultAkunTab = 'profil';
    if (
        ! empty($pendingSecret)
        || (is_array($freshRecoveryCodes ?? null) && count($freshRecoveryCodes) > 0)
        || $errors->has('current_password')
        || $errors->has('password')
        || $errors->has('two_factor_code')
        || $errors->has('password_disable_2fa')
    ) {
        $defaultAkunTab = 'keamanan';
    } elseif ($errors->has('konfirmasi_hapus') || $errors->has('password_hapus') || $errors->has('kode_otp')) {
        $defaultAkunTab = $user->isAdmin() ? 'profil' : 'privasi';
    }
    $sessionCount = count($deviceSessions ?? []);
    $userAvatarUrl = $user->avatarUrl();
    $defaultAvatarIcon = $user->isAdmin() ? 'fa-shield-halved' : ($user->isPengepul() ? 'fa-store' : 'fa-user');
@endphp

<div class="max-w-4xl space-y-4"
     x-data="{
        tab: '{{ $defaultAkunTab }}',
        syncHash() {
            const h = window.location.hash;
            if (h === '#keamanan-2fa' || h === '#keamanan-perangkat') this.tab = 'keamanan';
            else if (h === '#perangkat-sesi') this.tab = 'sesi';
            else if ((h === '#pengaturan-privasi' || h === '#notifikasi-hp') && {{ $user->isAdmin() ? 'false' : 'true' }}) this.tab = 'privasi';
        }
     }"
     x-init="syncHash()"
     @hashchange.window="syncHash()">

    <!-- Kartu Ringkas Identitas Akun + Foto Profil Galeri (Gaya WhatsApp) + Tombol Keluar -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-3.5 sm:p-4 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <button type="button" onclick="bukaModalFotoProfil()"
                class="relative w-14 h-14 rounded-full shrink-0 group focus:outline-none focus:ring-2 focus:ring-primary/50"
                title="Ubah foto profil dari galeri" aria-label="Ubah foto profil dari galeri">
                <span class="w-14 h-14 rounded-full overflow-hidden bg-gradient-to-br from-[#144842] to-[#1A5A54] text-white flex items-center justify-center text-lg shadow-2xs ring-2 ring-emerald-100">
                    <img data-current-user-avatar-img src="{{ $userAvatarUrl ?: '' }}" alt="Foto profil {{ $user->nama_lengkap }}"
                        class="w-full h-full object-cover {{ $userAvatarUrl ? '' : 'hidden' }}">
                    <i data-current-user-avatar-fallback class="fa-solid {{ $defaultAvatarIcon }} {{ $userAvatarUrl ? 'hidden' : '' }}"></i>
                </span>
                <span class="absolute -bottom-0.5 -right-0.5 w-6 h-6 rounded-full bg-[#144842] group-hover:bg-primary text-white border-2 border-white flex items-center justify-center shadow-xs transition-colors">
                    <i class="fa-solid fa-camera text-[10px]"></i>
                </span>
            </button>
            <div class="min-w-0">
                <div class="flex items-center gap-1.5">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">{{ $user->nama_lengkap }}</h2>
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase shrink-0 {{ $user->isAdmin() ? 'bg-purple-100 text-purple-800' : ($user->isPengepul() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800') }}">
                        {{ $user->isAdmin() ? 'Admin' : ($user->isPengepul() ? 'Pembeli' : 'Petani') }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                <button type="button" onclick="bukaModalFotoProfil()" class="text-[11px] font-bold text-primary hover:underline mt-0.5 inline-flex items-center gap-1">
                    <i class="fa-solid fa-image text-[10px]"></i>
                    <span>Ubah foto galeri</span>
                </button>
            </div>
        </div>
        <button type="button" onclick="bukaModalKeluar()"
            class="shrink-0 px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200/80 text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
            <i class="fa-solid fa-arrow-right-from-bracket text-[11px]"></i>
            <span>Keluar</span>
        </button>
    </div>

    <!-- Modal / Bottom Sheet Ubah Foto Profil dari Galeri (Gaya WhatsApp) -->
    <div id="modal-foto-profil" class="fixed inset-0 z-50 bg-slate-900/55 hidden flex items-end sm:items-center justify-center p-0 sm:p-4"
         role="dialog" aria-modal="true" aria-labelledby="judul-modal-foto" onclick="if(event.target === this) tutupModalFotoProfil()">
        <div class="w-full sm:max-w-sm bg-white rounded-t-3xl sm:rounded-3xl border border-slate-200 shadow-2xl p-5 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h3 id="judul-modal-foto" class="text-base font-extrabold text-slate-900">Foto Profil</h3>
                    <p class="text-[11px] text-slate-500">Pilih foto dari galeri HP atau komputer Anda</p>
                </div>
                <button type="button" onclick="tutupModalFotoProfil()" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Pratinjau Lingkaran ala WhatsApp -->
            <div class="flex flex-col items-center gap-2 py-1">
                <div class="w-36 h-36 rounded-full overflow-hidden bg-gradient-to-br from-[#144842] to-[#1A5A54] text-white flex items-center justify-center text-4xl ring-4 ring-emerald-50 border border-emerald-200 shadow-sm">
                    <img id="foto-preview-img" src="{{ $userAvatarUrl ?: '' }}" alt="Pratinjau foto profil"
                        class="w-full h-full object-cover {{ $userAvatarUrl ? '' : 'hidden' }}">
                    <i id="foto-preview-fallback" class="fa-solid {{ $defaultAvatarIcon }} {{ $userAvatarUrl ? 'hidden' : '' }}"></i>
                </div>
                <p id="foto-status-text" class="text-[11px] font-semibold text-slate-500 text-center min-h-[16px]">
                    Otomatis dipotong persegi &amp; dikompres ringan sebelum diunggah.
                </p>
            </div>

            <input type="file" id="input-foto-galeri" accept="image/jpeg,image/png,image/webp" class="hidden">

            <div class="space-y-2">
                <button type="button" id="btn-simpan-foto" onclick="simpanFotoProfil()"
                    class="hidden w-full py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-xs shadow-sm inline-flex items-center justify-center gap-2 transition-colors">
                    <i class="fa-solid fa-check"></i>
                    <span>Simpan Foto Profil</span>
                </button>

                <button type="button" id="btn-pilih-galeri" onclick="document.getElementById('input-foto-galeri').click()"
                    class="w-full py-2.5 px-4 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-primary border border-emerald-200 font-bold text-xs inline-flex items-center justify-center gap-2 transition-colors">
                    <i class="fa-solid fa-images"></i>
                    <span>Pilih Foto dari Galeri</span>
                </button>

                <button type="button" id="btn-hapus-foto" onclick="hapusFotoProfil()"
                    class="{{ $userAvatarUrl ? 'inline-flex' : 'hidden' }} w-full py-2.5 px-4 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 font-bold text-xs items-center justify-center gap-2 transition-colors">
                    <i class="fa-solid fa-trash-can"></i>
                    <span>Hapus Foto Profil</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="p-3 rounded-2xl bg-teal-50 border border-teal-200 text-teal-900 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-info text-primary shrink-0"></i>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    <!-- Tab Navigasi Ringkas 1 Baris -->
    <div class="bg-slate-100/90 p-1 rounded-2xl border border-slate-200/80 grid {{ $user->isAdmin() ? 'grid-cols-3' : 'grid-cols-4' }} gap-1">
        <button type="button" @click="tab = 'profil'"
            class="py-2 px-2 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5"
            :class="tab === 'profil' ? 'bg-white text-primary shadow-2xs' : 'text-slate-600 hover:text-slate-900'">
            <i class="fa-solid fa-user-pen text-[11px]"></i>
            <span>Profil</span>
        </button>
        <button type="button" @click="tab = 'keamanan'"
            class="py-2 px-2 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5"
            :class="tab === 'keamanan' ? 'bg-white text-primary shadow-2xs' : 'text-slate-600 hover:text-slate-900'">
            <i class="fa-solid fa-shield-halved text-[11px]"></i>
            <span>Keamanan</span>
            @if($user->hasTwoFactorEnabled())
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            @endif
        </button>
        <button type="button" @click="tab = 'sesi'"
            class="py-2 px-2 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5"
            :class="tab === 'sesi' ? 'bg-white text-primary shadow-2xs' : 'text-slate-600 hover:text-slate-900'">
            <i class="fa-solid fa-laptop-mobile text-[11px]"></i>
            <span>Sesi</span>
            @if($sessionCount > 1)
                <span class="px-1.5 rounded-full bg-slate-200 text-slate-700 text-[10px]">{{ $sessionCount }}</span>
            @endif
        </button>
        @if(! $user->isAdmin())
            <button type="button" @click="tab = 'privasi'"
                class="py-2 px-2 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5"
                :class="tab === 'privasi' ? 'bg-white text-primary shadow-2xs' : 'text-slate-600 hover:text-slate-900'">
                <i class="fa-solid fa-user-shield text-[11px]"></i>
                <span>Privasi</span>
            </button>
        @endif
    </div>

    <!-- TAB 1: PROFIL PENGGUNA (Adaptif: Admin / Pembeli / Petani) -->
    <div x-show="tab === 'profil'" x-cloak class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 sm:p-5">
        <div class="pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">
                {{ $user->isAdmin() ? 'Profil Administrator' : ($user->isPengepul() ? 'Profil Pembeli' : 'Profil Petani') }}
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ $user->isAdmin() ? 'Identitas akun Administrator SIPKaret' : ($user->isPengepul() ? 'Nama lapak, harga beli harian, dan wilayah operasional Anda' : 'Nama lengkap, luas kebun, dan kabupaten kebun Anda') }}
            </p>
        </div>

        <form action="{{ route('akun.profil') }}" method="POST" onsubmit="return confirm('Simpan perubahan data profil?');" class="space-y-3.5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <!-- Email Akun (Readonly) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Akun</label>
                    <input type="email" value="{{ $user->email }}" readonly disabled
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs sm:text-sm text-slate-600 cursor-not-allowed">
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label for="nama_lengkap" class="block text-xs font-bold text-slate-700 mb-1">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                    @error('nama_lengkap')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                @if($user->isPengepul())
                    <div>
                        <label for="nama_usaha" class="block text-xs font-bold text-slate-700 mb-1">Nama Lapak / Usaha</label>
                        <input type="text" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha', $user->nama_usaha) }}"
                            placeholder="Contoh: Lapak Karet Sumber Makmur"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                        @error('nama_usaha')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="harga_beli_per_kg" class="block text-xs font-bold text-slate-700 mb-1">Harga Beli Hari Ini (Rp/Kg)</label>
                        <input type="number" step="100" min="1000" id="harga_beli_per_kg" name="harga_beli_per_kg" value="{{ old('harga_beli_per_kg', $user->harga_beli_per_kg) }}"
                            placeholder="12800"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                        @error('harga_beli_per_kg')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat_lapak" class="block text-xs font-bold text-slate-700 mb-1">Alamat / Lokasi Lapak</label>
                        <input type="text" id="alamat_lapak" name="alamat_lapak" value="{{ old('alamat_lapak', $user->alamat_lapak) }}"
                            placeholder="Contoh: Jl. Lintas Bantan, Bengkalis"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                        @error('alamat_lapak')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                @elseif(! $user->isAdmin())
                    <!-- Luas Lahan (Hektar) khusus Petani -->
                    <div>
                        <label for="luas_lahan" class="block text-xs font-bold text-slate-700 mb-1">Luas Lahan yang Disadap (Ha)</label>
                        <div class="relative">
                            <input type="number" step="0.1" min="0" id="luas_lahan" name="luas_lahan" value="{{ old('luas_lahan', $user->luas_lahan) }}"
                                placeholder="Contoh: 1.0"
                                class="w-full pl-3 pr-10 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-xs font-bold text-slate-400">Ha</span>
                        </div>
                        @error('luas_lahan')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                @if(! $user->isAdmin())
                    <div>
                        <label for="kabupaten" class="block text-xs font-bold text-slate-700 mb-1">
                            {{ $user->isPengepul() ? 'Kabupaten Operasional' : 'Kabupaten / Daerah Kebun' }}
                        </label>
                        <select id="kabupaten" name="kabupaten"
                            class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">-- Pilih Kabupaten / Kota --</option>
                            @foreach($daftarKabupaten ?? [] as $provinsi => $kabupatenList)
                                <optgroup label="{{ $provinsi }}">
                                    @foreach($kabupatenList as $kab)
                                        <option value="{{ $kab }}" {{ old('kabupaten', $user->kabupaten) === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('kabupaten')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                @if($user->isPengepul())
                    <div class="sm:col-span-2 space-y-2">
                        <div>
                            <label for="catatan_pembelian" class="block text-xs font-bold text-slate-700 mb-1">Catatan / Syarat Pembelian Getah</label>
                            <input type="text" id="catatan_pembelian" name="catatan_pembelian" value="{{ old('catatan_pembelian', $user->catatan_pembelian) }}"
                                placeholder="Contoh: Terima getah bersih, bisa jemput ke kebun"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('catatan_pembelian')
                                <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="hidden" name="status_beli_aktif" value="0">
                            <input type="checkbox" name="status_beli_aktif" value="1" {{ old('status_beli_aktif', $user->status_beli_aktif ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded text-primary focus:ring-primary border-slate-300">
                            <span class="text-xs font-semibold text-slate-700">Lapak sedang buka pembelian getah</span>
                        </label>
                    </div>
                @endif
            </div>

            <div class="pt-2 border-t border-slate-100 flex justify-end">
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs shadow-sm transition-colors">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- TAB 2: KEAMANAN (Sandi + 2FA + Kunci HP/PC) -->
    <div x-show="tab === 'keamanan'" x-cloak class="space-y-3.5">
        <!-- 2A. Ubah Kata Sandi -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 sm:p-5">
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100 mb-4">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Ubah Kata Sandi</h3>
                    <p class="text-[11px] text-slate-500">Perbarui kata sandi masuk akun Anda</p>
                </div>
                @if(! str_ends_with($user->email, '@facebook.com'))
                    <button type="button" onclick="bukaModalLupaSandi()" class="text-xs font-bold text-primary hover:underline shrink-0">
                        Lupa sandi?
                    </button>
                @endif
            </div>

            @if(str_ends_with($user->email, '@facebook.com'))
                <div class="p-3.5 rounded-xl bg-sky-50/70 border border-sky-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="text-xs text-slate-700 leading-relaxed">
                        <p class="font-bold text-slate-900">Terhubung dengan Facebook</p>
                        <p class="mt-0.5 text-slate-600">Keamanan login dikelola langsung oleh akun Facebook Anda.</p>
                    </div>
                    <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Layanan SIPKaret, saya petani pemilik akun Facebook ' . $user->nama_lengkap . ' butuh bantuan terkait akses akun.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="px-3.5 py-2 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 shrink-0">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>Bantuan WA</span>
                    </a>
                </div>
            @else
                <form action="{{ route('akun.password') }}" method="POST" onsubmit="return confirm('Simpan kata sandi baru?');" class="space-y-3.5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label for="current_password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                            <div class="relative">
                                <input type="password" id="current_password" name="current_password" required placeholder="Sandi lama"
                                    class="w-full pl-3 pr-9 py-2 rounded-xl border {{ $errors->has('current_password') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                                <button type="button" onclick="toggleVisibility('current_password', 'icon_current_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <i id="icon_current_password" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="new_password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Baru</label>
                            <div class="relative">
                                <input type="password" id="new_password" name="password" required placeholder="Min. 8 karakter"
                                    oninput="cekKekuatanSandiAkun(this.value)"
                                    class="w-full pl-3 pr-9 py-2 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                                <button type="button" onclick="toggleVisibility('new_password', 'icon_new_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <i id="icon_new_password" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                            <p id="hint-kekuatan-sandi" class="text-[11px] text-slate-500 mt-1">Min. 8 karakter (boleh pakai spasi).</p>
                            @error('password')
                                <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="new_password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">Ulangi Sandi Baru</label>
                            <div class="relative">
                                <input type="password" id="new_password_confirmation" name="password_confirmation" required placeholder="Ketik ulang sandi"
                                    class="w-full pl-3 pr-9 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                                <button type="button" onclick="toggleVisibility('new_password_confirmation', 'icon_new_password_confirmation')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <i id="icon_new_password_confirmation" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs shadow-sm transition-colors">
                            Ganti Kata Sandi
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <!-- 2B. Verifikasi 2 Langkah (2FA) -->
        <div id="keamanan-2fa" class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 sm:p-5 space-y-3.5">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-extrabold text-slate-900">Verifikasi 2 Langkah</h3>
                        @if($user->hasTwoFactorEnabled())
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Aktif</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">Belum Aktif</span>
                        @endif
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">Kode 6 digit dari aplikasi autentikator saat masuk akun.</p>
                </div>

                @if(! $user->hasTwoFactorEnabled() && empty($pendingSecret))
                    <form action="{{ route('akun.two-factor.start') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs shadow-2xs transition-colors whitespace-nowrap">
                            Aktifkan
                        </button>
                    </form>
                @endif
            </div>

            @if(is_array($freshRecoveryCodes ?? null) && count($freshRecoveryCodes) > 0)
                <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200 space-y-2.5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <p class="text-xs font-extrabold text-emerald-950">Simpan Kode Cadangan Anda Sekarang</p>
                            <p class="text-[11px] text-emerald-800">Berlaku 1 kali pakai bila ponsel hilang.</p>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" onclick="salinKodeCadangan()" class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-emerald-100 text-emerald-900 border border-emerald-300 text-xs font-bold">Salin</button>
                            <button type="button" onclick="unduhKodeCadangan()" class="px-2.5 py-1.5 rounded-lg bg-[#144842] text-white text-xs font-bold">Unduh .txt</button>
                        </div>
                    </div>
                    <div id="daftar-kode-cadangan" class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                        @foreach($freshRecoveryCodes as $rc)
                            <div class="px-2.5 py-1.5 rounded-lg bg-white border border-emerald-200 text-center font-mono text-xs font-bold text-slate-800">{{ $rc }}</div>
                        @endforeach
                    </div>
                    <p id="status-salin-kode" class="hidden text-[11px] font-bold text-emerald-700"></p>
                </div>
            @endif

            @if(! $user->hasTwoFactorEnabled() && ! empty($pendingSecret))
                <div class="pt-3 border-t border-slate-100 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    <div class="md:col-span-5 flex flex-col items-center p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-center space-y-2">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=10&ecc=M&data={{ urlencode($pendingOtpAuthUri) }}"
                            alt="QR Code Verifikasi 2 Langkah SIPKaret"
                            class="w-40 h-40 rounded-xl bg-white p-2 border border-slate-200">
                        <div class="w-full flex items-center gap-1.5">
                            <div id="kunci-2fa-manual" class="flex-1 px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 font-mono text-xs font-bold text-slate-900 select-all truncate" title="{{ $pendingSecretFormatted }}">
                                {{ $pendingSecret }}
                            </div>
                            <button type="button" onclick="navigator.clipboard?.writeText('{{ $pendingSecret }}').then(() => { this.textContent = 'Tersalin'; setTimeout(() => this.textContent = 'Salin', 1800); })"
                                class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-emerald-50 border border-slate-300 text-slate-700 text-xs font-bold shrink-0">
                                Salin
                            </button>
                        </div>
                    </div>

                    <div class="md:col-span-7 space-y-3">
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Pindai QR di <strong>Google / Microsoft Authenticator</strong> (atau tempel kunci manual), lalu masukkan kode 6 digit di bawah:
                        </p>

                        <form action="{{ route('akun.two-factor.confirm') }}" method="POST" class="space-y-2.5">
                            @csrf
                            <div>
                                <input type="text" id="two_factor_code" name="two_factor_code" inputmode="numeric" maxlength="6" required
                                    placeholder="6 digit kode"
                                    class="w-full sm:max-w-xs px-4 py-2 rounded-xl border {{ $errors->has('two_factor_code') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-center font-mono text-base font-extrabold tracking-[0.3em] text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('two_factor_code')
                                    <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="px-4 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs">
                                    Verifikasi &amp; Aktifkan
                                </button>
                                <button type="submit" form="form-batal-2fa" formnovalidate
                                    class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs">
                                    Batalkan
                                </button>
                            </div>
                        </form>
                        <form id="form-batal-2fa" action="{{ route('akun.two-factor.cancel') }}" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>
                </div>
            @elseif($user->hasTwoFactorEnabled())
                <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs text-emerald-800">
                        Aktif sejak <strong>{{ $user->two_factor_confirmed_at?->locale('id')->isoFormat('D MMM Y, HH:mm') }} WIB</strong>.
                    </p>
                    <form action="{{ route('akun.two-factor.disable') }}" method="POST" class="flex items-center gap-2 shrink-0">
                        @csrf
                        @method('DELETE')
                        <input type="password" name="password_disable_2fa" required placeholder="Konfirmasi sandi"
                            class="flex-1 sm:w-40 px-3 py-1.5 rounded-xl border border-slate-300 bg-white text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500">
                        <button type="submit" class="px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white font-bold text-xs transition-colors shrink-0">
                            Nonaktifkan
                        </button>
                    </form>
                </div>
                @error('password_disable_2fa')
                    <p class="text-[11px] text-rose-600 font-semibold">{{ $message }}</p>
                @enderror
            @endif
        </div>

        <!-- 2C. Kunci Layar HP / PC -->
        <div id="keamanan-perangkat" class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 sm:p-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-extrabold text-slate-900">Kunci Layar HP / PC</h3>
                        <span id="badge-kunci-perangkat" class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ ! empty($user->biometric_credential_id) ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ ! empty($user->biometric_credential_id) ? 'Terdaftar' : 'Belum Terdaftar' }}
                        </span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-0.5">Sidik Jari, Face ID, PIN HP, atau Windows Hello untuk masuk cepat di halaman Lupa Sandi.</p>
                    <p id="status-daftar-perangkat" class="hidden text-xs font-semibold mt-1"></p>
                </div>
                <button type="button" id="btn-daftar-perangkat" onclick="daftarKunciLoginPerangkat()"
                    class="px-3.5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs shadow-2xs transition-colors whitespace-nowrap shrink-0">
                    {{ ! empty($user->biometric_credential_id) ? 'Perbarui Kunci' : 'Daftarkan Kunci' }}
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Lupa Kata Sandi Saat Ini -->
    <div id="modal-lupa-sandi" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 text-center shadow-2xl border border-slate-100 relative">
            <button onclick="tutupModalLupaSandi()" type="button" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>

            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center mx-auto mb-3 text-xl">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <h3 class="text-base font-extrabold text-slate-900 mb-1">Verifikasi Atur Ulang Sandi</h3>
            @if(str_ends_with($user->email, '@facebook.com'))
                <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                    Akun ini terdaftar menggunakan <strong>Facebook</strong> tanpa alamat email aktif. Cukup masuk kembali lewat tombol <strong>Facebook</strong>.
                </p>
                <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Layanan SIPKaret, saya petani pemilik akun Facebook ' . $user->nama_lengkap . ' butuh bantuan terkait akses akun.') }}"
                    target="_blank" rel="noopener noreferrer"
                    class="w-full py-2.5 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold flex items-center justify-center gap-2 mb-3">
                    <i class="fa-brands fa-whatsapp text-base"></i>
                    <span>Bantuan via WhatsApp</span>
                </a>
            @else
                <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                    Tautan reset (berlaku 30 menit) akan dikirim ke:
                    <strong class="block text-slate-900 mt-1 bg-slate-100 py-1.5 px-3 rounded-xl border border-slate-200 break-all">{{ $user->email }}</strong>
                </p>

                <div class="space-y-2.5 mb-3">
                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $user->email }}">
                        <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shadow-sm flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane text-accent text-xs"></i>
                            <span>Kirim Tautan Reset ke Email</span>
                        </button>
                    </form>

                    <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Layanan SIPKaret, saya petani pemilik akun ' . $user->nama_lengkap . ' (' . $user->email . ') lupa kata sandi lama akun saya. Mohon bantuan untuk atur ulang kata sandi.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="w-full py-2.5 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold flex items-center justify-center gap-2">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Bantuan via WhatsApp</span>
                    </a>
                </div>
            @endif

            <button onclick="tutupModalLupaSandi()" type="button" class="w-full py-2 rounded-xl text-slate-500 hover:text-slate-800 text-xs font-semibold">
                Tutup
            </button>
        </div>
    </div>

    <!-- TAB 3: PERANGKAT & SESI AKTIF -->
    <div id="perangkat-sesi" x-show="tab === 'sesi'" x-cloak class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h3 class="text-sm font-extrabold text-slate-900 truncate">Perangkat &amp; Sesi Aktif</h3>
                <p class="text-[11px] text-slate-500 truncate">Perangkat yang sedang login ke akun Anda</p>
            </div>
            <form action="{{ route('akun.sesi.revoke-others') }}" method="POST" onsubmit="return confirm('Keluar dari seluruh perangkat lain yang sedang login?');" class="shrink-0">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 font-bold text-[11px] transition-colors whitespace-nowrap">
                    Keluar Lainnya
                </button>
            </form>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($deviceSessions ?? [] as $sess)
                @php
                    $isCurrent = $sess->session_id === ($currentSessionId ?? '');
                @endphp
                <div class="px-4 py-3 flex items-center justify-between gap-3 {{ $isCurrent ? 'bg-emerald-50/40' : '' }}">
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $sess->device_name }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                            {{ $sess->last_active_at?->locale('id')->diffForHumans() ?? 'baru saja' }}
                            @if($sess->ip_address)
                                &bull; {{ $sess->ip_address }}
                            @endif
                        </p>
                    </div>
                    <div class="shrink-0">
                        @if($isCurrent)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                <span>Perangkat Ini</span>
                            </span>
                        @else
                            <form action="{{ route('akun.sesi.revoke', $sess->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 font-bold text-xs transition-colors">
                                    Akhiri
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-3 flex items-center justify-between gap-3 bg-emerald-50/40">
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-slate-900">Perangkat Saat Ini</p>
                        <p class="text-[11px] text-slate-500">Sesi aktif sekarang</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Perangkat Ini</span>
                </div>
            @endforelse
        </div>
    </div>

    @if(! $user->isAdmin())
        <!-- TAB 4: PRIVASI & HAPUS AKUN -->
        <div x-show="tab === 'privasi'" x-cloak class="space-y-3.5">
            <!-- Kontrol Privasi -->
            <!-- Notifikasi HP & Pesan Chat -->
            <div id="notifikasi-hp" class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 sm:p-5 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold text-slate-900">Notifikasi HP &amp; Pesan Chat</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Tampilkan pemberitahuan chat masuk langsung di layar HP Anda.</p>
                    </div>
                    <span id="akun-notif-badge" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 shrink-0">
                        Memeriksa...
                    </span>
                </div>

                <p id="akun-notif-hint" class="text-[11px] text-slate-600 leading-relaxed bg-slate-50 border border-slate-200/70 rounded-xl p-3">
                    Aktifkan agar pesan chat penting dari petani/pembeli muncul di bilah notifikasi HP. Untuk iPhone/iOS, tambahkan SIPKaret ke <strong>Layar Utama (Add to Home Screen)</strong> terlebih dahulu lewat Safari.
                </p>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="akun-btn-aktif-notif" onclick="aktifkanNotifikasiDariAkun()"
                        class="px-4 py-2 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-xs inline-flex items-center gap-1.5 shadow-2xs transition-colors">
                        <i class="fa-solid fa-bell text-[11px]"></i>
                        <span>Aktifkan Notifikasi HP</span>
                    </button>
                    <button type="button" id="akun-btn-tes-notif" onclick="tesNotifikasiDariAkun()"
                        class="hidden px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-primary border border-emerald-200 font-bold text-xs inline-flex items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-paper-plane text-[11px]"></i>
                        <span>Tes Notifikasi HP</span>
                    </button>
                </div>
            </div>

            <div id="pengaturan-privasi" class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 sm:p-5">
                <div class="pb-3 border-b border-slate-100 mb-3.5">
                    <h3 class="text-sm font-extrabold text-slate-900">Kontrol Privasi &amp; Visibilitas Akun</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Atur visibilitas profil dan persetujuan data opsional Anda</p>
                </div>

                <form action="{{ route('akun.privasi') }}" method="POST" class="space-y-2.5">
                    @csrf

                    <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70 cursor-pointer">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900">Profil &amp; Kontak Privat</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Sembunyikan email &amp; detail kebun dari pengguna lain.</p>
                        </div>
                        <input type="hidden" name="privacy_profil_privat" value="0">
                        <input type="checkbox" name="privacy_profil_privat" value="1" {{ ($user->privacy_profil_privat ?? true) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-[#144842] focus:ring-[#144842] shrink-0">
                    </label>

                    <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70 cursor-pointer">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900">Analitik Panen Anonim</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Bagikan ringkasan panen wilayah secara anonim tanpa nama Anda.</p>
                        </div>
                        <input type="hidden" name="privacy_analitik_anonim" value="0">
                        <input type="checkbox" name="privacy_analitik_anonim" value="1" {{ ($user->privacy_analitik_anonim ?? false) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-[#144842] focus:ring-[#144842] shrink-0">
                    </label>

                    <label class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70 cursor-pointer">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900">Notifikasi Email Harga Getah</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Terima pembaruan harga getah daerah secara berkala.</p>
                        </div>
                        <input type="hidden" name="privacy_notifikasi_harga" value="0">
                        <input type="checkbox" name="privacy_notifikasi_harga" value="1" {{ ($user->privacy_notifikasi_harga ?? false) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-slate-300 text-[#144842] focus:ring-[#144842] shrink-0">
                    </label>

                    <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                        <button type="submit" name="cabut_opsional" value="1"
                            class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs transition-colors">
                            Cabut Opsional
                        </button>
                        <button type="submit"
                            class="px-4 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs shadow-2xs transition-colors">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Hapus Akun Permanen -->
            <div class="bg-white rounded-2xl border border-rose-200/90 shadow-2xs p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-extrabold text-rose-700">Hapus Akun Permanen</h3>
                    <p class="text-[11px] text-slate-600 mt-0.5">Menghapus akun, riwayat sadapan, penjualan, dan obrolan secara permanen.</p>
                    @error('konfirmasi_hapus')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
                <button type="button" onclick="bukaModalHapusAkun()"
                    class="px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 font-bold text-xs transition-colors whitespace-nowrap shrink-0">
                    Hapus Akun
                </button>
            </div>
        </div>

        @php
            $isFbTanpaEmail = str_ends_with(strtolower($user->email), '@facebook.com');
        @endphp

        <!-- Modal Konfirmasi Hapus Akun Permanen (Multi-Metode: Kata Sandi / OTP Email / Kunci Layar Perangkat) -->
        <div id="modal-hapus-akun" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs {{ $errors->has('konfirmasi_hapus') || $errors->has('password_hapus') || $errors->has('kode_otp') ? '' : 'hidden' }} flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-rose-100 relative max-h-[92vh] overflow-y-auto">
                <button onclick="tutupModalHapusAkun()" type="button" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100 transition-colors">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>

                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 text-center">Verifikasi Hapus Akun Permanen</h3>
                <p class="text-xs text-slate-600 text-center mt-1.5 leading-relaxed">
                    Seluruh data profil, riwayat timbangan, dan penjualan untuk <strong>{{ $user->email }}</strong> akan dihapus permanen. Pilih metode verifikasi identitas Anda:
                </p>

                <!-- Pilihan Metode Verifikasi -->
                <div class="mt-4 flex flex-wrap gap-1.5 p-1 rounded-2xl bg-slate-100 border border-slate-200/80">
                    @if(! $isFbTanpaEmail)
                        <button type="button" id="tab-hapus-password" onclick="pilihMetodeHapus('password')"
                            class="flex-1 min-w-[90px] py-2 px-2.5 rounded-xl text-[11px] font-bold transition-all bg-white text-slate-900 shadow-xs flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-key text-[10px] text-primary"></i>
                            <span>Kata Sandi</span>
                        </button>
                        <button type="button" id="tab-hapus-otp" onclick="pilihMetodeHapus('otp')"
                            class="flex-1 min-w-[90px] py-2 px-2.5 rounded-xl text-[11px] font-bold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-envelope text-[10px] text-primary"></i>
                            <span>Kode Email</span>
                        </button>
                    @else
                        <button type="button" id="tab-hapus-fb" onclick="pilihMetodeHapus('facebook_tanpa_email')"
                            class="flex-1 min-w-[90px] py-2 px-2.5 rounded-xl text-[11px] font-bold transition-all bg-white text-slate-900 shadow-xs flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-keyboard text-[10px] text-primary"></i>
                            <span>Konfirmasi</span>
                        </button>
                    @endif
                    <!-- Otomatis muncul HANYA jika perangkat mendukung Kunci Layar / Sidik Jari / Pola / PIN / Face ID -->
                    <button type="button" id="tab-hapus-perangkat" onclick="pilihMetodeHapus('perangkat')"
                        class="hidden flex-1 min-w-[110px] py-2 px-2.5 rounded-xl text-[11px] font-bold transition-all text-slate-600 hover:text-slate-900 items-center justify-center gap-1.5">
                        <i class="fa-solid fa-fingerprint text-[11px] text-primary"></i>
                        <span>Kunci HP/PC</span>
                    </button>
                </div>

                @if($errors->has('konfirmasi_hapus') || $errors->has('password_hapus') || $errors->has('kode_otp'))
                    <div class="mt-3 p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold">
                        {{ $errors->first('konfirmasi_hapus') ?: ($errors->first('password_hapus') ?: $errors->first('kode_otp')) }}
                    </div>
                @endif

                <form id="form-hapus-akun" action="{{ route('akun.hapus') }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" id="metode_verifikasi" name="metode_verifikasi" value="{{ $isFbTanpaEmail ? 'facebook_tanpa_email' : 'password' }}">
                    <input type="hidden" id="webauthn_credential_id" name="credential_id">
                    <input type="hidden" id="webauthn_client_data_json" name="client_data_json">
                    <input type="hidden" id="webauthn_authenticator_data" name="authenticator_data">

                    @if(! $isFbTanpaEmail)
                        <!-- Panel 1: Verifikasi Kata Sandi -->
                        <div id="panel-hapus-password" class="space-y-2.5">
                            <label for="password_hapus" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                                Kata Sandi Akun SIPKaret
                            </label>
                            <div class="relative">
                                <input type="password" id="password_hapus" name="password_hapus" autocomplete="current-password"
                                    placeholder="Masukkan kata sandi Anda"
                                    class="w-full pl-3 pr-10 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                                <button type="button" onclick="toggleVisibility('password_hapus', 'icon_password_hapus')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <i id="icon_password_hapus" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                            <p class="text-[10px] text-slate-500">Login lewat Google / Facebook tanpa sandi lokal? Pilih tab <strong>Kode Email</strong> atau <strong>Kunci HP/PC</strong>.</p>
                        </div>

                        <!-- Panel 2: Verifikasi Kode OTP 6 Digit via Email -->
                        <div id="panel-hapus-otp" class="hidden space-y-3">
                            <div class="p-3 rounded-xl bg-teal-50/70 border border-teal-200/80 text-[11px] text-slate-700 space-y-2">
                                <p>Kirim kode verifikasi 6 digit ke <strong>{{ $user->email }}</strong> (berlaku 10 menit).</p>
                                <button type="button" id="btn-kirim-otp-hapus" onclick="kirimOtpHapusAkun()"
                                    class="w-full py-2 px-3 rounded-xl bg-white hover:bg-primary text-primary hover:text-white border border-primary/30 font-bold text-xs transition-colors flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                    <span>Kirim Kode Verifikasi ke Email</span>
                                </button>
                                <p id="status-otp-hapus" class="hidden text-[11px] font-semibold"></p>
                            </div>
                            <div>
                                <label for="kode_otp" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                    Masukkan Kode 6 Digit
                                </label>
                                <input type="text" id="kode_otp" name="kode_otp" inputmode="numeric" maxlength="6" autocomplete="one-time-code"
                                    placeholder="Contoh: 123456"
                                    class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-center tracking-[0.35em] font-extrabold text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                            </div>
                        </div>
                    @else
                        <!-- Panel Fallback khusus Facebook tanpa email -->
                        <div id="panel-hapus-fb" class="space-y-2">
                            <label for="konfirmasi_hapus" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                                Ketik <span class="text-rose-600">HAPUS</span> untuk konfirmasi
                            </label>
                            <input type="text" id="konfirmasi_hapus" name="konfirmasi_hapus" autocomplete="off"
                                placeholder="Ketik HAPUS"
                                class="w-full px-3 py-2.5 rounded-xl border border-rose-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                        </div>
                    @endif

                    <!-- Panel 3: Verifikasi Kunci Layar Perangkat (Sidik Jari / Pola / PIN / Face ID / Windows Hello) -->
                    <div id="panel-hapus-perangkat" class="hidden space-y-3">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-2">
                            <div class="w-11 h-11 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mx-auto text-xl">
                                <i class="fa-solid fa-fingerprint"></i>
                            </div>
                            <p class="text-xs font-bold text-slate-900">Kunci Layar Perangkat</p>
                            <p class="text-[11px] text-slate-600 leading-relaxed">
                                Gunakan <strong>Sidik Jari, Face ID, Pola, PIN, atau Sandi Perangkat</strong> yang aktif di HP/laptop Anda untuk mengonfirmasi penghapusan akun.
                            </p>
                            <p id="status-biometrik-hapus" class="hidden text-[11px] font-semibold"></p>
                        </div>
                        <button type="button" id="btn-verifikasi-perangkat" onclick="verifikasiKunciPerangkat()"
                            class="w-full py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/20 transition-colors flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock-open text-xs"></i>
                            <span>Verifikasi Kunci Layar &amp; Hapus Akun</span>
                        </button>
                    </div>

                    <div id="bar-aksi-hapus-standar" class="flex items-center gap-3 pt-1">
                        <button type="button" onclick="tutupModalHapusAkun()"
                            class="flex-1 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-bold text-xs transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/20 transition-colors">
                            Ya, Hapus Permanen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        function cekKekuatanSandiAkun(val) {
            const hint = document.getElementById('hint-kekuatan-sandi');
            if (!hint) return;
            if (!val) {
                hint.className = 'text-[10px] text-slate-400 mt-1';
                hint.textContent = 'Min. 8 karakter; frasa ber-spasi diizinkan & lebih kuat.';
                return;
            }
            if (val.length < 8) {
                hint.className = 'text-[10px] text-rose-600 font-semibold mt-1';
                hint.textContent = 'Terlalu pendek (' + val.length + '/8 karakter minimum).';
            } else if (val.length >= 12) {
                hint.className = 'text-[10px] text-emerald-700 font-semibold mt-1';
                hint.textContent = 'Sangat kuat (' + val.length + ' karakter).';
            } else {
                hint.className = 'text-[10px] text-teal-700 font-semibold mt-1';
                hint.textContent = 'Cukup kuat (' + val.length + ' karakter).';
            }
        }

        function salinKodeCadangan() {
            const box = document.getElementById('daftar-kode-cadangan');
            const status = document.getElementById('status-salin-kode');
            if (!box) return;
            const codes = Array.from(box.children).map((el) => el.textContent.trim()).join('\n');
            navigator.clipboard?.writeText(codes).then(() => {
                if (status) {
                    status.classList.remove('hidden');
                    status.textContent = 'Semua kode cadangan berhasil disalin ke clipboard.';
                }
            });
        }

        function unduhKodeCadangan() {
            const box = document.getElementById('daftar-kode-cadangan');
            if (!box) return;
            const codes = Array.from(box.children).map((el) => el.textContent.trim()).join('\n');
            const content = 'KODE CADANGAN SIPKARET (SEKALI PAKAI)\nSimpan di tempat aman dan jangan bagikan ke siapa pun:\n\n' + codes + '\n';
            const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'kode-cadangan-sipkaret.txt';
            a.click();
            URL.revokeObjectURL(url);
        }

        function toggleVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;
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

        function bukaModalLupaSandi() {
            document.getElementById('modal-lupa-sandi').classList.remove('hidden');
        }

        function tutupModalLupaSandi() {
            document.getElementById('modal-lupa-sandi').classList.add('hidden');
        }

        function bukaModalHapusAkun() {
            const modal = document.getElementById('modal-hapus-akun');
            if (modal) modal.classList.remove('hidden');
        }

        function tutupModalHapusAkun() {
            const modal = document.getElementById('modal-hapus-akun');
            if (modal) modal.classList.add('hidden');
        }

        function pilihMetodeHapus(metode) {
            const inputMetode = document.getElementById('metode_verifikasi');
            if (inputMetode) inputMetode.value = metode;

            const panels = {
                password: 'panel-hapus-password',
                otp: 'panel-hapus-otp',
                perangkat: 'panel-hapus-perangkat',
                facebook_tanpa_email: 'panel-hapus-fb'
            };
            const tabs = {
                password: 'tab-hapus-password',
                otp: 'tab-hapus-otp',
                perangkat: 'tab-hapus-perangkat',
                facebook_tanpa_email: 'tab-hapus-fb'
            };

            Object.keys(panels).forEach(function(k) {
                const p = document.getElementById(panels[k]);
                if (p) p.classList.toggle('hidden', k !== metode);
                const t = document.getElementById(tabs[k]);
                if (t) {
                    if (k === metode) {
                        t.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
                        t.classList.remove('text-slate-600');
                    } else {
                        t.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                        t.classList.add('text-slate-600');
                    }
                }
            });

            const barStandar = document.getElementById('bar-aksi-hapus-standar');
            if (barStandar) {
                barStandar.classList.toggle('hidden', metode === 'perangkat');
            }
        }

        async function kirimOtpHapusAkun() {
            const btn = document.getElementById('btn-kirim-otp-hapus');
            const status = document.getElementById('status-otp-hapus');
            if (!btn || !status) return;
            btn.disabled = true;
            btn.classList.add('opacity-60');
            status.className = 'text-[11px] font-semibold text-slate-600';
            status.textContent = 'Mengirim kode verifikasi ke email...';
            try {
                const res = await fetch('{{ route("akun.hapus.otp") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                status.className = 'text-[11px] font-semibold ' + (data.ok ? 'text-emerald-700' : 'text-rose-600');
                status.textContent = data.message || 'Gagal mengirim kode.';
            } catch (e) {
                status.className = 'text-[11px] font-semibold text-rose-600';
                status.textContent = 'Koneksi terganggu. Coba lagi.';
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-60');
            }
        }

        function b64UrlToUint8(b64) {
            const pad = '='.repeat((4 - (b64.length % 4)) % 4);
            const raw = atob((b64 + pad).replace(/-/g, '+').replace(/_/g, '/'));
            const arr = new Uint8Array(raw.length);
            for (let i = 0; i < raw.length; i++) arr[i] = raw.charCodeAt(i);
            return arr;
        }

        function bufToB64Url(buf) {
            const bytes = new Uint8Array(buf);
            let str = '';
            for (let i = 0; i < bytes.byteLength; i++) str += String.fromCharCode(bytes[i]);
            return btoa(str).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
        }

        async function verifikasiKunciPerangkat() {
            const btn = document.getElementById('btn-verifikasi-perangkat');
            const status = document.getElementById('status-biometrik-hapus');
            if (!btn || !status) return;
            btn.disabled = true;
            btn.classList.add('opacity-60');
            status.className = 'text-[11px] font-semibold text-slate-600';
            status.textContent = 'Menyiapkan verifikasi kunci layar perangkat...';

            try {
                // 1. Ambil challenge dari server
                let chRes = await fetch('{{ route("akun.biometrik.challenge") }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                let chData = await chRes.json();
                if (!chData.ok) throw new Error(chData.message || 'Gagal membuat sesi verifikasi.');

                // 2. Jika perangkat belum pernah didaftarkan, daftarkan kunci layar perangkat dulu (Sidik Jari / Pola / PIN)
                if (!chData.credentialId) {
                    status.textContent = 'Konfirmasi kunci layar perangkat Anda untuk mendaftarkan verifikasi...';
                    const cred = await navigator.credentials.create({
                        publicKey: {
                            challenge: b64UrlToUint8(chData.challenge),
                            rp: { name: chData.rpName, id: chData.rpId },
                            user: {
                                id: b64UrlToUint8(chData.userId),
                                name: chData.userName,
                                displayName: chData.userDisplayName
                            },
                            pubKeyCredParams: [{ type: 'public-key', alg: -7 }, { type: 'public-key', alg: -257 }],
                            authenticatorSelection: {
                                authenticatorAttachment: 'platform',
                                userVerification: 'required'
                            },
                            timeout: 60000
                        }
                    });
                    const regRes = await fetch('{{ route("akun.biometrik.register") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            credential_id: bufToB64Url(cred.rawId),
                            client_data_json: bufToB64Url(cred.response.clientDataJSON)
                        })
                    });
                    const regData = await regRes.json();
                    if (!regData.ok) throw new Error(regData.message || 'Gagal menyimpan kunci perangkat.');

                    // Ambil challenge baru khusus untuk konfirmasi hapus
                    chRes = await fetch('{{ route("akun.biometrik.challenge") }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                    });
                    chData = await chRes.json();
                }

                // 3. Minta verifikasi kunci layar (Sidik Jari / Face ID / Pola / PIN) untuk hapus akun
                status.textContent = 'Silakan verifikasi Sidik Jari / Pola / PIN perangkat Anda...';
                const assertion = await navigator.credentials.get({
                    publicKey: {
                        challenge: b64UrlToUint8(chData.challenge),
                        rpId: chData.rpId,
                        allowCredentials: [{
                            id: b64UrlToUint8(chData.credentialId),
                            type: 'public-key',
                            transports: ['internal']
                        }],
                        userVerification: 'required',
                        timeout: 60000
                    }
                });

                document.getElementById('metode_verifikasi').value = 'perangkat';
                document.getElementById('webauthn_credential_id').value = bufToB64Url(assertion.rawId);
                document.getElementById('webauthn_client_data_json').value = bufToB64Url(assertion.response.clientDataJSON);
                document.getElementById('webauthn_authenticator_data').value = bufToB64Url(assertion.response.authenticatorData);
                document.getElementById('form-hapus-akun').submit();
            } catch (err) {
                status.className = 'text-[11px] font-semibold text-rose-600';
                status.textContent = err && err.name === 'NotAllowedError'
                    ? 'Verifikasi kunci perangkat dibatalkan atau tidak dikenali.'
                    : (err.message || 'Perangkat tidak mendukung kunci layar WebAuthn. Gunakan Kata Sandi atau Kode Email.');
                btn.disabled = false;
                btn.classList.remove('opacity-60');
            }
        }

        async function daftarKunciLoginPerangkat() {
            const btn = document.getElementById('btn-daftar-perangkat');
            const status = document.getElementById('status-daftar-perangkat');
            const badge = document.getElementById('badge-kunci-perangkat');
            if (!btn || !status) return;

            if (!window.PublicKeyCredential) {
                status.className = 'text-xs font-semibold text-rose-600 mt-1.5';
                status.textContent = 'Browser atau perangkat ini belum mendukung kunci layar WebAuthn.';
                return;
            }

            btn.disabled = true;
            btn.classList.add('opacity-60');
            status.className = 'text-xs font-semibold text-slate-600 mt-1.5';
            status.textContent = 'Menyiapkan pendaftaran kunci perangkat...';

            try {
                const chRes = await fetch('{{ route("akun.biometrik.challenge") }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                const chData = await chRes.json();
                if (!chRes.ok || !chData.ok) throw new Error(chData.message || 'Gagal menyiapkan tantangan perangkat.');

                status.textContent = 'Konfirmasi Sidik Jari / Face ID / PIN / Pola pada perangkat Anda...';
                const cred = await navigator.credentials.create({
                    publicKey: {
                        challenge: b64UrlToUint8(chData.challenge),
                        rp: { name: chData.rpName, id: chData.rpId },
                        user: {
                            id: b64UrlToUint8(chData.userId),
                            name: chData.userName,
                            displayName: chData.userDisplayName
                        },
                        pubKeyCredParams: [
                            { type: 'public-key', alg: -7 },
                            { type: 'public-key', alg: -257 }
                        ],
                        authenticatorSelection: {
                            authenticatorAttachment: 'platform',
                            userVerification: 'required'
                        },
                        timeout: 60000
                    }
                });

                const regRes = await fetch('{{ route("akun.biometrik.register") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        credential_id: bufToB64Url(cred.rawId),
                        client_data_json: bufToB64Url(cred.response.clientDataJSON)
                    })
                });
                const regData = await regRes.json();
                if (!regRes.ok || !regData.ok) throw new Error(regData.message || 'Gagal menyimpan kunci perangkat.');

                status.className = 'text-xs font-semibold text-emerald-700 mt-1.5';
                status.textContent = 'Kunci HP/PC berhasil didaftarkan! Sekarang Anda bisa masuk tanpa sandi di halaman Login.';
                btn.textContent = 'Perbarui Kunci Perangkat';
                if (badge) {
                    badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800';
                    badge.textContent = 'Terdaftar';
                }
            } catch (err) {
                status.className = 'text-xs font-semibold text-rose-600 mt-1.5';
                status.textContent = err && err.name === 'NotAllowedError'
                    ? 'Pendaftaran kunci perangkat dibatalkan.'
                    : (err.message || 'Perangkat tidak mendukung kunci layar WebAuthn.');
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-60');
            }
        }

        // ===== Foto Profil dari Galeri (Potong Persegi & Kompres Ringan ala WhatsApp) =====
        let pendingAvatarBlob = null;
        let currentSavedAvatarUrl = @json($userAvatarUrl);

        function setAvatarModalStatus(text, tone) {
            const el = document.getElementById('foto-status-text');
            if (!el) return;
            el.textContent = text;
            el.className = 'text-[11px] font-semibold text-center min-h-[16px] ' + (
                tone === 'error' ? 'text-rose-600' : (tone === 'success' ? 'text-emerald-700' : 'text-slate-500')
            );
        }

        function setPreviewAvatar(url) {
            const img = document.getElementById('foto-preview-img');
            const fallback = document.getElementById('foto-preview-fallback');
            if (!img || !fallback) return;
            if (url) {
                img.src = url;
                img.classList.remove('hidden');
                fallback.classList.add('hidden');
            } else {
                img.src = '';
                img.classList.add('hidden');
                fallback.classList.remove('hidden');
            }
        }

        function syncCurrentUserAvatars(url) {
            currentSavedAvatarUrl = url || null;
            document.querySelectorAll('[data-current-user-avatar-img]').forEach(function(img) {
                if (url) {
                    img.src = url;
                    img.classList.remove('hidden');
                } else {
                    img.src = '';
                    img.classList.add('hidden');
                }
            });
            document.querySelectorAll('[data-current-user-avatar-fallback]').forEach(function(icon) {
                icon.classList.toggle('hidden', Boolean(url));
            });
            const btnHapus = document.getElementById('btn-hapus-foto');
            if (btnHapus) {
                btnHapus.classList.toggle('hidden', !url);
                btnHapus.classList.toggle('inline-flex', Boolean(url));
            }
        }

        function bukaModalFotoProfil() {
            pendingAvatarBlob = null;
            setPreviewAvatar(currentSavedAvatarUrl);
            const btnSimpan = document.getElementById('btn-simpan-foto');
            if (btnSimpan) btnSimpan.classList.add('hidden');
            const input = document.getElementById('input-foto-galeri');
            if (input) input.value = '';
            setAvatarModalStatus('Otomatis dipotong persegi & dikompres ringan sebelum diunggah.', 'info');
            document.getElementById('modal-foto-profil')?.classList.remove('hidden');
        }

        function tutupModalFotoProfil() {
            document.getElementById('modal-foto-profil')?.classList.add('hidden');
        }

        function cropAndCompressAvatar(file) {
            return new Promise(function(resolve, reject) {
                const reader = new FileReader();
                reader.onerror = function() { reject(new Error('Gagal membaca gambar dari galeri.')); };
                reader.onload = function() {
                    const img = new Image();
                    img.onerror = function() { reject(new Error('File bukan gambar yang valid.')); };
                    img.onload = function() {
                        const size = 320;
                        const canvas = document.createElement('canvas');
                        canvas.width = size;
                        canvas.height = size;
                        const ctx = canvas.getContext('2d');
                        if (!ctx) {
                            reject(new Error('Browser tidak mendukung pemrosesan gambar.'));
                            return;
                        }
                        const minSide = Math.min(img.naturalWidth || img.width, img.naturalHeight || img.height);
                        const sx = Math.floor(((img.naturalWidth || img.width) - minSide) / 2);
                        const sy = Math.floor(((img.naturalHeight || img.height) - minSide) / 2);
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, size, size);
                        ctx.drawImage(img, sx, sy, minSide, minSide, 0, 0, size, size);

                        canvas.toBlob(function(blob) {
                            if (!blob) {
                                reject(new Error('Gagal mengompres foto profil.'));
                                return;
                            }
                            resolve({ blob: blob, previewUrl: canvas.toDataURL('image/jpeg', 0.86) });
                        }, 'image/jpeg', 0.86);
                    };
                    img.src = reader.result;
                };
                reader.readAsDataURL(file);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const inputFoto = document.getElementById('input-foto-galeri');
            if (!inputFoto) return;

            inputFoto.addEventListener('change', async function() {
                const file = inputFoto.files && inputFoto.files[0];
                if (!file) return;
                if (!/^image\/(jpeg|png|webp)$/i.test(file.type)) {
                    setAvatarModalStatus('Format harus JPG, PNG, atau WEBP.', 'error');
                    return;
                }
                if (file.size > 15 * 1024 * 1024) {
                    setAvatarModalStatus('Ukuran file galeri terlalu besar (maks. 15 MB).', 'error');
                    return;
                }
                setAvatarModalStatus('Memproses foto...', 'info');
                try {
                    const result = await cropAndCompressAvatar(file);
                    pendingAvatarBlob = result.blob;
                    setPreviewAvatar(result.previewUrl);
                    const kb = Math.max(1, Math.round(result.blob.size / 1024));
                    setAvatarModalStatus('Siap disimpan (' + kb + ' KB). Ketuk "Simpan Foto Profil".', 'success');
                    const btnSimpan = document.getElementById('btn-simpan-foto');
                    if (btnSimpan) btnSimpan.classList.remove('hidden');
                } catch (err) {
                    pendingAvatarBlob = null;
                    setAvatarModalStatus(err.message || 'Gagal memproses foto.', 'error');
                }
            });
        });

        async function simpanFotoProfil() {
            if (!pendingAvatarBlob) return;
            const btnSimpan = document.getElementById('btn-simpan-foto');
            if (btnSimpan) {
                btnSimpan.disabled = true;
                btnSimpan.classList.add('opacity-60');
            }
            setAvatarModalStatus('Mengunggah foto profil...', 'info');
            try {
                const formData = new FormData();
                formData.append('avatar', pendingAvatarBlob, 'avatar.jpg');
                const res = await fetch('{{ route("akun.avatar.update") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || (data.errors && data.errors.avatar ? data.errors.avatar[0] : 'Gagal menyimpan foto profil.'));
                }
                syncCurrentUserAvatars(data.avatar_url);
                pendingAvatarBlob = null;
                if (btnSimpan) btnSimpan.classList.add('hidden');
                setAvatarModalStatus('Foto profil berhasil diperbarui!', 'success');
                setTimeout(tutupModalFotoProfil, 650);
            } catch (err) {
                setAvatarModalStatus(err.message || 'Gagal mengunggah foto profil.', 'error');
            } finally {
                if (btnSimpan) {
                    btnSimpan.disabled = false;
                    btnSimpan.classList.remove('opacity-60');
                }
            }
        }

        async function hapusFotoProfil() {
            if (!confirm('Hapus foto profil akun Anda?')) return;
            const btnHapus = document.getElementById('btn-hapus-foto');
            if (btnHapus) btnHapus.disabled = true;
            setAvatarModalStatus('Menghapus foto profil...', 'info');
            try {
                const res = await fetch('{{ route("akun.avatar.destroy") }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal menghapus foto profil.');
                pendingAvatarBlob = null;
                syncCurrentUserAvatars(null);
                setPreviewAvatar(null);
                document.getElementById('btn-simpan-foto')?.classList.add('hidden');
                setAvatarModalStatus('Foto profil telah dihapus.', 'success');
                setTimeout(tutupModalFotoProfil, 650);
            } catch (err) {
                setAvatarModalStatus(err.message || 'Gagal menghapus foto profil.', 'error');
            } finally {
                if (btnHapus) btnHapus.disabled = false;
            }
        }

        // ===== Status & Kontrol Notifikasi HP di Halaman Akun =====
        function renderAkunNotifStatus(state) {
            const badge = document.getElementById('akun-notif-badge');
            const hint = document.getElementById('akun-notif-hint');
            const btnAktif = document.getElementById('akun-btn-aktif-notif');
            const btnTes = document.getElementById('akun-btn-tes-notif');
            if (!badge || !btnAktif || !btnTes) return;

            if (state === 'granted') {
                badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 shrink-0';
                badge.textContent = 'Aktif di HP';
                btnAktif.classList.add('hidden');
                btnTes.classList.remove('hidden');
                if (hint) hint.innerHTML = 'Notifikasi HP sudah aktif. Pesan chat baru akan muncul di bilah notifikasi perangkat Anda.';
            } else if (state === 'denied') {
                badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 shrink-0';
                badge.textContent = 'Diblokir';
                btnAktif.classList.add('hidden');
                btnTes.classList.add('hidden');
                if (hint) hint.innerHTML = 'Izin notifikasi diblokir oleh browser HP Anda. Buka <strong>Setelan Situs &rarr; Notifikasi &rarr; Izinkan</strong> pada browser untuk mengaktifkannya kembali.';
            } else if (state === 'unsupported') {
                badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 shrink-0';
                badge.textContent = 'Tambahkan ke Home';
                btnAktif.classList.add('hidden');
                btnTes.classList.add('hidden');
                if (hint) hint.innerHTML = 'Browser ini belum mengaktifkan notifikasi web. Jika memakai iPhone/iOS, tekan tombol <strong>Bagikan &rarr; Tambahkan ke Layar Utama</strong> lalu buka SIPKaret dari layar utama.';
            } else {
                badge.className = 'px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 shrink-0';
                badge.textContent = 'Belum Aktif';
                btnAktif.classList.remove('hidden');
                btnTes.classList.add('hidden');
            }
        }

        async function aktifkanNotifikasiDariAkun() {
            if (!window.sipkaretNotifications) return;
            const state = await window.sipkaretNotifications.requestPermission();
            renderAkunNotifStatus(state);
        }

        async function tesNotifikasiDariAkun() {
            if (!window.sipkaretNotifications) return;
            await window.sipkaretNotifications.sendTestNotification();
        }

        window.addEventListener('sipkaret:notif-state', function(e) {
            if (e.detail && e.detail.state) renderAkunNotifStatus(e.detail.state);
        });

        document.addEventListener('DOMContentLoaded', function() {
            if (window.sipkaretNotifications) {
                renderAkunNotifStatus(window.sipkaretNotifications.getState());
            }
        });

        // Deteksi otomatis kemampuan Kunci Layar Perangkat (Sidik Jari / Face ID / Pola / PIN / Windows Hello)
        document.addEventListener('DOMContentLoaded', async function() {
            const tabPerangkat = document.getElementById('tab-hapus-perangkat');
            if (!tabPerangkat) return;
            try {
                if (window.PublicKeyCredential && typeof PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable === 'function') {
                    const available = await PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable();
                    if (available) {
                        tabPerangkat.classList.remove('hidden');
                        tabPerangkat.classList.add('flex');
                    }
                }
            } catch (e) {}
        });
    </script>
</div>
@endsection
