@extends('layouts.public')

@section('title', 'Kebijakan Privasi & Ketentuan Layanan')

@section('subcontent')
<!-- Hero Section -->
<section class="relative text-white pt-24 sm:pt-28 md:pt-32 pb-14 sm:pb-18 overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/kebun-karet.jpg') }}" alt="Kebun Karet" class="w-full h-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-dark/90 via-primary/80 to-[#0A2421]/92"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_40%,rgba(161,179,7,0.14),transparent_65%)] pointer-events-none"></div>
    </div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 relative z-10 text-center">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-accent text-xs font-bold tracking-wide mb-4 shadow-xs">
            <span class="w-1.5 h-1.5 rounded-full bg-accent animate-pulse"></span>
            <span>Kebijakan Privasi & Ketentuan</span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">Kebijakan Privasi & Perlindungan Data</h1>
        <p class="text-emerald-100 text-sm sm:text-base max-w-xl mx-auto mt-3 font-normal leading-relaxed">
            Komitmen SIPKaret dalam menjaga kerahasiaan dan keamanan data pribadi petani karet Indonesia.
        </p>
    </div>
</section>

<section class="py-16 sm:py-20 bg-slate-50/50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">

        <div class="space-y-6 text-sm text-slate-600 leading-relaxed">
            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/90 shadow-xs">
                <h2 class="text-base font-extrabold text-slate-900 mb-2">1. Data yang Dikumpulkan</h2>
                <p>
                    SIPKaret mengumpulkan data dasar saat Anda mendaftar atau masuk menggunakan akun Google/Facebook, meliputi: Nama Lengkap, Alamat Email, dan ID Pengguna sosial media untuk keperluan autentikasi dan pencatatan hasil sadapan.
                </p>
            </div>

            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/90 shadow-xs">
                <h2 class="text-base font-extrabold text-slate-900 mb-2">2. Penggunaan Data</h2>
                <p>
                    Data yang tersimpan hanya digunakan untuk operasional aplikasi (pengelompokan pembukuan hasil timbangan getah, perkiraan cuaca sadap, dan pemulihan kata sandi). SIPKaret tidak pernah menjual data petani kepada pihak ketiga manapun.
                </p>
            </div>

            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200/90 shadow-xs">
                <h2 class="text-base font-extrabold text-slate-900 mb-2">3. Penghapusan Data (User Data Deletion)</h2>
                <p>
                    Sesuai kebijakan platform Meta / Facebook dan Google, pengguna berhak menghapus seluruh data akunnya kapan saja secara <strong>otomatis dan instan</strong> melalui menu <strong>Pengaturan Akun &rarr; Hapus Akun Permanen</strong> setelah login (seluruh profil, riwayat timbangan, dan catatan penjualan langsung terhapus permanen dari server). Jika mengalami kendala mengakses akun, pengguna juga dapat mengajukan penghapusan melalui halaman <a href="{{ route('kontak') }}" class="text-primary font-bold hover:underline">Kontak Kami</a> atau email ke <strong>bantuansipkaret@gmail.com</strong> dengan subjek <em>"Penghapusan Akun & Data"</em> (diproses maksimal 1&times;24 jam).
                </p>
            </div>
        </div>

        <div class="text-center pt-4">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-xs uppercase tracking-wider transition-all">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
</section>
@endsection
