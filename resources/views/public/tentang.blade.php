@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('subcontent')
<!-- Hero Section -->
<section class="relative text-white pt-24 sm:pt-28 md:pt-32 pb-14 sm:pb-18 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/kebun-karet.jpg') }}?v=2" alt="Kebun Karet" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-dark/90 via-primary/80 to-[#0A2421]/92"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_40%,rgba(161,179,7,0.14),transparent_65%)] pointer-events-none"></div>
    </div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-accent text-xs font-bold tracking-wide mb-4 shadow-xs">
            <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></span>
            <span>Mengenal Lebih Dekat SIPKaret</span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">
            <span data-typewriter="Tentang SIPKaret|Platform Petani Karet|Transparansi Harga Getah">Tentang SIPKaret</span><span class="sip-type-cursor" aria-hidden="true"></span>
        </h1>
        <p class="text-emerald-100 text-sm sm:text-base max-w-2xl mx-auto mt-3 font-normal leading-relaxed">
            Sistem Informasi Pendukung Aktivitas Petani Karet Berbasis Web yang dirancang praktis, aman, dan mudah digunakan untuk mendukung kesejahteraan petani getah karet di Indonesia.
        </p>
    </div>
</section>

<!-- Content Section -->
<section class="py-16 sm:py-20 bg-slate-50/50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-12">
        <!-- Visi & Misi -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200/70 text-primary font-extrabold text-xs uppercase tracking-wider">
                    <i class="fa-solid fa-bullseye"></i>
                    <span>Tujuan Utama</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug tracking-tight">
                    Membantu Pencatatan Kebun, Transparansi Harga &amp; Referensi Cuaca
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Petani karet di pedesaan sering menghadapi perubahan cuaca yang cepat serta perbedaan harga getah antar pengepul. SIPKaret hadir sebagai web ringan di ponsel untuk mencatat hasil panen dan membandingkan harga getah antar daerah secara terbuka, dilengkapi informasi prakiraan cuaca wilayah sebagai referensi tambahan sebelum ke kebun (karena data prakiraan cuaca tidak selalu akurat untuk setiap desa pelosok).
                </p>
            </div>
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/90 shadow-md space-y-4.5">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg flex-shrink-0 font-bold">
                        <i class="fa-solid fa-cloud-sun"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Referensi Prakiraan Cuaca Wilayah</h3>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Menampilkan perkiraan cuaca dan saran awal (Sadap / Tunda) sebagai bahan pertimbangan sebelum berangkat ke kebun.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-lg flex-shrink-0 font-bold">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Pencatatan Hasil Panen Akurat</h3>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Form input minimal yang memudahkan petani mendokumentasikan bobot getah harian.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-lg flex-shrink-0 font-bold">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Transparansi Harga Getah</h3>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">Pantauan harga pasaran karet dan pencatatan transaksi penjualan secara otomatis.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Standar Keamanan & Keandalan (Jobsheet 1 - 5) -->
        <div class="p-8 rounded-3xl bg-white border border-slate-200/90 shadow-xs">
            <div class="text-center max-w-xl mx-auto mb-8 space-y-2">
                <span class="text-xs font-black text-primary uppercase tracking-widest bg-emerald-50 border border-emerald-200/70 px-3 py-1 rounded-full inline-block">Keamanan Aplikasi Web</span>
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Standar Keamanan Tingkat Tinggi</h3>
                <p class="text-xs sm:text-sm text-slate-500">
                    Dikembangkan dengan mematuhi prinsip OWASP Top 10 dan standar Jobsheet Keamanan Aplikasi Web.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-primary flex items-center justify-center text-xl mx-auto mb-3 shadow-2xs">
                        <i class="fa-solid fa-shield-virus"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-900 mb-1">Proteksi XSS & CSRF</h4>
                    <p class="text-[11px] text-slate-500 leading-relaxed">Auto-escaping Blade strict dan token CSRF di seluruh form transaksi.</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70">
                    <div class="w-12 h-12 rounded-2xl bg-[#A1B307]/15 text-[#647004] border border-[#A1B307]/30 flex items-center justify-center text-xl mx-auto mb-3 shadow-2xs">
                        <i class="fa-solid fa-database"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-900 mb-1">Anti SQL Injection</h4>
                    <p class="text-[11px] text-slate-500 leading-relaxed">Parameter binding Eloquent ORM dan Mass Assignment protection via $fillable.</p>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/70">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-primary flex items-center justify-center text-xl mx-auto mb-3 shadow-2xs">
                        <i class="fa-solid fa-user-lock"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-900 mb-1">RBAC & Sesi Aman</h4>
                    <p class="text-[11px] text-slate-500 leading-relaxed">Pencegahan session fixation, password Bcrypt, dan Role-Based Access Control bertingkat.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
