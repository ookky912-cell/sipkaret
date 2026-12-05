@extends('layouts.dashboard')

@section('title', 'Edit Profil')
@section('header_title', 'Edit Profil')

@section('subcontent')
@php
    $userAvatarUrl = $user->avatarUrl();
    $defaultAvatarIcon = $user->isAdmin() ? 'fa-shield-halved' : ($user->isPengepul() ? 'fa-store' : 'fa-user');
    $initialEditField = null;
    foreach (['nama_lengkap', 'luas_lahan', 'kabupaten', 'nama_usaha', 'harga_beli_per_kg', 'alamat_lapak', 'catatan_pembelian'] as $errField) {
        if ($errors->has($errField)) {
            $initialEditField = $errField;
            break;
        }
    }
    $roleTitle = $user->isAdmin() ? 'Profil Administrator' : ($user->isPengepul() ? 'Profil Pengepul' : 'Profil Petani');
@endphp

<div class="w-full max-w-2xl mx-auto space-y-4"
     x-data="{
        activeField: @js($initialEditField),
        copiedEmail: false,
        openField(field) {
            this.activeField = field;
            this.$nextTick(() => {
                const el = this.$refs['input_' + field];
                if (el) {
                    el.focus();
                    if (typeof el.select === 'function') el.select();
                }
            });
        },
        closeField() {
            this.activeField = null;
        },
        async copyEmail() {
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(@js($user->email));
                }
                this.copiedEmail = true;
                setTimeout(() => { this.copiedEmail = false; }, 1800);
            } catch (e) {}
        }
     }"
     @keydown.escape.window="closeField()">

    <!-- Bar Atas ala TikTok: Kembali ← | Edit profil -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs px-3 py-2.5 flex items-center justify-between gap-2">
        <a href="{{ route('akun') }}"
           class="w-9 h-9 rounded-xl hover:bg-slate-100 text-slate-700 hover:text-slate-950 flex items-center justify-center transition-colors shrink-0"
           aria-label="Kembali ke Akun">
            <i class="fa-solid fa-arrow-left text-base"></i>
        </a>
        <div class="text-center min-w-0">
            <h2 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">Edit profil</h2>
            <p class="text-[11px] text-slate-500 truncate">{{ $roleTitle }}</p>
        </div>
        <span class="w-9 h-9 shrink-0" aria-hidden="true"></span>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-rose-600 shrink-0"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- Area Foto Profil Tengah Besar ala TikTok -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs py-6 px-4 flex flex-col items-center text-center">
        <button type="button" onclick="bukaModalFotoProfil()"
            class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-full overflow-hidden bg-gradient-to-br from-[#144842] to-[#1A5A54] text-white flex items-center justify-center text-3xl ring-4 ring-emerald-50 border border-emerald-200 shadow-sm group focus:outline-none focus:ring-2 focus:ring-primary/60"
            aria-label="Ubah foto profil">
            <img data-current-user-avatar-img src="{{ $userAvatarUrl ?: '' }}" alt="Foto profil {{ $user->nama_lengkap }}"
                class="w-full h-full object-cover {{ $userAvatarUrl ? '' : 'hidden' }}">
            <i data-current-user-avatar-fallback class="fa-solid {{ $defaultAvatarIcon }} {{ $userAvatarUrl ? 'hidden' : '' }}"></i>
            <span class="absolute inset-0 bg-slate-900/35 group-hover:bg-slate-900/50 flex items-center justify-center transition-colors">
                <i class="fa-solid fa-camera text-white text-xl drop-shadow"></i>
            </span>
        </button>

        <button type="button" onclick="bukaModalFotoProfil()"
            class="mt-3 text-xs sm:text-sm font-bold text-primary hover:text-primary-dark transition-colors">
            Ubah foto
        </button>
    </div>

    <!-- Daftar Baris Tentang Anda ala TikTok (Ketuk baris untuk edit fokus) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="px-4 pt-3.5 pb-1.5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tentang Anda</p>
        </div>

        <div class="divide-y divide-slate-100">
            <!-- Baris Nama -->
            <button type="button" @click="openField('nama_lengkap')"
                class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 text-left transition-colors">
                <span class="text-xs sm:text-sm font-bold text-slate-800 shrink-0">Nama</span>
                <span class="flex items-center gap-2 min-w-0">
                    <span class="text-xs sm:text-sm font-medium text-slate-600 truncate">{{ $user->nama_lengkap }}</span>
                    <i class="fa-solid fa-chevron-right text-[11px] text-slate-400 shrink-0"></i>
                </span>
            </button>

            <!-- Baris Email (Salin cepat ala salin username TikTok) -->
            <button type="button" @click="copyEmail()"
                class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 text-left transition-colors">
                <span class="text-xs sm:text-sm font-bold text-slate-800 shrink-0">Email</span>
                <span class="flex items-center gap-2 min-w-0">
                    <span class="text-xs sm:text-sm font-medium text-slate-500 truncate">{{ $user->email }}</span>
                    <i class="fa-regular text-xs shrink-0" :class="copiedEmail ? 'fa-circle-check text-emerald-600' : 'fa-copy text-slate-400'"></i>
                </span>
            </button>

            @if(! $user->isAdmin())
                <!-- Baris Kabupaten / Wilayah -->
                <button type="button" @click="openField('kabupaten')"
                    class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 text-left transition-colors">
                    <span class="text-xs sm:text-sm font-bold text-slate-800 shrink-0">
                        {{ $user->isPengepul() ? 'Kabupaten Operasional' : 'Kabupaten Kebun' }}
                    </span>
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="text-xs sm:text-sm truncate {{ $user->kabupaten ? 'font-medium text-slate-600' : 'text-slate-400 italic' }}">
                            {{ $user->kabupaten ?: 'Tambahkan kabupaten' }}
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400 shrink-0"></i>
                    </span>
                </button>
            @endif

            @if(! $user->isAdmin() && ! $user->isPengepul())
                <!-- Baris Luas Kebun (khusus Petani) -->
                <button type="button" @click="openField('luas_lahan')"
                    class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 text-left transition-colors">
                    <span class="text-xs sm:text-sm font-bold text-slate-800 shrink-0">Luas Kebun</span>
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="text-xs sm:text-sm truncate {{ $user->luas_lahan !== null ? 'font-medium text-slate-600' : 'text-slate-400 italic' }}">
                            {{ $user->luas_lahan !== null ? number_format((float) $user->luas_lahan, 2, ',', '.').' Ha' : 'Tambahkan luas kebun' }}
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400 shrink-0"></i>
                    </span>
                </button>
            @endif
        </div>
    </div>

    @if($user->isPengepul())
        <!-- Bagian Khusus Lapak Pengepul -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="px-4 pt-3.5 pb-1.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Informasi Lapak</p>
            </div>

            <div class="divide-y divide-slate-100">
                <button type="button" @click="openField('nama_usaha')"
                    class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 text-left transition-colors">
                    <span class="text-xs sm:text-sm font-bold text-slate-800 shrink-0">Nama Lapak</span>
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="text-xs sm:text-sm truncate {{ $user->nama_usaha ? 'font-medium text-slate-600' : 'text-slate-400 italic' }}">
                            {{ $user->nama_usaha ?: 'Tambahkan nama lapak' }}
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400 shrink-0"></i>
                    </span>
                </button>

                <button type="button" @click="openField('harga_beli_per_kg')"
                    class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 text-left transition-colors">
                    <span class="text-xs sm:text-sm font-bold text-slate-800 shrink-0">Harga Beli Hari Ini</span>
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="text-xs sm:text-sm truncate {{ $user->harga_beli_per_kg ? 'font-bold text-primary' : 'text-slate-400 italic' }}">
                            {{ $user->harga_beli_per_kg ? 'Rp '.number_format((float) $user->harga_beli_per_kg, 0, ',', '.').'/Kg' : 'Atur harga beli' }}
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400 shrink-0"></i>
                    </span>
                </button>

                <button type="button" @click="openField('alamat_lapak')"
                    class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 text-left transition-colors">
                    <span class="text-xs sm:text-sm font-bold text-slate-800 shrink-0">Alamat Lapak</span>
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="text-xs sm:text-sm truncate {{ $user->alamat_lapak ? 'font-medium text-slate-600' : 'text-slate-400 italic' }}">
                            {{ $user->alamat_lapak ?: 'Tambahkan alamat' }}
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400 shrink-0"></i>
                    </span>
                </button>

                <button type="button" @click="openField('catatan_pembelian')"
                    class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 text-left transition-colors">
                    <span class="text-xs sm:text-sm font-bold text-slate-800 shrink-0">Syarat Pembelian</span>
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="text-xs sm:text-sm truncate {{ $user->catatan_pembelian ? 'font-medium text-slate-600' : 'text-slate-400 italic' }}">
                            {{ $user->catatan_pembelian ?: 'Tambahkan catatan' }}
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400 shrink-0"></i>
                    </span>
                </button>

                <button type="button" @click="openField('status_beli_aktif')"
                    class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 text-left transition-colors">
                    <span class="text-xs sm:text-sm font-bold text-slate-800 shrink-0">Status Lapak</span>
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ ($user->status_beli_aktif ?? true) ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            {{ ($user->status_beli_aktif ?? true) ? 'Buka Pembelian' : 'Tutup Sementara' }}
                        </span>
                        <i class="fa-solid fa-chevron-right text-[11px] text-slate-400 shrink-0"></i>
                    </span>
                </button>
            </div>
        </div>
    @endif

    <!-- Tautan Cepat Pengaturan Lainnya -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <a href="{{ route('akun') }}#keamanan-2fa"
           class="w-full px-4 py-3.5 hover:bg-slate-50/90 flex items-center justify-between gap-4 transition-colors">
            <span class="flex items-center gap-2.5 text-xs sm:text-sm font-bold text-slate-800">
                <i class="fa-solid fa-shield-halved text-primary w-4 text-center"></i>
                <span>Kata Sandi &amp; Keamanan Akun</span>
            </span>
            <i class="fa-solid fa-chevron-right text-[11px] text-slate-400"></i>
        </a>
    </div>

    <!-- Modal / Bottom Sheet Edit Field Fokus ala TikTok -->
    <div x-show="activeField !== null" x-cloak
         class="fixed inset-0 z-[60] bg-slate-900/55 flex items-end sm:items-center justify-center p-0 sm:p-4"
         role="dialog" aria-modal="true"
         @click.self="closeField()">
        <div class="w-full sm:max-w-md bg-white rounded-t-3xl sm:rounded-3xl border border-slate-200 shadow-2xl overflow-hidden">
            <form action="{{ route('akun.profil') }}" method="POST">
                @csrf
                <input type="hidden" name="stay_on_edit" value="1">

                <!-- Pertahankan nilai field lainnya saat menyimpan 1 kolom -->
                <template x-if="activeField !== 'nama_lengkap'">
                    <input type="hidden" name="nama_lengkap" value="{{ $user->nama_lengkap }}">
                </template>
                @if(! $user->isAdmin())
                    <template x-if="activeField !== 'kabupaten'">
                        <input type="hidden" name="kabupaten" value="{{ $user->kabupaten ?? '' }}">
                    </template>
                @endif
                @if(! $user->isAdmin() && ! $user->isPengepul())
                    <template x-if="activeField !== 'luas_lahan'">
                        <input type="hidden" name="luas_lahan" value="{{ $user->luas_lahan ?? '' }}">
                    </template>
                @endif
                @if($user->isPengepul())
                    <template x-if="activeField !== 'nama_usaha'">
                        <input type="hidden" name="nama_usaha" value="{{ $user->nama_usaha ?? '' }}">
                    </template>
                    <template x-if="activeField !== 'harga_beli_per_kg'">
                        <input type="hidden" name="harga_beli_per_kg" value="{{ $user->harga_beli_per_kg ?? '' }}">
                    </template>
                    <template x-if="activeField !== 'alamat_lapak'">
                        <input type="hidden" name="alamat_lapak" value="{{ $user->alamat_lapak ?? '' }}">
                    </template>
                    <template x-if="activeField !== 'catatan_pembelian'">
                        <input type="hidden" name="catatan_pembelian" value="{{ $user->catatan_pembelian ?? '' }}">
                    </template>
                    <template x-if="activeField !== 'status_beli_aktif'">
                        <input type="hidden" name="status_beli_aktif" value="{{ ($user->status_beli_aktif ?? true) ? '1' : '0' }}">
                    </template>
                @endif

                <!-- Header Sheet ala TikTok: Batal | Judul Field | Simpan -->
                <div class="px-4 py-3.5 border-b border-slate-100 flex items-center justify-between gap-2">
                    <button type="button" @click="closeField()" class="text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-900 px-1.5 py-1">
                        Batal
                    </button>
                    <h3 class="text-sm font-extrabold text-slate-900 truncate"
                        x-text="{
                            nama_lengkap: 'Ubah Nama'
                            @if(! $user->isAdmin())
                            , kabupaten: '{{ $user->isPengepul() ? 'Kabupaten Operasional' : 'Kabupaten Kebun' }}'
                            @endif
                            @if(! $user->isAdmin() && ! $user->isPengepul())
                            , luas_lahan: 'Luas Kebun (Ha)'
                            @endif
                            @if($user->isPengepul())
                            , nama_usaha: 'Nama Lapak / Usaha'
                            , harga_beli_per_kg: 'Harga Beli Hari Ini'
                            , alamat_lapak: 'Alamat Lapak'
                            , catatan_pembelian: 'Syarat & Catatan Pembelian'
                            , status_beli_aktif: 'Status Lapak'
                            @endif
                        }[activeField] || 'Edit Profil'">
                    </h3>
                    <button type="submit" class="text-xs sm:text-sm font-extrabold text-primary hover:text-primary-dark px-1.5 py-1">
                        Simpan
                    </button>
                </div>

                <!-- Isi Input Field Aktif -->
                <div class="p-4 sm:p-5 space-y-3">
                    <!-- 1. Nama Lengkap -->
                    <template x-if="activeField === 'nama_lengkap'">
                        <div>
                            <label for="edit_nama_lengkap" class="block text-xs font-bold text-slate-600 mb-1.5">Nama Lengkap</label>
                            <input x-ref="input_nama_lengkap" type="text" id="edit_nama_lengkap" name="nama_lengkap"
                                   value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required maxlength="100"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                            <p class="text-[11px] text-slate-400 mt-1.5">Nama ini tampil di profil dan percakapan chat Anda.</p>
                        </div>
                    </template>

                    @if(! $user->isAdmin())
                        <!-- 2. Kabupaten -->
                        <template x-if="activeField === 'kabupaten'">
                            <div>
                                <label for="edit_kabupaten" class="block text-xs font-bold text-slate-600 mb-1.5">
                                    {{ $user->isPengepul() ? 'Kabupaten Operasional' : 'Kabupaten / Daerah Kebun' }}
                                </label>
                                <select x-ref="input_kabupaten" id="edit_kabupaten" name="kabupaten"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                                    <option value="">-- Pilih Kabupaten / Kota --</option>
                                    @foreach($daftarKabupaten ?? [] as $provinsi => $kabupatenList)
                                        <optgroup label="{{ $provinsi }}">
                                            @foreach($kabupatenList as $kab)
                                                <option value="{{ $kab }}" {{ old('kabupaten', $user->kabupaten) === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <p class="text-[11px] text-slate-400 mt-1.5">Digunakan untuk prakiraan cuaca kebun &amp; perbandingan harga getah sekitar.</p>
                            </div>
                        </template>
                    @endif

                    @if(! $user->isAdmin() && ! $user->isPengepul())
                        <!-- 3. Luas Lahan (Petani) -->
                        <template x-if="activeField === 'luas_lahan'">
                            <div>
                                <label for="edit_luas_lahan" class="block text-xs font-bold text-slate-600 mb-1.5">Luas Lahan yang Disadap (Hektar)</label>
                                <div class="relative">
                                    <input x-ref="input_luas_lahan" type="number" step="0.1" min="0" max="999.99" id="edit_luas_lahan" name="luas_lahan"
                                           value="{{ old('luas_lahan', $user->luas_lahan) }}" placeholder="Contoh: 1.5"
                                           class="w-full pl-3.5 pr-12 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                                    <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">Ha</span>
                                </div>
                            </div>
                        </template>
                    @endif

                    @if($user->isPengepul())
                        <template x-if="activeField === 'nama_usaha'">
                            <div>
                                <label for="edit_nama_usaha" class="block text-xs font-bold text-slate-600 mb-1.5">Nama Lapak / Usaha</label>
                                <input x-ref="input_nama_usaha" type="text" id="edit_nama_usaha" name="nama_usaha"
                                       value="{{ old('nama_usaha', $user->nama_usaha) }}" maxlength="120"
                                       placeholder="Contoh: Lapak Karet Sumber Makmur"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>
                        </template>

                        <template x-if="activeField === 'harga_beli_per_kg'">
                            <div>
                                <label for="edit_harga_beli_per_kg" class="block text-xs font-bold text-slate-600 mb-1.5">Harga Beli Hari Ini (Rp/Kg)</label>
                                <input x-ref="input_harga_beli_per_kg" type="number" step="100" min="1000" max="100000" id="edit_harga_beli_per_kg" name="harga_beli_per_kg"
                                       value="{{ old('harga_beli_per_kg', $user->harga_beli_per_kg) }}" placeholder="13000"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                                <p class="text-[11px] text-slate-400 mt-1.5">Harga yang disimpan otomatis tampil di halaman Harga Getah petani.</p>
                            </div>
                        </template>

                        <template x-if="activeField === 'alamat_lapak'">
                            <div>
                                <label for="edit_alamat_lapak" class="block text-xs font-bold text-slate-600 mb-1.5">Alamat / Lokasi Lapak</label>
                                <input x-ref="input_alamat_lapak" type="text" id="edit_alamat_lapak" name="alamat_lapak"
                                       value="{{ old('alamat_lapak', $user->alamat_lapak) }}" maxlength="200"
                                       placeholder="Contoh: Jl. Lintas Bantan, Bengkalis"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>
                        </template>

                        <template x-if="activeField === 'catatan_pembelian'">
                            <div>
                                <label for="edit_catatan_pembelian" class="block text-xs font-bold text-slate-600 mb-1.5">Syarat &amp; Catatan Pembelian</label>
                                <textarea x-ref="input_catatan_pembelian" id="edit_catatan_pembelian" name="catatan_pembelian" rows="3" maxlength="255"
                                          placeholder="Contoh: Terima getah bersih, bisa jemput ke kebun"
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">{{ old('catatan_pembelian', $user->catatan_pembelian) }}</textarea>
                            </div>
                        </template>

                        <template x-if="activeField === 'status_beli_aktif'">
                            <div class="space-y-2.5">
                                <p class="text-xs text-slate-600">Atur apakah lapak Anda sedang menerima pembelian getah hari ini.</p>
                                <input type="hidden" name="status_beli_aktif" value="0">
                                <label class="flex items-center justify-between gap-3 p-3.5 rounded-2xl border border-slate-200 bg-slate-50 cursor-pointer">
                                    <span class="text-xs sm:text-sm font-bold text-slate-800">Lapak sedang buka pembelian</span>
                                    <input type="checkbox" name="status_beli_aktif" value="1"
                                           {{ old('status_beli_aktif', $user->status_beli_aktif ?? true) ? 'checked' : '' }}
                                           class="w-5 h-5 rounded text-primary focus:ring-primary border-slate-300">
                                </label>
                            </div>
                        </template>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Salin Email -->
    <div x-show="copiedEmail" x-cloak
         class="fixed bottom-20 lg:bottom-6 left-1/2 -translate-x-1/2 z-50 px-4 py-2 rounded-full bg-slate-900 text-white text-xs font-bold shadow-xl">
        Email disalin ke clipboard
    </div>

    @include('petani.partials.avatar-modal')
</div>
@endsection
