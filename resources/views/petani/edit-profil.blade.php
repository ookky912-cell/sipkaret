@extends('layouts.dashboard')

@section('title', 'Edit Profil')
@section('header_title', 'Edit Profil')

@section('subcontent')
@php
    $userAvatarUrl = $user->avatarUrl();
    $defaultAvatarIcon = $user->isAdmin() ? 'fa-shield-halved' : ($user->isPengepul() ? 'fa-store' : 'fa-user');
    $initialEditField = null;
    foreach (['nama_lengkap', 'luas_lahan', 'kabupaten'] as $errField) {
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
