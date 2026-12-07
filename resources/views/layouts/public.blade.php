@extends('layouts.app')

@section('body_class', 'bg-[#0D2E2B]')

@section('content')
<!-- Public Header: Hijau Hutan Tua & Motif Batik Daun Selaras Logo SIPKaret -->
<header id="public-header" class="fixed top-0 inset-x-0 z-50 transition-all duration-300 bg-batik-daun overflow-hidden" style="background: linear-gradient(90deg, rgba(13, 46, 43, 0.95) 0%, rgba(19, 69, 64, 0.95) 55%, rgba(26, 90, 84, 0.95) 100%); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border-bottom: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 4px 16px -4px rgba(0, 0, 0, 0.18);">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-2">
        <!-- Logo SIPKaret (Warna Asli Resmi SIPKaret) -->
        <a href="{{ route('landing') }}" class="flex items-center gap-2 sm:gap-3 group min-w-0 shrink" title="Beranda SIPKaret">
            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-tr from-accent to-[#b5c70b] flex items-center justify-center text-slate-950 shadow-md shadow-accent/30 group-hover:scale-105 transition-transform shrink-0">
                <i class="fa-solid fa-leaf text-white text-xs sm:text-base drop-shadow-xs"></i>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="text-base sm:text-xl font-black tracking-tight text-white leading-tight">
                    SIP<span class="text-accent">Karet</span>
                </span>
                <span class="text-[8px] sm:text-[9px] font-bold text-emerald-200/75 tracking-[0.08em] sm:tracking-[0.14em] uppercase truncate">
                    <span class="sm:hidden">Petani &amp; Pengepul</span>
                    <span class="hidden sm:inline">Platform Petani &amp; Pengepul Karet</span>
                </span>
            </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav id="tour-public-nav" class="hidden md:flex items-center gap-1 lg:gap-2 text-xs sm:text-sm font-semibold shrink-0">
            <!-- 1. Beranda -->
            <a href="{{ route('landing') }}" class="px-3 lg:px-3.5 py-1.5 rounded-xl whitespace-nowrap transition-all {{ request()->routeIs('landing') ? 'text-[#D9EF1A] bg-white/12 font-bold border border-accent/35 shadow-2xs' : 'text-emerald-100/85 hover:text-white hover:bg-white/10' }}">
                Beranda
            </a>

            <!-- 2. Tentang Kami -->
            <a href="{{ route('tentang') }}" class="px-3 lg:px-3.5 py-1.5 rounded-xl whitespace-nowrap transition-all {{ request()->routeIs('tentang*') ? 'text-[#D9EF1A] bg-white/12 font-bold border border-accent/35 shadow-2xs' : 'text-emerald-100/85 hover:text-white hover:bg-white/10' }}">
                Tentang Kami
            </a>

            <!-- 3. Panduan Penggunaan -->
            <a href="{{ route('panduan') }}" class="px-3 lg:px-3.5 py-1.5 rounded-xl whitespace-nowrap transition-all {{ request()->routeIs('panduan*') ? 'text-[#D9EF1A] bg-white/12 font-bold border border-accent/35 shadow-2xs' : 'text-emerald-100/85 hover:text-white hover:bg-white/10' }}">
                Panduan
            </a>

            <!-- 4. Kontak Kami -->
            <a href="{{ route('kontak') }}" class="px-3 lg:px-3.5 py-1.5 rounded-xl whitespace-nowrap transition-all {{ request()->routeIs('kontak*') ? 'text-[#D9EF1A] bg-white/12 font-bold border border-accent/35 shadow-2xs' : 'text-emerald-100/85 hover:text-white hover:bg-white/10' }}">
                Kontak
            </a>
        </nav>

        <!-- Auth CTA Actions & Mobile Menu Button -->
        <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
            @auth
                @php
                    $dashboardUrl = match (true) {
                        auth()->user()?->isAdmin() => route('admin.dashboard'),
                        auth()->user()?->isPengepul() => route('pengepul.dashboard'),
                        default => route('beranda'),
                    };
                @endphp
                <a href="{{ $dashboardUrl }}" class="inline-flex items-center gap-1.5 px-3 sm:px-5 py-1.5 sm:py-2.5 rounded-xl bg-gradient-to-r from-accent to-[#b5c70b] hover:from-[#8c9c06] hover:to-accent text-slate-950 text-xs font-black shadow-md shadow-accent/25 hover:shadow-accent/40 hover:-translate-y-0.5 active:translate-y-0 transition-all whitespace-nowrap">
                    <i class="fa-solid fa-house text-xs"></i>
                    <span>Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" id="tour-btn-masuk" class="text-xs font-bold text-emerald-100 hover:text-white px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-xl border border-white/15 hover:bg-white/10 transition-colors whitespace-nowrap">
                    Masuk
                </a>
                <a href="{{ route('register') }}" id="tour-btn-daftar" class="inline-flex items-center justify-center px-3 sm:px-5 py-1.5 sm:py-2.5 rounded-xl bg-gradient-to-r from-accent to-[#b5c70b] hover:from-[#8c9c06] hover:to-accent text-slate-950 text-xs font-black shadow-md shadow-accent/25 hover:shadow-accent/40 hover:-translate-y-0.5 active:translate-y-0 transition-all whitespace-nowrap">
                    <span>Daftar</span>
                </a>
            @endauth

            <!-- Tombol Hamburger Mobile Menu -->
            <button type="button" onclick="togglePublicMobileMenu()" class="md:hidden w-9 h-9 flex items-center justify-center rounded-xl text-emerald-100 hover:text-white hover:bg-white/10 transition-colors shrink-0" aria-label="Buka Menu Halaman">
                <i id="public-menu-icon" class="fa-solid fa-bars text-base"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Collapsible Navigation Menu (Selaras Hijau Hutan + Motif Batik Daun & Pembatas Menu) -->
    <div id="public-mobile-menu" class="hidden md:hidden relative overflow-hidden bg-gradient-to-b from-[#0F3632] via-[#134540] to-[#0D2E2B] bg-batik-daun border-t border-white/15 border-b border-accent/25 px-4 py-2 divide-y divide-emerald-200/15 shadow-xl transition-all">
        <div class="py-1.5">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-colors {{ request()->routeIs('landing') ? 'text-[#D9EF1A] bg-white/12 border border-accent/40 shadow-2xs' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-house w-4 text-center text-accent"></i>
                <span>Beranda</span>
            </a>
        </div>
        <div class="py-1.5">
            <a href="{{ route('tentang') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-colors {{ request()->routeIs('tentang*') ? 'text-[#D9EF1A] bg-white/12 border border-accent/40 shadow-2xs' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-circle-info w-4 text-center text-accent"></i>
                <span>Tentang Kami</span>
            </a>
        </div>
        <div class="py-1.5">
            <a href="{{ route('panduan') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-colors {{ request()->routeIs('panduan*') ? 'text-[#D9EF1A] bg-white/12 border border-accent/40 shadow-2xs' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-book-open w-4 text-center text-accent"></i>
                <span>Panduan Penggunaan</span>
            </a>
        </div>
        <div class="py-1.5">
            <a href="{{ route('kontak') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-colors {{ request()->routeIs('kontak*') ? 'text-[#D9EF1A] bg-white/12 border border-accent/40 shadow-2xs' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-phone w-4 text-center text-accent"></i>
                <span>Kontak Kami</span>
            </a>
        </div>
    </div>

    <!-- Scroll Progress Bar at Bottom of Header -->
    <div id="public-scroll-progress" class="absolute bottom-0 left-0 h-[2.5px] bg-gradient-to-r from-accent via-[#D9EF1A] to-emerald-400 w-0 transition-all duration-75"></div>
</header>

<!-- Main Page Content Slot (Bebas dari floating bottom bar sehingga 100% ruang layar dapat digunakan) -->
<main class="flex-grow bg-[#F8FAFA]">
    @yield('subcontent')
</main>

<!-- Public Footer (Ringkas, Bersih, Tanpa Menu Duplikat) -->
<footer class="relative overflow-hidden bg-[#0D2E2B] bg-batik-daun text-emerald-100/75 py-8 border-t border-white/10 text-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 pb-6 border-b border-white/10">
            <!-- Brand & Deskripsi Singkat -->
            <div class="space-y-2 max-w-md">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-accent to-[#b5c70b] flex items-center justify-center text-sm shadow-md">
                        <i class="fa-solid fa-leaf text-white"></i>
                    </div>
                    <div>
                        <span class="font-bold text-white text-base">SIP<span class="text-accent">Karet</span></span>
                        <span class="text-emerald-200/70 text-[10px] block uppercase tracking-wider">Platform Petani &amp; Pengepul Karet</span>
                    </div>
                </div>
                <p class="text-emerald-100/75 text-xs leading-relaxed">
                    Platform web praktis untuk memantau cuaca kebun, mencatat hasil sadapan, membandingkan harga beli lapak per daerah, hingga chat langsung terenkripsi dengan pesan suara antara petani dan pengepul.
                </p>
            </div>

            <!-- Kontak Cepat Resmi -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-5 text-xs">
                <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Admin SIPKaret, saya butuh bantuan.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-emerald-300 hover:text-white font-semibold transition-colors">
                    <i class="fa-brands fa-whatsapp text-sm text-accent"></i>
                    <span>0851-8150-7600</span>
                </a>
                <a href="mailto:bantuansipkaret@gmail.com" class="inline-flex items-center gap-2 text-emerald-100/80 hover:text-white font-medium transition-colors">
                    <i class="fa-solid fa-envelope text-xs text-accent"></i>
                    <span>bantuansipkaret@gmail.com</span>
                </a>
            </div>
        </div>

        <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-emerald-200/60 text-[11px]">
            <div>
                &copy; {{ date('Y') }} SIPKaret &bull; Bengkalis, Riau, Indonesia.
            </div>
            <div>
                <a href="{{ route('privasi') }}" class="hover:text-white transition-colors">Kebijakan Privasi</a>
            </div>
        </div>
    </div>
</footer>
@endsection

@push('scripts')
<script>
function mulaiTurPublik() {
    if (typeof window.driver === 'undefined' || typeof window.driver.js === 'undefined') {
        console.warn('Driver.js belum siap');
        return;
    }

    const driverObj = window.driver.js.driver({
        showProgress: true,
        animate: true,
        allowClose: true,
        overlayColor: 'rgba(13, 46, 43, 0.75)',
        popoverClass: 'sipkaret-tour-popover',
        nextBtnText: 'Lanjut &rarr;',
        prevBtnText: '&larr; Kembali',
        doneBtnText: 'Selesai &check;',
        progressText: '@{{current}} dari @{{total}}',
        steps: [
            {
                element: '#public-header',
                popover: {
                    title: 'Header & Navigasi SIPKaret',
                    description: 'Bagian atas menampilkan logo SIPKaret — Platform Petani & Pengepul Karet. Di layar HP, sentuh ikon ☰ untuk membuka daftar menu.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#tour-public-nav',
                popover: {
                    title: 'Menu Navigasi Utama',
                    description: 'Akses cepat ke halaman Beranda, Tentang Kami, Panduan Penggunaan, dan Kontak Kami.',
                    side: 'bottom',
                    align: 'center'
                }
            },
            {
                element: '#tour-btn-masuk',
                popover: {
                    title: 'Tombol Masuk',
                    description: 'Sudah punya akun? Klik di sini untuk masuk ke Dashboard Petani atau Pengepul (mendukung Kata Sandi, Kode Email, Google, dan Kunci HP/PC).',
                    side: 'bottom',
                    align: 'end'
                }
            },
            {
                element: '#tour-btn-daftar',
                popover: {
                    title: 'Tombol Daftar Akun',
                    description: 'Belum punya akun? Daftar 100% gratis dan pilih peran sebagai Petani Karet maupun Pengepul Getah.',
                    side: 'bottom',
                    align: 'end'
                }
            },
            {
                element: '#tour-hero-info-card',
                popover: {
                    title: 'Informasi Harian',
                    description: 'Menampilkan harga beli getah terbaik dari pengepul aktif per daerah beserta prakiraan cuaca dan saran sadap hari ini.',
                    side: 'left',
                    align: 'center'
                }
            },
            {
                element: '#tour-trust-strip',
                popover: {
                    title: 'Keunggulan SIPKaret',
                    description: 'Sensor cuaca 10 sentra karet Riau, harga langsung dari pengepul daerah, chat terenkripsi E2EE, dan ringan dipasang ke layar utama HP.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '#tour-4-fitur',
                popover: {
                    title: '6 Fitur Utama Petani & Pengepul',
                    description: 'Lengkap dari Cuaca & Waktu Sadap, Catat Hasil, Harga Beli per Daerah, Riwayat & Pembukuan, Daftar Pengepul Getah, hingga Pesan Chat Langsung E2EE.',
                    side: 'top',
                    align: 'center'
                }
            }
        ].filter(step => {
            const el = document.querySelector(step.element);
            if (!el) return false;
            const rect = el.getBoundingClientRect();
            return rect.width > 0 && rect.height > 0;
        }),
        onDestroyStarted: () => {
            driverObj.destroy();
            localStorage.setItem('sipkaret_public_tour_v2_seen', '1');
        }
    });

    driverObj.drive();
}

document.addEventListener('DOMContentLoaded', function() {
    const header = document.getElementById('public-header');
    const progressBar = document.getElementById('public-scroll-progress');

    // Auto-start tour jika pengunjung pertama kali buka web publik dan di halaman landing
    @if(request()->routeIs('landing'))
        if (!localStorage.getItem('sipkaret_public_tour_v2_seen') && !localStorage.getItem('sipkaret_public_tour_seen')) {
            setTimeout(() => {
                mulaiTurPublik();
            }, 1200);
        }
    @endif

    function onScroll() {
        const scrollY = window.scrollY || document.documentElement.scrollTop;
        const maxScroll = (document.documentElement.scrollHeight - window.innerHeight) || 1;
        
        // Dynamic scroll progress bar at header bottom
        if (progressBar) {
            const pct = Math.min(Math.max((scrollY / maxScroll) * 100, 0), 100);
            progressBar.style.width = pct + '%';
        }

        // Header shadow and backdrop refinement on scroll (tetap hijau hutan tua)
        if (header) {
            if (scrollY > 15) {
                header.style.boxShadow = '0 10px 28px -5px rgba(0, 0, 0, 0.28)';
                header.style.background = 'linear-gradient(90deg, rgba(13, 46, 43, 0.99) 0%, rgba(19, 69, 64, 0.99) 55%, rgba(26, 90, 84, 0.99) 100%)';
            } else {
                header.style.boxShadow = '0 4px 16px -4px rgba(0, 0, 0, 0.16)';
                header.style.background = 'linear-gradient(90deg, rgba(13, 46, 43, 0.94) 0%, rgba(19, 69, 64, 0.94) 55%, rgba(26, 90, 84, 0.94) 100%)';
            }
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
});

function togglePublicMobileMenu() {
    const menu = document.getElementById('public-mobile-menu');
    const icon = document.getElementById('public-menu-icon');
    if (!menu) return;
    if (menu.classList.contains('hidden')) {
        menu.classList.remove('hidden');
        if (icon) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-xmark');
        }
    } else {
        menu.classList.add('hidden');
        if (icon) {
            icon.classList.remove('fa-xmark');
            icon.classList.add('fa-bars');
        }
    }
}
</script>
@endpush