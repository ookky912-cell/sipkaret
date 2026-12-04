@extends('layouts.public')

@section('title', 'Panduan Penggunaan')

@section('subcontent')
<!-- Hero Section (Identik dengan Tentang Kami & Kontak) -->
<section class="relative text-white pt-24 sm:pt-28 md:pt-32 pb-14 sm:pb-18 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/kebun-karet.jpg') }}?v=2" alt="Kebun Karet" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-dark/90 via-primary/80 to-[#0A2421]/92"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_40%,rgba(161,179,7,0.14),transparent_65%)] pointer-events-none"></div>
    </div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-accent text-xs font-bold tracking-wide mb-4 shadow-xs">
            <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></span>
            <span>Panduan Praktis Petani</span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">Panduan Penggunaan SIPKaret</h1>
        <p class="text-emerald-100 text-sm sm:text-base max-w-2xl mx-auto mt-3 font-normal leading-relaxed">
            Alur singkat penggunaan SIPKaret dari mulai mendaftar, memantau cuaca kebun, mencatat hasil sadapan, hingga membandingkan harga getah daerah.
        </p>
    </div>
</section>

<!-- Konten Panduan -->
<section class="py-16 sm:py-20 bg-slate-50/50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-14">

        <!-- 1. 4 Langkah Alur Harian Petani -->
        <div>
            <div class="text-center max-w-2xl mx-auto mb-10 space-y-2">
                <span class="text-xs font-black uppercase tracking-widest text-primary bg-emerald-50 border border-emerald-200/70 px-3.5 py-1 rounded-full inline-block">
                    Alur Harian
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    4 Langkah Mudah Menggunakan SIPKaret
                </h2>
                <p class="text-xs sm:text-sm text-slate-500">
                    Dirancang agar petani cukup butuh 1–2 menit setiap hari lewat HP maupun komputer.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <span class="text-xs font-black text-primary/40">01</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Atur Kabupaten Kebun</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pilih kabupaten kebun satu kali saat mendaftar atau di menu <strong>Akun</strong> agar harga jual Anda dibandingkan dengan petani sekitar.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-cloud-sun"></i>
                        </div>
                        <span class="text-xs font-black text-[#A1B307]/70">02</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Cek Cuaca Sebelum Ngaret</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Buka menu <strong>Cuaca</strong>. Jika status <strong class="text-emerald-700">SADAP</strong> aman berangkat; jika <strong class="text-rose-700">TUNDA</strong>, tunda agar lateks tidak tersapu hujan.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </div>
                        <span class="text-xs font-black text-primary/40">03</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Catat Hasil & Penjualan</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Di menu <strong>Catat Hasil</strong>, masukkan berat getah (kg), harga beli pembeli, dan nama pembeli. Total pendapatan dihitung otomatis.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <span class="text-xs font-black text-[#A1B307]/70">04</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Pantau Harga & Riwayat</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Bandingkan harga jual Anda dengan median daerah di <strong>Harga Getah</strong> dan kelola seluruh arsip di menu <strong>Riwayat</strong>.
                    </p>
                </div>
            </div>
        </div>

        <!-- 2. Penjelasan 6 Menu Utama Dashboard -->
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-xs">
            <div class="text-center max-w-2xl mx-auto mb-8 space-y-2">
                <span class="text-xs font-black uppercase tracking-widest text-primary bg-emerald-50 border border-emerald-200/70 px-3.5 py-1 rounded-full inline-block">
                    Navigasi Aplikasi
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Fungsi Setiap Menu di Dashboard Petani
                </h2>
                <p class="text-xs sm:text-sm text-slate-500">
                    Seluruh menu tersedia di sidebar kiri pada komputer dan tab bawah pada tampilan HP.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Beranda</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Ringkasan harian kebun: status cuaca terkini, panen bulan ini, harga acuan daerah, dan 5 riwayat sadapan terakhir.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-cloud-sun"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Cuaca & Rekomendasi</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Sensor suhu, kelembapan, angin, dan peluang hujan real-time lengkap dengan saran otomatis <strong>Sadap</strong> atau <strong>Tunda</strong>.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Catat Hasil</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Satu formulir praktis untuk mencatat timbangan harian (kg), harga jual per kg, dan catatan kondisi lahan.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Harga Getah</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Menampilkan harga jual terakhir Anda dan perbandingan dengan nilai tengah (median) laporan petani per kabupaten.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Riwayat Sadapan</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Arsip lengkap catatan timbangan dan transaksi penjualan dengan filter bulan/tahun serta aksi Ubah & Hapus.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Pengaturan Akun</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Kelola nama lengkap, luas lahan, kabupaten kebun, serta pembaruan kata sandi dan verifikasi reset email.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
