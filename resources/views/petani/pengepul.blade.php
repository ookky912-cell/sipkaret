@extends('layouts.dashboard')

@section('title', 'Daftar Pembeli')
@section('header_title', 'Daftar Pembeli Getah')

@section('subcontent')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200 mb-1.5">
                <i class="fa-solid fa-store text-emerald-600"></i>
                <span>Pembeli Getah Karet</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Pembeli Getah</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">Bandingkan harga beli getah hari ini di sekitar daerah Anda, lalu hubungi pembeli langsung lewat chat.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            @if($hargaTertinggi)
                <div class="px-3.5 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm">
                    <span class="text-emerald-800 font-semibold">Harga Tertinggi:</span>
                    <strong class="text-primary ml-1">Rp {{ number_format($hargaTertinggi, 0, ',', '.') }}/Kg</strong>
                </div>
            @endif
            <a href="{{ route('chat.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold shadow-sm transition-all">
                <i class="fa-solid fa-comments"></i>
                <span>Buka Chat Saya</span>
            </a>
        </div>
    </div>

    <!-- Filter Pencarian -->
    <form action="{{ route('petani.pengepul') }}" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
        <div class="sm:col-span-4">
            <label for="q" class="block text-xs font-bold text-slate-700 mb-1">Cari Nama Lapak / Pembeli</label>
            <input type="text" id="q" name="q" value="{{ $cari }}" placeholder="Contoh: Sumber Makmur, Bengkalis..."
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
        <div class="sm:col-span-2 flex items-center h-11">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="buka" value="1" {{ $hanyaBuka ? 'checked' : '' }} class="w-4 h-4 rounded text-primary focus:ring-primary border-slate-300">
                <span class="text-xs sm:text-sm font-bold text-slate-700">Yang Buka Saja</span>
            </label>
        </div>
        <div class="sm:col-span-3 flex items-center gap-2">
            <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold transition-colors">
                <i class="fa-solid fa-magnifying-glass mr-1"></i> Cari
            </button>
            @if($cari !== '' || $kabupatenFilter !== '' || $hanyaBuka)
                <a href="{{ route('petani.pengepul') }}" class="py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition-colors">Ulang</a>
            @endif
        </div>
    </form>

    <!-- Daftar Kartu Pembeli / Pengepul -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($daftarPengepul as $pengepul)
            @php
                $isBuka = $pengepul->status_beli_aktif ?? true;
                $isBest = $hargaTertinggi && $isBuka && (float) $pengepul->harga_beli_per_kg >= $hargaTertinggi;
                $existingConvId = $existingConversations[$pengepul->id_user] ?? null;
            @endphp
            <div class="bg-white rounded-2xl border {{ $isBest ? 'border-[#A1B307] ring-1 ring-[#A1B307]/30' : 'border-slate-200/80' }} shadow-xs p-5 flex flex-col justify-between gap-4 hover:shadow-md transition-all">
                <div class="space-y-3.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#144842] to-[#1A5A54] text-white flex items-center justify-center text-base shrink-0 shadow-xs">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">{{ $pengepul->displayName() }}</h3>
                                <p class="text-xs text-slate-600 truncate">{{ $pengepul->nama_lengkap }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-extrabold shrink-0 {{ $isBuka ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            {{ $isBuka ? 'Buka' : 'Tutup' }}
                        </span>
                    </div>

                    <!-- Harga Beli Menonjol -->
                    <div class="p-3.5 rounded-xl bg-gradient-to-r from-emerald-50/90 to-teal-50/70 border border-emerald-200/80 flex items-center justify-between gap-2">
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-wide text-emerald-900">Harga Beli Hari Ini</span>
                            @if($pengepul->harga_beli_per_kg)
                                <span class="text-xl sm:text-2xl font-extrabold text-primary">
                                    Rp {{ number_format($pengepul->harga_beli_per_kg, 0, ',', '.') }}
                                </span>
                                <span class="text-xs font-bold text-slate-700">/ Kg</span>
                            @else
                                <span class="text-xs sm:text-sm font-bold text-slate-600">Tanyakan harga lewat chat</span>
                            @endif
                        </div>
                        @if($isBest)
                            <span class="px-2.5 py-1 rounded-full bg-[#A1B307] text-[#0D2E2B] text-[11px] font-extrabold shrink-0">
                                <i class="fa-solid fa-award mr-0.5"></i> Tertinggi
                            </span>
                        @endif
                    </div>

                    <!-- Lokasi & Catatan -->
                    <div class="space-y-1.5 text-xs sm:text-sm text-slate-700">
                        <p class="flex items-start gap-2">
                            <i class="fa-solid fa-location-dot text-primary mt-1 shrink-0"></i>
                            <span>
                                <strong>{{ $pengepul->kabupaten ?: 'Riau' }}</strong>
                                @if($pengepul->alamat_lapak)
                                    &bull; {{ $pengepul->alamat_lapak }}
                                @endif
                            </span>
                        </p>
                        @if($pengepul->catatan_pembelian)
                            <p class="flex items-start gap-2 text-xs text-slate-600 leading-relaxed">
                                <i class="fa-solid fa-circle-info text-slate-500 mt-0.5 shrink-0"></i>
                                <span>{{ $pengepul->catatan_pembelian }}</span>
                            </p>
                        @endif
                    </div>
                </div>

                @if($existingConvId)
                    <a href="{{ route('chat.show', $existingConvId) }}" class="w-full py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs sm:text-sm font-bold text-center transition-colors inline-flex items-center justify-center gap-2 shadow-sm">
                        <i class="fa-solid fa-comments"></i>
                        <span>Buka Obrolan Chat</span>
                    </a>
                @else
                    <form action="{{ route('chat.start') }}" method="POST">
                        @csrf
                        <input type="hidden" name="target_user_id" value="{{ $pengepul->id_user }}">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs sm:text-sm font-bold transition-colors inline-flex items-center justify-center gap-2 shadow-sm">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Chat &amp; Tawarkan Getah</span>
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="md:col-span-2 lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-10 text-center space-y-2">
                <i class="fa-solid fa-store-slash text-3xl text-slate-300"></i>
                @if($cari !== '' || $kabupatenFilter !== '' || $hanyaBuka)
                    <p class="text-sm font-bold text-slate-700">Belum ada pembeli yang cocok dengan filter</p>
                    <p class="text-xs text-slate-500">Coba ubah atau hapus filter pencarian di atas.</p>
                @else
                    <p class="text-sm font-bold text-slate-700">Belum ada pembeli yang terdaftar</p>
                    <p class="text-xs text-slate-500">Daftar ini menampilkan akun nyata dari database. Begitu ada pembeli mendaftar lewat halaman Daftar, lapaknya akan langsung muncul di sini.</p>
                @endif
            </div>
        @endforelse
    </div>

    @if($daftarPengepul->hasPages())
        <div class="pt-2">
            {{ $daftarPengepul->links() }}
        </div>
    @endif
</div>
@endsection
