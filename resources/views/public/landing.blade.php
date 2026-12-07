@extends('layouts.public')

@section('title', 'Beranda')

@section('subcontent')
<!-- Editorial Hero: Full-Bleed Rubber Plantation + Flat Field Ledger -->
<section class="relative bg-[#0F2B24] text-[#F5F2EB] pt-24 sm:pt-28 lg:pt-32 pb-14 sm:pb-20 overflow-hidden">
    <div class="absolute inset-0 z-0 overflow-hidden">
        <img data-gsap-parallax src="{{ asset('images/kebun-karet.jpg') }}?v=2" alt="Kebun karet di Riau" class="w-full h-full object-cover object-center will-change-transform">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0A1E19]/95 via-[#0F2B24]/84 to-[#0A1E19]/75"></div>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-end">
            <!-- Left Editorial Headline & Primary Action -->
            <div class="lg:col-span-7 space-y-5">
                <h1 data-gsap-words="hero" class="font-editorial text-4xl sm:text-5xl lg:text-[56px] font-semibold tracking-tight leading-[1.08] text-[#F5F2EB]">
                    Pantau cuaca kebun, catat timbangan, bandingkan harga pengepul.
                </h1>

                <p class="text-base text-[#F5F2EB]/80 leading-relaxed max-w-xl">
                    Aplikasi web ringan untuk petani karet dan pengepul getah mencatat hasil sadapan harian dan terhubung langsung tanpa perantara.
                </p>

                <div class="pt-1 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-[#C6D918] hover:bg-[#b5c70b] text-[#0F2B24] text-sm font-bold transition-colors">
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg bg-[#C6D918] hover:bg-[#b5c70b] text-[#0F2B24] text-sm font-bold transition-colors">
                            <span>Mulai Gratis</span>
                        </a>
                    @endauth
                    <a href="{{ route('panduan') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg border border-white/25 hover:bg-white/10 text-[#F5F2EB] text-sm font-semibold transition-colors">
                        <span>Pelajari Alurnya</span>
                    </a>
                </div>
            </div>

            <!-- Right Signature: Flat Field Ledger (Harga Beli & Saran Sadap Hari Ini) -->
            <div id="tour-hero-info-card" data-gsap-hero-card class="lg:col-span-5">
                <div class="bg-[#FAF8F3] text-[#102822] rounded-xl border border-[#102822]/15 p-5 sm:p-6 shadow-[0_24px_50px_-20px_rgba(0,0,0,0.45)]">
                    <div class="flex items-baseline justify-between gap-2 pb-3.5 border-b border-[#102822]/12">
                        <span class="text-sm font-bold text-[#102822]">Ringkasan hari ini</span>
                        <span class="text-xs font-tabular text-[#4D625C]">
                            {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('D MMM Y') }}
                        </span>
                    </div>

                    <!-- Harga Beli Pengepul -->
                    <div class="py-4 border-b border-[#102822]/12">
                        @if(! empty($pembeliTerbaik))
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="text-xs text-[#4D625C]">Harga beli pengepul tertinggi</span>
                                <span class="text-xs font-medium text-[#174B41]">{{ $jumlahPembeliAktif ?? 1 }} lapak aktif</span>
                            </div>
                            <div class="mt-1.5 flex items-baseline gap-1.5">
                                <span class="font-tabular text-3xl sm:text-4xl font-semibold text-[#0F2B24] tracking-tight">
                                    Rp {{ number_format((float) $pembeliTerbaik->harga_beli_per_kg, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-[#4D625C]">/ kg</span>
                            </div>
                            <p class="text-xs text-[#4D625C] mt-2">
                                Lapak <strong class="text-[#102822] font-semibold">{{ $pembeliTerbaik->displayName() }}</strong>, {{ $pembeliTerbaik->kabupaten ?: 'Riau' }}
                            </p>
                        @elseif(! empty($ringkasanHargaDaerah))
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="text-xs text-[#4D625C]">Harga tengah laporan petani</span>
                                <span class="text-xs font-medium text-[#174B41]">{{ $ringkasanHargaDaerah['jumlah_laporan'] }} laporan</span>
                            </div>
                            <div class="mt-1.5 flex items-baseline gap-1.5">
                                <span class="font-tabular text-3xl sm:text-4xl font-semibold text-[#0F2B24] tracking-tight">
                                    Rp {{ number_format($ringkasanHargaDaerah['median'], 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-[#4D625C]">/ kg</span>
                            </div>
                            <p class="text-xs text-[#4D625C] mt-2">
                                {{ $ringkasanHargaDaerah['kabupaten'] }}, {{ $ringkasanHargaDaerah['provinsi'] }} ({{ \Carbon\Carbon::parse($ringkasanHargaDaerah['tanggal_terakhir'])->locale('id')->isoFormat('D MMM Y') }})
                            </p>
                        @else
                            <span class="text-xs text-[#4D625C]">Harga beli per daerah</span>
                            <p class="font-editorial text-xl font-semibold text-[#0F2B24] mt-1">
                                Dipasang langsung oleh pengepul
                            </p>
                            <p class="text-xs text-[#4D625C] mt-1.5 leading-relaxed">
                                Setiap pengepul terdaftar dapat memasang harga beli getah harian sesuai daerah masing-masing.
                            </p>
                        @endif
                    </div>

                    <!-- Saran Sadap Hari Ini -->
                    @php
                        $rek = $cuacaHariIni?->rekomendasiNgaret?->rekomendasi ?? 'sadap';
                        $isSadap = $rek === 'sadap';
                    @endphp
                    <div class="pt-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs text-[#4D625C]">Saran sadap hari ini</p>
                            <p class="text-sm font-semibold text-[#102822] mt-0.5">
                                {{ ucfirst($cuacaHariIni->kondisi_cuaca ?? 'Cerah Berawan') }}, peluang hujan {{ $cuacaHariIni->prakiraan_hujan ?? 15 }}%
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-md text-xs font-bold shrink-0 {{ $isSadap ? 'bg-[#174B41] text-[#F5F2EB]' : 'bg-[#8F2433] text-[#F5F2EB]' }}">
                            {{ ucfirst($rek) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hairline Fact Ledger Strip -->
<section id="tour-trust-strip" class="border-b border-[#102822]/12 bg-[#F5F2EB]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[#102822]/12">
            <div class="py-6 lg:pr-6">
                <p class="text-sm font-bold text-[#102822]">Sensor Cuaca Wilayah</p>
                <p class="text-xs text-[#4D625C] mt-1">10 sentra kebun karet Riau</p>
            </div>
            <div class="py-6 lg:px-6">
                <p class="text-sm font-bold text-[#102822]">Harga per Daerah</p>
                <p class="text-xs text-[#4D625C] mt-1">Dipasang langsung pengepul aktif</p>
            </div>
            <div class="py-6 lg:px-6">
                <p class="text-sm font-bold text-[#102822]">Chat Terenkripsi E2EE</p>
                <p class="text-xs text-[#4D625C] mt-1">Tawaran, pesan suara, dan foto nota</p>
            </div>
            <div class="py-6 lg:pl-6">
                <p class="text-sm font-bold text-[#102822]">Web Ringan di Ponsel</p>
                <p class="text-xs text-[#4D625C] mt-1">Langsung pakai tanpa unduh aplikasi</p>
            </div>
        </div>
    </div>
</section>

<!-- Numbered Editorial Feature Index -->
<section id="fitur" class="py-16 sm:py-24 bg-[#F5F2EB]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end pb-10 border-b border-[#102822]/15">
            <div class="lg:col-span-7">
                <h2 data-gsap-words="scroll" class="font-editorial text-3xl sm:text-4xl font-semibold text-[#102822] tracking-tight leading-tight">
                    Enam alat kerja harian untuk petani dan pengepul karet.
                </h2>
            </div>
            <div class="lg:col-span-5">
                <p class="text-sm sm:text-base text-[#4D625C] leading-relaxed">
                    Dari membaca prakiraan hujan sebelum berangkat menyadap hingga menyepakati harga jual langsung dengan lapak sekitar.
                </p>
            </div>
        </div>

        <div id="tour-4-fitur" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 border-b border-[#102822]/12">
            <!-- 01 -->
            <article id="fitur-cuaca" class="py-8 md:pr-8 lg:pr-8 border-b md:border-r border-[#102822]/12 flex flex-col justify-between">
                <div>
                    <span class="font-tabular text-xs text-[#4D625C]">01</span>
                    <h3 class="font-editorial text-xl font-semibold text-[#102822] mt-2">Cuaca &amp; Waktu Sadap</h3>
                    <p class="text-sm text-[#4D625C] leading-relaxed mt-2.5">
                        Prakiraan cuaca wilayah dan saran awal (Sadap atau Tunda) sebagai referensi tambahan sebelum ke kebun.
                    </p>
                </div>
                <a href="{{ route('cuaca') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#174B41] hover:text-[#0F2B24] underline underline-offset-4 decoration-[#174B41]/40 hover:decoration-[#174B41] transition-colors">
                    Buka Prakiraan Cuaca
                </a>
            </article>

            <!-- 02 -->
            <article id="fitur-sadapan" class="py-8 md:pl-8 lg:px-8 border-b lg:border-r border-[#102822]/12 flex flex-col justify-between">
                <div>
                    <span class="font-tabular text-xs text-[#4D625C]">02</span>
                    <h3 class="font-editorial text-xl font-semibold text-[#102822] mt-2">Catat Hasil Sadapan</h3>
                    <p class="text-sm text-[#4D625C] leading-relaxed mt-2.5">
                        Formulir pencatatan ringkas untuk tanggal, timbangan getah (kg), harga beli pengepul, dan estimasi pendapatan.
                    </p>
                </div>
                <a href="{{ route('catat-hasil') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#174B41] hover:text-[#0F2B24] underline underline-offset-4 decoration-[#174B41]/40 hover:decoration-[#174B41] transition-colors">
                    Buka Catat Hasil
                </a>
            </article>

            <!-- 03 -->
            <article id="fitur-harga" class="py-8 md:pr-8 lg:pr-0 lg:pl-8 border-b md:border-r lg:border-r-0 border-[#102822]/12 flex flex-col justify-between">
                <div>
                    <span class="font-tabular text-xs text-[#4D625C]">03</span>
                    <h3 class="font-editorial text-xl font-semibold text-[#102822] mt-2">Harga Beli per Daerah</h3>
                    <p class="text-sm text-[#4D625C] leading-relaxed mt-2.5">
                        Bandingkan harga beli getah yang dipasang langsung oleh pengepul aktif di tiap daerah beserta catatan penjualan.
                    </p>
                </div>
                <a href="{{ route('harga-getah') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#174B41] hover:text-[#0F2B24] underline underline-offset-4 decoration-[#174B41]/40 hover:decoration-[#174B41] transition-colors">
                    Buka Info Harga
                </a>
            </article>

            <!-- 04 -->
            <article id="fitur-riwayat" class="py-8 md:pl-8 lg:pl-0 lg:pr-8 border-b lg:border-b-0 lg:border-r border-[#102822]/12 flex flex-col justify-between">
                <div>
                    <span class="font-tabular text-xs text-[#4D625C]">04</span>
                    <h3 class="font-editorial text-xl font-semibold text-[#102822] mt-2">Riwayat &amp; Pembukuan</h3>
                    <p class="text-sm text-[#4D625C] leading-relaxed mt-2.5">
                        Arsip seluruh catatan timbangan getah harian dan transaksi penjualan ke pengepul untuk mengevaluasi pendapatan.
                    </p>
                </div>
                <a href="{{ route('riwayat') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#174B41] hover:text-[#0F2B24] underline underline-offset-4 decoration-[#174B41]/40 hover:decoration-[#174B41] transition-colors">
                    Buka Riwayat Arsip
                </a>
            </article>

            <!-- 05 -->
            <article id="fitur-pembeli" class="py-8 md:pr-8 lg:px-8 border-b md:border-b-0 md:border-r border-[#102822]/12 flex flex-col justify-between">
                <div>
                    <span class="font-tabular text-xs text-[#4D625C]">05</span>
                    <h3 class="font-editorial text-xl font-semibold text-[#102822] mt-2">Daftar Pengepul Getah</h3>
                    <p class="text-sm text-[#4D625C] leading-relaxed mt-2.5">
                        Temukan pengepul getah aktif di sekitar kabupaten Anda lengkap dengan harga beli harian, alamat lapak, dan syarat.
                    </p>
                </div>
                <a href="{{ route('petani.pengepul') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#174B41] hover:text-[#0F2B24] underline underline-offset-4 decoration-[#174B41]/40 hover:decoration-[#174B41] transition-colors">
                    Lihat Daftar Pengepul
                </a>
            </article>

            <!-- 06 -->
            <article id="fitur-chat" class="py-8 md:pl-8 flex flex-col justify-between">
                <div>
                    <span class="font-tabular text-xs text-[#4D625C]">06</span>
                    <h3 class="font-editorial text-xl font-semibold text-[#102822] mt-2">Pesan Chat Langsung</h3>
                    <p class="text-sm text-[#4D625C] leading-relaxed mt-2.5">
                        Komunikasi langsung terenkripsi (E2EE) antara petani dan pengepul untuk mengirim pesan suara, rincian tawaran, foto panen, dan nota.
                    </p>
                </div>
                <a href="{{ route('chat.index') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-[#174B41] hover:text-[#0F2B24] underline underline-offset-4 decoration-[#174B41]/40 hover:decoration-[#174B41] transition-colors">
                    Buka Pesan Chat
                </a>
            </article>
        </div>
    </div>
</section>
@endsection
