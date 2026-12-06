@extends('layouts.dashboard')

@section('title', 'Beranda')
@section('header_title', 'Beranda Petani Karet')

@section('subcontent')
@php
    $rekomendasi = $cuacaHariIni?->rekomendasiNgaret?->rekomendasi ?? 'sadap';
    $isSadap = $rekomendasi === 'sadap';
@endphp

<div class="w-full space-y-4"
     x-data="{
        jamWib: '--:--',
        sapaan: 'Selamat Datang',
        tipIdx: 0,
        tips: [
            'Irisan sadap miring 30° pada pagi hari (07.00 – 11.30 WIB) menghasilkan aliran getah lebih optimal.',
            'Bersihkan mangkuk sadap sebelum mulai menyadap agar getah tetap bersih dan dihargai lebih tinggi oleh pengepul.',
            'Jika prakiraan hujan di atas 60%, tunda penyadapan agar getah tidak tercuci air hujan dan kulit pohon tidak berjamur.',
            'Catat setiap timbangan harian secara rutin agar mudah membandingkan hasil panen dari bulan ke bulan.',
            'Bandingkan harga beli beberapa pengepul di menu Daftar Pengepul sebelum menjual hasil kebun Anda.'
        ],
        updateJam() {
            try {
                const now = new Date();
                const jam = parseInt(new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', hour12: false }).format(now), 10);
                this.sapaan = jam < 11 ? 'Selamat Pagi' : (jam < 15 ? 'Selamat Siang' : (jam < 18 ? 'Selamat Sore' : 'Selamat Malam'));
                this.jamWib = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', hour12: false }).format(now) + ' WIB';
            } catch (e) {}
        },
        init() {
            this.updateJam();
            setInterval(() => this.updateJam(), 30000);
        }
     }">
    <!-- 1. Banner Sambutan Ringkas & Motif Batik Daun Karet -->
    <div id="tour-dash-hero" class="relative overflow-hidden rounded-2xl p-4 sm:p-6 text-white shadow-sm border border-emerald-500/20 bg-gradient-to-r from-[#0D2E2B] via-[#144842] to-[#1A5A54] bg-batik-daun flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="min-w-0 space-y-1">
            <p class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider">
                {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }} &bull; {{ $user->kabupaten ?: 'Riau' }}
            </p>
            <h2 class="text-lg sm:text-2xl font-extrabold tracking-tight text-white truncate">
                <span x-text="sapaan">Selamat Datang</span>, {{ $user->nama_lengkap }}
            </h2>
            <p class="text-xs text-emerald-100/90">
                Ringkasan kondisi kebun karet Anda hari ini.
            </p>
        </div>
        <span class="self-start sm:self-center px-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-xs font-mono font-bold text-accent shrink-0" x-text="jamWib"></span>
    </div>

    <!-- Aksi Cepat Interaktif -->
    <div data-gsap-stagger-group class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
        <a data-gsap-stagger-item href="{{ route('catat-hasil') }}" class="sip-ripple group flex items-center gap-2.5 p-3 rounded-2xl bg-white border border-slate-200/90 hover:border-primary/50 hover:shadow-md transition-all">
            <span class="w-9 h-9 rounded-xl bg-emerald-50 text-primary group-hover:bg-primary group-hover:text-white flex items-center justify-center transition-colors shrink-0"><i class="fa-solid fa-plus text-sm"></i></span>
            <span class="text-xs font-extrabold text-slate-800 group-hover:text-primary truncate">Catat Sadapan</span>
        </a>
        <a data-gsap-stagger-item href="{{ route('cuaca') }}" class="sip-ripple group flex items-center gap-2.5 p-3 rounded-2xl bg-white border border-slate-200/90 hover:border-sky-400/60 hover:shadow-md transition-all">
            <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 group-hover:bg-sky-600 group-hover:text-white flex items-center justify-center transition-colors shrink-0"><i class="fa-solid fa-cloud-sun text-sm"></i></span>
            <span class="text-xs font-extrabold text-slate-800 group-hover:text-sky-700 truncate">Cek Cuaca</span>
        </a>
        <a data-gsap-stagger-item href="{{ route('harga-getah') }}" class="sip-ripple group flex items-center gap-2.5 p-3 rounded-2xl bg-white border border-slate-200/90 hover:border-[#A1B307]/60 hover:shadow-md transition-all">
            <span class="w-9 h-9 rounded-xl bg-[#A1B307]/15 text-[#647004] group-hover:bg-[#A1B307] group-hover:text-slate-950 flex items-center justify-center transition-colors shrink-0"><i class="fa-solid fa-tags text-sm"></i></span>
            <span class="text-xs font-extrabold text-slate-800 group-hover:text-[#647004] truncate">Harga Getah</span>
        </a>
        <a data-gsap-stagger-item href="{{ route('chat.index') }}" class="sip-ripple group flex items-center gap-2.5 p-3 rounded-2xl bg-white border border-slate-200/90 hover:border-emerald-400/60 hover:shadow-md transition-all">
            <span class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 group-hover:bg-teal-600 group-hover:text-white flex items-center justify-center transition-colors shrink-0"><i class="fa-solid fa-comments text-sm"></i></span>
            <span class="text-xs font-extrabold text-slate-800 group-hover:text-teal-700 truncate">Pesan Chat</span>
        </a>
    </div>

    <!-- 2. Strip Status Saran Sadap Hari Ini (Ringkas 1 Baris) -->
    <div id="tour-dash-cuaca-summary" class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-3.5 sm:p-4 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <div class="w-10 h-10 rounded-xl {{ $isSadap ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }} flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid {{ $isSadap ? 'fa-cloud-sun' : 'fa-cloud-showers-heavy' }}"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Saran Sadap Hari Ini</span>
                <p class="text-sm font-extrabold text-slate-900 truncate">
                    {{ ucfirst($cuacaHariIni->kondisi_cuaca ?? 'Cerah') }} &bull; {{ $cuacaHariIni->suhu ?? 28 }}&deg;C
                </p>
            </div>
        </div>
        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider shrink-0 {{ $isSadap ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
            {{ $isSadap ? 'Waktu Baik' : 'Tunda' }}
        </span>
    </div>

    <!-- 3. Ringkasan 4 Angka Utama Kebun (Padat 2x2 di HP, 4 Kolom di Desktop) -->
    <div id="tour-dash-stats" class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3.5">
        <div data-sip-tilt class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 hover:border-emerald-300 shadow-2xs hover:shadow-md space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 truncate">Sadapan Hari Ini</span>
                <i class="fa-solid fa-calendar-check text-primary text-xs"></i>
            </div>
            <p class="text-base sm:text-xl font-extrabold {{ $sadapanHariIni ? 'text-emerald-700' : 'text-slate-700' }} truncate">
                {{ $sadapanHariIni ? number_format($sadapanHariIni->jumlah_kg, 1, ',', '.').' Kg' : 'Belum Ada' }}
            </p>
            <p class="text-[11px] text-slate-500 truncate">{{ $sadapanHariIni ? ($sadapanHariIni->catatan ?: 'Tersimpan') : date('d/m/Y') }}</p>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 truncate">Panen Bulan Ini</span>
                <i class="fa-solid fa-scale-balanced text-primary text-xs"></i>
            </div>
            <p class="text-base sm:text-xl font-extrabold text-slate-900 truncate">
                {{ number_format($totalGetahBulanIni, 1, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Kg</span>
            </p>
            <p class="text-[11px] text-slate-500 truncate">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMMM Y') }}</p>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 truncate">Harga Terkini</span>
                <i class="fa-solid fa-tag text-primary text-xs"></i>
            </div>
            <p class="text-base sm:text-xl font-extrabold text-primary truncate">
                {{ $hargaTerkini ? 'Rp '.number_format($hargaTerkini->harga_per_kg, 0, ',', '.') : 'Belum Ada' }}
            </p>
            <p class="text-[11px] text-slate-500 truncate">{{ $hargaTerkini ? ($hargaTerkini->sumber_harga ?: 'Pengepul') : 'Menunggu pengepul' }}</p>
        </div>

        <div class="bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 truncate">Luas Kebun</span>
                <i class="fa-solid fa-tree text-primary text-xs"></i>
            </div>
            <p class="text-base sm:text-xl font-extrabold text-slate-900 truncate">
                {{ $user->luas_lahan ? number_format((float) $user->luas_lahan, 1, ',', '.').' Ha' : 'Belum Diatur' }}
            </p>
            <p class="text-[11px] text-slate-500 truncate">{{ $user->kabupaten ?: 'Wilayah Riau' }}</p>
        </div>
    </div>

    <!-- 4. Tips Kebun Interaktif (Klik untuk Ganti Tips) -->
    <div class="p-3.5 sm:p-4 rounded-2xl bg-emerald-50/80 border border-emerald-200/80 text-xs text-emerald-950 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <div class="flex items-start gap-2.5 min-w-0">
            <i class="fa-solid fa-lightbulb text-[#8c9c06] mt-0.5 shrink-0"></i>
            <span><strong>Tips Kebun (<span x-text="tipIdx + 1"></span>/<span x-text="tips.length"></span>):</strong> <span x-text="tips[tipIdx]"></span></span>
        </div>
        <button type="button" @click="tipIdx = (tipIdx + 1) % tips.length"
                class="self-end sm:self-center px-3 py-1 rounded-xl bg-white hover:bg-emerald-100 border border-emerald-200 text-[11px] font-extrabold text-primary shrink-0 transition-colors">
            Tips Lain <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i>
        </button>
    </div>
</div>
@endsection
