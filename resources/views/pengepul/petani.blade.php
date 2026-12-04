@extends('layouts.dashboard')

@section('title', 'Daftar Petani Karet')
@section('header_title', 'Daftar Petani Karet')

@section('subcontent')
@php
    $hasActiveFilter = $kabupatenFilter !== '' || ($hanyaAdaGetah ?? false);
    $activeFilterCount = ($kabupatenFilter !== '' ? 1 : 0) + (($hanyaAdaGetah ?? false) ? 1 : 0);
@endphp

<div class="space-y-3.5" x-data="{ showFilter: false, selected: null }" @keydown.escape.window="selected = null">
    <!-- Header Ringkas 1 Baris -->
    <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">Daftar Petani Karet</h2>
            <p class="text-xs text-slate-500 truncate">
                Ketuk petani atau ikon <i class="fa-solid fa-ellipsis-vertical text-[10px] mx-0.5"></i> untuk info stok getah &amp; profil
            </p>
        </div>
        <a href="{{ route('chat.index') }}" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs font-bold shadow-xs transition-colors">
            <i class="fa-solid fa-comments text-[11px]"></i>
            <span>Kotak Chat</span>
        </a>
    </div>

    <!-- Bar Pencarian 1 Baris + Filter Lipat -->
    <form action="{{ route('pengepul.petani') }}" method="GET" class="bg-white p-2.5 sm:p-3 rounded-2xl border border-slate-200/90 shadow-2xs space-y-2.5">
        <div class="flex items-center gap-2">
            <div class="relative flex-1 min-w-0">
                <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="q" name="q" value="{{ $cari }}" placeholder="Cari nama petani atau kabupaten..."
                    class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary">
            </div>
            <button type="button" @click="showFilter = !showFilter"
                class="relative shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border text-xs font-bold transition-colors"
                :class="showFilter || {{ $hasActiveFilter ? 'true' : 'false' }} ? 'bg-emerald-50 border-emerald-300 text-primary' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50'"
                aria-label="Filter wilayah dan catatan getah">
                <i class="fa-solid fa-sliders text-xs"></i>
                <span class="hidden sm:inline">Filter</span>
                @if($activeFilterCount > 0)
                    <span class="w-4 h-4 rounded-full bg-primary text-white text-[10px] font-extrabold inline-flex items-center justify-center">{{ $activeFilterCount }}</span>
                @endif
            </button>
            <button type="submit" class="shrink-0 px-3.5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold transition-colors">
                Cari
            </button>
        </div>

        <div x-show="showFilter" x-cloak class="pt-2.5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-center">
            <div class="sm:col-span-6">
                <select id="kabupaten" name="kabupaten" aria-label="Pilih Kabupaten / Kota"
                    class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="">Semua Kabupaten / Kota</option>
                    @foreach($daftarKabupaten as $provinsi => $kabupatenList)
                        <optgroup label="{{ $provinsi }}">
                            @foreach($kabupatenList as $kab)
                                <option value="{{ $kab }}" {{ $kabupatenFilter === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-4 flex items-center">
                <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer select-none">
                    <input type="checkbox" name="ada_getah" value="1" {{ ($hanyaAdaGetah ?? false) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary">
                    <span>Ada catatan getah</span>
                </label>
            </div>
            <div class="sm:col-span-2 flex items-center justify-end gap-2">
                @if($cari !== '' || $hasActiveFilter)
                    <a href="{{ route('pengepul.petani') }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">Reset</a>
                @endif
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary text-white text-xs font-bold">Terapkan</button>
            </div>
        </div>

        @if($cari !== '' || $hasActiveFilter)
            <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                <span class="text-slate-500 font-medium">Filter aktif:</span>
                @if($cari !== '')
                    <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold">"{{ $cari }}"</span>
                @endif
                @if($kabupatenFilter !== '')
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 font-semibold">{{ $kabupatenFilter }}</span>
                @endif
                @if($hanyaAdaGetah ?? false)
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 font-semibold">Ada catatan getah</span>
                @endif
                <a href="{{ route('pengepul.petani') }}" class="text-rose-600 font-bold hover:underline ml-1">Hapus</a>
            </div>
        @endif
    </form>

    <!-- Daftar Petani Ringkas (Klik Baris / Titik 3 untuk Info Lengkap) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        @if($daftarPetani->isEmpty())
            <div class="p-8 text-center space-y-2">
                <i class="fa-solid fa-users-slash text-2xl text-slate-300"></i>
                <p class="text-sm font-bold text-slate-700">Petani tidak ditemukan</p>
                <p class="text-xs text-slate-500">Coba ubah kata kunci pencarian atau pilih semua kabupaten.</p>
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($daftarPetani as $petani)
                    @php
                        $isPrivate = $petani->privacy_profil_privat ?? true;
                        $existingConvId = $existingConversations[$petani->id_user] ?? null;
                        $totalTerkumpulKg = (float) ($petani->total_sadapan_kg ?? 0);
                        $totalTerjualKg = (float) ($petani->total_terjual_kg ?? 0);
                        $siapJualKg = max(0.0, round($totalTerkumpulKg - $totalTerjualKg, 1));
                        $terakhirSadap = $petani->terakhir_sadap
                            ? \Carbon\Carbon::parse($petani->terakhir_sadap)->locale('id')->isoFormat('D MMM Y')
                            : null;

                        $petaniAvatarUrl = $petani->avatarUrl();
                        $detailPayload = [
                            'id' => (int) $petani->id_user,
                            'nama' => (string) $petani->nama_lengkap,
                            'inisial' => strtoupper(substr((string) $petani->nama_lengkap, 0, 1)),
                            'avatar_url' => $petaniAvatarUrl,
                            'kabupaten' => $petani->kabupaten ?: 'Wilayah belum diisi',
                            'verified' => $petani->hasTwoFactorEnabled(),
                            'siap_jual_kg' => $siapJualKg,
                            'siap_jual_label' => number_format($siapJualKg, 1, ',', '.').' Kg',
                            'total_terkumpul_kg' => $totalTerkumpulKg,
                            'total_terkumpul_label' => number_format($totalTerkumpulKg, 1, ',', '.').' Kg',
                            'terakhir_sadap' => $terakhirSadap,
                            'is_private' => (bool) $isPrivate,
                            'luas_lahan' => $isPrivate ? null : ($petani->luas_lahan ? number_format((float) $petani->luas_lahan, 1).' Ha' : 'Belum diisi'),
                            'email' => $isPrivate ? null : (string) $petani->email,
                            'chat_url' => $existingConvId ? route('chat.show', $existingConvId) : null,
                        ];
                    @endphp
                    <div class="flex items-center justify-between gap-2.5 px-3.5 py-3 hover:bg-slate-50/80 transition-colors">
                        <!-- Area Klik Kiri: Buka Detail Petani -->
                        <button type="button"
                            data-detail="{{ json_encode($detailPayload, JSON_UNESCAPED_UNICODE) }}"
                            @click="selected = JSON.parse($el.dataset.detail)"
                            class="flex-1 min-w-0 flex items-center gap-3 text-left focus:outline-none group">
                            <div class="w-10 h-10 rounded-full overflow-hidden bg-gradient-to-br from-[#144842] to-[#1A5A54] text-white flex items-center justify-center font-extrabold text-sm shrink-0 shadow-2xs">
                                @if($petaniAvatarUrl)
                                    <img src="{{ $petaniAvatarUrl }}" alt="Foto {{ $petani->nama_lengkap }}" loading="lazy" class="w-full h-full object-cover">
                                @else
                                    {{ strtoupper(substr((string) $petani->nama_lengkap, 0, 1)) }}
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5">
                                    <h3 class="text-sm font-extrabold text-slate-900 truncate group-hover:text-primary transition-colors">{{ $petani->nama_lengkap }}</h3>
                                    @if($petani->hasTwoFactorEnabled())
                                        <i class="fa-solid fa-circle-check text-emerald-600 text-[11px] shrink-0" title="Terverifikasi"></i>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500 truncate mt-0.5">
                                    <i class="fa-solid fa-location-dot text-primary/70 text-[10px] mr-0.5"></i>{{ $petani->kabupaten ?: 'Wilayah belum diisi' }}
                                </p>
                            </div>
                        </button>

                        <!-- Area Kanan: Stok Ringkas + Chat Cepat + Titik 3 Info -->
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button"
                                data-detail="{{ json_encode($detailPayload, JSON_UNESCAPED_UNICODE) }}"
                                @click="selected = JSON.parse($el.dataset.detail)"
                                class="text-right pr-1 focus:outline-none">
                                @if($siapJualKg > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-extrabold">
                                        {{ number_format($siapJualKg, 1, ',', '.') }} Kg
                                    </span>
                                @elseif($totalTerkumpulKg > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-teal-50 text-teal-800 border border-teal-200 text-xs font-bold">
                                        {{ number_format($totalTerkumpulKg, 1, ',', '.') }} Kg
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-lg bg-slate-100 text-slate-500 text-xs font-semibold">
                                        0 Kg
                                    </span>
                                @endif
                            </button>

                            @if($existingConvId)
                                <a href="{{ route('chat.show', $existingConvId) }}"
                                    class="w-8 h-8 rounded-xl bg-emerald-50 hover:bg-[#144842] text-[#144842] hover:text-white border border-emerald-200/80 flex items-center justify-center transition-colors"
                                    title="Lanjutkan Chat" aria-label="Lanjutkan chat dengan {{ $petani->nama_lengkap }}">
                                    <i class="fa-solid fa-comments text-xs"></i>
                                </a>
                            @else
                                <form action="{{ route('chat.start') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="target_user_id" value="{{ $petani->id_user }}">
                                    <button type="submit"
                                        class="w-8 h-8 rounded-xl bg-emerald-50 hover:bg-[#144842] text-[#144842] hover:text-white border border-emerald-200/80 flex items-center justify-center transition-colors"
                                        title="Mulai Chat" aria-label="Mulai chat dengan {{ $petani->nama_lengkap }}">
                                        <i class="fa-solid fa-paper-plane text-xs"></i>
                                    </button>
                                </form>
                            @endif

                            <button type="button"
                                data-detail="{{ json_encode($detailPayload, JSON_UNESCAPED_UNICODE) }}"
                                @click="selected = JSON.parse($el.dataset.detail)"
                                class="w-8 h-8 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition-colors"
                                title="Lihat info lengkap" aria-label="Lihat info lengkap {{ $petani->nama_lengkap }}">
                                <i class="fa-solid fa-ellipsis-vertical text-sm"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @if($daftarPetani->hasPages())
        <div class="pt-1">
            {{ $daftarPetani->links() }}
        </div>
    @endif

    <!-- Modal / Bottom Sheet Detail Info Petani -->
    <div x-show="selected !== null" x-cloak
        class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-end sm:items-center justify-center p-0 sm:p-4"
        @click.self="selected = null">
        <div x-show="selected !== null"
            class="w-full sm:max-w-md bg-white rounded-t-3xl sm:rounded-3xl border border-slate-200 shadow-2xl p-5 space-y-4 max-h-[85vh] overflow-y-auto">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-full overflow-hidden bg-[#144842] text-white flex items-center justify-center font-extrabold text-base shrink-0">
                        <template x-if="selected?.avatar_url">
                            <img :src="selected.avatar_url" :alt="selected?.nama" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!selected?.avatar_url">
                            <span x-text="selected?.inisial"></span>
                        </template>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <h3 class="text-base font-extrabold text-slate-900 truncate" x-text="selected?.nama"></h3>
                            <span x-show="selected?.verified" class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold shrink-0">Terverifikasi</span>
                        </div>
                        <p class="text-xs text-slate-500 truncate">
                            <i class="fa-solid fa-location-dot text-primary mr-1"></i>
                            <span x-text="selected?.kabupaten"></span>
                        </p>
                    </div>
                </div>
                <button type="button" @click="selected = null" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center shrink-0" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Ringkasan Stok Getah -->
            <div class="p-3.5 rounded-2xl border"
                :class="selected?.siap_jual_kg > 0 ? 'bg-emerald-50/90 border-emerald-200' : 'bg-slate-50 border-slate-200'">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-slate-700">Getah Terkumpul (Siap Jual)</span>
                    <span class="text-lg font-extrabold" :class="selected?.siap_jual_kg > 0 ? 'text-primary' : 'text-slate-700'" x-text="selected?.siap_jual_label"></span>
                </div>
                <p class="text-xs text-slate-600 mt-1">
                    Total tercatat: <strong x-text="selected?.total_terkumpul_label"></strong>
                    <span x-show="selected?.terakhir_sadap"> &middot; Terakhir sadap <span x-text="selected?.terakhir_sadap"></span></span>
                </p>
            </div>

            <!-- Info Profil & Privasi -->
            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs space-y-1.5">
                <template x-if="selected?.is_private">
                    <div class="flex items-start gap-2 text-slate-600">
                        <i class="fa-solid fa-shield-halved text-primary mt-0.5 shrink-0"></i>
                        <span>Profil privat aktif. Email &amp; detail kebun disembunyikan — hubungi petani langsung lewat ruang chat.</span>
                    </div>
                </template>
                <template x-if="selected && !selected.is_private">
                    <div class="space-y-1 text-slate-700">
                        <p><span class="text-slate-500">Luas Kebun:</span> <strong x-text="selected.luas_lahan"></strong></p>
                        <p class="truncate"><span class="text-slate-500">Email:</span> <strong x-text="selected.email"></strong></p>
                    </div>
                </template>
            </div>

            <div class="pt-2 border-t border-slate-100 flex items-center gap-2">
                <template x-if="selected?.chat_url">
                    <a :href="selected.chat_url" class="flex-1 py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs sm:text-sm font-bold text-center inline-flex items-center justify-center gap-2 transition-colors">
                        <i class="fa-solid fa-comments"></i>
                        <span>Lanjutkan Chat</span>
                    </a>
                </template>
                <template x-if="selected && !selected.chat_url">
                    <form action="{{ route('chat.start') }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="target_user_id" :value="selected.id">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Mulai Chat dengan Petani</span>
                        </button>
                    </form>
                </template>
                <button type="button" @click="selected = null" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
