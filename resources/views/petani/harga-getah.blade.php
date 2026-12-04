@extends('layouts.dashboard')

@section('title', 'Harga Getah Karet')
@section('header_title', 'Informasi Harga Getah')

@section('subcontent')
<div class="space-y-4" x-data="{ selectedBuyer: null, selectedRegion: null }" @keydown.escape.window="selectedBuyer = null; selectedRegion = null">
    <!-- Header Ringkas 1 Baris -->
    <div class="flex items-center justify-between gap-2">
        <div class="min-w-0">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight truncate">Harga Getah Karet</h2>
            <p class="text-xs text-slate-500 truncate">Bandingkan harga beli pembeli &amp; median petani per daerah</p>
        </div>
        <a href="{{ route('chat.index') }}" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs font-bold shadow-xs transition-colors">
            <i class="fa-solid fa-comments text-[11px]"></i>
            <span>Chat</span>
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Ringkasan Harga Jual Terakhir Saya (Kompak 1 Kartu Fokus Harga) -->
    <div class="bg-gradient-to-br from-emerald-50 to-teal-50/80 p-4 rounded-2xl border border-emerald-200/80 shadow-2xs space-y-2">
        <div class="flex items-center justify-between gap-3">
            <div class="min-w-0">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-emerald-800">Harga Jual Terakhir Saya</span>
                @if($penjualanTerakhir)
                    <div class="flex items-baseline gap-1 mt-0.5">
                        <span class="text-xl sm:text-2xl font-extrabold text-primary">
                            Rp {{ number_format($penjualanTerakhir->harga_per_kg, 0, ',', '.') }}
                        </span>
                        <span class="text-xs font-bold text-slate-500">/ Kg</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-0.5 truncate">
                        Pembeli: <strong>{{ $penjualanTerakhir->nama_pembeli ?: 'Pembeli Lokal' }}</strong> &bull; {{ \Carbon\Carbon::parse($penjualanTerakhir->tanggal_jual)->isoFormat('D MMM Y') }}
                    </p>
                @else
                    <div class="text-lg font-extrabold text-slate-500 mt-0.5">Belum Ada</div>
                    <p class="text-xs text-slate-500 mt-0.5">Belum ada transaksi penjualan yang tercatat pada akun Anda.</p>
                @endif
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm shrink-0 shadow-2xs">
                <i class="fa-solid fa-tag"></i>
            </div>
        </div>

        <div class="pt-2 border-t border-emerald-200/70 text-xs">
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
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-600">Pilih kabupaten di Akun agar harga Anda dibandingkan dengan daerah sekitar.</span>
                    <a href="{{ route('akun') }}" class="text-primary font-bold hover:underline shrink-0">Atur &rarr;</a>
                </div>
            @else
                <span class="text-emerald-700 font-medium">Referensi pribadi akun Anda</span>
            @endif
        </div>
    </div>

    <!-- BAGIAN 1: HARGA BELI DARI PEMBELI PER DAERAH (List Ringkas + Klik / Titik 3) -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 truncate">Harga Beli dari Pembeli per Daerah</h3>
                <p class="text-[11px] sm:text-xs text-slate-500 truncate">Harga aktif yang dipasang langsung oleh pembeli terdaftar</p>
            </div>
            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-primary shrink-0">
                {{ ($hargaPembeliAktif ?? collect())->count() }} aktif
            </span>
        </div>

        @if(($hargaPembeliAktif ?? collect())->isEmpty())
            <div class="p-6 text-center text-slate-500 text-xs sm:text-sm">
                Belum ada pembeli yang memasang harga beli aktif saat ini.
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($hargaPembeliAktif as $pembeli)
                    @php
                        $buyerDetail = [
                            'id' => (int) $pembeli->id_user,
                            'nama_usaha' => $pembeli->displayName(),
                            'nama_lengkap' => (string) $pembeli->nama_lengkap,
                            'kabupaten' => $pembeli->kabupaten ?: 'Riau',
                            'alamat_lapak' => (string) ($pembeli->alamat_lapak ?? ''),
                            'catatan' => (string) ($pembeli->catatan_pembelian ?? ''),
                            'harga_label' => 'Rp '.number_format((float) $pembeli->harga_beli_per_kg, 0, ',', '.').'/Kg',
                        ];
                    @endphp
                    <div class="flex items-center justify-between gap-2.5 px-3.5 py-2.5 hover:bg-slate-50/80 transition-colors">
                        <button type="button"
                            data-buyer="{{ json_encode($buyerDetail, JSON_UNESCAPED_UNICODE) }}"
                            @click="selectedBuyer = JSON.parse($el.dataset.buyer)"
                            class="flex-1 min-w-0 flex items-center gap-2.5 text-left focus:outline-none group">
                            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-xs shrink-0">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-slate-900 truncate group-hover:text-primary transition-colors">{{ $pembeli->displayName() }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $pembeli->kabupaten ?: 'Riau' }} &bull; {{ $pembeli->nama_lengkap }}</p>
                            </div>
                        </button>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <span class="text-sm font-extrabold text-primary pr-1">
                                Rp {{ number_format((float) $pembeli->harga_beli_per_kg, 0, ',', '.') }}<span class="text-[10px] font-semibold text-slate-400">/Kg</span>
                            </span>
                            <form action="{{ route('chat.start') }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="target_user_id" value="{{ $pembeli->id_user }}">
                                <button type="submit" class="w-8 h-8 rounded-xl bg-emerald-50 hover:bg-[#144842] text-[#144842] hover:text-white border border-emerald-200/80 flex items-center justify-center transition-colors" title="Chat Pembeli" aria-label="Chat {{ $pembeli->displayName() }}">
                                    <i class="fa-solid fa-comments text-xs"></i>
                                </button>
                            </form>
                            <button type="button"
                                data-buyer="{{ json_encode($buyerDetail, JSON_UNESCAPED_UNICODE) }}"
                                @click="selectedBuyer = JSON.parse($el.dataset.buyer)"
                                class="w-8 h-8 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 flex items-center justify-center transition-colors"
                                title="Detail pembeli" aria-label="Detail {{ $pembeli->displayName() }}">
                                <i class="fa-solid fa-ellipsis-vertical text-sm"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- BAGIAN 2: HARGA GETAH DARI LAPORAN PETANI PER DAERAH -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="p-3.5 sm:p-4 border-b border-slate-100 space-y-2.5">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Harga Getah dari Laporan Petani per Daerah</h3>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Median penjualan nyata petani dalam {{ $periodeHari }} hari terakhir</p>
            </div>

            <!-- Bar Pencarian 1 Baris -->
            <div class="flex items-center gap-2">
                <div class="relative flex-1 min-w-0">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                    <input type="text" id="cari-wilayah" oninput="filterTabelHarga()" placeholder="Cari kabupaten/provinsi..."
                        class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/40">
                </div>
                <select id="filter-pulau" onchange="filterTabelHarga()" aria-label="Filter Pulau"
                    class="shrink-0 pl-3 pr-7 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary cursor-pointer">
                    <option value="">Semua Pulau</option>
                    <option value="Sumatera">Sumatera</option>
                    <option value="Kalimantan">Kalimantan</option>
                </select>
            </div>
        </div>

        @if($statistikDaerah->isEmpty())
            <div class="p-8 text-center text-slate-500 space-y-1.5">
                <i class="fa-solid fa-chart-simple text-2xl text-slate-300"></i>
                <p class="font-bold text-slate-700 text-sm">Belum ada laporan harga daerah dalam {{ $periodeHari }} hari terakhir</p>
                <p class="text-xs text-slate-500 max-w-md mx-auto">Harga tengah daerah akan tampil otomatis dari transaksi penjualan petani di tiap kabupaten.</p>
            </div>
        @else
            <!-- Tampilan Mobile: List Ramping + Klik / Titik 3 Detail (Tanpa Scroll Kanan-Kiri) -->
            <div class="md:hidden divide-y divide-slate-100" id="list-harga-mobile">
                @foreach($statistikDaerah as $hargaWilayah)
                    @php
                        $isDaerahUser = ! empty($user?->kabupaten) && $user->kabupaten === $hargaWilayah['kabupaten'];
                        $rentangLabel = $hargaWilayah['harga_min'] === $hargaWilayah['harga_max']
                            ? 'Rp '.number_format($hargaWilayah['harga_min'], 0, ',', '.')
                            : 'Rp '.number_format($hargaWilayah['harga_min'], 0, ',', '.').' – Rp '.number_format($hargaWilayah['harga_max'], 0, ',', '.');
                        $regionDetail = [
                            'kabupaten' => $hargaWilayah['kabupaten'],
                            'provinsi' => $hargaWilayah['provinsi'],
                            'median' => 'Rp '.number_format($hargaWilayah['median'], 0, ',', '.').'/Kg',
                            'rentang' => $rentangLabel,
                            'laporan' => $hargaWilayah['jumlah_laporan'].' transaksi dari '.$hargaWilayah['jumlah_petani'].' petani',
                            'tanggal' => \Carbon\Carbon::parse($hargaWilayah['tanggal_terakhir'])->locale('id')->isoFormat('D MMMM Y'),
                            'tren' => $hargaWilayah['tren'],
                        ];
                    @endphp
                    <div class="baris-harga-mobile flex items-center justify-between gap-2 px-3.5 py-2.5 {{ $isDaerahUser ? 'bg-emerald-50/40' : '' }}"
                        data-wilayah="{{ strtolower($hargaWilayah['kabupaten'].' '.$hargaWilayah['provinsi']) }}"
                        data-pulau="{{ $hargaWilayah['pulau'] }}">
                        <button type="button"
                            data-region="{{ json_encode($regionDetail, JSON_UNESCAPED_UNICODE) }}"
                            @click="selectedRegion = JSON.parse($el.dataset.region)"
                            class="flex-1 min-w-0 text-left focus:outline-none">
                            <div class="flex items-center gap-1.5">
                                <span class="text-sm font-bold text-slate-900 truncate">{{ $hargaWilayah['kabupaten'] }}</span>
                                @if($isDaerahUser)
                                    <span class="px-1.5 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-bold shrink-0">Anda</span>
                                @endif
                            </div>
                            <span class="text-xs text-slate-500 block truncate">{{ $hargaWilayah['provinsi'] }} &bull; {{ $hargaWilayah['jumlah_laporan'] }} laporan</span>
                        </button>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <div class="text-right">
                                <span class="block text-sm font-extrabold text-emerald-800">Rp {{ number_format($hargaWilayah['median'], 0, ',', '.') }}</span>
                                <span class="text-[10px] font-bold {{ $hargaWilayah['tren'] === 'naik' ? 'text-emerald-700' : ($hargaWilayah['tren'] === 'turun' ? 'text-rose-600' : 'text-slate-500') }}">
                                    {{ $hargaWilayah['tren'] === 'naik' ? 'Naik' : ($hargaWilayah['tren'] === 'turun' ? 'Turun' : 'Stabil') }}
                                </span>
                            </div>
                            <button type="button"
                                data-region="{{ json_encode($regionDetail, JSON_UNESCAPED_UNICODE) }}"
                                @click="selectedRegion = JSON.parse($el.dataset.region)"
                                class="w-8 h-8 rounded-xl text-slate-500 hover:bg-slate-100 flex items-center justify-center"
                                aria-label="Detail {{ $hargaWilayah['kabupaten'] }}">
                                <i class="fa-solid fa-ellipsis-vertical text-sm"></i>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Tampilan Desktop: Tabel Ringkas -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm text-slate-700" id="tabel-harga-nasional">
                    <thead class="bg-slate-50 text-xs font-bold text-slate-600 uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-3">Kabupaten / Provinsi</th>
                            <th class="px-4 py-3">Median</th>
                            <th class="px-4 py-3">Rentang Harga</th>
                            <th class="px-4 py-3">Laporan</th>
                            <th class="px-4 py-3">Terakhir</th>
                            <th class="px-4 py-3 text-center">Tren</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" id="body-tabel-harga">
                        @foreach($statistikDaerah as $hargaWilayah)
                            @php
                                $isDaerahUser = ! empty($user?->kabupaten) && $user->kabupaten === $hargaWilayah['kabupaten'];
                            @endphp
                            <tr class="baris-harga hover:bg-slate-50/70 transition-colors {{ $isDaerahUser ? 'bg-emerald-50/40' : '' }}"
                                data-wilayah="{{ strtolower($hargaWilayah['kabupaten'].' '.$hargaWilayah['provinsi']) }}"
                                data-pulau="{{ $hargaWilayah['pulau'] }}">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-bold text-slate-900">{{ $hargaWilayah['kabupaten'] }}</span>
                                        @if($isDaerahUser)
                                            <span class="px-1.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Daerah Anda</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-500">{{ $hargaWilayah['provinsi'] }}</div>
                                </td>
                                <td class="px-4 py-3 font-extrabold text-emerald-800">
                                    Rp {{ number_format($hargaWilayah['median'], 0, ',', '.') }}<span class="text-[10px] font-normal text-slate-400">/Kg</span>
                                </td>
                                <td class="px-4 py-3 text-slate-600 text-xs">
                                    @if($hargaWilayah['harga_min'] === $hargaWilayah['harga_max'])
                                        Rp {{ number_format($hargaWilayah['harga_min'], 0, ',', '.') }}
                                    @else
                                        Rp {{ number_format($hargaWilayah['harga_min'], 0, ',', '.') }} &ndash; Rp {{ number_format($hargaWilayah['harga_max'], 0, ',', '.') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">
                                    <strong>{{ $hargaWilayah['jumlah_laporan'] }}</strong> ({{ $hargaWilayah['jumlah_petani'] }} petani)
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($hargaWilayah['tanggal_terakhir'])->locale('id')->isoFormat('D MMM Y') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($hargaWilayah['tren'] === 'naik')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-bold"><i class="fa-solid fa-arrow-trend-up"></i> Naik</span>
                                    @elseif($hargaWilayah['tren'] === 'turun')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-100 text-rose-800 text-[10px] font-bold"><i class="fa-solid fa-arrow-trend-down"></i> Turun</span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold"><i class="fa-solid fa-minus"></i> Stabil</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between gap-2">
            <span class="truncate">Batas wajar otomatis Rp 5.000&ndash;Rp 25.000/Kg</span>
            <span class="font-bold text-slate-700 shrink-0" id="total-baris-terlihat">{{ $statistikDaerah->count() }} Daerah</span>
        </div>
    </div>

    <!-- Modal Detail Pembeli -->
    <div x-show="selectedBuyer !== null" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-end sm:items-center justify-center p-0 sm:p-4" @click.self="selectedBuyer = null">
        <div x-show="selectedBuyer !== null" class="w-full sm:max-w-md bg-white rounded-t-3xl sm:rounded-3xl border border-slate-200 shadow-2xl p-5 space-y-3.5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base font-extrabold text-slate-900 truncate" x-text="selectedBuyer?.nama_usaha"></h3>
                    <p class="text-xs text-slate-500 truncate" x-text="selectedBuyer?.nama_lengkap"></p>
                </div>
                <button type="button" @click="selectedBuyer = null" class="w-8 h-8 rounded-full text-slate-400 hover:bg-slate-100 flex items-center justify-center" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-900">Harga Beli Aktif</span>
                <span class="text-lg font-extrabold text-primary" x-text="selectedBuyer?.harga_label"></span>
            </div>
            <div class="text-xs text-slate-600 space-y-1.5">
                <p><i class="fa-solid fa-location-dot text-primary mr-1.5"></i><strong class="text-slate-800" x-text="selectedBuyer?.kabupaten"></strong><span x-show="selectedBuyer?.alamat_lapak"> &bull; <span x-text="selectedBuyer?.alamat_lapak"></span></span></p>
                <p x-show="selectedBuyer?.catatan"><i class="fa-solid fa-circle-info text-slate-400 mr-1.5"></i><span x-text="selectedBuyer?.catatan"></span></p>
            </div>
            <div class="pt-2 border-t border-slate-100 flex items-center gap-2">
                <form action="{{ route('chat.start') }}" method="POST" class="flex-1">
                    @csrf
                    <input type="hidden" name="target_user_id" :value="selectedBuyer?.id">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs font-bold inline-flex items-center justify-center gap-2">
                        <i class="fa-solid fa-comments"></i>
                        <span>Chat Pembeli</span>
                    </button>
                </form>
                <button type="button" @click="selectedBuyer = null" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Detail Daerah (Mobile) -->
    <div x-show="selectedRegion !== null" x-cloak class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] flex items-end sm:items-center justify-center p-0 sm:p-4" @click.self="selectedRegion = null">
        <div x-show="selectedRegion !== null" class="w-full sm:max-w-md bg-white rounded-t-3xl sm:rounded-3xl border border-slate-200 shadow-2xl p-5 space-y-3.5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-base font-extrabold text-slate-900 truncate" x-text="selectedRegion?.kabupaten"></h3>
                    <p class="text-xs text-slate-500" x-text="selectedRegion?.provinsi"></p>
                </div>
                <button type="button" @click="selectedRegion = null" class="w-8 h-8 rounded-full text-slate-400 hover:bg-slate-100 flex items-center justify-center" aria-label="Tutup">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-900">Harga Tengah (Median)</span>
                <span class="text-lg font-extrabold text-primary" x-text="selectedRegion?.median"></span>
            </div>
            <div class="text-xs text-slate-700 space-y-1.5">
                <p><span class="text-slate-500">Rentang Harga:</span> <strong x-text="selectedRegion?.rentang"></strong></p>
                <p><span class="text-slate-500">Jumlah Laporan:</span> <strong x-text="selectedRegion?.laporan"></strong></p>
                <p><span class="text-slate-500">Laporan Terakhir:</span> <strong x-text="selectedRegion?.tanggal"></strong></p>
            </div>
            <div class="pt-2 border-t border-slate-100 flex justify-end">
                <button type="button" @click="selectedRegion = null" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function filterTabelHarga() {
        const query = (document.getElementById('cari-wilayah')?.value || '').toLowerCase();
        const pulau = document.getElementById('filter-pulau')?.value || '';
        let visibleDesktop = 0;
        let visibleMobile = 0;

        document.querySelectorAll('#body-tabel-harga .baris-harga').forEach(row => {
            const match = (!query || (row.getAttribute('data-wilayah') || '').includes(query))
                && (!pulau || (row.getAttribute('data-pulau') || '') === pulau);
            row.style.display = match ? '' : 'none';
            if (match) visibleDesktop++;
        });

        document.querySelectorAll('#list-harga-mobile .baris-harga-mobile').forEach(row => {
            const match = (!query || (row.getAttribute('data-wilayah') || '').includes(query))
                && (!pulau || (row.getAttribute('data-pulau') || '') === pulau);
            row.style.display = match ? '' : 'none';
            if (match) visibleMobile++;
        });

        const totalEl = document.getElementById('total-baris-terlihat');
        if (totalEl) {
            const count = document.querySelectorAll('#body-tabel-harga .baris-harga').length > 0 ? visibleDesktop : visibleMobile;
            totalEl.textContent = count + ' Daerah';
        }
    }
</script>
@endsection
