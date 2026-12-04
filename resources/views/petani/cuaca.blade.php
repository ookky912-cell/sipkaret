@extends('layouts.dashboard')

@section('title', 'Cuaca & Rekomendasi Ngaret')
@section('header_title', 'Cuaca & Rekomendasi Waktu Ngaret')

@section('subcontent')
<div class="space-y-6">
    <!-- Header Aksi & Filter Wilayah Real-Time -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200 mb-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                <span>Prakiraan Cuaca Terbaru</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Prakiraan Cuaca Kebun Karet</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }} &bull; Sumber: Open-Meteo &amp; BMKG Indonesia
            </p>
        </div>

        <!-- Filter Wilayah Sentra Karet & Tombol Refresh -->
        <div class="flex flex-wrap items-center gap-2">
            <form action="{{ route('cuaca') }}" method="GET" class="flex items-center gap-2">
                <div class="relative">
                    <select name="lokasi" onchange="this.form.submit()"
                        class="appearance-none pl-8 pr-8 py-2.5 rounded-xl bg-white border border-slate-300 text-xs sm:text-sm font-bold text-slate-800 shadow-xs focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
                        @foreach($daftarWilayah as $key => $info)
                            <option value="{{ $key }}" {{ ($selectedLokasi ?? 'Riau') === $key ? 'selected' : '' }}>
                                {{ $info['nama'] }}
                            </option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-location-dot absolute left-2.5 top-1/2 -translate-y-1/2 text-primary text-xs pointer-events-none"></i>
                    <i class="fa-solid fa-chevron-down absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs pointer-events-none"></i>
                </div>
            </form>

            <a href="{{ route('cuaca', ['lokasi' => $selectedLokasi ?? 'Riau', 'refresh' => 1]) }}"
                class="px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold shadow-xs transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-arrows-rotate text-accent"></i>
                <span>Perbarui Cuaca</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-circle-check text-base text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('warning'))
        <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-triangle-exclamation text-base text-amber-600"></i>
            <span>{{ session('warning') }}</span>
        </div>
    @endif

    <!-- Alert Data Cuaca Cadangan -->
    @if(isset($apiError) && $apiError)
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm flex items-start justify-between gap-3 shadow-xs">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-base mt-0.5 flex-shrink-0"></i>
                <div>
                    <strong class="font-bold">Data Cuaca Terakhir:</strong>
                    <p class="text-xs text-amber-800 mt-0.5 leading-relaxed">
                        Koneksi ke prakiraan cuaca sedang sibuk. Menampilkan data cuaca terakhir yang tersimpan.
                    </p>
                </div>
            </div>
            <a href="{{ route('cuaca', ['lokasi' => $selectedLokasi ?? 'Riau', 'refresh' => 1]) }}" class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs shadow-xs flex-shrink-0 transition-colors">
                Coba Lagi
            </a>
        </div>
    @endif

    <!-- Kartu Utama Rekomendasi Hari Ini (Real-Time Sensor Banner) -->
    @if($cuacaHariIni)
        @php
            $rekomendasi = $cuacaHariIni->rekomendasiNgaret?->rekomendasi ?? 'sadap';
            $isSadap = $rekomendasi === 'sadap';
        @endphp
        <div class="rounded-3xl p-6 sm:p-8 {{ $isSadap ? 'bg-gradient-to-br from-[#134E48] via-[#1A675C] to-[#23736B] bg-batik-daun text-white' : 'bg-gradient-to-br from-[#9F1239] via-[#BE123C] to-[#881337] bg-batik-daun-light text-white' }} shadow-xl relative overflow-hidden">
            <div class="absolute -right-8 -bottom-8 w-64 h-64 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-3.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $isSadap ? 'bg-white/15 text-accent' : 'bg-white/15 text-rose-200' }} text-xs font-extrabold uppercase tracking-wider">
                            <i class="fa-solid {{ $isSadap ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                            <span>Saran: {{ $isSadap ? 'WAKTU BAIK MENYADAP' : 'TUNDA PENYADAPAN' }}</span>
                        </span>
                        <span class="text-[11px] px-2.5 py-1 rounded-full bg-black/25 text-white/90 font-medium">
                            Wilayah: <strong>{{ $daftarWilayah[$selectedLokasi]['nama'] ?? $selectedLokasi }}</strong>
                        </span>
                    </div>

                    <h3 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                        {{ $isSadap ? 'Kondisi Aman, Lateks Karet Mengalir Optimal' : 'Hujan Terdeteksi, Jangan Menyadap' }}
                    </h3>

                    <p class="text-xs sm:text-sm leading-relaxed {{ $isSadap ? 'text-emerald-100/90' : 'text-rose-100/90' }}">
                        {{ $cuacaHariIni->rekomendasiNgaret?->keterangan ?? ($isSadap ? 'Cuaca kondusif dan mendukung. Waktu terbaik menyadap adalah pukul 07.00 - 11.30 WIB.' : 'Hujan di perkebunan, penyadapan tidak dapat dilakukan.') }}
                    </p>

                    <!-- 4 Metrik Sensor Cuaca Real-Time -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-2 text-xs">
                        <!-- Suhu -->
                        <div class="bg-black/25 backdrop-blur-xs p-3 rounded-2xl border border-white/10">
                            <span class="text-xs text-emerald-100 block font-bold">Suhu Udara</span>
                            <div class="text-lg font-extrabold text-white mt-0.5 flex items-center gap-1">
                                <i class="fa-solid fa-temperature-half text-amber-300 text-sm"></i>
                                <span>{{ $cuacaHariIni->suhu ?? 28.5 }}&deg;C</span>
                            </div>
                        </div>

                        <!-- Kelembapan -->
                        <div class="bg-black/25 backdrop-blur-xs p-3 rounded-2xl border border-white/10">
                            <span class="text-xs text-emerald-100 block font-bold">Kelembapan</span>
                            <div class="text-lg font-extrabold text-white mt-0.5 flex items-center gap-1">
                                <i class="fa-solid fa-droplet text-sky-300 text-sm"></i>
                                <span>{{ $cuacaHariIni->kelembapan ?? 85 }}%</span>
                            </div>
                        </div>

                        <!-- Peluang Hujan -->
                        <div class="bg-black/25 backdrop-blur-xs p-3 rounded-2xl border border-white/10">
                            <span class="text-xs text-emerald-100 block font-bold">Peluang Hujan</span>
                            <div class="text-lg font-extrabold text-white mt-0.5 flex items-center gap-1">
                                <i class="fa-solid fa-cloud-showers-heavy text-rose-300 text-sm"></i>
                                <span>{{ $cuacaHariIni->prakiraan_hujan }}%</span>
                            </div>
                        </div>

                        <!-- Kecepatan Angin -->
                        <div class="bg-black/25 backdrop-blur-xs p-3 rounded-2xl border border-white/10">
                            <span class="text-xs text-emerald-100 block font-bold">Angin</span>
                            <div class="text-lg font-extrabold text-white mt-0.5 flex items-center gap-1">
                                <i class="fa-solid fa-wind text-teal-300 text-sm"></i>
                                <span>{{ $cuacaHariIni->kecepatan_angin ?? 5.2 }} <span class="text-xs font-medium text-emerald-100">km/j</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Ikon Cuaca -->
                <div class="md:col-span-4 flex flex-col items-center justify-center p-6 bg-white/10 backdrop-blur-md rounded-2xl border border-white/15 text-center">
                    <div class="w-20 h-20 rounded-full {{ $isSadap ? 'bg-amber-400/20 text-accent' : 'bg-rose-400/20 text-rose-300' }} flex items-center justify-center text-4xl mb-3 shadow-inner">
                        <i class="fa-solid {{ $cuacaHariIni->kondisi_cuaca === 'cerah' ? 'fa-sun' : ($cuacaHariIni->kondisi_cuaca === 'berawan' ? 'fa-cloud-sun' : ($cuacaHariIni->kondisi_cuaca === 'mendung' ? 'fa-cloud' : 'fa-cloud-showers-heavy')) }}"></i>
                    </div>
                    <span class="text-xl font-extrabold">{{ ucfirst($cuacaHariIni->kondisi_cuaca) }}</span>
                    <span class="text-xs text-white/80 mt-0.5">Jam Ideal: <strong>07.00 - 11.30 WIB</strong></span>
                </div>
            </div>
        </div>
    @endif

    <!-- Daftar Prakiraan Cuaca 4 Hari Ke Depan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <div>
                <h3 class="text-base font-bold text-slate-900">Prakiraan Cuaca 4 Hari Ke Depan</h3>
                <p class="text-xs text-slate-500">Estimasi peluang hujan dan rekomendasi hari-hari mendatang</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 self-start sm:self-auto">
                Wilayah: {{ $daftarWilayah[$selectedLokasi]['nama'] ?? $selectedLokasi }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            @forelse($daftarCuaca as $item)
                @php
                    $rec = $item->rekomendasiNgaret?->rekomendasi ?? 'sadap';
                    $isSadapItem = $rec === 'sadap';
                @endphp
                <div class="p-4 rounded-2xl bg-[#F8FAFA] border border-slate-200/80 hover:border-emerald-500/40 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-2 border-b border-slate-200/60 text-xs">
                            <span class="font-bold text-slate-800">
                                {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->isoFormat('dddd, D MMM') }}
                            </span>
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $isSadapItem ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $isSadapItem ? 'Sadap' : 'Tunda' }}
                            </span>
                        </div>

                        <div class="flex items-center gap-3 my-3">
                            <div class="w-10 h-10 rounded-xl {{ $isSadapItem ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }} flex items-center justify-center text-lg">
                                <i class="fa-solid {{ $item->kondisi_cuaca === 'cerah' ? 'fa-sun' : ($item->kondisi_cuaca === 'berawan' ? 'fa-cloud-sun' : ($item->kondisi_cuaca === 'mendung' ? 'fa-cloud' : 'fa-cloud-showers-heavy')) }}"></i>
                            </div>
                            <div>
                                <div class="text-sm sm:text-base font-extrabold text-slate-900">{{ ucfirst($item->kondisi_cuaca) }}</div>
                                <div class="text-xs text-slate-600">
                                    Peluang hujan: <strong>{{ $item->prakiraan_hujan }}%</strong>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 mb-2 text-xs text-slate-600">
                            <span>Suhu: <strong>{{ $item->suhu ?? 28 }}&deg;C</strong></span>
                            <span>&bull;</span>
                            <span>Angin: <strong>{{ $item->kecepatan_angin ?? 5 }} km/j</strong></span>
                        </div>

                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed bg-white p-2.5 rounded-xl border border-slate-100">
                            {{ $item->rekomendasiNgaret?->keterangan ?? ($isSadapItem ? 'Cuaca kondusif, waktu terbaik pukul 07.00 - 11.30 WIB.' : 'Peluang hujan tinggi, tunda penyadapan.') }}
                        </p>
                    </div>

                    <div class="mt-3 pt-2 text-xs text-slate-600 text-right">
                        {{ $item->tanggal === \Carbon\Carbon::now('Asia/Jakarta')->toDateString() ? 'Hari ini' : \Carbon\Carbon::parse($item->tanggal)->locale('id')->diffForHumans() }}
                    </div>
                </div>
            @empty
                <div class="col-span-4 p-8 text-center text-slate-400 text-xs">
                    Belum ada data cuaca yang tersimpan.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Catatan Saran Lapangan -->
    <div class="relative overflow-hidden bg-batik-daun p-5 sm:p-6 rounded-3xl bg-gradient-to-r {{ ($isSadap ?? false) ? 'from-primary to-primary-light' : 'from-slate-800 to-slate-900' }} text-white shadow-md">
        <div class="space-y-1">
            @if($isSadap ?? false)
                <h4 class="text-base font-bold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-accent"></i>
                    <span>Cuaca Mendukung untuk Menyadap Hari Ini!</span>
                </h4>
                <p class="text-xs text-emerald-100">Kondisi kebun kondusif dan getah mengalir optimal. Setelah menyadap, catat timbangan getah Anda melalui menu Catat Hasil untuk memantau akumulasi panen harian.</p>
            @else
                <h4 class="text-base font-bold flex items-center gap-2">
                    <i class="fa-solid fa-cloud-showers-heavy text-amber-400"></i>
                    <span>Cuaca Belum Mendukung untuk Menyadap Hari Ini</span>
                </h4>
                <p class="text-xs text-slate-300">Peluang hujan tinggi berisiko membilas getah lateks dari mangkuk. Manfaatkan waktu untuk memantau harga pasar getah terkini atau perawatan alat sadap.</p>
            @endif
        </div>
    </div>
</div>
@endsection