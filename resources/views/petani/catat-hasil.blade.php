@extends(Auth::check() ? 'layouts.dashboard' : 'layouts.public')

@section('title', 'Catat Hasil Sadapan')
@section('header_title', 'Catat Hasil Sadapan Getah Karet')

@section('subcontent')
<div class="{{ Auth::check() ? '' : 'max-w-7xl mx-auto px-4 sm:px-6 py-8' }} space-y-6">
    <!-- Header Halaman -->
    <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200 mb-1.5">
            <i class="fa-solid fa-scale-balanced text-accent"></i>
            <span>Formulir Timbangan Harian</span>
        </div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Catat Hasil Sadapan Getah Karet</h2>
        <p class="text-xs sm:text-sm text-slate-600 mt-1">Catat berat timbangan getah harian dan hitung perkiraan pendapatan secara otomatis.</p>
    </div>

    <!-- 3 Kartu Ringkasan Informasi Terkini -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- 1. Harga Acuan Hari Ini -->
        <div class="bg-gradient-to-br from-emerald-50 to-teal-50 p-4 sm:p-5 rounded-2xl border border-emerald-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-xl flex-shrink-0 shadow-sm">
                <i class="fa-solid fa-tag"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs text-slate-700 font-bold block">Harga Beli Terkini</span>
                @if($hargaTerkini)
                    <div class="text-xl font-extrabold text-primary truncate mt-0.5">
                        Rp {{ number_format($hargaTerkini->harga_per_kg, 0, ',', '.') }}
                        <span class="text-xs font-bold text-slate-600">/Kg</span>
                    </div>
                    <span class="text-xs text-slate-600 truncate block">Sumber: {{ $hargaTerkini->sumber_harga ?: 'Pembeli Terdaftar' }}</span>
                @else
                    <div class="text-lg font-extrabold text-slate-600 truncate mt-0.5">
                        Belum Ada
                    </div>
                    <span class="text-xs text-slate-600 truncate block">Masukkan sesuai harga jual Anda</span>
                @endif
            </div>
        </div>

        <!-- 2. Status Sadapan Hari Ini -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl {{ $sadapanHariIni ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }} flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid {{ $sadapanHariIni ? 'fa-calendar-check' : 'fa-hourglass-half' }}"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs text-slate-700 font-bold block">Sadapan Hari Ini</span>
                <div class="text-xl font-extrabold {{ $sadapanHariIni ? 'text-emerald-700' : 'text-slate-800' }} truncate mt-0.5">
                    @if($sadapanHariIni)
                        {{ number_format($sadapanHariIni->jumlah_kg, 1, ',', '.') }} <span class="text-xs font-bold text-slate-600">Kg</span>
                    @else
                        Belum Dicatat
                    @endif
                </div>
                <span class="text-xs text-slate-600 truncate block">
                    {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }}
                </span>
            </div>
        </div>

        <!-- 3. Rekomendasi Waktu Sadap -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-xl flex-shrink-0">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="min-w-0">
                <span class="text-xs text-slate-700 font-bold block">Waktu Sadap Terbaik</span>
                <div class="text-xl font-extrabold text-slate-900 truncate mt-0.5">
                    07.00 - 11.30
                </div>
                <a href="{{ route('cuaca') }}" class="text-xs text-primary font-bold hover:underline truncate block">
                    Cek Prakiraan Cuaca &rarr;
                </a>
            </div>
        </div>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-circle-check text-base text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('warning'))
        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold flex items-center gap-2 shadow-xs">
            <i class="fa-solid fa-circle-exclamation text-base text-amber-600"></i>
            <span>{{ session('warning') }}</span>
        </div>
    @endif

    <!-- Banner Pemulihan Draf Formulir Otomatis (Sesuai Figma P13-K4-Error-Sesi-Simpan) -->
    <div id="banner-draf-pulih" class="hidden p-3.5 rounded-2xl bg-teal-50 border border-teal-200 text-teal-900 text-xs font-semibold flex items-center justify-between gap-3 shadow-xs">
        <div class="flex items-center gap-2.5">
            <i class="fa-solid fa-floppy-disk text-base text-primary"></i>
            <span>Draf catatan sadapan Anda sebelumnya dipulihkan otomatis agar data tidak hilang.</span>
        </div>
        <button type="button" onclick="bersihkanDrafCatatHasil()" class="px-3 py-1 rounded-xl bg-white hover:bg-teal-100 text-teal-800 border border-teal-200 text-[11px] font-bold shrink-0 transition-colors">
            Hapus Draf
        </button>
    </div>

    <!-- Formulir Catat Hasil Sadapan & Pendapatan Otomatis -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-primary text-white flex items-center justify-center text-base shadow-xs">
                    <i class="fa-solid fa-pen-to-square text-accent"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Formulir Input Timbangan & Transaksi</h3>
                    <p class="text-xs text-slate-500">Isi data hasil getah karet dan harga untuk menghitung pendapatan secara instan</p>
                </div>
            </div>
            <span class="hidden sm:inline-flex px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold">
                Kalkulasi Otomatis
            </span>
        </div>

        <form action="{{ route('catat-hasil.simpan') }}" method="POST" onsubmit="return konfirmasiSimpan(event)">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <!-- 1. Tanggal Sadapan -->
                <div>
                    <label for="tanggal" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Tanggal Sadapan <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-calendar text-xs"></i>
                        </span>
                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                            class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                    </div>
                    @error('tanggal')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 2. Jumlah Getah (Kg) -->
                <div>
                    <label for="jumlah_kg" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Jumlah Getah (Kg) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-scale-balanced text-xs"></i>
                        </span>
                        <input type="number" step="0.01" min="0" id="jumlah_kg" name="jumlah_kg" value="{{ old('jumlah_kg') }}" required
                            placeholder="Contoh: 15.5 (isi 0 jika hujan)" oninput="hitungPendapatanOtomatis()"
                            class="w-full pl-9 pr-12 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                            Kg
                        </span>
                    </div>
                    <span class="text-xs text-slate-600 mt-1 block">Berat basah atau kering getah karet</span>
                    @error('jumlah_kg')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 3. Harga per Kg (Opsi Kalkulasi Pendapatan) -->
                <div>
                    <label for="harga_per_kg" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Harga Getah per Kg (Rp)
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 font-bold text-xs">
                            Rp
                        </span>
                        <input type="number" step="100" min="0" id="harga_per_kg" name="harga_per_kg" value="{{ old('harga_per_kg', $hargaTerkini?->harga_per_kg) }}"
                            placeholder="Contoh: 12500" oninput="hitungPendapatanOtomatis()"
                            class="w-full pl-10 pr-3 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                    </div>
                    <span class="text-xs text-slate-600 mt-1 block">Sesuai harga beli pembeli setempat</span>
                    @error('harga_per_kg')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 4. Nama Pembeli -->
                <div>
                    <label for="nama_pembeli" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nama Pembeli <span class="text-slate-500 font-normal lowercase">(opsional)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-solid fa-user-tag text-xs"></i>
                        </span>
                        <input type="text" id="nama_pembeli" name="nama_pembeli" value="{{ old('nama_pembeli') }}"
                            placeholder="Contoh: Pak Haji Samsul / Lapak Desa"
                            class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                    </div>
                    <span class="text-xs text-slate-600 mt-1 block">Nama pembeli tempat Anda menjual getah</span>
                    @error('nama_pembeli')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 5. Catatan Tambahan (Opsional) -->
                <div>
                    <label for="catatan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Catatan Tambahan <span class="text-slate-500 font-normal lowercase">(opsional)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
                            <i class="fa-regular fa-comment-dots text-xs"></i>
                        </span>
                        <input type="text" id="catatan" name="catatan" value="{{ old('catatan') }}"
                            placeholder="Contoh: Lateks bersih, hujan rintik jam 10"
                            class="w-full pl-9 pr-3 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                    </div>
                    @error('catatan')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Kalkulator Pendapatan Otomatis (Live Interactive) -->
            <div class="mt-6 p-5 rounded-2xl bg-gradient-to-r from-emerald-50 via-teal-50 to-emerald-50 border border-emerald-200/90 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-xs">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-900">Perhitungan Pendapatan Otomatis:</span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-700">
                        <span id="label-perhitungan">0 Kg &times; Rp 0</span>
                    </p>
                </div>
                <div class="text-right">
                    <div class="text-xs text-slate-600 font-semibold uppercase tracking-wider">Total Pendapatan:</div>
                    <div id="label-total-pendapatan" class="text-2xl sm:text-3xl font-extrabold text-emerald-800">
                        Rp 0
                    </div>
                </div>
            </div>

            <!-- Submit Action -->
            <div class="mt-6 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <p class="text-xs text-slate-600 flex items-center gap-1.5">
                    <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                    Data tersimpan aman ke pembukuan dan dapat diubah atau dihapus di halaman Riwayat.
                </p>

                @auth
                    <button type="submit" class="w-full sm:w-auto px-7 py-3 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-primary/20 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk text-accent"></i>
                        <span>SIMPAN HASIL SADAPAN</span>
                    </button>
                @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-primary/20 transition-all flex items-center gap-2">
                            <i class="fa-solid fa-arrow-right-to-bracket text-accent"></i>
                            <span>Masuk Untuk Menyimpan</span>
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs uppercase tracking-wider transition-all">
                            Daftar Akun
                        </a>
                    </div>
                @endauth
            </div>
        </form>
    </div>

    <!-- Catatan Singkat Terbaru -->
    @auth
        @if($riwayatSingkat->isNotEmpty())
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-teal-600"></i>
                        <span>Catatan Sadapan Terbaru Anda</span>
                    </h4>
                    <a href="{{ route('riwayat') }}" class="text-xs font-bold text-primary hover:underline">
                        Lihat Semua Riwayat &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach($riwayatSingkat as $item)
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 flex items-center justify-between">
                            <div>
                                <span class="text-xs font-bold text-slate-900 block">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('D MMMM Y') }}
                                </span>
                                <span class="text-[11px] text-slate-500 truncate block">
                                    {{ $item->catatan ?: 'Tidak ada catatan' }}
                                </span>
                            </div>
                            <span class="text-sm font-extrabold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-100">
                                {{ number_format($item->jumlah_kg, 1, ',', '.') }} Kg
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @else
        <!-- Banner Tamu / Info Pembukuan -->
        <div class="p-6 rounded-3xl bg-emerald-900 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 text-accent text-xs font-bold">
                    <i class="fa-solid fa-leaf"></i>
                    Buku Pembukuan Digital Petani Karet
                </span>
                <h3 class="text-xl font-extrabold">Simpan & Pantau Hasil Sadapan Anda Setiap Hari</h3>
                <p class="text-xs text-emerald-100/80 max-w-xl">
                    Dengan membuat akun gratis, seluruh catatan timbangan dan riwayat penjualan getah tersimpan rapi, terlindungi dari risiko kehilangan buku fisik, dan dapat diakses kapan saja lewat smartphone.
                </p>
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-accent hover:bg-accent-hover text-slate-900 font-bold text-xs uppercase tracking-wider shadow-md transition-all">
                    Daftar Akun Gratis
                </a>
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs uppercase tracking-wider transition-all">
                    Masuk
                </a>
            </div>
        </div>
    @endauth
