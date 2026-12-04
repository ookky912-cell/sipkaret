@extends('layouts.dashboard')

@section('title', 'Daftar Petani Karet')
@section('header_title', 'Daftar Petani Karet')

@section('subcontent')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200 mb-1.5">
                <i class="fa-solid fa-people-group text-emerald-600"></i>
                <span>Jaringan Petani SIPKaret</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Petani Karet</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">Cari petani di sekitar daerah Anda dan hubungi langsung lewat pesan chat di aplikasi ini.</p>
        </div>
        <a href="{{ route('chat.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold shadow-sm transition-all">
            <i class="fa-solid fa-comments"></i>
            <span>Buka Kotak Chat</span>
        </a>
    </div>

    <!-- Filter Pencarian -->
    <form action="{{ route('pengepul.petani') }}" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-4">
            <label for="q" class="block text-xs font-bold text-slate-700 mb-1">Cari Nama Petani / Kabupaten</label>
            <input type="text" id="q" name="q" value="{{ $cari }}" placeholder="Ketik nama petani..."
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
        <div class="sm:col-span-3">
            <label for="kabupaten" class="block text-xs font-bold text-slate-700 mb-1">Pilih Kabupaten / Kota</label>
            <select id="kabupaten" name="kabupaten" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua Kabupaten</option>
                @foreach($daftarKabupaten as $provinsi => $kabupatenList)
                    <optgroup label="{{ $provinsi }}">
                        @foreach($kabupatenList as $kab)
                            <option value="{{ $kab }}" {{ $kabupatenFilter === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-3 flex items-center h-[42px]">
            <label class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-800 cursor-pointer select-none">
                <input type="checkbox" name="ada_getah" value="1" {{ ($hanyaAdaGetah ?? false) ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-slate-300 text-primary focus:ring-primary">
                <span>Ada catatan getah</span>
            </label>
        </div>
        <div class="sm:col-span-2 flex items-center gap-2">
            <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold transition-colors">
                <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
            </button>
            @if($cari !== '' || $kabupatenFilter !== '' || ($hanyaAdaGetah ?? false))
                <a href="{{ route('pengepul.petani') }}" class="py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition-colors">Ulang</a>
            @endif
        </div>
    </form>

    <!-- Info Privasi -->
    <div class="p-4 rounded-2xl bg-teal-50/90 border border-teal-200/80 text-teal-950 text-xs sm:text-sm flex items-start gap-2.5 leading-relaxed">
        <i class="fa-solid fa-shield-halved text-primary text-base mt-0.5 shrink-0"></i>
        <span>Jumlah getah terkumpul di bawah diambil dari catatan sadapan petani agar Anda bisa melihat ketersediaan stok lebih dulu. Email &amp; detail kebun petani dengan <strong>Profil Privat</strong> tetap dirahasiakan.</span>
    </div>

    <!-- Daftar Kartu Petani -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($daftarPetani as $petani)
            @php
                $isPrivate = $petani->privacy_profil_privat ?? true;
                $existingConvId = $existingConversations[$petani->id_user] ?? null;
                $totalTerkumpulKg = (float) ($petani->total_sadapan_kg ?? 0);
                $totalTerjualKg = (float) ($petani->total_terjual_kg ?? 0);
                $siapJualKg = max(0.0, round($totalTerkumpulKg - $totalTerjualKg, 1));
                $terakhirSadap = $petani->terakhir_sadap
                    ? \Carbon\Carbon::parse($petani->terakhir_sadap)->locale('id')->isoFormat('D MMM Y')
                    : null;
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 flex flex-col justify-between gap-4 hover:border-primary/40 transition-all">
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#144842] to-[#1A5A54] text-white flex items-center justify-center font-extrabold text-sm shrink-0 shadow-xs">
                                {{ strtoupper(substr((string) $petani->nama_lengkap, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">{{ $petani->nama_lengkap }}</h3>
                                <p class="text-xs text-slate-600 flex items-center gap-1 mt-0.5">
                                    <i class="fa-solid fa-location-dot text-primary text-xs"></i>
                                    <span>{{ $petani->kabupaten ?: 'Wilayah belum diisi' }}</span>
                                </p>
                            </div>
                        </div>
                        @if($petani->hasTwoFactorEnabled())
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold shrink-0">Terverifikasi</span>
                        @endif
                    </div>

                    <!-- Ringkasan Getah Terkumpul (Real dari DB) -->
                    @if($siapJualKg > 0)
                        <div class="p-3.5 rounded-xl bg-emerald-50/90 border border-emerald-200 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                                    <i class="fa-solid fa-bucket text-emerald-700"></i>
                                    <span>Getah Terkumpul</span>
                                </span>
                                <span class="text-base font-extrabold text-emerald-900">
                                    {{ number_format($siapJualKg, 1, ',', '.') }} Kg
                                </span>
                            </div>
                            <p class="text-xs text-emerald-800">
                                Siap jual (total tercatat {{ number_format($totalTerkumpulKg, 1, ',', '.') }} Kg){!! $terakhirSadap ? ' &middot; '.e($terakhirSadap) : '' !!}
                            </p>
                        </div>
                    @elseif($totalTerkumpulKg > 0)
                        <div class="p-3.5 rounded-xl bg-teal-50/70 border border-teal-200 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-teal-900 flex items-center gap-1.5">
                                    <i class="fa-solid fa-scale-balanced text-teal-700"></i>
                                    <span>Total Tercatat</span>
                                </span>
                                <span class="text-sm font-extrabold text-teal-900">
                                    {{ number_format($totalTerkumpulKg, 1, ',', '.') }} Kg
                                </span>
                            </div>
                            <p class="text-xs text-teal-800">
                                Sudah tercatat terjual semua{!! $terakhirSadap ? ' &middot; '.e($terakhirSadap) : '' !!}
                            </p>
                        </div>
                    @else
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                                <i class="fa-regular fa-clipboard text-slate-500"></i>
                                <span>Getah Terkumpul</span>
                            </span>
                            <span class="text-xs font-bold text-slate-700">0 Kg (belum dicatat)</span>
                        </div>
                    @endif

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 text-xs space-y-1">
                        @if($isPrivate)
                            <p class="text-slate-700 font-semibold flex items-center gap-1.5">
                                <i class="fa-solid fa-lock text-slate-500"></i>
                                <span>Kontak &amp; detail kebun disembunyikan</span>
                            </p>
                            <p class="text-xs text-slate-600">Hubungi petani langsung lewat ruang chat.</p>
                        @else
                            <p class="text-slate-800"><span class="text-slate-600">Luas Kebun:</span> <strong>{{ $petani->luas_lahan ? number_format((float) $petani->luas_lahan, 1).' Ha' : 'Belum diisi' }}</strong></p>
                            <p class="text-slate-800 truncate"><span class="text-slate-600">Email:</span> {{ $petani->email }}</p>
                        @endif
                    </div>
                </div>

                @if($existingConvId)
                    <a href="{{ route('chat.show', $existingConvId) }}" class="w-full py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs sm:text-sm font-bold text-center transition-colors inline-flex items-center justify-center gap-2">
                        <i class="fa-solid fa-comments"></i>
                        <span>Lanjutkan Chat</span>
                    </a>
                @else
                    <form action="{{ route('chat.start') }}" method="POST">
                        @csrf
                        <input type="hidden" name="target_user_id" value="{{ $petani->id_user }}">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-50 hover:bg-[#144842] text-[#144842] hover:text-white border border-emerald-200 hover:border-[#144842] text-xs sm:text-sm font-bold transition-all inline-flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Mulai Chat dengan Petani</span>
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="md:col-span-2 lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-10 text-center space-y-2">
                <i class="fa-solid fa-users-slash text-3xl text-slate-300"></i>
                <p class="text-sm font-bold text-slate-700">Petani tidak ditemukan</p>
                <p class="text-xs text-slate-500">Coba ubah kata kunci pencarian atau pilih semua kabupaten.</p>
            </div>
        @endforelse
    </div>

    @if($daftarPetani->hasPages())
        <div class="pt-2">
            {{ $daftarPetani->links() }}
        </div>
    @endif
</div>
@endsection
