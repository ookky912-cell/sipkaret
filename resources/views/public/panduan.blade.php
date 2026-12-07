@extends('layouts.public')

@section('title', 'Panduan Penggunaan')

@section('subcontent')
<!-- Editorial Masthead + Integrated Role Switcher -->
<div x-data="{ peran: 'petani' }" class="bg-[#F5F2EB] text-[#102822]">
    <section class="pt-28 sm:pt-32 pb-12 border-b border-[#102822]/12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                <div class="lg:col-span-7">
                    <h1 data-gsap-words="hero" class="font-editorial text-4xl sm:text-5xl font-semibold text-[#102822] tracking-tight leading-[1.08]">
                        Panduan Penggunaan SIPKaret
                    </h1>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-base text-[#4D625C] leading-relaxed">
                        Alur singkat untuk petani karet dan pengepul getah: dari mendaftar, cek cuaca kebun, catat sadapan, pasang harga lapak, hingga chat terenkripsi.
                    </p>
                </div>
            </div>

            <!-- Switcher Peran (Clean Segmented Control) -->
            <div class="inline-flex p-1 rounded-lg bg-[#EAE5DA] border border-[#102822]/12">
                <button type="button" @click="peran = 'petani'"
                    :class="peran === 'petani' ? 'bg-[#0F2B24] text-[#F5F2EB]' : 'text-[#4D625C] hover:text-[#102822]'"
                    class="px-4 py-2 rounded-md text-sm font-semibold transition-colors">
                    Untuk Petani
                </button>
                <button type="button" @click="peran = 'pembeli'"
                    :class="peran === 'pembeli' ? 'bg-[#0F2B24] text-[#F5F2EB]' : 'text-[#4D625C] hover:text-[#102822]'"
                    class="px-4 py-2 rounded-md text-sm font-semibold transition-colors">
                    Untuk Pengepul
                </button>
            </div>
        </div>
    </section>

    <!-- 1. Alur 4 Langkah -->
    <section class="py-14 sm:py-20 border-b border-[#102822]/12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="mb-8">
                <h2 data-gsap-words="scroll" class="font-editorial text-2xl sm:text-3xl font-semibold text-[#102822]">
                    Empat langkah harian di lapangan.
                </h2>
            </div>

            <!-- 4 Langkah Petani -->
            <div x-show="peran === 'petani'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#102822]/12 border-t border-b border-[#102822]/12">
                <div class="py-6 md:pr-6">
                    <span class="font-tabular text-xs text-[#4D625C]">01</span>
                    <h3 class="text-base font-bold text-[#102822] mt-2">Atur Profil &amp; Wilayah</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Lengkapi kabupaten kebun, luas lahan, serta foto profil di menu <strong class="text-[#102822]">Pengaturan Akun</strong> agar cuaca dan harga beli sekitar tampil sesuai daerah Anda.
                    </p>
                </div>

                <div class="py-6 md:px-6">
                    <span class="font-tabular text-xs text-[#4D625C]">02</span>
                    <h3 class="text-base font-bold text-[#102822] mt-2">Cek Cuaca Sebelum Ngaret</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Buka menu <strong class="text-[#102822]">Cuaca</strong>. Status <strong class="text-[#174B41]">Sadap</strong> menandakan cuaca kondusif; jika <strong class="text-[#8F2433]">Tunda</strong>, sesuaikan dengan kondisi kebun agar lateks tidak tersapu hujan.
                    </p>
                </div>

                <div class="py-6 md:px-6">
                    <span class="font-tabular text-xs text-[#4D625C]">03</span>
                    <h3 class="text-base font-bold text-[#102822] mt-2">Catat Hasil &amp; Cek Pengepul</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Input timbangan harian (kg) di <strong class="text-[#102822]">Catat Hasil</strong> dengan kalkulasi otomatis, lalu bandingkan harga beli lapak aktif di <strong class="text-[#102822]">Harga Getah</strong> &amp; <strong class="text-[#102822]">Daftar Pengepul</strong>.
                    </p>
                </div>

                <div class="py-6 md:pl-6">
                    <span class="font-tabular text-xs text-[#4D625C]">04</span>
                    <h3 class="text-base font-bold text-[#102822] mt-2">Chat Pengepul &amp; Arsip</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Hubungi pengepul lewat <strong class="text-[#102822]">Pesan Chat (E2EE)</strong> untuk kirim tawaran getah, foto hasil panen, atau pesan suara, lalu pantau pembukuan di <strong class="text-[#102822]">Riwayat</strong>.
                    </p>
                </div>
            </div>

            <!-- 4 Langkah Pengepul -->
            <div x-show="peran === 'pembeli'" x-cloak class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#102822]/12 border-t border-b border-[#102822]/12">
                <div class="py-6 md:pr-6">
                    <span class="font-tabular text-xs text-[#4D625C]">01</span>
                    <h3 class="text-base font-bold text-[#102822] mt-2">Atur Harga &amp; Profil Lapak</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Masuk ke menu <strong class="text-[#102822]">Harga &amp; Lapak</strong> untuk mengisi nama usaha/lapak, harga beli harian per kg, alamat lapak, serta catatan pembelian.
                    </p>
                </div>

                <div class="py-6 md:px-6">
                    <span class="font-tabular text-xs text-[#4D625C]">02</span>
                    <h3 class="text-base font-bold text-[#102822] mt-2">Aktifkan Status Lapak</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Aktifkan status <strong class="text-[#102822]">Lapak Buka</strong> agar harga beli terbaru Anda tampil di Beranda dan Direktori Pengepul sehingga mudah ditemukan petani sekitar.
                    </p>
                </div>

                <div class="py-6 md:px-6">
                    <span class="font-tabular text-xs text-[#4D625C]">03</span>
                    <h3 class="text-base font-bold text-[#102822] mt-2">Lihat Daftar Petani</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Buka menu <strong class="text-[#102822]">Daftar Petani</strong> untuk melihat petani karet terdaftar berdasarkan kabupaten dan langsung mulai obrolan dengan satu klik.
                    </p>
                </div>

                <div class="py-6 md:pl-6">
                    <span class="font-tabular text-xs text-[#4D625C]">04</span>
                    <h3 class="text-base font-bold text-[#102822] mt-2">Negosiasi via Pesan Chat</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Diskusikan kualitas getah, berat timbangan, dan jadwal antar/jemput lewat <strong class="text-[#102822]">Pesan Chat (E2EE)</strong> dengan dukungan foto, dokumen, dan pesan suara.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Indeks Menu Dashboard -->
    <section class="py-14 sm:py-20 border-b border-[#102822]/12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end mb-10">
                <div class="lg:col-span-7">
                    <h2 data-gsap-words="scroll" class="font-editorial text-2xl sm:text-3xl font-semibold text-[#102822]">
                        Fungsi setiap menu di dashboard.
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-sm text-[#4D625C]">
                        Seluruh menu tersedia di sidebar kiri pada komputer dan navigasi bawah pada layar ponsel.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 border-t border-b border-[#102822]/12">
                @php
                    $menuGuide = [
                        ['Beranda', 'Ringkasan harian satu layar: cuaca dan statistik panen bagi petani, atau status lapak dan harga beli aktif bagi pengepul.'],
                        ['Cuaca & Sadap', 'Prakiraan suhu, kelembapan, angin, dan peluang hujan 10 sentra karet lengkap dengan saran Sadap atau Tunda.'],
                        ['Catat Hasil', 'Formulir praktis untuk mencatat timbangan harian (kg), harga beli pengepul, serta estimasi total pendapatan otomatis.'],
                        ['Harga Getah & Lapak', 'Petani membandingkan harga pengepul per kabupaten; pengepul memperbarui harga beli harian dan info lapak di sini.'],
                        ['Riwayat Sadapan', 'Arsip lengkap catatan panen dan penjualan dengan filter bulan/tahun, rincian transaksi, serta tombol ubah dan hapus.'],
                        ['Daftar Pengepul / Petani', 'Temukan pengepul aktif lengkap dengan harga beli dan alamat lapak, atau lihat direktori petani sekitar untuk mulai chat.'],
                        ['Pesan Chat (E2EE)', 'Obrolan terenkripsi End-to-End: kirim teks, tautan, foto, file, pesan suara, kartu tawaran, serta status aktif.'],
                        ['Akun & Keamanan', 'Ganti foto profil, perbarui data wilayah, aktifkan Verifikasi 2 Langkah (2FA), Kunci HP/PC, serta notifikasi perangkat.'],
                    ];
                @endphp
                @foreach($menuGuide as $idx => [$title, $desc])
                    <div class="py-5 {{ $idx % 2 === 0 ? 'md:pr-8 md:border-r' : 'md:pl-8' }} {{ $idx < 6 ? 'md:border-b' : '' }} border-[#102822]/12">
                        <h3 class="text-base font-bold text-[#102822]">{{ $title }}</h3>
                        <p class="text-sm text-[#4D625C] mt-1.5 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. Tips Praktis Chat & Pemasangan di HP -->
    <section class="py-14 sm:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-12">
            <h2 data-gsap-words="scroll" class="font-editorial text-2xl sm:text-3xl font-semibold text-[#102822]">
                Tips chat, notifikasi, dan akses cepat di ponsel.
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="space-y-2 border-t border-[#102822]/15 pt-5">
                    <h3 class="text-base font-bold text-[#102822]">Balas, reaksi, dan periksa foto</h3>
                    <p class="text-sm text-[#4D625C] leading-relaxed">
                        Ketuk tanda panah di pojok pesan — atau geser kanan di HP dan klik ganda di komputer — untuk membalas, memberi reaksi, mengunduh, mengubah, atau menghapus pesan.
                    </p>
                </div>

                <div class="space-y-2 border-t border-[#102822]/15 pt-5">
                    <h3 class="text-base font-bold text-[#102822]">Suara notifikasi &amp; status aktif</h3>
                    <p class="text-sm text-[#4D625C] leading-relaxed">
                        Setiap pesan baru berbunyi dengan nada notifikasi SIPKaret yang dapat diatur melalui ikon speaker di ruang chat. Status aktif tampil saat lawan bicara membuka web.
                    </p>
                </div>

                <div class="space-y-2 border-t border-[#102822]/15 pt-5">
                    <h3 class="text-base font-bold text-[#102822]">Pasang ke layar utama HP</h3>
                    <p class="text-sm text-[#4D625C] leading-relaxed">
                        Aktifkan tombol Notif di dashboard agar pesan masuk muncul di layar, lalu pilih Tambahkan ke Layar Utama pada browser HP agar SIPKaret terbuka seperti aplikasi mandiri.
                    </p>
                </div>
            </div>

            <!-- CTA Bawah -->
            <div class="rounded-xl bg-[#0F2B24] text-[#F5F2EB] p-6 sm:p-9 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
                <div class="space-y-1.5">
                    <h3 class="font-editorial text-2xl font-semibold">Siap menggunakan SIPKaret?</h3>
                    <p class="text-sm text-[#F5F2EB]/75">
                        Masuk ke dashboard Anda atau buat akun gratis sebagai petani karet maupun pengepul getah.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isPengepul() ? route('pengepul.dashboard') : route('beranda')) }}"
                           class="px-5 py-2.5 rounded-lg bg-[#C6D918] hover:bg-[#b5c70b] text-[#0F2B24] text-sm font-bold transition-colors">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-lg border border-white/25 hover:bg-white/10 text-[#F5F2EB] text-sm font-semibold transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-lg bg-[#C6D918] hover:bg-[#b5c70b] text-[#0F2B24] text-sm font-bold transition-colors">
                            Daftar Gratis
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
