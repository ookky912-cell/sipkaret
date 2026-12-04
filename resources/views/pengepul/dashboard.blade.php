@extends('layouts.dashboard')

@section('title', 'Beranda Pembeli')
@section('header_title', 'Beranda Pembeli Getah')

@section('subcontent')
<div class="space-y-6">
    <!-- Judul Mobile -->
    <div class="lg:hidden">
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Beranda Pembeli</h2>
        <p class="text-xs text-slate-500 mt-0.5">
            {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }} &bull; {{ $user->kabupaten ?: 'Wilayah belum diatur' }}
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
            <i class="fa-solid fa-circle-check text-base text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold space-y-1 shadow-xs">
            <div class="flex items-center gap-2 font-bold">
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

    <!-- 1. Hero Banner Pembeli / Pengepul -->
    <div class="rounded-3xl p-5 sm:p-8 text-white shadow-xl relative overflow-hidden border border-emerald-500/20 bg-batik-daun"
         style="background-image: radial-gradient(circle at 86% 18%, rgba(161, 179, 7, 0.25) 0%, transparent 45%), radial-gradient(circle at 10% 85%, rgba(20, 149, 211, 0.16) 0%, transparent 40%), linear-gradient(135deg, #0F3B36 0%, #144842 50%, #1A5A54 100%);">
        <div class="absolute -right-12 -bottom-12 w-80 h-80 bg-[radial-gradient(circle,rgba(161,179,7,0.22)_0%,transparent_70%)] rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-5 sm:gap-6 items-center">
            <div class="md:col-span-7 space-y-3.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[11px] font-bold text-emerald-200">
                        <span class="w-2 h-2 rounded-full {{ ($user->status_beli_aktif ?? true) ? 'bg-[#A1B307] animate-pulse' : 'bg-amber-400' }}"></span>
                        <span>{{ ($user->status_beli_aktif ?? true) ? 'Lapak Buka Pembelian' : 'Lapak Tutup Sementara' }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-white/90">
                        <i class="fa-solid fa-location-dot text-accent text-[10px]"></i>
                        <span>{{ $user->kabupaten ?: 'Wilayah belum diatur' }}</span>
                    </span>
                </div>

                <div>
                    <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight text-white leading-tight">
                        {{ $user->displayName() }}
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100/90 mt-1.5 leading-relaxed">
                        Halo, <strong>{{ $user->nama_lengkap }}</strong>. Perbarui harga beli getah harian Anda agar petani di sekitar wilayah langsung melihat penawaran dan dapat menghubungi Anda lewat chat.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <a href="{{ route('chat.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-accent hover:bg-[#b2c50a] text-[#0D2E2B] font-extrabold text-xs shadow-md transition-all">
                        <i class="fa-solid fa-comments"></i>
                        <span>Buka Pesan Chat</span>
                        @if($totalPesanBelumDibaca > 0)
                            <span class="px-1.5 py-0.5 rounded-full bg-[#0D2E2B] text-white text-[10px]">{{ $totalPesanBelumDibaca }}</span>
                        @endif
                    </a>
                    <a href="{{ route('pengepul.petani') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-bold text-xs transition-all">
                        <i class="fa-solid fa-people-group"></i>
                        <span>Cari Petani Karet</span>
                    </a>
                </div>
            </div>

            <!-- Kartu Status Harga Beli Saat Ini -->
            <div class="md:col-span-5">
                <div class="p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 shadow-inner space-y-3">
                    <div class="flex items-center justify-between pb-2.5 border-b border-white/10">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#A1B307] to-[#B5C70B] flex items-center justify-center text-white text-xs shadow-md">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>
                            <div>
                                <span class="text-xs font-extrabold text-white block leading-tight">Harga Beli Ditawarkan</span>
                                <span class="text-[10px] text-emerald-200">Tampil di Direktori Petani</span>
                            </div>
                        </div>
                        <span class="text-[10px] px-2.5 py-0.5 rounded-full {{ ($user->status_beli_aktif ?? true) ? 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30' : 'bg-amber-500/20 text-amber-200 border-amber-400/30' }} border font-bold uppercase">
                            {{ ($user->status_beli_aktif ?? true) ? 'BUKA' : 'TUTUP' }}
                        </span>
                    </div>

                    <div>
                        @if($user->harga_beli_per_kg)
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#D9EF1A]">
                                Rp {{ number_format($user->harga_beli_per_kg, 0, ',', '.') }}
                                <span class="text-xs font-semibold text-emerald-100">/ Kg</span>
                            </div>
                        @else
                            <div class="text-lg font-extrabold text-amber-200">Belum ditetapkan</div>
                            <p class="text-[11px] text-emerald-100/80 mt-0.5">Isi formulir di bawah untuk memasang harga beli hari ini.</p>
                        @endif
                    </div>

                    @if($user->alamat_lapak || $user->catatan_pembelian)
                        <div class="pt-2 border-t border-white/10 space-y-1 text-[11px] text-emerald-100/90">
                            @if($user->alamat_lapak)
                                <p><i class="fa-solid fa-map-pin text-accent mr-1.5"></i>{{ $user->alamat_lapak }}</p>
                            @endif
                            @if($user->catatan_pembelian)
                                <p class="text-emerald-100/80"><i class="fa-solid fa-circle-info text-accent mr-1.5"></i>{{ $user->catatan_pembelian }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Baris 4 Metrik Ringkas -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-600">Harga Beli Anda</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center text-xs"><i class="fa-solid fa-tag"></i></span>
            </div>
            <p class="text-lg sm:text-xl font-extrabold text-slate-900">
                {{ $user->harga_beli_per_kg ? 'Rp '.number_format($user->harga_beli_per_kg, 0, ',', '.') : '-' }}
            </p>
            <p class="text-xs text-slate-600 mt-1">
                @if($hargaDaerahSaya)
                    Rata-rata {{ $hargaDaerahSaya['kabupaten'] }}: Rp {{ number_format($hargaDaerahSaya['median'], 0, ',', '.') }}
                @else
                    Per kilogram getah karet
                @endif
            </p>
        </div>

        <a href="{{ route('chat.index') }}" class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 hover:border-primary/40 shadow-xs transition-all group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-600">Pesan Baru</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center text-xs group-hover:scale-105 transition-transform"><i class="fa-solid fa-bell"></i></span>
            </div>
            <p class="text-lg sm:text-xl font-extrabold {{ $totalPesanBelumDibaca > 0 ? 'text-primary' : 'text-slate-900' }}">
                {{ $totalPesanBelumDibaca }} <span class="text-xs sm:text-sm font-semibold text-slate-600">pesan</span>
            </p>
            <p class="text-xs text-primary font-bold mt-1">Klik untuk membalas &rarr;</p>
        </a>

        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-600">Obrolan Aktif</span>
                <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center text-xs"><i class="fa-solid fa-comments"></i></span>
            </div>
            <p class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $totalPercakapan }} <span class="text-xs sm:text-sm font-semibold text-slate-600">petani</span></p>
            <p class="text-xs text-slate-600 mt-1">Terhubung lewat chat</p>
        </div>

        <a href="{{ route('pengepul.petani') }}" class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 hover:border-primary/40 shadow-xs transition-all group">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-bold text-slate-600">Petani Terdaftar</span>
                <span class="w-8 h-8 rounded-lg bg-[#A1B307]/15 text-[#647004] flex items-center justify-center text-xs group-hover:scale-105 transition-transform"><i class="fa-solid fa-people-group"></i></span>
            </div>
            <p class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $totalPetaniTerdaftar }} <span class="text-xs sm:text-sm font-semibold text-slate-600">akun</span></p>
            <p class="text-xs text-primary font-bold mt-1">Lihat daftar petani &rarr;</p>
        </a>
    </div>

    <!-- 3. Grid Utama: Kiri Form Harga & Riwayat (7 cols) | Kanan Chat Terbaru & Petani Sekitar (5 cols) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Kolom Kiri -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Form Update Harga Beli & Info Lapak -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-lg">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Atur Harga Beli &amp; Info Lapak</h3>
                        <p class="text-xs text-slate-600">Harga yang Anda simpan langsung terlihat oleh petani di menu Daftar Pembeli</p>
                    </div>
                </div>

                <form action="{{ route('pengepul.harga.update') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama_usaha" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama Lapak / Usaha <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha', $user->nama_usaha ?: $user->nama_lengkap) }}" required
                                placeholder="Contoh: Lapak Karet Sumber Makmur"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                        </div>

                        <div>
                            <label for="harga_beli_per_kg" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Harga Beli Hari Ini (Rp/Kg) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-500">Rp</span>
                                <input type="number" step="100" min="1000" max="100000" id="harga_beli_per_kg" name="harga_beli_per_kg" value="{{ old('harga_beli_per_kg', $user->harga_beli_per_kg) }}" required
                                    placeholder="Masukkan harga beli"
                                    class="w-full pl-9 pr-12 py-2.5 rounded-xl border border-slate-300 text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                                <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-500">/Kg</span>
                            </div>
                        </div>

                        <div>
                            <label for="kabupaten" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Kabupaten / Kota <span class="text-rose-500">*</span>
                            </label>
                            <select id="kabupaten" name="kabupaten" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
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
                            <label for="alamat_lapak" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Lokasi / Alamat Lapak
                            </label>
                            <input type="text" id="alamat_lapak" name="alamat_lapak" value="{{ old('alamat_lapak', $user->alamat_lapak) }}"
                                placeholder="Contoh: Jl. Poros Bantan, Bengkalis"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                        </div>
                    </div>

                    <div>
                        <label for="catatan_pembelian" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Syarat &amp; Catatan Pembelian
                        </label>
                        <input type="text" id="catatan_pembelian" name="catatan_pembelian" value="{{ old('catatan_pembelian', $user->catatan_pembelian) }}"
                            placeholder="Contoh: Terima getah bersih, bisa jemput ke kebun minimal 25 kg"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 border-t border-slate-100">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="hidden" name="status_beli_aktif" value="0">
                            <input type="checkbox" name="status_beli_aktif" value="1" {{ old('status_beli_aktif', $user->status_beli_aktif ?? true) ? 'checked' : '' }}
                                class="w-4 h-4 rounded text-primary focus:ring-primary border-slate-300">
                            <span class="text-xs sm:text-sm font-bold text-slate-700">Lapak buka hari ini (tampil aktif ke petani)</span>
                        </label>

                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-xs sm:text-sm shadow-md shadow-[#144842]/20 transition-all">
                            <i class="fa-solid fa-floppy-disk mr-1.5"></i>
                            Simpan Harga Beli
                        </button>
                    </div>
                </form>
            </div>

            <!-- Riwayat Update Harga Beli -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Riwayat Harga Beli Anda</h3>
                        <p class="text-xs text-slate-600">Catatan harga beli yang pernah Anda pasang</p>
                    </div>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">{{ $riwayatHargaSaya->count() }} catatan</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                        <thead class="bg-slate-50 text-[11px] font-bold text-slate-600 uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3">Tanggal</th>
                                <th class="px-5 py-3">Wilayah</th>
                                <th class="px-5 py-3">Nama Lapak</th>
                                <th class="px-5 py-3 text-right">Harga Beli</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($riwayatHargaSaya as $item)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-3 font-semibold text-slate-900">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->isoFormat('D MMM Y') }}
                                    </td>
                                    <td class="px-5 py-3 text-slate-700">{{ $item->wilayah }}</td>
                                    <td class="px-5 py-3 text-slate-700">{{ $item->sumber_harga ?: '-' }}</td>
                                    <td class="px-5 py-3 text-right font-extrabold text-primary">
                                        Rp {{ number_format((float) $item->harga_per_kg, 0, ',', '.') }}/Kg
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-6 text-center text-xs sm:text-sm text-slate-600">
                                        Belum ada riwayat harga. Isi dan simpan formulir di atas terlebih dahulu.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Percakapan Terbaru dengan Petani -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Pesan Masuk dari Petani</h3>
                        <p class="text-xs text-slate-600">Obrolan tawar-menawar &amp; jadwal timbang</p>
                    </div>
                    <a href="{{ route('chat.index') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($percakapanTerbaru as $conv)
                        @php $petani = $conv->petani; @endphp
                        <a href="{{ route('chat.show', $conv->id_conversation) }}" class="flex items-start gap-3 p-4 hover:bg-emerald-50/40 transition-colors">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-primary flex items-center justify-center font-extrabold text-sm shrink-0">
                                {{ strtoupper(substr((string) ($petani?->nama_lengkap ?? 'P'), 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-sm font-extrabold text-slate-900 truncate">{{ $petani?->nama_lengkap ?? 'Petani' }}</p>
                                    <span class="text-xs text-slate-600 shrink-0">
                                        {{ $conv->latestMessage?->created_at?->timezone('Asia/Jakarta')->format('H:i') ?? '' }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 truncate mt-0.5">
                                    {{ $conv->latestMessage?->body ?? 'Percakapan dimulai' }}
                                </p>
                            </div>
                            @if(($conv->unread_count ?? 0) > 0)
                                <span class="px-2 py-0.5 rounded-full bg-primary text-white text-xs font-extrabold shrink-0">
                                    {{ $conv->unread_count }}
                                </span>
                            @endif
                        </a>
                    @empty
                        <div class="p-6 text-center space-y-2">
                            <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto text-lg">
                                <i class="fa-regular fa-comments"></i>
                            </div>
                            <p class="text-sm font-bold text-slate-800">Belum ada pesan masuk</p>
                            <p class="text-xs text-slate-600">Hubungi petani dari daftar di bawah untuk menawarkan harga beli Anda.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Daftar Singkat Petani (Menghormati Privasi) -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Petani di Sekitar Wilayah</h3>
                        <p class="text-xs text-slate-600">Kontak pribadi petani tetap terlindungi</p>
                    </div>
                    <a href="{{ route('pengepul.petani') }}" class="text-xs font-bold text-primary hover:underline">Semua &rarr;</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($petaniTerdekat as $petani)
                        @php
                            $totalTerkumpulKg = (float) ($petani->total_sadapan_kg ?? 0);
                            $totalTerjualKg = (float) ($petani->total_terjual_kg ?? 0);
                            $siapJualKg = max(0.0, round($totalTerkumpulKg - $totalTerjualKg, 1));
                        @endphp
                        <div class="p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ $petani->nama_lengkap }}</p>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                    <span class="text-xs font-semibold text-slate-600">
                                        <i class="fa-solid fa-location-dot text-primary/70 mr-0.5"></i>
                                        {{ $petani->kabupaten ?: 'Wilayah belum diisi' }}
                                    </span>
                                    @if($siapJualKg > 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-900 text-xs font-bold">
                                            Terkumpul: {{ number_format($siapJualKg, 1, ',', '.') }} Kg
                                        </span>
                                    @elseif($totalTerkumpulKg > 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-teal-50 text-teal-800 text-xs font-bold">
                                            Tercatat {{ number_format($totalTerkumpulKg, 1, ',', '.') }} Kg (terjual)
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                                            0 Kg tercatat
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <form action="{{ route('chat.start') }}" method="POST" class="shrink-0">
                                @csrf
                                <input type="hidden" name="target_user_id" value="{{ $petani->id_user }}">
                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-primary text-primary hover:text-white border border-emerald-200 hover:border-primary text-xs font-bold transition-all inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-comment-dots text-xs"></i>
                                    <span>Chat</span>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs sm:text-sm text-slate-600">Belum ada petani terdaftar.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
