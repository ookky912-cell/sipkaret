@extends('layouts.public')

@section('title', 'Beranda')

@section('subcontent')
<!-- Hero Section -->
<section class="relative text-white pt-24 sm:pt-28 md:pt-32 pb-16 sm:pb-24 overflow-hidden">
    <!-- Background photo kebun karet -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/kebun-karet.jpg') }}?v=2" alt="Kebun Karet" class="w-full h-full object-cover object-center">
        <!-- Dark overlay with radial depth so text stays ultra-readable -->
        <div class="absolute inset-0 bg-gradient-to-br from-primary-dark/90 via-primary/80 to-[#0A2421]/92"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_40%,rgba(161,179,7,0.14),transparent_65%)] pointer-events-none"></div>
    </div>
    <!-- Decorative background elements + Interactive Golden-Lime Ambient Canvas -->
    <canvas data-sip-hero-canvas class="absolute inset-0 w-full h-full pointer-events-none z-10 opacity-75"></canvas>
    <div class="absolute -top-32 -right-32 w-96 h-96 bg-accent/20 rounded-full blur-3xl pointer-events-none z-10"></div>
    <div class="absolute top-1/3 -left-20 w-80 h-80 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none z-10"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <!-- Left Hero Content -->
            <div class="lg:col-span-7 space-y-6 sip-enter">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-accent text-xs font-bold tracking-wide shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></span>
                    <span>Platform Digital Petani &amp; Pengepul Karet</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    Pantau Cuaca &amp; Harga, <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-accent via-[#d4e815] to-emerald-300 font-black">Catat Hasil &amp; Chat Pengepul</span>
                </h1>

                <p class="text-sm sm:text-base text-emerald-100/90 leading-relaxed max-w-xl font-normal">
                    Aplikasi web praktis untuk petani karet dan pengepul getah. Cek prakiraan cuaca, catat timbangan harian, bandingkan harga beli per daerah, dan terhubung langsung lewat chat.
                </p>
            </div>

            <!-- Right Hero Card: Ringkasan Hari Ini -->
            <div id="tour-hero-info-card" class="lg:col-span-5 sip-enter">
                <div data-sip-tilt class="bg-white/95 backdrop-blur-xl rounded-3xl p-6 sm:p-7 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.35)] text-slate-800 border border-white/60 relative sip-float-soft">
                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span class="text-xs font-extrabold text-slate-700 uppercase tracking-wider">Informasi Harian</span>
                        </div>
                        <span class="text-xs font-bold text-primary bg-emerald-50 border border-emerald-200/60 px-3 py-1 rounded-full">
                            <i class="fa-regular fa-calendar text-[10px] mr-1"></i> {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMM Y') }}
                        </span>
                    </div>

                    <!-- Highlight Harga Beli dari Pengepul Aktif per Daerah -->
                    <div class="my-4 p-4 rounded-2xl bg-gradient-to-br from-emerald-50/80 via-teal-50/50 to-white border border-emerald-100/90 shadow-2xs">
                        @if(! empty($pembeliTerbaik))
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] text-slate-600 font-bold uppercase tracking-wider">Harga Beli Pengepul</span>
                                <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100/80 px-2 py-0.5 rounded-full flex items-center gap-1 shrink-0">
                                    <i class="fa-solid fa-store text-[9px] text-emerald-600"></i> {{ $jumlahPembeliAktif ?? 1 }} Pengepul Aktif
                                </span>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-primary mt-1 tracking-tight">
                                Rp {{ number_format((float) $pembeliTerbaik->harga_beli_per_kg, 0, ',', '.') }}
                                <span class="text-xs font-bold text-slate-500">/ Kg</span>
                            </div>
                            <p class="text-[11px] text-slate-600 mt-1.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-location-dot text-primary text-[10px]"></i>
                                <span>Lapak: <strong>{{ $pembeliTerbaik->displayName() }}</strong> &bull; {{ $pembeliTerbaik->kabupaten ?: 'Riau' }}</span>
                            </p>
                        @elseif(! empty($ringkasanHargaDaerah))
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] text-slate-600 font-bold uppercase tracking-wider">Harga Tengah Petani</span>
                                <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100/80 px-2 py-0.5 rounded-full flex items-center gap-1 shrink-0">
                                    <i class="fa-solid fa-users text-[9px] text-emerald-600"></i> {{ $ringkasanHargaDaerah['jumlah_laporan'] }} Laporan
                                </span>
                            </div>
                            <div class="text-2xl sm:text-3xl font-black text-primary mt-1 tracking-tight">
                                Rp {{ number_format($ringkasanHargaDaerah['median'], 0, ',', '.') }}
                                <span class="text-xs font-bold text-slate-500">/ Kg</span>
                            </div>
                            <p class="text-[11px] text-slate-600 mt-1.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-location-dot text-primary text-[10px]"></i>
                                <span>Daerah: <strong>{{ $ringkasanHargaDaerah['kabupaten'] }}, {{ $ringkasanHargaDaerah['provinsi'] }}</strong> ({{ \Carbon\Carbon::parse($ringkasanHargaDaerah['tanggal_terakhir'])->locale('id')->isoFormat('D MMM Y') }})</span>
                            </p>
                        @else
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] text-slate-600 font-bold uppercase tracking-wider">Harga Beli per Daerah</span>
                                <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100/80 px-2 py-0.5 rounded-full">
                                    Harga Pengepul
                                </span>
                            </div>
                            <div class="text-lg font-extrabold text-slate-800 mt-1">
                                Dipasang Langsung Pengepul
                            </div>
                            <p class="text-[11px] text-slate-600 mt-1">
                                Setiap pengepul terdaftar dapat memasang harga beli getah harian sesuai daerah masing-masing.
                            </p>
                        @endif
                    </div>

                    <!-- Rekomendasi Cuaca Singkat -->
                    <div class="space-y-2.5">
                        <div class="p-3.5 rounded-2xl bg-slate-50/90 border border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl {{ ($cuacaHariIni?->rekomendasiNgaret?->rekomendasi ?? 'sadap') === 'sadap' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }} flex items-center justify-center font-bold text-lg shadow-2xs">
                                    <i class="fa-solid {{ ($cuacaHariIni?->rekomendasiNgaret?->rekomendasi ?? 'sadap') === 'sadap' ? 'fa-cloud-sun' : 'fa-cloud-showers-heavy' }}"></i>
                                </div>
                                <div>
                                    <div class="text-xs font-extrabold text-slate-900">Saran Sadap Hari Ini</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        Cuaca {{ ucfirst($cuacaHariIni->kondisi_cuaca ?? 'Cerah Berawan') }} &bull; Hujan {{ $cuacaHariIni->prakiraan_hujan ?? 15 }}%
                                    </div>
                                </div>
                            </div>
                            <span class="text-xs font-black px-3 py-1 rounded-xl uppercase tracking-wider {{ ($cuacaHariIni?->rekomendasiNgaret?->rekomendasi ?? 'sadap') === 'sadap' ? 'text-emerald-800 bg-emerald-100 border border-emerald-200' : 'text-rose-800 bg-rose-100 border border-rose-200' }}">
                                {{ ucfirst($cuacaHariIni?->rekomendasiNgaret?->rekomendasi ?? 'Sadap') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Executive Trust & Quick Stats Strip -->
<div id="tour-trust-strip" class="relative z-20 -mt-8 sm:-mt-10 max-w-6xl mx-auto px-4 sm:px-6">
    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-[0_10px_35px_-5px_rgba(0,0,0,0.08)] border border-slate-200/80 p-5 sm:p-6 grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 divide-y sm:divide-y-0 md:divide-x divide-slate-100">
        <!-- Stat 1 -->
        <div class="flex items-center gap-3.5 pt-2 sm:pt-0 sm:px-2">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-cloud-sun-rain"></i>
            </div>
            <div>
                <span class="text-xs font-black text-slate-900 block leading-tight">Sensor Cuaca</span>
                <span class="text-[11px] text-slate-500 leading-tight">10 Sentra Kebun Riau</span>
            </div>
        </div>
        <!-- Stat 2 -->
        <div class="flex items-center gap-3.5 pt-2 sm:pt-0 sm:px-2">
            <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-tags"></i>
            </div>
            <div>
                <span class="text-xs font-black text-slate-900 block leading-tight">Harga per Daerah</span>
                <span class="text-[11px] text-slate-500 leading-tight">Dipasang Langsung Pengepul</span>
            </div>
        </div>
        <!-- Stat 3 -->
        <div class="flex items-center gap-3.5 pt-2 sm:pt-0 sm:px-2">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-comments"></i>
            </div>
            <div>
                <span class="text-xs font-black text-slate-900 block leading-tight">Chat Terhubung</span>
                <span class="text-[11px] text-slate-500 leading-tight">Tawaran, Foto &amp; File</span>
            </div>
        </div>
        <!-- Stat 4 -->
        <div class="flex items-center gap-3.5 pt-2 sm:pt-0 sm:px-2">
            <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-mobile-screen-button"></i>
            </div>
            <div>
                <span class="text-xs font-black text-slate-900 block leading-tight">100% Web Ringan</span>
                <span class="text-[11px] text-slate-500 leading-tight">Tanpa Unduh Aplikasi</span>
            </div>
        </div>
    </div>
</div>

<!-- Fitur Utama SIPKaret -->
<section id="fitur" class="py-10 sm:py-16 lg:py-20 bg-slate-50/50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-14 space-y-2.5 sm:space-y-3">
            <span class="text-xs font-black uppercase tracking-widest text-primary bg-emerald-50 border border-emerald-200/70 px-3.5 py-1 rounded-full inline-block">
                Fitur Lengkap Platform
            </span>
            <h2 class="text-xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">
                Fitur Utama untuk Petani &amp; Pengepul Karet
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Dirancang praktis untuk memantau cuaca kebun, mencatat hasil sadapan, membandingkan harga beli pengepul per daerah, hingga bertransaksi lewat chat langsung.
            </p>
        </div>

        <div id="tour-4-fitur" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            <!-- Fitur 1: Cuaca & Rekomendasi Ngaret -->
            <div id="fitur-cuaca" data-sip-tilt class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 hover:border-primary/40 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg sm:text-xl shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-cloud-sun-rain"></i>
                        </div>
                        <span class="text-[10px] font-bold text-primary bg-emerald-50 border border-emerald-200/70 px-2 py-0.5 rounded-full">
                            Sensor Realtime
                        </span>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">Cuaca &amp; Waktu Sadap</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Prakiraan cuaca wilayah dan saran awal (Sadap / Tunda) sebagai referensi tambahan sebelum ke kebun (tetap sesuaikan kondisi lapangan).
                    </p>
                </div>
                <a href="{{ route('cuaca') }}" class="mt-3.5 sm:mt-5 pt-2.5 sm:pt-3.5 border-t border-slate-100 text-xs text-primary font-bold flex items-center justify-between group-hover:text-primary-dark">
                    <span>Buka Prakiraan Cuaca</span>
                    <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-1 transition-transform text-accent"></i>
                </a>
            </div>

            <!-- Fitur 2: Catat Hasil Sadapan -->
            <div id="fitur-sadapan" data-sip-tilt class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 hover:border-emerald-300 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-lg sm:text-xl shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-full">
                            Kalkulator Instan
                        </span>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">Catat Hasil Sadapan</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Formulir pencatatan minimal: tanggal, timbangan getah (kg), harga beli pengepul, serta kalkulator estimasi pendapatan otomatis.
                    </p>
                </div>
                <a href="{{ route('catat-hasil') }}" class="mt-3.5 sm:mt-5 pt-2.5 sm:pt-3.5 border-t border-slate-100 text-xs text-primary font-bold flex items-center justify-between group-hover:text-primary-dark">
                    <span>Buka Catat Hasil</span>
                    <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-1 transition-transform text-accent"></i>
                </a>
            </div>

            <!-- Fitur 3: Harga Beli per Daerah -->
            <div id="fitur-harga" data-sip-tilt class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 hover:border-[#A1B307]/60 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg sm:text-xl shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <span class="text-[10px] font-bold text-[#5D6803] bg-[#A1B307]/15 border border-[#A1B307]/30 px-2 py-0.5 rounded-full">
                            Harga Pengepul
                        </span>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">Harga Beli per Daerah</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Bandingkan harga beli getah yang dipasang langsung oleh masing-masing pengepul aktif di setiap daerah serta catatan penjualan petani.
                    </p>
                </div>
                <a href="{{ route('harga-getah') }}" class="mt-3.5 sm:mt-5 pt-2.5 sm:pt-3.5 border-t border-slate-100 text-xs text-primary font-bold flex items-center justify-between group-hover:text-primary-dark">
                    <span>Buka Info Harga</span>
                    <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-1 transition-transform text-accent"></i>
                </a>
            </div>

            <!-- Fitur 4: Riwayat & Evaluasi Penjualan -->
            <div id="fitur-riwayat" data-sip-tilt class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 hover:border-teal-300 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-teal-50 text-teal-600 border border-teal-100 flex items-center justify-center text-lg sm:text-xl shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <span class="text-[10px] font-bold text-teal-700 bg-teal-50 border border-teal-100 px-2 py-0.5 rounded-full">
                            Arsip Digital
                        </span>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">Riwayat &amp; Pembukuan</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Arsip lengkap seluruh catatan hasil timbangan getah harian dan transaksi penjualan ke pengepul untuk memantau pendapatan.
                    </p>
                </div>
                <a href="{{ route('riwayat') }}" class="mt-3.5 sm:mt-5 pt-2.5 sm:pt-3.5 border-t border-slate-100 text-xs text-primary font-bold flex items-center justify-between group-hover:text-primary-dark">
                    <span>Buka Riwayat Arsip</span>
                    <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-1 transition-transform text-accent"></i>
                </a>
            </div>

            <!-- Fitur 5: Daftar Pengepul Getah -->
            <div id="fitur-pembeli" data-sip-tilt class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 hover:border-amber-300 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center text-lg sm:text-xl shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <span class="text-[10px] font-bold text-amber-800 bg-amber-50 border border-amber-200/80 px-2 py-0.5 rounded-full">
                            Lapak Daerah
                        </span>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">Daftar Pengepul Getah</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Temukan pengepul getah aktif di sekitar kabupaten Anda lengkap dengan harga beli harian, alamat lapak, dan syarat pembelian.
                    </p>
                </div>
                <a href="{{ route('petani.pengepul') }}" class="mt-3.5 sm:mt-5 pt-2.5 sm:pt-3.5 border-t border-slate-100 text-xs text-primary font-bold flex items-center justify-between group-hover:text-primary-dark">
                    <span>Lihat Daftar Pengepul</span>
                    <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-1 transition-transform text-accent"></i>
                </a>
            </div>

            <!-- Fitur 6: Pesan Chat Langsung -->
            <div id="fitur-chat" data-sip-tilt class="p-5 sm:p-6 rounded-2xl sm:rounded-3xl bg-white border border-slate-200/80 hover:border-primary/40 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between mb-3 sm:mb-4">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg sm:text-xl shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <span class="text-[10px] font-bold text-primary bg-emerald-50 border border-emerald-200/70 px-2 py-0.5 rounded-full">
                            Chat Real-Time
                        </span>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-1.5 sm:mb-2 group-hover:text-primary transition-colors">Pesan Chat Langsung</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Komunikasi langsung terenkripsi (E2EE) antara petani dan pengepul untuk kirim pesan suara, rincian tawaran getah, foto panen, hingga dokumen nota.
                    </p>
                </div>
                <a href="{{ route('chat.index') }}" class="mt-3.5 sm:mt-5 pt-2.5 sm:pt-3.5 border-t border-slate-100 text-xs text-primary font-bold flex items-center justify-between group-hover:text-primary-dark">
                    <span>Buka Pesan Chat</span>
                    <i class="fa-solid fa-arrow-right text-[11px] group-hover:translate-x-1 transition-transform text-accent"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Kalkulator Simulasi Pendapatan Getah Interaktif -->
@php
    $hargaDefaultSim = ! empty($pembeliTerbaik)
        ? (int) round((float) $pembeliTerbaik->harga_beli_per_kg)
        : (! empty($ringkasanHargaDaerah) ? (int) round((float) $ringkasanHargaDaerah['median']) : 12000);
@endphp
<section class="py-10 sm:py-16 bg-white border-t border-slate-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div x-data="{
                berat: 25,
                harga: {{ max(5000, min(30000, $hargaDefaultSim)) }},
                hariPerMinggu: 4,
                formatRp(v) { return 'Rp ' + Math.round(v).toLocaleString('id-ID'); },
                get harian() { return this.berat * this.harga; },
                get mingguan() { return this.harian * this.hariPerMinggu; },
                get bulanan() { return this.mingguan * 4; },
                preset(b, h) { this.berat = b; this.hariPerMinggu = h; }
             }"
             class="rounded-3xl bg-gradient-to-br from-[#0D2E2B] via-[#144842] to-[#1A5A54] bg-batik-daun text-white p-6 sm:p-8 lg:p-10 shadow-xl border border-emerald-900/30 relative overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-center">
                <!-- Kiri: Kontrol Slider Interaktif -->
                <div class="lg:col-span-7 space-y-5">
                    <div class="space-y-1.5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-accent text-[11px] font-extrabold uppercase tracking-wider">
                            <i class="fa-solid fa-calculator text-[10px]"></i> Simulasi Interaktif Petani
                        </span>
                        <h2 class="text-xl sm:text-3xl font-extrabold tracking-tight">Hitung Estimasi Hasil Sadapan Anda</h2>
                        <p class="text-xs sm:text-sm text-emerald-100/85">Geser tombol di bawah untuk langsung melihat perkiraan pendapatan kebun karet harian hingga bulanan.</p>
                    </div>

                    <!-- Preset Cepat -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="preset(15, 4)" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-accent hover:text-slate-950 border border-white/15 text-xs font-bold transition-colors">Kebun 1 Ha (~15 Kg)</button>
                        <button type="button" @click="preset(35, 4)" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-accent hover:text-slate-950 border border-white/15 text-xs font-bold transition-colors">Kebun 2 Ha (~35 Kg)</button>
                        <button type="button" @click="preset(70, 5)" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-accent hover:text-slate-950 border border-white/15 text-xs font-bold transition-colors">Kebun 4 Ha (~70 Kg)</button>
                    </div>

                    <div class="space-y-4 pt-1">
                        <div>
                            <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                                <span class="text-emerald-100">Berat Getah per Sadap</span>
                                <span class="text-accent font-extrabold text-sm"><span x-text="berat"></span> Kg</span>
                            </div>
                            <input type="range" min="5" max="150" step="1" x-model.number="berat" class="w-full accent-[#A1B307] cursor-pointer">
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                                <span class="text-emerald-100">Harga Getah per Kg</span>
                                <span class="text-accent font-extrabold text-sm" x-text="formatRp(harga)"></span>
                            </div>
                            <input type="range" min="5000" max="25000" step="250" x-model.number="harga" class="w-full accent-[#A1B307] cursor-pointer">
                        </div>

                        <div>
                            <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                                <span class="text-emerald-100">Hari Sadap per Minggu</span>
                                <span class="text-accent font-extrabold text-sm"><span x-text="hariPerMinggu"></span> Hari / Minggu</span>
                            </div>
                            <input type="range" min="1" max="6" step="1" x-model.number="hariPerMinggu" class="w-full accent-[#A1B307] cursor-pointer">
                        </div>
                    </div>
                </div>

                <!-- Kanan: Kartu Hasil Realtime -->
                <div class="lg:col-span-5">
                    <div data-sip-tilt class="bg-white/95 text-slate-900 rounded-3xl p-5 sm:p-6 shadow-2xl space-y-4 border border-white">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Perkiraan Pendapatan</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-primary text-[10px] font-extrabold">Realtime</span>
                        </div>

                        <div class="space-y-3">
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-600">Per Hari Sadap</span>
                                <span class="text-sm sm:text-base font-extrabold text-slate-900" x-text="formatRp(harian)"></span>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-100 flex items-center justify-between">
                                <span class="text-xs font-bold text-emerald-800">Per Minggu (<span x-text="hariPerMinggu"></span>x)</span>
                                <span class="text-base sm:text-lg font-extrabold text-primary" x-text="formatRp(mingguan)"></span>
                            </div>
                            <div class="p-4 rounded-2xl bg-gradient-to-r from-primary to-primary-dark text-white flex items-center justify-between shadow-md">
                                <div>
                                    <span class="text-[11px] font-bold text-emerald-100 block">Estimasi Per Bulan</span>
                                    <span class="text-xl sm:text-2xl font-black tracking-tight" x-text="formatRp(bulanan)"></span>
                                </div>
                                <i class="fa-solid fa-coins text-accent text-2xl"></i>
                            </div>
                        </div>

                        <a href="{{ route('catat-hasil') }}" data-sip-magnetic
                           class="sip-ripple w-full py-3 px-4 rounded-2xl bg-accent hover:bg-accent-hover text-slate-950 text-xs sm:text-sm font-extrabold flex items-center justify-center gap-2 shadow-md transition-all">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Catat Hasil Sadapan Sekarang</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (document.documentElement.classList.contains('lite-mode')) return;
    const canvas = document.querySelector('[data-sip-hero-canvas]');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    let w = 0, h = 0;
    const pointer = { x: -999, y: -999 };
    const dots = [];
    const count = window.innerWidth < 768 ? 22 : 42;

    function resize() {
        const rect = canvas.parentElement.getBoundingClientRect();
        w = canvas.width = Math.max(300, Math.floor(rect.width));
        h = canvas.height = Math.max(240, Math.floor(rect.height));
    }
    resize();
    window.addEventListener('resize', resize, { passive: true });

    for (let i = 0; i < count; i++) {
        dots.push({
            x: Math.random() * w,
            y: Math.random() * h,
            vx: (Math.random() - 0.5) * 0.35,
            vy: -0.15 - Math.random() * 0.3,
            r: 1.5 + Math.random() * 2.2,
            c: i % 2 === 0 ? 'rgba(212, 232, 21, 0.55)' : 'rgba(110, 231, 183, 0.48)'
        });
    }

    canvas.parentElement.addEventListener('pointermove', (e) => {
        const rect = canvas.getBoundingClientRect();
        pointer.x = e.clientX - rect.left;
        pointer.y = e.clientY - rect.top;
    }, { passive: true });
    canvas.parentElement.addEventListener('pointerleave', () => { pointer.x = -999; pointer.y = -999; });

    function tick() {
        if (document.hidden) { requestAnimationFrame(tick); return; }
        ctx.clearRect(0, 0, w, h);
        for (let i = 0; i < dots.length; i++) {
            const d = dots[i];
            d.x += d.vx; d.y += d.vy;
            if (d.y < -10) { d.y = h + 10; d.x = Math.random() * w; }
            if (d.x < -10) d.x = w + 10;
            if (d.x > w + 10) d.x = -10;

            const dx = d.x - pointer.x, dy = d.y - pointer.y;
            const dist = Math.hypot(dx, dy);
            if (dist < 110 && dist > 1) {
                const push = (1 - dist / 110) * 1.6;
                d.x += (dx / dist) * push;
                d.y += (dy / dist) * push;
            }
            ctx.fillStyle = d.c;
            ctx.beginPath();
            ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
            ctx.fill();
        }
        requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
});
</script>
@endpush
@endsection
