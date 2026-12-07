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
            <span>Panduan Praktis Petani &amp; Pengepul</span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">
            <span data-typewriter="Panduan Penggunaan SIPKaret|Alur Petani &amp; Pengepul|Chat Terenkripsi E2EE">Panduan Penggunaan SIPKaret</span><span class="sip-type-cursor" aria-hidden="true"></span>
        </h1>
        <p class="text-emerald-100 text-sm sm:text-base max-w-2xl mx-auto mt-3 font-normal leading-relaxed">
            Alur singkat penggunaan SIPKaret untuk Petani Karet dan Pengepul Getah: dari mendaftar, cek cuaca kebun, catat sadapan, pasang harga lapak, hingga chat terenkripsi E2EE.
        </p>
    </div>
</section>

<!-- Konten Panduan -->
<section class="py-14 sm:py-20 bg-slate-50/50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-14">

        <!-- 1. Alur Harian Interaktif (Petani & Pengepul) -->
        <div x-data="{ peran: 'petani' }">
            <div class="text-center max-w-2xl mx-auto mb-8 space-y-2.5">
                <span class="text-xs font-black uppercase tracking-widest text-primary bg-emerald-50 border border-emerald-200/70 px-3.5 py-1 rounded-full inline-block">
                    Alur Harian
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    4 Langkah Mudah Menggunakan SIPKaret
                </h2>
                <p class="text-xs sm:text-sm text-slate-600">
                    Pilih panduan sesuai peran Anda. Dirancang ringan dan cepat lewat HP maupun komputer.
                </p>

                <!-- Switcher Peran -->
                <div class="pt-2 flex justify-center">
                    <div class="inline-flex p-1 rounded-2xl bg-white border border-slate-200 shadow-2xs">
                        <button type="button" @click="peran = 'petani'"
                            :class="peran === 'petani' ? 'bg-[#144842] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-2 transition-all">
                            <i class="fa-solid fa-seedling text-xs"></i>
                            <span>Untuk Petani</span>
                        </button>
                        <button type="button" @click="peran = 'pembeli'"
                            :class="peran === 'pembeli' ? 'bg-[#144842] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-2 transition-all">
                            <i class="fa-solid fa-store text-xs"></i>
                            <span>Untuk Pengepul</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 4 Langkah Petani -->
            <div x-show="peran === 'petani'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <span class="text-xs font-black text-primary/40">01</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Atur Profil &amp; Wilayah</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Lengkapi kabupaten kebun, luas lahan, serta foto profil di menu <strong>Pengaturan Akun</strong> agar cuaca dan harga beli sekitar tampil sesuai daerah Anda.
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
                        Buka menu <strong>Cuaca</strong>. Status <strong class="text-emerald-700">SADAP</strong> menandakan cuaca kondusif; jika <strong class="text-rose-700">TUNDA</strong>, sesuaikan dengan kondisi kebun agar lateks tidak tersapu hujan.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </div>
                        <span class="text-xs font-black text-primary/40">03</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Catat Hasil &amp; Cek Pengepul</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Input timbangan harian (kg) di <strong>Catat Hasil</strong> dengan kalkulasi otomatis, lalu bandingkan harga beli lapak aktif di <strong>Harga Getah</strong> &amp; <strong>Daftar Pengepul</strong>.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <span class="text-xs font-black text-[#A1B307]/70">04</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Chat Pengepul &amp; Arsip</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Hubungi pengepul lewat <strong>Pesan Chat (E2EE)</strong> untuk kirim tawaran getah, foto hasil panen, atau pesan suara, lalu pantau pembukuan di <strong>Riwayat</strong>.
                    </p>
                </div>
            </div>

            <!-- 4 Langkah Pengepul Getah -->
            <div x-show="peran === 'pembeli'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-tags"></i>
                        </div>
                        <span class="text-xs font-black text-primary/40">01</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Atur Harga &amp; Profil Lapak</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Masuk ke menu <strong>Harga &amp; Lapak</strong> untuk mengisi nama usaha/lapak, harga beli harian per kg, alamat lapak, serta catatan pembelian.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <span class="text-xs font-black text-[#A1B307]/70">02</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Aktifkan Status Lapak</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Aktifkan status <strong>Lapak Buka</strong> agar harga beli terbaru Anda tampil di Beranda dan Direktori Pengepul sehingga mudah ditemukan petani sekitar.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-people-group"></i>
                        </div>
                        <span class="text-xs font-black text-primary/40">03</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Lihat Daftar Petani</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Buka menu <strong>Daftar Petani</strong> untuk melihat petani karet terdaftar berdasarkan kabupaten dan langsung mulai obrolan dengan satu klik.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-11 h-11 rounded-2xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <span class="text-xs font-black text-[#A1B307]/70">04</span>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900 mb-1.5">Negosiasi via Pesan Chat</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Diskusikan kualitas getah, berat timbangan, dan jadwal antar/jemput lewat <strong>Pesan Chat (E2EE)</strong> dengan dukungan foto, dokumen, dan pesan suara.
                    </p>
                </div>
            </div>
        </div>

        <!-- 2. Penjelasan Menu Utama Dashboard -->
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-xs">
            <div class="text-center max-w-2xl mx-auto mb-8 space-y-2">
                <span class="text-xs font-black uppercase tracking-widest text-primary bg-emerald-50 border border-emerald-200/70 px-3.5 py-1 rounded-full inline-block">
                    Navigasi Aplikasi
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Fungsi Setiap Menu di Dashboard SIPKaret
                </h2>
                <p class="text-xs sm:text-sm text-slate-600">
                    Seluruh menu tersedia di sidebar kiri pada komputer dan tab bawah ergonomis pada tampilan HP.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-house"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Beranda</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Ringkasan harian 1 layar: cuaca &amp; statistik panen bagi petani, atau status lapak &amp; harga beli aktif bagi pengepul.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-cloud-sun"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Cuaca &amp; Sadap</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Prakiraan suhu, kelembapan, angin, dan peluang hujan 10 sentra karet lengkap dengan saran <strong>Sadap</strong> atau <strong>Tunda</strong>.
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
                            Formulir praktis untuk mencatat timbangan harian (kg), harga beli pengepul, serta estimasi total pendapatan otomatis.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Harga Getah &amp; Lapak</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Petani dapat membandingkan harga pengepul per kabupaten; pengepul memperbarui harga beli harian &amp; info lapak di sini.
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
                            Arsip lengkap catatan panen &amp; penjualan dengan filter bulan/tahun, rincian transaksi, serta tombol Ubah &amp; Hapus.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Daftar Pengepul / Petani</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Temukan pengepul aktif lengkap dengan harga beli &amp; alamat lapak, atau lihat direktori petani sekitar untuk mulai chat.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Pesan Chat (E2EE)</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Obrolan terenkripsi End-to-End ala WhatsApp: kirim teks/tautan, foto, file, pesan suara, kartu tawaran, serta status <strong>Online</strong>.
                        </p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70 flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-base shrink-0">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Akun &amp; Keamanan</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Ganti foto profil galeri, perbarui data wilayah, aktifkan Verifikasi 2 Langkah (2FA), Kunci HP/PC, serta notifikasi HP.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Tips Cepat Fitur Chat ala WhatsApp & Aplikasi HP (PWA) -->
        <div>
            <div class="text-center max-w-2xl mx-auto mb-8 space-y-2">
                <span class="text-xs font-black uppercase tracking-widest text-primary bg-emerald-50 border border-emerald-200/70 px-3.5 py-1 rounded-full inline-block">
                    Tips Praktis
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Cara Memaksimalkan Chat, Notifikasi &amp; Akses di HP
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-base">
                        <i class="fa-solid fa-reply"></i>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900">Balas, Reaksi &amp; Periksa Foto di Chat</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Ketuk tanda panah <strong>(&#8964;)</strong> di pojok kanan atas pesan — atau <strong>geser kanan</strong> di HP / <strong>klik ganda</strong> di komputer — untuk membalas pesan, memberi reaksi emoji, mengunduh, mengubah, atau menghapus pesan. Sebelum foto dikirim, Anda dapat menekan <strong>Lihat</strong> untuk memeriksanya, dan klik foto di obrolan untuk memperbesar layar penuh.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-base">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900">Suara Notifikasi Khas &amp; Status Online</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Setiap pesan baru berbunyi dengan suara notifikasi khas SIPKaret (bisa diatur lewat ikon speaker di bagian atas ruang chat). Tanda titik hijau <strong>Online</strong> tampil otomatis saat lawan bicara sedang membuka web, dan hilang kembali saat sedang tidak aktif.
                    </p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-base">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-900">Pasang ke Layar Utama HP</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Tekan tombol <strong>Notif</strong> di bagian atas dashboard agar pesan masuk muncul di layar HP. Anda juga dapat memilih <strong>Tambahkan ke Layar Utama</strong> (<em>Add to Home Screen</em>) pada menu browser HP untuk membuka SIPKaret seperti aplikasi mandiri.
                    </p>
                </div>
            </div>
        </div>

        <!-- CTA Bawah -->
        <div class="bg-gradient-to-r from-[#0D2E2B] via-[#144842] to-[#1A5A54] bg-batik-daun relative overflow-hidden rounded-3xl p-6 sm:p-8 text-white flex flex-col sm:flex-row items-center justify-between gap-4 shadow-md">
            <div class="text-center sm:text-left">
                <h3 class="text-lg sm:text-xl font-extrabold">Siap Mencoba SIPKaret Sekarang?</h3>
                <p class="text-xs sm:text-sm text-emerald-100/90 mt-1">
                    Masuk ke dashboard Anda atau buat akun gratis sebagai Petani Karet maupun Pengepul Getah.
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-2.5 shrink-0">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isPengepul() ? route('pengepul.dashboard') : route('beranda')) }}"
                       class="px-5 py-2.5 rounded-xl bg-accent hover:bg-[#b5c70b] text-[#0D2E2B] text-xs sm:text-sm font-extrabold shadow-sm transition-colors">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs sm:text-sm font-bold transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-accent hover:bg-[#b5c70b] text-[#0D2E2B] text-xs sm:text-sm font-extrabold shadow-sm transition-colors">
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>

    </div>
</section>
@endsection
