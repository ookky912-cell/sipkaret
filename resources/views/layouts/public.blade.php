@extends('layouts.app')

@section('body_class', 'bg-[#F5F2EB] text-[#102822]')

@section('content')
<!-- Editorial Public Header (Hallmark · Hairline · Zero Pill Soup) -->
<header id="public-header" class="fixed top-0 inset-x-0 z-50 bg-[#0F2B24]/95 border-b border-white/12 transition-colors duration-200" style="backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 sm:h-[72px] flex items-center justify-between gap-3">
        <!-- Brand Wordmark -->
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5 min-w-0 shrink" title="Beranda SIPKaret">
            <span class="w-8 h-8 rounded-lg bg-[#C6D918] text-[#0F2B24] flex items-center justify-center shrink-0">
                <i class="fa-solid fa-leaf text-sm"></i>
            </span>
            <span class="flex flex-col min-w-0">
                <span class="text-base sm:text-lg font-extrabold tracking-tight text-[#F5F2EB] leading-none">
                    SIP<span class="text-[#C6D918]">Karet</span>
                </span>
                <span class="hidden sm:block text-[11px] font-medium text-[#F5F2EB]/65 leading-tight mt-0.5 truncate">
                    Petani &amp; Pengepul Karet
                </span>
            </span>
        </a>

        <!-- Desktop Navigation (Sentence case, untracked, hairline underline on active) -->
        <nav id="tour-public-nav" class="hidden md:flex items-center gap-1 lg:gap-2 text-sm font-medium shrink-0">
            <a href="{{ route('landing') }}"
               class="px-3 py-1.5 rounded-md whitespace-nowrap transition-colors {{ request()->routeIs('landing') ? 'text-[#C6D918] font-semibold' : 'text-[#F5F2EB]/80 hover:text-[#F5F2EB]' }}">
                Beranda
            </a>
            <a href="{{ route('tentang') }}"
               class="px-3 py-1.5 rounded-md whitespace-nowrap transition-colors {{ request()->routeIs('tentang*') ? 'text-[#C6D918] font-semibold' : 'text-[#F5F2EB]/80 hover:text-[#F5F2EB]' }}">
                Tentang Kami
            </a>
            <a href="{{ route('panduan') }}"
               class="px-3 py-1.5 rounded-md whitespace-nowrap transition-colors {{ request()->routeIs('panduan*') ? 'text-[#C6D918] font-semibold' : 'text-[#F5F2EB]/80 hover:text-[#F5F2EB]' }}">
                Panduan
            </a>
            <a href="{{ route('kontak') }}"
               class="px-3 py-1.5 rounded-md whitespace-nowrap transition-colors {{ request()->routeIs('kontak*') ? 'text-[#C6D918] font-semibold' : 'text-[#F5F2EB]/80 hover:text-[#F5F2EB]' }}">
                Kontak
            </a>
        </nav>

        <!-- Auth Actions & Mobile Drawer Button -->
        <div class="flex items-center gap-2 shrink-0">
            @auth
                @php
                    $dashboardUrl = match (true) {
                        auth()->user()?->isAdmin() => route('admin.dashboard'),
                        auth()->user()?->isPengepul() => route('pengepul.dashboard'),
                        default => route('beranda'),
                    };
                @endphp
                <a href="{{ $dashboardUrl }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#C6D918] hover:bg-[#b5c70b] text-[#0F2B24] text-xs sm:text-sm font-bold transition-colors whitespace-nowrap">
                    <span>Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" id="tour-btn-masuk" class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg border border-white/20 hover:bg-white/10 text-[#F5F2EB] text-xs sm:text-sm font-semibold transition-colors whitespace-nowrap">
                    Masuk
                </a>
                <a href="{{ route('register') }}" id="tour-btn-daftar" class="inline-flex items-center justify-center px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-lg bg-[#C6D918] hover:bg-[#b5c70b] text-[#0F2B24] text-xs sm:text-sm font-bold transition-colors whitespace-nowrap">
                    <span>Daftar</span>
                </a>
            @endauth

            <button type="button" onclick="togglePublicMobileMenu()" class="md:hidden w-9 h-9 flex items-center justify-center rounded-lg border border-white/15 text-[#F5F2EB] hover:bg-white/10 transition-colors shrink-0" aria-label="Buka Menu Halaman">
                <i id="public-menu-icon" class="fa-solid fa-bars text-sm"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="public-mobile-menu" class="hidden md:hidden bg-[#0F2B24] border-t border-white/12 px-4 py-3">
        <div class="divide-y divide-white/10">
            <a href="{{ route('landing') }}" class="flex items-center justify-between py-3 text-sm font-semibold {{ request()->routeIs('landing') ? 'text-[#C6D918]' : 'text-[#F5F2EB]/85 hover:text-[#F5F2EB]' }}">
                <span>Beranda</span>
                <i class="fa-solid fa-chevron-right text-[11px] opacity-45"></i>
            </a>
            <a href="{{ route('tentang') }}" class="flex items-center justify-between py-3 text-sm font-semibold {{ request()->routeIs('tentang*') ? 'text-[#C6D918]' : 'text-[#F5F2EB]/85 hover:text-[#F5F2EB]' }}">
                <span>Tentang Kami</span>
                <i class="fa-solid fa-chevron-right text-[11px] opacity-45"></i>
            </a>
            <a href="{{ route('panduan') }}" class="flex items-center justify-between py-3 text-sm font-semibold {{ request()->routeIs('panduan*') ? 'text-[#C6D918]' : 'text-[#F5F2EB]/85 hover:text-[#F5F2EB]' }}">
                <span>Panduan Penggunaan</span>
                <i class="fa-solid fa-chevron-right text-[11px] opacity-45"></i>
            </a>
            <a href="{{ route('kontak') }}" class="flex items-center justify-between py-3 text-sm font-semibold {{ request()->routeIs('kontak*') ? 'text-[#C6D918]' : 'text-[#F5F2EB]/85 hover:text-[#F5F2EB]' }}">
                <span>Kontak Kami</span>
                <i class="fa-solid fa-chevron-right text-[11px] opacity-45"></i>
            </a>
        </div>
    </div>
