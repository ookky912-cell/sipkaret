@extends('layouts.dashboard')

@section('title', 'Harga Getah Karet')
@section('header_title', 'Informasi Harga Getah & Penjualan')

@section('subcontent')
<div class="space-y-6">
    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200 mb-1.5">
                <i class="fa-solid fa-tags text-emerald-600"></i>
                <span>Informasi Pasar &amp; Penjualan</span>
            </div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Harga Getah Karet &amp; Penjualan</h2>
            <p class="text-xs sm:text-sm text-slate-600 mt-1">Lihat harga jual terakhir Anda dan bandingkan dengan catatan petani di daerah lain.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('petani.pengepul') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-emerald-50 hover:bg-primary text-primary hover:text-white border border-emerald-200 hover:border-primary text-xs sm:text-sm font-bold transition-all">
                <i class="fa-solid fa-store"></i>
                <span>Lihat Pembeli</span>
            </a>
            <a href="{{ route('chat.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs sm:text-sm font-bold shadow-xs transition-all">
                <i class="fa-solid fa-comments"></i>
                <span>Chat</span>
            </a>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Finansial -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Harga Jual Terakhir Saya (Pribadi per Akun) -->
        <div class="bg-gradient-to-br from-emerald-50 to-teal-50 p-5 rounded-2xl border border-emerald-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-600 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Harga Jual Terakhir Saya</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs">
                    <i class="fa-solid fa-tag"></i>
                </div>
            </div>
            <div>
                @if($penjualanTerakhir)
                    <div class="text-2xl font-extrabold text-primary">
                        Rp {{ number_format($penjualanTerakhir->harga_per_kg, 0, ',', '.') }}
                        <span class="text-xs font-bold text-slate-500">/ Kg</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Pembeli: <strong>{{ $penjualanTerakhir->nama_pembeli ?: 'Pembeli Lokal' }}</strong> &bull; {{ \Carbon\Carbon::parse($penjualanTerakhir->tanggal_jual)->isoFormat('D MMMM Y') }}
                    </p>
                @else
                    <div class="text-xl font-extrabold text-slate-500">
                        Belum Ada
                    </div>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Catat penjualan pertama Anda di menu <a href="{{ route('catat-hasil') }}" class="text-primary font-bold hover:underline">Catat Hasil</a>
                    </p>
                @endif
            </div>
            <div class="mt-3 pt-2 border-t border-emerald-100/80 text-[11px]">
                @if($perbandinganDaerah)
                    @if($perbandinganDaerah['status'] === 'di_bawah')
                        <span class="text-amber-700 font-semibold">
                            <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                            Rp {{ number_format(abs($perbandinganDaerah['selisih']), 0, ',', '.') }} di bawah median {{ $perbandinganDaerah['kabupaten'] }} (Rp {{ number_format($perbandinganDaerah['median'], 0, ',', '.') }})
                        </span>
                    @elseif($perbandinganDaerah['status'] === 'di_atas')
                        <span class="text-emerald-700 font-semibold">
                            <i class="fa-solid fa-circle-check mr-1"></i>
                            Rp {{ number_format($perbandinganDaerah['selisih'], 0, ',', '.') }} di atas median {{ $perbandinganDaerah['kabupaten'] }} (Rp {{ number_format($perbandinganDaerah['median'], 0, ',', '.') }})
                        </span>
                    @else
                        <span class="text-emerald-700 font-semibold">
                            <i class="fa-solid fa-circle-check mr-1"></i>
                            Sesuai median {{ $perbandinganDaerah['kabupaten'] }} (Rp {{ number_format($perbandinganDaerah['median'], 0, ',', '.') }})
                        </span>
                    @endif
                @elseif(empty($user?->kabupaten))
                    <a href="{{ route('akun') }}" class="text-primary font-bold hover:underline">
                        Atur kabupaten di Akun untuk bandingkan harga daerah &rarr;
                    </a>
                @else
                    <span class="text-emerald-700">Catatan pribadi akun Anda</span>
                @endif
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Penjualan</span>
                <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-slate-500 mt-1">
                    Akumulasi pemasukan dari penjualan getah
                </p>
            </div>
            <div class="mt-3 pt-2 border-t border-slate-100 text-[11px] text-slate-400">
                Tercatat {{ $daftarPenjualan->count() }} transaksi
            </div>
        </div>

        <!-- Total Volume Terjual -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Volume Terjual</span>
                <div class="w-8 h-8 rounded-lg bg-[#A1B307]/15 text-[#647004] flex items-center justify-center text-xs">
                    <i class="fa-solid fa-weight-hanging"></i>
                </div>
            </div>
            <div>
                <div class="text-2xl font-extrabold text-slate-900">
                    {{ number_format($totalKgTerjual, 1, ',', '.') }} <span class="text-xs font-bold text-slate-500">Kg</span>
                </div>
                <p class="text-[11px] text-slate-500 mt-1">
                    Total berat getah yang telah diserahkan
                </p>
            </div>
            <div class="mt-3 pt-2 border-t border-slate-100 text-[11px] text-slate-400">
                Rata-rata: {{ $daftarPenjualan->count() > 0 ? number_format($totalKgTerjual / $daftarPenjualan->count(), 1, ',', '.') : 0 }} Kg/transaksi
            </div>
        </div>
    </div>

    <!-- Pengingat Pilih Kabupaten (Hanya tampil jika akun belum memilih kabupaten) -->
    @if(empty($user?->kabupaten))
        <div class="p-4 rounded-2xl bg-[#A1B307]/10 border border-[#A1B307]/35 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl bg-[#A1B307]/20 text-[#5D6803] flex items-center justify-center shrink-0 mt-0.5">
                    <i class="fa-solid fa-location-dot text-sm"></i>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-900">Kabupaten kebun Anda belum diatur</p>
                    <p class="text-[11px] text-slate-600 mt-0.5">
                        Pilih kabupaten satu kali di halaman Akun agar penjualan Anda ikut membangun data harga daerah dan bisa dibandingkan dengan petani sekitar.
                    </p>
                </div>
            </div>
            <a href="{{ route('akun') }}" class="px-4 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs font-bold shrink-0 text-center transition-colors shadow-xs">
                Atur Kabupaten
            </a>
        </div>
    @endif

    <!-- Flash Message -->
    @if(session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-circle-check text-base text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- HARGA BELI DARI PEMBELI TERDAFTAR PER DAERAH -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-store text-primary text-sm"></i>
                    <h3 class="text-base font-bold text-slate-900">Harga Beli dari Pembeli per Daerah</h3>
                </div>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Harga dipasang langsung oleh masing-masing pembeli aktif sesuai daerah mereka</p>
            </div>
            <a href="{{ route('petani.pengepul') }}" class="text-xs sm:text-sm font-bold text-primary hover:underline shrink-0">
                Lihat Semua Pembeli &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                <thead class="bg-slate-50 text-xs font-bold text-slate-600 uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Lapak / Pembeli</th>
                        <th class="px-5 py-3.5">Daerah</th>
                        <th class="px-5 py-3.5">Harga Beli / Kg</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($hargaPembeliAktif ?? collect() as $pembeli)
                        <tr>
                            <td class="px-5 py-3.5">
                                <span class="font-bold text-slate-900 block">{{ $pembeli->displayName() }}</span>
                                <span class="text-xs text-slate-600">{{ $pembeli->nama_lengkap }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700 font-medium">
                                {{ $pembeli->kabupaten ?: 'Riau' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="font-extrabold text-primary text-sm sm:text-base">
                                    Rp {{ number_format((float) $pembeli->harga_beli_per_kg, 0, ',', '.') }}/Kg
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('chat.start') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="target_user_id" value="{{ $pembeli->id_user }}">
                                    <button type="submit" class="sip-btn px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-[#144842] text-[#144842] hover:text-white border border-emerald-200 text-xs font-bold transition-colors">
                                        Chat Pembeli
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-7 text-center text-slate-600 text-xs sm:text-sm">
                                Belum ada pembeli yang memasang harga beli aktif saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABEL HARGA GETAH DARI LAPORAN PETANI PER DAERAH (Crowdsourcing Otomatis) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-users text-emerald-600 text-sm"></i>
                    <h3 class="text-base font-bold text-slate-900">Harga Getah dari Laporan Petani per Daerah</h3>
                </div>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Harga tengah (median) dari penjualan nyata petani dalam {{ $periodeHari }} hari terakhir</p>
            </div>

            <!-- Toolbar Pencarian & Filter Wilayah -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto">
                <div class="relative w-full sm:w-52">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    <input type="text" id="cari-wilayah" oninput="filterTabelHarga()" placeholder="Cari kabupaten/provinsi..."
                        class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div class="relative w-full sm:w-auto">
                    <select id="filter-pulau" onchange="filterTabelHarga()"
                        class="w-full sm:w-auto appearance-none pl-3 pr-7 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
                        <option value="">Semua Pulau</option>
                        <option value="Sumatera">Sumatera</option>
                        <option value="Kalimantan">Kalimantan</option>
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs pointer-events-none"></i>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-700" id="tabel-harga-nasional">
                <thead class="bg-slate-50 text-xs font-bold text-slate-600 uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Kabupaten / Provinsi</th>
                        <th class="px-5 py-3.5">Harga Tengah (Median)</th>
                        <th class="px-5 py-3.5">Rentang Harga</th>
                        <th class="px-5 py-3.5">Jumlah Laporan</th>
                        <th class="px-5 py-3.5">Laporan Terakhir</th>
                        <th class="px-5 py-3.5 text-center">Tren</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-slate-200/85" id="body-tabel-harga">
                    @forelse($statistikDaerah as $hargaWilayah)
                        @php
                            $isDaerahUser = ! empty($user?->kabupaten) && $user->kabupaten === $hargaWilayah['kabupaten'];
                        @endphp
                        <tr class="baris-harga hover:bg-slate-50/70 transition-colors {{ $isDaerahUser ? 'bg-emerald-50/40' : '' }}"
                            data-wilayah="{{ strtolower($hargaWilayah['kabupaten'] . ' ' . $hargaWilayah['provinsi']) }}"
                            data-pulau="{{ $hargaWilayah['pulau'] }}">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-slate-900">{{ $hargaWilayah['kabupaten'] }}</span>
                                    @if($isDaerahUser)
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Daerah Anda</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500">{{ $hargaWilayah['provinsi'] }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="font-extrabold text-emerald-800 text-sm">
                                    Rp {{ number_format($hargaWilayah['median'], 0, ',', '.') }}
                                </span>
                                <span class="text-[10px] text-slate-400">/Kg</span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 text-[11px]">
                                @if($hargaWilayah['harga_min'] === $hargaWilayah['harga_max'])
                                    Rp {{ number_format($hargaWilayah['harga_min'], 0, ',', '.') }}
                                @else
                                    Rp {{ number_format($hargaWilayah['harga_min'], 0, ',', '.') }} &ndash; Rp {{ number_format($hargaWilayah['harga_max'], 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">
                                <strong>{{ $hargaWilayah['jumlah_laporan'] }}</strong> transaksi
                                <span class="text-[11px] text-slate-400 block">dari {{ $hargaWilayah['jumlah_petani'] }} petani</span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-500 text-[11px]">
                                {{ \Carbon\Carbon::parse($hargaWilayah['tanggal_terakhir'])->locale('id')->isoFormat('D MMMM Y') }}
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                @if($hargaWilayah['tren'] === 'naik')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-bold">
                                        <i class="fa-solid fa-arrow-trend-up"></i> Naik
                                    </span>
                                @elseif($hargaWilayah['tren'] === 'turun')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-100 text-rose-800 text-[10px] font-bold">
                                        <i class="fa-solid fa-arrow-trend-down"></i> Turun
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold">
                                        <i class="fa-solid fa-minus"></i> Stabil
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-600">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-500 flex items-center justify-center mx-auto mb-3 text-lg">
                                    <i class="fa-solid fa-chart-simple"></i>
                                </div>
                                <p class="font-bold text-slate-800 text-sm">Belum ada laporan harga daerah dalam {{ $periodeHari }} hari terakhir</p>
                                <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-md mx-auto leading-relaxed">
                                    Pastikan Anda sudah memilih kabupaten di halaman Akun, lalu catat hasil dan harga jual di menu <a href="{{ route('catat-hasil') }}" class="text-primary font-bold hover:underline">Catat Hasil</a>. Harga daerah akan tampil otomatis dari catatan petani.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3.5 bg-slate-50 border-t border-slate-100 text-xs text-slate-600 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
            <span>* Dihitung otomatis dari catatan penjualan petani (batas wajar Rp 5.000&ndash;Rp 25.000/Kg) agar bebas dari kesalahan input.</span>
            <span class="font-bold text-slate-800 shrink-0" id="total-baris-terlihat">Menampilkan {{ $statistikDaerah->count() }} Daerah</span>
        </div>
    </div>
</div>

<script>
    function filterTabelHarga() {
        const query = document.getElementById('cari-wilayah').value.toLowerCase();
        const pulau = document.getElementById('filter-pulau').value;
        const rows = document.querySelectorAll('#body-tabel-harga .baris-harga');
        let visibleCount = 0;

        rows.forEach(row => {
            const rowWilayah = row.getAttribute('data-wilayah') || '';
            const rowPulau = row.getAttribute('data-pulau') || '';

            const matchQuery = !query || rowWilayah.includes(query);
            const matchPulau = !pulau || rowPulau === pulau;

            if (matchQuery && matchPulau) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        const totalLabel = document.getElementById('total-baris-terlihat');
        if (totalLabel) {
            totalLabel.textContent = 'Menampilkan ' + visibleCount + ' Daerah';
        }
    }
</script>
@endsection