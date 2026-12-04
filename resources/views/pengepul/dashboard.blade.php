@extends('layouts.dashboard')

@section('title', 'Beranda Pembeli')
@section('header_title', 'Beranda Pembeli Getah')

@section('subcontent')
@php
    $isLapakBuka = $user->status_beli_aktif ?? true;
@endphp

<div class="max-w-4xl space-y-4">
    <!-- Header Ringkas Lapak + Tombol Kotak Chat Kompak -->
    <div class="bg-[#144842] rounded-2xl p-4 sm:p-5 text-white border border-emerald-500/20 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
        <div class="min-w-0 space-y-1">
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $isLapakBuka ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-400/30' : 'bg-amber-500/20 text-amber-200 border border-amber-400/30' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $isLapakBuka ? 'bg-[#D9EF1A]' : 'bg-amber-300' }}"></span>
                    <span>{{ $isLapakBuka ? 'Lapak Buka' : 'Lapak Tutup' }}</span>
                </span>
                <span class="text-[11px] text-emerald-100/85 truncate">
                    <i class="fa-solid fa-location-dot text-accent text-[10px] mr-0.5"></i>{{ $user->kabupaten ?: 'Wilayah belum diatur' }}
                </span>
            </div>
            <h2 class="text-lg sm:text-xl font-extrabold tracking-tight truncate">{{ $user->displayName() }}</h2>
            <p class="text-xs text-emerald-100/90">
                Harga beli aktif:
                @if($user->harga_beli_per_kg)
                    <strong class="text-[#D9EF1A] text-sm ml-1">Rp {{ number_format($user->harga_beli_per_kg, 0, ',', '.') }}/Kg</strong>
                @else
                    <strong class="text-amber-200 ml-1">Belum ditetapkan</strong>
                @endif
            </p>
        </div>

        <a href="{{ route('chat.index') }}" class="shrink-0 inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-accent hover:bg-[#b2c50a] text-[#0D2E2B] font-extrabold text-xs shadow-xs transition-colors">
            <i class="fa-solid fa-comments text-xs"></i>
            <span>Kotak Chat</span>
            @if($totalPesanBelumDibaca > 0)
                <span class="px-1.5 py-0.5 rounded-full bg-[#0D2E2B] text-white text-[10px] leading-none">{{ $totalPesanBelumDibaca }}</span>
            @endif
        </a>
    </div>

    @if(session('success'))
        <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1">
            <div class="flex items-center gap-1.5 font-bold">
                <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                <span>Periksa kembali isian formulir Anda:</span>
            </div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Utama: Atur Harga Beli & Info Lapak -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4 sm:p-5">
        <div class="pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Atur Harga Beli &amp; Info Lapak</h3>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui harga beli getah hari ini dan status buka lapak Anda.</p>
        </div>

        <form action="{{ route('pengepul.harga.update') }}" method="POST" class="space-y-3.5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="nama_usaha" class="block text-xs font-bold text-slate-700 mb-1">
                        Nama Lapak / Usaha <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha', $user->nama_usaha ?: $user->nama_lengkap) }}" required
                        placeholder="Contoh: Lapak Karet Sumber Makmur"
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label for="harga_beli_per_kg" class="block text-xs font-bold text-slate-700 mb-1">
                        Harga Beli Hari Ini (Rp/Kg) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-xs font-bold text-slate-500">Rp</span>
                        <input type="number" step="100" min="1000" max="100000" id="harga_beli_per_kg" name="harga_beli_per_kg" value="{{ old('harga_beli_per_kg', $user->harga_beli_per_kg) }}" required
                            placeholder="13500"
                            class="w-full pl-8 pr-11 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                        <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-xs font-bold text-slate-500">/Kg</span>
                    </div>
                </div>

                <div>
                    <label for="kabupaten" class="block text-xs font-bold text-slate-700 mb-1">
                        Kabupaten / Kota <span class="text-rose-500">*</span>
                    </label>
                    <select id="kabupaten" name="kabupaten" required
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                        <option value="">-- Pilih Kabupaten --</option>
                        @foreach($daftarKabupaten as $provinsi => $kabupatenList)
                            <optgroup label="{{ $provinsi }}">
                                @foreach($kabupatenList as $kab)
                                    <option value="{{ $kab }}" {{ old('kabupaten', $user->kabupaten) === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="alamat_lapak" class="block text-xs font-bold text-slate-700 mb-1">Lokasi / Alamat Lapak</label>
                    <input type="text" id="alamat_lapak" name="alamat_lapak" value="{{ old('alamat_lapak', $user->alamat_lapak) }}"
                        placeholder="Contoh: Jl. Poros Bantan, Bengkalis"
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            </div>

            <div>
                <label for="catatan_pembelian" class="block text-xs font-bold text-slate-700 mb-1">Syarat &amp; Catatan Pembelian</label>
                <input type="text" id="catatan_pembelian" name="catatan_pembelian" value="{{ old('catatan_pembelian', $user->catatan_pembelian) }}"
                    placeholder="Contoh: Terima getah bersih, bisa jemput ke kebun minimal 25 kg"
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2.5 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <input type="hidden" name="status_beli_aktif" value="0">
                    <input type="checkbox" name="status_beli_aktif" value="1" {{ old('status_beli_aktif', $isLapakBuka) ? 'checked' : '' }}
                        class="w-4 h-4 rounded text-primary focus:ring-primary border-slate-300">
                    <span class="text-xs font-bold text-slate-700">Lapak buka hari ini</span>
                </label>

                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-xs shadow-sm transition-colors">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i>
                    Simpan Harga Beli
                </button>
            </div>
        </form>
    </div>

    <!-- Riwayat Harga Beli Lapak Anda -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Riwayat Harga Beli Anda</h3>
                <p class="text-[11px] text-slate-500">Catatan perubahan harga beli lapak Anda</p>
            </div>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 shrink-0">{{ $riwayatHargaSaya->count() }} catatan</span>
        </div>

        @if($riwayatHargaSaya->isEmpty())
            <div class="p-6 text-center text-xs text-slate-500">
                Belum ada riwayat harga. Simpan harga beli pada formulir di atas terlebih dahulu.
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($riwayatHargaSaya as $item)
                    <div class="px-4 py-2.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm font-bold text-slate-900 truncate">
                                {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->isoFormat('D MMM Y') }} &bull; {{ $item->wilayah }}
                            </p>
                            <p class="text-[11px] text-slate-500 truncate">{{ $item->sumber_harga ?: $user->displayName() }}</p>
                        </div>
                        <span class="text-sm font-extrabold text-primary shrink-0">
                            Rp {{ number_format((float) $item->harga_per_kg, 0, ',', '.') }}<span class="text-[10px] font-semibold text-slate-400">/Kg</span>
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