</header>

<!-- Main Page Content Slot -->
<main class="flex-grow bg-[#F5F2EB] text-[#102822]">
    @yield('subcontent')
</main>

<!-- Editorial Footer -->
<footer class="bg-[#0F2B24] text-[#F5F2EB]/80 border-t border-white/10 text-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-white/12">
            <div class="md:col-span-6 space-y-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-lg bg-[#C6D918] text-[#0F2B24] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-leaf text-sm"></i>
                    </span>
                    <span class="font-extrabold text-[#F5F2EB] text-lg tracking-tight">SIP<span class="text-[#C6D918]">Karet</span></span>
                </div>
                <p class="text-sm text-[#F5F2EB]/70 leading-relaxed max-w-md">
                    Platform web untuk memantau cuaca kebun, mencatat hasil sadapan, membandingkan harga beli lapak per daerah, hingga chat terenkripsi antara petani dan pengepul.
                </p>
            </div>

            <div class="md:col-span-3 space-y-2">
                <p class="text-xs font-semibold text-[#F5F2EB]/55">Navigasi</p>
                <ul class="space-y-1.5 text-sm">
                    <li><a href="{{ route('landing') }}" class="hover:text-[#C6D918] transition-colors">Beranda</a></li>
                    <li><a href="{{ route('tentang') }}" class="hover:text-[#C6D918] transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('panduan') }}" class="hover:text-[#C6D918] transition-colors">Panduan Penggunaan</a></li>
                    <li><a href="{{ route('kontak') }}" class="hover:text-[#C6D918] transition-colors">Kontak Kami</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 space-y-2">
                <p class="text-xs font-semibold text-[#F5F2EB]/55">Kontak Langsung</p>
                <ul class="space-y-2 text-sm">
                    <li>
                        <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Admin SIPKaret, saya butuh bantuan.') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-[#C6D918] hover:underline">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span class="font-tabular">0851-8150-7600</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:bantuansipkaret@gmail.com" class="inline-flex items-center gap-2 hover:text-[#F5F2EB] transition-colors break-all">
                            <i class="fa-solid fa-envelope text-xs opacity-70"></i>
                            <span>bantuansipkaret@gmail.com</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-xs text-[#F5F2EB]/55">
            <span>&copy; {{ date('Y') }} SIPKaret, Bengkalis, Riau, Indonesia.</span>
            <a href="{{ route('privasi') }}" class="hover:text-[#F5F2EB] transition-colors">Kebijakan Privasi</a>
        </div>
    </div>
</footer>
@endsection

@push('scripts')
<script>
function mulaiTurPublik() {
    if (typeof window.driver === 'undefined' || typeof window.driver.js === 'undefined') {
        return;
    }

    const driverObj = window.driver.js.driver({
        showProgress: true,
        animate: true,
        allowClose: true,
        overlayColor: 'rgba(15, 43, 36, 0.72)',
        popoverClass: 'sipkaret-tour-popover',
        nextBtnText: 'Lanjut',
        prevBtnText: 'Kembali',
        doneBtnText: 'Selesai',
        progressText: '@{{current}} dari @{{total}}',
        steps: [
            {
                element: '#public-header',
                popover: {
                    title: 'Navigasi SIPKaret',
                    description: 'Akses halaman Beranda, Tentang Kami, Panduan, dan Kontak. Di layar HP, sentuh ikon menu di kanan atas.',
                    side: 'bottom',
                    align: 'start'
                }
            },
            {
                element: '#tour-hero-info-card',
                popover: {
                    title: 'Ringkasan Pasar & Cuaca',
                    description: 'Menampilkan harga beli getah terbaik dari pengepul aktif per daerah beserta saran sadap hari ini.',
                    side: 'left',
                    align: 'center'
                }
            },
            {
                element: '#tour-4-fitur',
                popover: {
                    title: '6 Fitur Utama Petani & Pengepul',
                    description: 'Cuaca kebun, catat sadapan, harga beli per daerah, pembukuan riwayat, daftar pengepul, dan chat terenkripsi E2EE.',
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
    @if(request()->routeIs('landing'))
        if (!localStorage.getItem('sipkaret_public_tour_v2_seen') && !localStorage.getItem('sipkaret_public_tour_seen')) {
            setTimeout(() => {
                mulaiTurPublik();
            }, 1200);
        }
    @endif
});

function togglePublicMobileMenu() {
    const menu = document.getElementById('public-mobile-menu');
    const icon = document.getElementById('public-menu-icon');
    if (!menu) return;
    const opening = menu.classList.contains('hidden');
    menu.classList.toggle('hidden', !opening);
    if (icon) {
        icon.classList.toggle('fa-bars', !opening);
        icon.classList.toggle('fa-xmark', opening);
    }
}
</script>
@endpush
