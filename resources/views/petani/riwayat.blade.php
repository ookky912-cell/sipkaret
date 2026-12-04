@extends(Auth::check() ? 'layouts.dashboard' : 'layouts.public')

@section('title', 'Riwayat Sadapan & Penjualan')
@section('header_title', 'Riwayat Hasil Sadapan & Penjualan')

@section('subcontent')
<div class="{{ Auth::check() ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 py-8' }} space-y-6">
    <!-- Header Halaman -->
    <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-teal-50 text-teal-800 text-xs font-bold border border-teal-200 mb-1.5">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span>Catatan Sadapan &amp; Penjualan</span>
        </div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Riwayat Sadapan &amp; Penjualan</h2>
        <p class="text-xs sm:text-sm text-slate-600 mt-1">Lihat semua catatan timbangan getah harian dan riwayat penjualan karet Anda.</p>
    </div>

    <!-- Filter Periode (Bulan & Tahun) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5">
        <form action="{{ route('riwayat') }}" method="GET" class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-filter text-primary text-sm"></i>
                <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Pilih Bulan &amp; Tahun:</span>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Dropdown Bulan -->
                <div class="relative">
                    <select name="bulan" class="appearance-none pl-3.5 pr-8 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs sm:text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
                        <option value="">Semua Bulan</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ sprintf('%02d', $m) }}" {{ ($filterBulan ?? '') == sprintf('%02d', $m) ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null, $m, 1)->locale('id')->isoFormat('MMMM') }}
                            </option>
                        @endfor
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs pointer-events-none"></i>
                </div>

                <!-- Dropdown Tahun -->
                <div class="relative">
                    <select name="tahun" class="appearance-none pl-3.5 pr-8 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-xs sm:text-sm font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
                        <option value="">Semua Tahun</option>
                        @foreach(range(date('Y') - 2, date('Y') + 1) as $yr)
                            <option value="{{ $yr }}" {{ (string) ($filterTahun ?? '') === (string) $yr ? 'selected' : '' }}>
                                Tahun {{ $yr }}
                            </option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs pointer-events-none"></i>
                </div>

                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs sm:text-sm transition-colors flex items-center gap-1.5 shadow-xs">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Tampilkan</span>
                </button>

                @if(!empty($filterBulan) || !empty($filterTahun))
                    <a href="{{ route('riwayat') }}" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition-colors">
                        Ulang
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- 4 Kartu KPI Ringkasan Akumulasi -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Getah -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-lg flex-shrink-0">
                <i class="fa-solid fa-scale-balanced"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block">Total Getah</span>
                <div class="text-lg sm:text-xl font-extrabold text-slate-900 truncate mt-0.5">
                    {{ number_format($totalKg, 1, ',', '.') }} <span class="text-xs font-bold text-slate-600">Kg</span>
                </div>
            </div>
        </div>

        <!-- Hari Sadap -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block">Hari Sadap</span>
                <div class="text-lg sm:text-xl font-extrabold text-emerald-700 truncate mt-0.5">
                    {{ $hariMenyadap }} <span class="text-xs font-bold text-slate-600">Hari</span>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block">Total Pendapatan</span>
                <div class="text-lg sm:text-xl font-extrabold text-teal-800 truncate mt-0.5">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <!-- Rata-rata per Sadap -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fa-solid fa-chart-line"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs text-slate-600 font-bold block">Rata-rata/Sadap</span>
                <div class="text-lg sm:text-xl font-extrabold text-slate-900 truncate mt-0.5">
                    {{ number_format($rataRata, 1, ',', '.') }} <span class="text-xs font-bold text-slate-600">Kg</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Flash Message Notifikasi -->
    @if(session('success'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-circle-check text-base text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Tabel Riwayat Transaksi Penjualan Getah Karet -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Riwayat Penjualan Getah</h3>
                    <p class="text-xs text-slate-600 mt-0.5">Catatan penjualan getah karet kepada pembeli</p>
                </div>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-teal-50 text-teal-800">
                    {{ $daftarPenjualan->count() }} Transaksi Terjual
                </span>
                @auth
                    <button type="button" onclick="bukaModalSampah()"
                        class="text-xs font-bold px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-trash-arrow-up text-xs text-primary"></i>
                        <span>Sampah ({{ ($sampahPenjualan ?? collect())->count() }})</span>
                    </button>
                @endauth
            </div>
        </div>

        @if($daftarPenjualan->isEmpty())
            <div class="p-12 text-center text-slate-600 text-sm">
                <i class="fa-solid fa-receipt text-4xl mb-3 text-slate-300 block"></i>
                Belum ada catatan penjualan untuk periode ini.
            </div>
        @else
            <!-- Mobile View: Card List Transaksi Penjualan untuk HP -->
            <div class="sm:hidden divide-y-2 divide-slate-200">
                @foreach($daftarPenjualan as $jual)
                    <div class="p-4 space-y-2.5 hover:bg-slate-50/60 transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <span class="text-sm font-bold text-slate-900 block leading-tight">
                                    {{ \Carbon\Carbon::parse($jual->tanggal_jual)->locale('id')->isoFormat('dddd, D MMMM Y') }}
                                </span>
                                <span class="text-xs text-slate-600 block mt-0.5">
                                    Pembeli: <strong class="text-slate-800">{{ $jual->nama_pembeli ?: 'Pembeli Lokal' }}</strong>
                                </span>
                            </div>
                            <span class="text-sm font-black text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-100 shrink-0">
                                Rp {{ number_format($jual->total, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-xs text-slate-600 bg-slate-50/80 px-3 py-2 rounded-xl">
                            <span>Berat: <strong>{{ number_format($jual->jumlah_kg, 1, ',', '.') }} Kg</strong></span>
                            <span>Harga: <strong>Rp {{ number_format($jual->harga_per_kg, 0, ',', '.') }}/Kg</strong></span>
                        </div>

                        @auth
                            <div class="flex items-center justify-end gap-2 pt-1 border-t border-slate-100/80">
                                <button type="button" onclick="bukaModalEditPenjualan({{ $jual->id_penjualan }}, '{{ $jual->tanggal_jual }}', {{ $jual->jumlah_kg }}, {{ $jual->harga_per_kg }}, '{{ addslashes($jual->nama_pembeli ?? '') }}')"
                                    class="px-3 py-1.5 rounded-xl bg-teal-50 text-teal-800 hover:bg-teal-100 font-bold text-xs transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i> Ubah
                                </button>
                                <button type="button" onclick="bukaModalHapusPenjualan({{ $jual->id_penjualan }}, '{{ \Carbon\Carbon::parse($jual->tanggal_jual)->isoFormat('D MMM Y') }}')"
                                    class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-700 hover:bg-rose-100 font-bold text-xs transition-colors flex items-center gap-1.5">
                                    <i class="fa-solid fa-trash text-xs"></i> Hapus
                                </button>
                            </div>
                        @endauth
                    </div>
                @endforeach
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