</div>

<!-- Modal Konfirmasi Simpan (Sesuai Figma 04c_Konfirmasi_Simpan) -->
<div id="modal-konfirmasi" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 sm:p-7 text-center shadow-2xl border border-slate-100 transform transition-all">
        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4 text-2xl shadow-xs ring-4 ring-emerald-50/60">
            <i class="fa-solid fa-floppy-disk"></i>
        </div>
        <h3 class="text-lg font-extrabold text-slate-900 tracking-tight mb-1.5">Simpan Hasil Sadapan?</h3>
        <p class="text-xs text-slate-500 mb-6 leading-relaxed">
            Pastikan data tanggal dan jumlah timbangan getah karet Anda sudah benar sebelum disimpan ke sistem.
        </p>
        <div class="flex items-center gap-3">
            <button type="button" onclick="tutupModalKonfirmasi()" class="flex-1 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-bold text-xs hover:bg-slate-50 transition-colors">
                Periksa Lagi
            </button>
            <button type="button" onclick="kirimFormulir()" class="flex-1 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs transition-colors shadow-md shadow-primary/20">
                Ya, Simpan
            </button>
        </div>
    </div>
</div>

<script>
    let formSiapKirim = false;

    function hitungPendapatanOtomatis() {
        const kgInput = document.getElementById('jumlah_kg');
        const hargaInput = document.getElementById('harga_per_kg');
        const labelPerhitungan = document.getElementById('label-perhitungan');
        const labelTotal = document.getElementById('label-total-pendapatan');

        const kg = parseFloat(kgInput.value) || 0;
        const harga = parseFloat(hargaInput.value) || 0;
        const total = kg * harga;

        labelPerhitungan.textContent = kg.toLocaleString('id-ID', {minimumFractionDigits: 1, maximumFractionDigits: 2}) + ' Kg × Rp ' + harga.toLocaleString('id-ID');
        labelTotal.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    }

    function konfirmasiSimpan(e) {
        if (formSiapKirim) {
            return true;
        }
        e.preventDefault();
        document.getElementById('modal-konfirmasi').classList.remove('hidden');
        return false;
    }

    function tutupModalKonfirmasi() {
        document.getElementById('modal-konfirmasi').classList.add('hidden');
    }

    const DRAFT_STORAGE_KEY = 'sipkaret_catat_hasil_draft_v1';
    const DRAFT_FIELDS = ['tanggal', 'jumlah_kg', 'harga_per_kg', 'nama_pembeli', 'catatan'];

    function simpanDrafCatatHasil() {
        try {
            const payload = {};
            let hasInput = false;
            DRAFT_FIELDS.forEach(function(id) {
                const el = document.getElementById(id);
                if (el) {
                    payload[id] = el.value;
                    if ((id === 'jumlah_kg' || id === 'nama_pembeli' || id === 'catatan') && el.value.trim() !== '') {
                        hasInput = true;
                    }
                }
            });
            if (hasInput) {
                localStorage.setItem(DRAFT_STORAGE_KEY, JSON.stringify(payload));
            }
        } catch (e) {}
    }

    function bersihkanDrafCatatHasil() {
        try {
            localStorage.removeItem(DRAFT_STORAGE_KEY);
        } catch (e) {}
        const banner = document.getElementById('banner-draf-pulih');
        if (banner) banner.classList.add('hidden');
    }

    function pulihkanDrafCatatHasil() {
        try {
            const raw = localStorage.getItem(DRAFT_STORAGE_KEY);
            if (!raw) return;
            const data = JSON.parse(raw);
            if (!data || typeof data !== 'object') return;
            let restored = false;
            DRAFT_FIELDS.forEach(function(id) {
                const el = document.getElementById(id);
                if (el && data[id] !== undefined && data[id] !== '' && (id !== 'tanggal' || !el.value)) {
                    if (el.value !== String(data[id])) {
                        el.value = data[id];
                        restored = true;
                    }
                }
            });
            if (restored) {
                document.getElementById('banner-draf-pulih')?.classList.remove('hidden');
            }
        } catch (e) {}
    }

    function kirimFormulir() {
        formSiapKirim = true;
        bersihkanDrafCatatHasil();
        document.querySelector('form[action="{{ route('catat-hasil.simpan') }}"]').submit();
    }

    document.addEventListener('DOMContentLoaded', function() {
        pulihkanDrafCatatHasil();
        DRAFT_FIELDS.forEach(function(id) {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', simpanDrafCatatHasil);
                el.addEventListener('change', simpanDrafCatatHasil);
            }
        });
        hitungPendapatanOtomatis();
    });
</script>
@endsection