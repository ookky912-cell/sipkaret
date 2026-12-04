@extends('layouts.dashboard')

@section('title', 'Beranda')
@section('header_title', 'Beranda Petani Karet')

@section('subcontent')
<div class="space-y-6">
    <!-- Judul & Tanggal Mobile Only (Di Desktop sudah tampil rapi di Topbar Header) -->
    <div class="lg:hidden">
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Beranda Petani Karet</h2>
        <p class="text-xs text-slate-500 mt-0.5">
            {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }} &bull; {{ $user->kabupaten ?: 'Riau' }}
        </p>
    </div>

    @php
        $rekomendasi = $cuacaHariIni?->rekomendasiNgaret?->rekomendasi ?? 'sadap';
        $isSadap = $rekomendasi === 'sadap';
    @endphp

    <!-- 1. Hero Banner Premium (2 Kolom Desktop, Selaras dengan Warna & Motif Batik Daun SIPKaret) -->
    <div id="tour-dash-hero" class="rounded-3xl p-5 sm:p-8 text-white shadow-xl relative overflow-hidden border border-emerald-500/20 bg-batik-daun"
         style="background-image: radial-gradient(circle at 86% 18%, rgba(161, 179, 7, 0.22) 0%, transparent 45%), radial-gradient(circle at 10% 85%, rgba(20, 149, 211, 0.16) 0%, transparent 40%), linear-gradient(135deg, #144842 0%, #1A5A54 50%, #1E655C 100%);">
        <!-- Ambient decorative shapes & lime radial glow matching the logo -->
        <div class="absolute -right-12 -bottom-12 w-80 h-80 bg-[radial-gradient(circle,rgba(161,179,7,0.22)_0%,transparent_70%)] rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-10 -top-10 w-64 h-64 bg-[radial-gradient(circle,rgba(255,255,255,0.14)_0%,transparent_70%)] rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-5 sm:gap-6 items-center">
            <!-- Sisi Kiri: Sambutan & Aksi Utama -->
            <div class="md:col-span-7 xl:col-span-7 space-y-3.5 sm:space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[11px] font-bold text-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-[#A1B307] animate-pulse"></span>
                    <span>SIPKaret Digital Platform &bull; {{ $user->kabupaten ?: 'Wilayah Riau' }}</span>
                </div>

                <div>
                    <h2 class="text-xl sm:text-2xl md:text-3xl font-extrabold tracking-tight text-white leading-tight">
                        Selamat Datang, {{ $user->nama_lengkap }}
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100/90 mt-1.5 leading-relaxed">
                        Kelola aktivitas perkebunan karet Anda: pantau prakiraan cuaca lapangan, catat timbangan harian, dan pantau pembukuan penjualan secara teratur.
                    </p>
                </div>
            </div>

            <!-- Sisi Kanan: Kartu Profil Kebun & Edukasi (Tanpa Duplikasi Data dengan Section Bawah) -->
            <div class="md:col-span-5 hidden md:block">
                <div class="p-5 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 shadow-inner space-y-3.5">
                    <div class="flex items-center justify-between pb-3 border-b border-white/10">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#A1B307] to-[#B5C70B] flex items-center justify-center text-slate-950 text-xs shadow-md">
                                <i class="fa-solid fa-tree text-white text-xs"></i>
                            </div>
                            <div>
                                <span class="text-xs font-extrabold text-white block leading-tight">Data Kebun Petani</span>
                                <span class="text-[10px] text-emerald-200">Sentra Karet Riau</span>
                            </div>
                        </div>
                        <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-200 border border-emerald-400/30 font-bold uppercase flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-[9px] text-[#A1B307]"></i>
                            <span>AKTIF</span>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="bg-black/15 rounded-xl p-2.5 border border-white/5">
                            <span class="text-[11px] text-emerald-100 block uppercase tracking-wider font-semibold">Luas Kebun</span>
                            <span class="text-sm font-extrabold text-white mt-0.5 block">
                                {{ $user->luas_lahan ? $user->luas_lahan.' Ha' : 'Belum diatur' }}
                            </span>
                        </div>
                        <div class="bg-black/15 rounded-xl p-2.5 border border-white/5">
                            <span class="text-[11px] text-emerald-100 block uppercase tracking-wider font-semibold">Bulan Ini</span>
                            <span class="text-sm font-extrabold text-[#D9EF1A] mt-0.5 block">
                                {{ $totalGetahBulanIni > 0 ? number_format($totalGetahBulanIni, 1, ',', '.').' Kg' : '0,0 Kg' }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-white/10 flex items-start gap-2 text-[11px] text-emerald-100/90 leading-relaxed">
                        <i class="fa-solid fa-lightbulb text-[#D9EF1A] text-xs shrink-0 mt-0.5"></i>
                        <span><strong>Tips Lapangan:</strong> Irisan sadap miring 30° saat subuh menghasilkan getah optimal karena tekanan turgor pohon di puncaknya.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Ringkasan Cuaca Hari Ini (Desain Modern, Tegas, dan Presisi) -->
    <div id="tour-dash-cuaca-summary" class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all hover:border-[#144842]/30">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-13 h-13 rounded-2xl {{ $isSadap ? 'bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0]' : 'bg-[#FFF1F2] text-[#BE123C] border border-[#FECDD3]' }} flex items-center justify-center text-2xl shrink-0 shadow-xs">
                <i class="fa-solid {{ $isSadap ? 'fa-cloud-sun' : 'fa-cloud-showers-heavy' }}"></i>
            </div>
            <div class="min-w-0">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-600 uppercase tracking-wider">Cuaca &amp; Saran Sadap Hari Ini</span>
                    <span class="w-1.5 h-1.5 rounded-full {{ $isSadap ? 'bg-emerald-500' : 'bg-rose-500' }} animate-pulse"></span>
                </div>
                <h4 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight truncate mt-0.5">
                    {{ ucfirst($cuacaHariIni->kondisi_cuaca ?? 'Cerah') }} &bull; {{ $cuacaHariIni->suhu ?? 28 }}&deg;C
                </h4>
                <p class="text-xs sm:text-sm {{ $isSadap ? 'text-[#059669]' : 'text-[#BE123C]' }} font-semibold mt-0.5">
                    {{ $isSadap ? 'Kondisi baik untuk menyadap getah karet pagi ini.' : 'Sebaiknya tunda menyadap karena peluang hujan tinggi.' }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-3 shrink-0 self-start sm:self-auto">
            <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider {{ $isSadap ? 'bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0]' : 'bg-[#FFF1F2] text-[#BE123C] border border-[#FECDD3]' }}">
                {{ $isSadap ? 'WAKTU BAIK' : 'TUNDA' }}
            </span>
            <a href="{{ route('cuaca') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#144842] hover:text-[#A1B307] transition-colors py-1.5 px-2.5 rounded-lg hover:bg-slate-50">
                <span>Detail Cuaca</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>

    <!-- 3. Baris Kartu Metrik Produksi & Finansial -->
    <div id="tour-dash-stats" class="space-y-3">
        <div class="flex items-center gap-2">
            <div>
                <h3 class="text-xs font-bold text-slate-600 uppercase tracking-wider">Ringkasan Kebun &amp; Harga Pasar</h3>
            </div>
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <!-- Kartu 1: Harga Getah Terkini -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col justify-between relative overflow-hidden group hover:border-[#144842]/30 transition-all">
                <div class="absolute -top-10 -right-10 w-24 h-24 bg-[radial-gradient(circle,rgba(161,179,7,0.14)_0%,transparent_70%)] rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <div class="flex items-center justify-between text-slate-600 mb-2 relative z-10">
                    <span class="text-xs font-bold text-slate-600 line-clamp-1">Harga Beli Terkini</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#144842] flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-tag"></i>
                    </div>
                </div>
                <div class="relative z-10">
                    @if($hargaTerkini)
                        <div class="text-lg sm:text-xl md:text-2xl font-extrabold text-[#144842] leading-tight">
                            Rp {{ number_format($hargaTerkini->harga_per_kg, 0, ',', '.') }}
                            <span class="text-xs font-bold text-slate-600">/Kg</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1 truncate">
                            {{ $hargaTerkini->sumber_harga ?: 'Pembeli Terdaftar' }}
                        </p>
                    @else
                        <div class="text-base sm:text-xl font-bold text-slate-600 leading-tight">
                            Belum Ada
                        </div>
                        <p class="text-xs text-slate-600 mt-1 truncate">
                            Menunggu harga dari pembeli
                        </p>
                    @endif
                </div>
                <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs relative z-10">
                    <span class="text-slate-600 truncate">{{ $hargaTerkini ? \Carbon\Carbon::parse($hargaTerkini->tanggal)->isoFormat('D MMM') : 'Terbaru' }}</span>
                    <a href="{{ route('harga-getah') }}" class="font-bold text-[#144842] hover:text-[#A1B307] transition-colors shrink-0">Lihat &rarr;</a>
                </div>
            </div>

            <!-- Kartu 2: Total Panen Bulan Ini -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col justify-between relative overflow-hidden group hover:border-[#144842]/30 transition-all">
                <div class="absolute -top-10 -right-10 w-24 h-24 bg-[radial-gradient(circle,rgba(26,90,84,0.12)_0%,transparent_70%)] rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <div class="flex items-center justify-between text-slate-600 mb-2 relative z-10">
                    <span class="text-xs font-bold text-slate-600 line-clamp-1">Panen Bulan Ini</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#144842] flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                </div>
                <div class="relative z-10">
                    <div class="text-lg sm:text-xl md:text-2xl font-extrabold text-slate-900 leading-tight">
                        {{ number_format($totalGetahBulanIni, 1, ',', '.') }} <span class="text-xs font-bold text-slate-600">Kg</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-1 truncate">
                        {{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM Y') }}
                    </p>
                </div>
                <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs relative z-10">
                    <span class="text-emerald-700 font-semibold truncate">Tercatat</span>
                    <a href="{{ route('riwayat') }}" class="font-bold text-[#144842] hover:text-[#A1B307] transition-colors shrink-0">Riwayat &rarr;</a>
                </div>
            </div>

            <!-- Kartu 3: Timbangan Sadapan Hari Ini -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col justify-between relative overflow-hidden group hover:border-[#144842]/30 transition-all">
                <div class="absolute -top-10 -right-10 w-24 h-24 bg-[radial-gradient(circle,rgba(5,150,105,0.12)_0%,transparent_70%)] rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <div class="flex items-center justify-between text-slate-600 mb-2 relative z-10">
                    <span class="text-xs font-bold text-slate-600 line-clamp-1">Sadapan Hari Ini</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#144842] flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>
                <div class="relative z-10">
                    @if($sadapanHariIni)
                        <div class="text-lg sm:text-xl md:text-2xl font-extrabold text-[#059669] leading-tight">
                            {{ number_format($sadapanHariIni->jumlah_kg, 1, ',', '.') }} <span class="text-xs font-bold text-slate-600">Kg</span>
                        </div>
                        <p class="text-xs text-slate-600 mt-1 truncate">
                            {{ $sadapanHariIni->catatan ?: 'Tersimpan' }}
                        </p>
                    @else
                        <div class="text-base sm:text-xl font-bold text-slate-600 leading-tight">
                            Belum Ada
                        </div>
                        <p class="text-xs text-slate-600 mt-1 truncate">
                            Belum dicatat hari ini
                        </p>
                    @endif
                </div>
                <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs relative z-10">
                    <span class="text-slate-600 truncate">{{ date('d/m') }}</span>
                    <a href="{{ route('catat-hasil') }}" class="font-bold text-[#144842] hover:text-[#A1B307] transition-colors shrink-0">
                        {{ $sadapanHariIni ? 'Ubah' : '+ Catat' }} &rarr;
                    </a>
                </div>
            </div>

            <!-- Kartu 4: Rekomendasi Waktu Sadap Efektif -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-xs flex flex-col justify-between relative overflow-hidden group hover:border-[#144842]/30 transition-all">
                <div class="absolute -top-10 -right-10 w-24 h-24 bg-[radial-gradient(circle,rgba(20,149,211,0.10)_0%,transparent_70%)] rounded-full pointer-events-none group-hover:scale-125 transition-transform duration-500"></div>
                <div class="flex items-center justify-between text-slate-600 mb-2 relative z-10">
                    <span class="text-xs font-bold text-slate-600 line-clamp-1">Waktu Sadap</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#144842] flex items-center justify-center text-xs shrink-0">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>
                <div class="relative z-10">
                    <div class="text-lg sm:text-xl md:text-2xl font-extrabold text-slate-900 leading-tight">
                        07.00 - 11.30
                    </div>
                    <p class="text-xs text-slate-600 mt-1 truncate">
                        Waktu sadap terbaik
                    </p>
                </div>
                <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs relative z-10">
                    <span class="text-slate-600 truncate">Pagi WIB</span>
                    <a href="{{ route('cuaca') }}" class="font-bold text-[#144842] hover:text-[#A1B307] transition-colors shrink-0">Cuaca &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. Riwayat Hasil Sadapan Terakhir (Tabel Desktop & Card Mobile Bersih) -->
    <div id="tour-dash-riwayat-table" class="bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between gap-2">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#144842] to-[#1A5A54] text-white flex items-center justify-center text-sm shadow-xs shrink-0">
                    <i class="fa-solid fa-clock-rotate-left text-[#A1B307]"></i>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Riwayat Penimbangan Sadapan Terakhir</h3>
                    <p class="text-xs text-slate-600">Catatan hasil panen getah harian Anda</p>
                </div>
            </div>
            <a href="{{ route('riwayat') }}" class="text-xs font-bold text-[#144842] hover:text-[#A1B307] transition-colors flex items-center gap-1.5 px-3 py-1.5 rounded-lg hover:bg-slate-50 shrink-0">
                <span>Lihat Semua</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        @if($riwayatTerbaru->isEmpty())
            <div class="p-8 text-center text-slate-600">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-emerald-50 text-[#144842] flex items-center justify-center text-2xl mb-3 shadow-2xs">
                    <i class="fa-solid fa-scale-balanced"></i>
                </div>
                <p class="font-bold text-slate-800 text-sm sm:text-base mb-1">Belum Ada Riwayat Sadapan</p>
                <p class="text-xs sm:text-sm text-slate-600 mb-4 max-w-sm mx-auto">Catat timbangan getah karet Anda hari ini agar pembukuan panen tercatat rapi.</p>
                <a href="{{ route('catat-hasil') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#144842] hover:bg-[#134540] text-white font-bold text-xs sm:text-sm shadow-md transition-all">
                    <i class="fa-solid fa-plus text-[#A1B307]"></i>
                    <span>Catat Hasil Hari Ini</span>
                </a>
            </div>
        @else
            <!-- Mobile View: Card List Rapi -->
            <div class="sm:hidden divide-y-2 divide-slate-200">
                @foreach($riwayatTerbaru as $item)
                    <div class="p-4 flex items-center justify-between gap-3 hover:bg-slate-50/60 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-[#144842] flex flex-col items-center justify-center shrink-0 font-bold leading-tight border border-emerald-100">
                                <span class="text-sm font-extrabold">{{ \Carbon\Carbon::parse($item->tanggal)->format('d') }}</span>
                                <span class="text-[10px] uppercase text-slate-600">{{ \Carbon\Carbon::parse($item->tanggal)->format('M') }}</span>
                            </div>
                            <div class="min-w-0">
                                <span class="text-xs sm:text-sm font-bold text-slate-900 block truncate">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('dddd, D MMMM Y') }}
                                </span>
                                <span class="text-xs text-slate-600 block truncate">
                                    {{ $item->catatan ?: 'Tercatat harian' }}
                                </span>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            @if($item->jumlah_kg > 0)
                                <span class="text-sm font-extrabold text-[#059669] block">
                                    {{ number_format($item->jumlah_kg, 1, ',', '.') }} Kg
                                </span>
                            @else
                                <span class="text-xs text-slate-600 block font-semibold">0 Kg (Tunda)</span>
                            @endif
                            <a href="{{ route('riwayat') }}" class="text-xs font-bold text-[#144842] hover:underline">
                                Detail &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Desktop View: Clean Table yang Pas dan Presisi -->
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                    <thead class="bg-slate-50 text-xs font-bold text-slate-600 uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3.5">Tanggal Penyadapan</th>
                            <th class="px-6 py-3.5">Jumlah Getah</th>
                            <th class="px-6 py-3.5">Kondisi / Catatan Lahan</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-slate-200/85">
                        @foreach($riwayatTerbaru as $item)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-regular fa-calendar text-slate-500"></i>
                                        <span>{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('dddd, D MMMM Y') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-extrabold text-[#059669] text-sm">
                                    @if($item->jumlah_kg > 0)
                                        {{ number_format($item->jumlah_kg, 1, ',', '.') }} <span class="text-xs font-bold text-slate-600">Kg</span>
                                    @else
                                        <span class="text-slate-600 font-normal text-xs">0 Kg (Tidak Menyadap)</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-700">
                                    {{ $item->catatan ?: 'Hasil penimbangan getah teratur' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <i class="fa-solid fa-circle-check text-[10px]"></i>
                                        <span>Tersimpan</span>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('riwayat') }}" class="font-bold text-[#144842] hover:text-[#A1B307] transition-colors inline-flex items-center gap-1">
                                        <span>Kelola</span>
                                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
