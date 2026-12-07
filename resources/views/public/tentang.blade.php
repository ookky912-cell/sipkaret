@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('subcontent')
<!-- Editorial Masthead (Berbeda dari Beranda — Warm Paper + Framed Plantation Photo) -->
<section class="pt-28 sm:pt-32 pb-12 sm:pb-16 bg-[#F5F2EB] border-b border-[#102822]/12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
            <div class="lg:col-span-7">
                <h1 data-gsap-words="hero" class="font-editorial text-4xl sm:text-5xl font-semibold text-[#102822] tracking-tight leading-[1.08]">
                    Tentang SIPKaret
                </h1>
            </div>
            <div class="lg:col-span-5">
                <p class="text-base text-[#4D625C] leading-relaxed">
                    Sistem informasi berbasis web yang dirancang praktis, aman, dan terbuka untuk mendukung pencatatan kebun serta kesejahteraan petani getah karet di Indonesia.
                </p>
            </div>
        </div>

        <figure class="overflow-hidden rounded-xl border border-[#102822]/12 bg-[#0F2B24]">
            <img src="{{ asset('images/kebun-karet.jpg') }}?v=2" alt="Hamparan kebun karet rakyat" class="w-full aspect-[16/7] sm:aspect-[21/8] object-cover object-center">
        </figure>
    </div>
</section>

<!-- Tujuan Utama & 3 Pilar Lapangan -->
<section class="py-16 sm:py-24 bg-[#F5F2EB]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 space-y-4">
                <h2 data-gsap-words="scroll" class="font-editorial text-2xl sm:text-3xl font-semibold text-[#102822] leading-snug">
                    Membantu pencatatan kebun, transparansi harga, dan referensi cuaca.
                </h2>
                <p class="text-sm sm:text-base text-[#4D625C] leading-relaxed">
                    Petani karet di pedesaan sering menghadapi perubahan cuaca yang cepat serta perbedaan harga getah antar pengepul. SIPKaret hadir sebagai web ringan di ponsel untuk mencatat hasil panen dan membandingkan harga getah antar daerah secara terbuka, dilengkapi informasi prakiraan cuaca wilayah sebagai referensi tambahan sebelum ke kebun.
                </p>
            </div>

            <div class="lg:col-span-7 divide-y divide-[#102822]/12 border-t border-b border-[#102822]/12">
                <div class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-4">
                    <span class="sm:col-span-2 font-tabular text-xs text-[#4D625C] pt-1">01</span>
                    <div class="sm:col-span-10">
                        <h3 class="text-base font-bold text-[#102822]">Referensi Prakiraan Cuaca Wilayah</h3>
                        <p class="text-sm text-[#4D625C] mt-1 leading-relaxed">
                            Menampilkan perkiraan cuaca dan saran awal (Sadap atau Tunda) sebagai bahan pertimbangan sebelum berangkat ke kebun.
                        </p>
                    </div>
                </div>
                <div class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-4">
                    <span class="sm:col-span-2 font-tabular text-xs text-[#4D625C] pt-1">02</span>
                    <div class="sm:col-span-10">
                        <h3 class="text-base font-bold text-[#102822]">Pencatatan Hasil Panen Akurat</h3>
                        <p class="text-sm text-[#4D625C] mt-1 leading-relaxed">
                            Form input ringkas yang memudahkan petani mendokumentasikan bobot getah harian dan estimasi hasil jual.
                        </p>
                    </div>
                </div>
                <div class="py-5 grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-4">
                    <span class="sm:col-span-2 font-tabular text-xs text-[#4D625C] pt-1">03</span>
                    <div class="sm:col-span-10">
                        <h3 class="text-base font-bold text-[#102822]">Transparansi Harga Getah</h3>
                        <p class="text-sm text-[#4D625C] mt-1 leading-relaxed">
                            Pantauan harga beli dari pengepul aktif per daerah dan pencatatan transaksi penjualan secara otomatis.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Standar Keamanan Aplikasi Web -->
        <div class="pt-12 border-t border-[#102822]/15 space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">
                <div class="lg:col-span-7">
                    <h2 data-gsap-words="scroll" class="font-editorial text-2xl sm:text-3xl font-semibold text-[#102822]">
                        Standar keamanan aplikasi web.
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="text-sm text-[#4D625C]">
                        Dikembangkan mengikuti prinsip OWASP Top 10 dan standar keamanan aplikasi web modern.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[#102822]/12 border-t border-b border-[#102822]/12">
                <div class="py-6 md:pr-8">
                    <h3 class="text-base font-bold text-[#102822]">Proteksi XSS &amp; CSRF</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Auto-escaping Blade strict dan token CSRF aktif di seluruh formulir transaksi.
                    </p>
                </div>
                <div class="py-6 md:px-8">
                    <h3 class="text-base font-bold text-[#102822]">Anti SQL Injection</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Parameter binding Eloquent ORM dan perlindungan Mass Assignment melalui <code class="font-tabular text-xs">$fillable</code>.
                    </p>
                </div>
                <div class="py-6 md:pl-8">
                    <h3 class="text-base font-bold text-[#102822]">RBAC &amp; Sesi Aman</h3>
                    <p class="text-sm text-[#4D625C] mt-2 leading-relaxed">
                        Pencegahan session fixation, enkripsi kata sandi Bcrypt, dan pembagian peran bertingkat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
