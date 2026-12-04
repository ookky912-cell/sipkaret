@extends(Auth::check() ? 'layouts.dashboard' : 'layouts.public')

@section('title', 'Riwayat Sadapan & Penjualan')
@section('header_title', 'Riwayat Hasil Sadapan & Penjualan')

@section('subcontent')
<div class="{{ Auth::check() ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 py-8' }} space-y-4" x-data="{ selectedSale: null }" @keydown.escape.window="selectedSale = null">
    <!-- Header Ringkas -->
    <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">Riwayat Sadapan &amp; Penjualan</h2>
            <p class="text-xs text-slate-500 truncate">Rekap timbangan getah dan catatan transaksi penjualan Anda.</p>
        </div>
        @auth
            <button type="button" onclick="bukaModalSampah()"
                class="shrink-0 text-xs font-bold px-3 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 transition-colors inline-flex items-center gap-1.5 shadow-2xs">
                <i class="fa-solid fa-trash-arrow-up text-xs text-primary"></i>
                <span>Sampah ({{ ($sampahPenjualan ?? collect())->count() }})</span>
            </button>
        @endauth
    </div>

    <!-- Filter Periode Ringkas 1 Baris -->
    <form action="{{ route('riwayat') }}" method="GET" class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-2.5 sm:p-3 flex items-center gap-2">
        <select name="bulan" aria-label="Pilih Bulan" class="flex-1 min-w-0 px-2.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
            <option value="">Semua Bulan</option>
            @for($m = 1; $m <= 12; $m++)
                <option value="{{ sprintf('%02d', $m) }}" {{ ($filterBulan ?? '') == sprintf('%02d', $m) ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create(null, $m, 1)->locale('id')->isoFormat('MMMM') }}
                </option>
            @endfor
        </select>

        <select name="tahun" aria-label="Pilih Tahun" class="flex-1 min-w-0 px-2.5 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
            <option value="">Semua Tahun</option>
            @foreach(range(date('Y') - 2, date('Y') + 1) as $yr)
                <option value="{{ $yr }}" {{ (string) ($filterTahun ?? '') === (string) $yr ? 'selected' : '' }}>
                    {{ $yr }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="shrink-0 px-3.5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs transition-colors">
            Filter
        </button>

        @if(!empty($filterBulan) || !empty($filterTahun))
            <a href="{{ route('riwayat') }}" class="shrink-0 px-2.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors" title="Reset filter">
                <i class="fa-solid fa-rotate-left"></i>
            </a>
        @endif
    </form>

    <!-- 4 Kartu KPI Padat -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3">
        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Total Getah</span>
                <div class="text-sm sm:text-lg font-extrabold text-slate-900 truncate">
                    {{ number_format($totalKg, 1, ',', '.') }} <span class="text-[11px] font-semibold text-slate-500">Kg</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Hari Sadap</span>
                <div class="text-sm sm:text-lg font-extrabold text-emerald-700 truncate">
                    {{ $hariMenyadap }} <span class="text-[11px] font-semibold text-slate-500">Hari</span>
                </div>
            </div>
        </div>

        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Pendapatan</span>
                <div class="text-sm sm:text-lg font-extrabold text-teal-800 truncate">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/90 shadow-2xs flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-sm shrink-0">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[11px] text-slate-500 font-bold block truncate">Rata-rata</span>
                <div class="text-sm sm:text-lg font-extrabold text-slate-900 truncate">
                    {{ number_format($rataRata, 1, ',', '.') }} <span class="text-[11px] font-semibold text-slate-500">Kg</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Message Notifikasi -->
    @if(session('success'))
        <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Daftar Riwayat Transaksi Penjualan Getah Karet -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">Riwayat Penjualan Getah</h3>
                <p class="text-[11px] text-slate-500 truncate">Ketuk baris atau <i class="fa-solid fa-ellipsis-vertical text-[10px]"></i> untuk ubah &amp; hapus</p>
            </div>
            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-teal-50 text-teal-800 shrink-0">
                {{ $daftarPenjualan->count() }} Transaksi
            </span>
        </div>

        @if($daftarPenjualan->isEmpty())
            <div class="p-8 text-center text-slate-500 text-xs sm:text-sm">
                <i class="fa-solid fa-receipt text-2xl mb-2 text-slate-300 block"></i>
                Belum ada catatan penjualan untuk periode ini.
            </div>
        @else
            <!-- Mobile View: List Ramping + Klik / Titik 3 Modal Detail & Aksi -->
            <div class="sm:hidden divide-y divide-slate-100">
                @foreach($daftarPenjualan as $jual)
                    @php
                        $saleDetail = [
                            'id' => (int) $jual->id_penjualan,
                            'tanggal_raw' => (string) $jual->tanggal_jual,
                            'tanggal_label' => \Carbon\Carbon::parse($jual->tanggal_jual)->locale('id')->isoFormat('dddd, D MMMM Y'),
                            'tanggal_singkat' => \Carbon\Carbon::parse($jual->tanggal_jual)->locale('id')->isoFormat('D MMM Y'),
                            'pembeli' => (string) ($jual->nama_pembeli ?: 'Pembeli Lokal'),
                            'pembeli_raw' => (string) ($jual->nama_pembeli ?? ''),
                            'kg' => (float) $jual->jumlah_kg,
                            'kg_label' => number_format($jual->jumlah_kg, 1, ',', '.').' Kg',
                            'harga' => (float) $jual->harga_per_kg,
                            'harga_label' => 'Rp '.number_format($jual->harga_per_kg, 0, ',', '.').'/Kg',
                            'total_label' => 'Rp '.number_format($jual->total, 0, ',', '.'),
                        ];
                    @endphp
                    <div class="flex items-center justify-between gap-2 px-3.5 py-2.5 hover:bg-slate-50/80 transition-colors">
                        <button type="button"
                            data-sale="{{ json_encode($saleDetail, JSON_UNESCAPED_UNICODE) }}"
                            @click="selectedSale = JSON.parse($el.dataset.sale)"
                            class="flex-1 min-w-0 text-left focus:outline-none">
                            <span class="text-sm font-bold text-slate-900 block truncate">
                                {{ \Carbon\Carbon::parse($jual->tanggal_jual)->locale('id')->isoFormat('D MMM Y') }} &bull; {{ number_format($jual->jumlah_kg, 1, ',', '.') }} Kg
                            </span>
                            <span class="text-xs text-slate-500 block truncate">
                                {{ $jual->nama_pembeli ?: 'Pembeli Lokal' }} &bull; Rp {{ number_format($jual->harga_per_kg, 0, ',', '.') }}/Kg
                            </span>
                        </button>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button"
                                data-sale="{{ json_encode($saleDetail, JSON_UNESCAPED_UNICODE) }}"
                                @click="selectedSale = JSON.parse($el.dataset.sale)"
                                class="text-sm font-extrabold text-emerald-800 pr-1 focus:outline-none">
                                Rp {{ number_format($jual->total, 0, ',', '.') }}
                            </button>
                            <button type="button"
                                data-sale="{{ json_encode($saleDetail, JSON_UNESCAPED_UNICODE) }}"
                                @click="selectedSale = JSON.parse($el.dataset.sale)"
                                class="w-8 h-8 rounded-xl text-slate-500 hover:bg-slate-100 flex items-center justify-center"
                                aria-label="Opsi transaksi">
                                <i class="fa-solid fa-ellipsis-vertical text-sm"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Modal Detail & Aksi Transaksi (Mobile) -->
            <div x-show="selectedSale !== null" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-end sm:items-center justify-center p-0 sm:p-4" @click.self="selectedSale = null">
                <div x-show="selectedSale !== null" class="w-full sm:max-w-md bg-white rounded-t-3xl sm:rounded-3xl border border-slate-200 shadow-2xl p-5 space-y-3.5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="text-base font-extrabold text-slate-900" x-text="selectedSale?.tanggal_label"></h3>
                            <p class="text-xs text-slate-500" x-text="'Pembeli: ' + (selectedSale?.pembeli || '')"></p>
                        </div>
                        <button type="button" @click="selectedSale = null" class="w-8 h-8 rounded-full text-slate-400 hover:bg-slate-100 flex items-center justify-center" aria-label="Tutup">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                        <span class="text-xs font-bold text-emerald-900">Total Pendapatan</span>
                        <span class="text-lg font-extrabold text-primary" x-text="selectedSale?.total_label"></span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <span class="text-slate-500 block">Berat</span>
                            <strong class="text-slate-900" x-text="selectedSale?.kg_label"></strong>
                        </div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                            <span class="text-slate-500 block">Harga Satuan</span>
                            <strong class="text-slate-900" x-text="selectedSale?.harga_label"></strong>
                        </div>
                    </div>
                    @auth
                        <div class="pt-2 border-t border-slate-100 flex items-center gap-2">
                            <button type="button"
                                @click="const s = selectedSale; selectedSale = null; bukaModalEditPenjualan(s.id, s.tanggal_raw, s.kg, s.harga, s.pembeli_raw)"
                                class="flex-1 py-2.5 px-3 rounded-xl bg-teal-50 hover:bg-teal-100 text-teal-800 font-bold text-xs inline-flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-pen-to-square"></i> Ubah
                            </button>
                            <button type="button"
                                @click="const s = selectedSale; selectedSale = null; bukaModalHapusPenjualan(s.id, s.tanggal_singkat)"
                                class="flex-1 py-2.5 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs inline-flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Desktop View: Clean Table -->
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm text-slate-700">
                    <thead class="bg-slate-50 text-xs font-bold text-slate-600 uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3.5">Tanggal Jual</th>
                            <th class="px-5 py-3.5">Berat (Kg)</th>
                            <th class="px-5 py-3.5">Harga / Kg</th>
                            <th class="px-5 py-3.5">Pembeli</th>
                            <th class="px-5 py-3.5">Total Pendapatan</th>
                            <th class="px-5 py-3.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-slate-200/85">
                        @foreach($daftarPenjualan as $jual)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-5 py-3.5 font-bold text-slate-900">
                                    {{ \Carbon\Carbon::parse($jual->tanggal_jual)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                </td>
                                <td class="px-5 py-3.5 font-semibold text-slate-800">
                                    {{ number_format($jual->jumlah_kg, 1, ',', '.') }} Kg
                                </td>
                                <td class="px-5 py-3.5 text-slate-700">
                                    Rp {{ number_format($jual->harga_per_kg, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 font-medium text-slate-700">
                                    {{ $jual->nama_pembeli ?: 'Pembeli Lokal' }}
                                </td>
                                <td class="px-5 py-3.5 font-extrabold text-emerald-800">
                                    Rp {{ number_format($jual->total, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    @auth
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" onclick="bukaModalEditPenjualan({{ $jual->id_penjualan }}, '{{ $jual->tanggal_jual }}', {{ $jual->jumlah_kg }}, {{ $jual->harga_per_kg }}, '{{ addslashes($jual->nama_pembeli ?? '') }}')"
                                                class="px-2.5 py-1 rounded-lg bg-teal-50 text-teal-800 hover:bg-teal-100 font-bold text-[11px] transition-colors flex items-center gap-1">
                                                <i class="fa-solid fa-pen-to-square text-[10px]"></i> Ubah
                                            </button>
                                            <button type="button" onclick="bukaModalHapusPenjualan({{ $jual->id_penjualan }}, '{{ \Carbon\Carbon::parse($jual->tanggal_jual)->isoFormat('D MMM Y') }}')"
                                                class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 font-bold text-[11px] transition-colors flex items-center gap-1">
                                                <i class="fa-solid fa-trash text-[10px]"></i> Hapus
                                            </button>
                                        </div>
                                    @else
                                        <a href="{{ route('login') }}" class="text-[11px] text-primary font-bold hover:underline">Masuk</a>
                                    @endauth
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Modal Ubah Penjualan -->
<div id="modal-edit-penjualan" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <h3 class="text-sm font-bold text-slate-900">Ubah Catatan Penjualan</h3>
            <button onclick="tutupModalEditPenjualan()" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="form-edit-penjualan" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-3.5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Penjualan</label>
                    <input type="date" id="edit-jual-tanggal" name="tanggal_jual" required
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Getah (Kg)</label>
                    <input type="number" step="0.01" min="0.01" id="edit-jual-kg" name="jumlah_kg" required
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Harga per Kg (Rp)</label>
                    <input type="number" step="100" min="100" id="edit-jual-harga" name="harga_per_kg" required
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Pembeli</label>
                    <input type="text" id="edit-jual-pembeli" name="nama_pembeli"
                        class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs sm:text-sm">
                </div>
            </div>

            <div class="mt-5 pt-3 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" onclick="tutupModalEditPenjualan()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-600 font-bold text-xs">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-teal-700 text-white font-bold text-xs hover:bg-teal-800">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Hapus Penjualan -->
<div id="modal-hapus-penjualan" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-2xl border border-slate-100">
        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-3 text-xl">
            <i class="fa-solid fa-trash-can"></i>
        </div>
        <h3 class="text-base font-bold text-slate-900 mb-1">Pindahkan ke Sampah?</h3>
        <p class="text-xs text-slate-500 mb-5 leading-relaxed">
            Data penjualan tanggal <strong id="hapus-jual-tanggal"></strong> akan dipindahkan ke Sampah dan masih dapat dipulihkan selama 30 hari.
        </p>

        <form id="form-hapus-penjualan" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex items-center gap-3">
                <button type="button" onclick="tutupModalHapusPenjualan()" class="flex-1 py-2.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-xs shadow-sm transition-colors">
                    Batal
                </button>
                <button type="submit" class="flex-1 py-2.5 rounded-xl border border-rose-300 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white font-bold text-xs transition-colors">
                    Pindahkan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Sampah & Pemulihan Data (Sesuai Figma P13-K4-Pemulihan-Sampah) -->
<div id="modal-sampah-penjualan" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100 max-h-[88vh] overflow-y-auto">
        <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100 mb-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold mb-1.5">
                    <i class="fa-solid fa-trash-arrow-up"></i>
                    <span>Sampah &amp; Pemulihan</span>
                </span>
                <h3 class="text-base font-extrabold text-slate-900">Catatan Terhapus (Tersimpan 30 Hari)</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">Pulihkan catatan penjualan yang tidak sengaja terhapus kembali ke daftar riwayat.</p>
            </div>
            <button type="button" onclick="tutupModalSampah()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        @if(($sampahPenjualan ?? collect())->isEmpty())
            <div class="py-10 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-box-open text-3xl mb-2 text-slate-300 block"></i>
                Sampah bersih. Tidak ada catatan penjualan yang dihapus.
            </div>
        @else
            <div class="space-y-2.5">
                @foreach($sampahPenjualan as $item)
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900">
                                {{ \Carbon\Carbon::parse($item->tanggal_jual)->locale('id')->isoFormat('D MMMM Y') }} &mdash; {{ number_format($item->jumlah_kg, 1, ',', '.') }} Kg
                            </p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Rp {{ number_format($item->total, 0, ',', '.') }} &bull; Dihapus {{ $item->deleted_at?->locale('id')->diffForHumans() }}
                            </p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <form action="{{ route('harga-getah.restore-penjualan', $item->id_penjualan) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-[11px] transition-colors">
                                    Pulihkan
                                </button>
                            </form>
                            <form action="{{ route('harga-getah.force-destroy-penjualan', $item->id_penjualan) }}" method="POST" onsubmit="return confirm('Hapus catatan ini secara permanen? Tindakan ini tidak dapat dibatalkan.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 font-bold text-[11px] transition-colors">
                                    Hapus Permanen
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-5 pt-3 border-t border-slate-100 flex justify-end">
            <button type="button" onclick="tutupModalSampah()" class="px-4 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-bold text-xs">
                Tutup
            </button>
        </div>
    </div>
</div>

@if(session('undo_penjualan_id'))
    <!-- Snackbar Undo Risiko Rendah (Sesuai Figma P13-K3-Undo-Risiko-Rendah) -->
    <div id="snackbar-undo" class="fixed bottom-20 lg:bottom-6 left-1/2 -translate-x-1/2 z-50 bg-slate-900 text-white px-4 py-3 rounded-2xl shadow-2xl border border-white/10 flex items-center gap-4 max-w-[92vw]">
        <span class="text-xs font-medium">
            Catatan {{ session('undo_penjualan_label') }} dipindahkan ke Sampah.
        </span>
        <form action="{{ route('harga-getah.restore-penjualan', session('undo_penjualan_id')) }}" method="POST" class="shrink-0">
            @csrf
            <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#A1B307] hover:bg-[#b5c70b] text-slate-950 font-extrabold text-xs transition-colors">
                Batalkan
            </button>
        </form>
    </div>
@endif

<script>
    function bukaModalSampah() {
        document.getElementById('modal-sampah-penjualan')?.classList.remove('hidden');
    }
    function tutupModalSampah() {
        document.getElementById('modal-sampah-penjualan')?.classList.add('hidden');
    }
    function bukaModalEditPenjualan(id, tanggal, jumlahKg, harga, pembeli) {
        document.getElementById('form-edit-penjualan').action = '/harga-getah/penjualan/' + id;
        document.getElementById('edit-jual-tanggal').value = tanggal;
        document.getElementById('edit-jual-kg').value = jumlahKg;
        document.getElementById('edit-jual-harga').value = harga;
        document.getElementById('edit-jual-pembeli').value = pembeli;
        document.getElementById('modal-edit-penjualan').classList.remove('hidden');
    }
    function tutupModalEditPenjualan() {
        document.getElementById('modal-edit-penjualan').classList.add('hidden');
    }

    function bukaModalHapusPenjualan(id, tanggalLabel) {
        document.getElementById('form-hapus-penjualan').action = '/harga-getah/penjualan/' + id;
        document.getElementById('hapus-jual-tanggal').textContent = tanggalLabel;
        document.getElementById('modal-hapus-penjualan').classList.remove('hidden');
    }
    function tutupModalHapusPenjualan() {
        document.getElementById('modal-hapus-penjualan').classList.add('hidden');
    }
</script>
@endsection