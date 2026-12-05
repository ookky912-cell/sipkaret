@extends('layouts.app')

@section('content')
@php
    $authUser = auth()->user();
    $isPengepulUser = $authUser?->isPengepul() ?? false;
    $isAdminUser = $authUser?->isAdmin() ?? false;
    $homeDashboardUrl = match (true) {
        $isAdminUser => route('admin.dashboard'),
        $isPengepulUser => route('pengepul.dashboard'),
        default => route('beranda'),
    };
    $unreadChatCount = (int) ($unreadChatCount ?? 0);
    $authAvatarUrl = $authUser?->avatarUrl();
@endphp
<div class="min-h-screen flex bg-[#F8FAFA]">
    <!-- Desktop Sidebar Navigation (Hijau Hutan Tua + Motif Batik Daun Karet) -->
    <aside id="main-sidebar" class="hidden lg:flex w-64 bg-gradient-to-b from-[#0D2E2B] via-[#113B36] to-[#144842] bg-batik-daun overflow-hidden text-white flex-col shadow-2xl border-r border-white/10 shrink-0 sticky top-0 h-screen">
        <!-- Sidebar Header / Logo -->
        <div class="h-16 px-6 flex items-center justify-between border-b border-white/10 bg-black/10 backdrop-blur-xs shrink-0">
            <a href="{{ $homeDashboardUrl }}" class="flex items-center gap-3 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-accent to-[#b5c70b] flex items-center justify-center text-primary-dark shadow-md group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-leaf text-white text-sm"></i>
                </div>
                <div>
                    <span class="text-lg font-bold tracking-tight text-white block leading-tight">SIP<span class="text-accent">Karet</span></span>
                    <span class="text-[9px] font-semibold text-emerald-200 tracking-wider uppercase block">
                        {{ $isAdminUser ? 'Administrator' : ($isPengepulUser ? 'Pengepul Getah' : 'Petani Karet') }}
                    </span>
                </div>
            </a>
        </div>

        <!-- Sidebar Navigation Menu Items -->
        <div id="tour-sidebar-menu" class="flex-1 overflow-y-auto px-3 py-3.5 space-y-1 custom-scroll">
            @if($isAdminUser)
                <div class="text-[11px] font-bold text-accent uppercase tracking-wider px-3 mb-1.5">
                    <span>Menu Administrator</span>
                </div>

                <a href="{{ route('admin.dashboard') }}" id="tour-side-admin-dashboard" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.index') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center transition-colors {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.index') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Dashboard Admin</span>
                </a>

                <a href="{{ route('admin.users') }}" id="tour-side-admin-users" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('admin.users*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-users-gear w-5 text-center transition-colors {{ request()->routeIs('admin.users*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Kelola Pengguna</span>
                </a>
            @elseif($isPengepulUser)
                <div class="text-[11px] font-bold text-emerald-200/80 uppercase tracking-wider px-3 mb-1.5">
                    <span>Menu Pengepul</span>
                </div>

                <!-- 1. Beranda Pengepul -->
                <a href="{{ route('pengepul.dashboard') }}" id="tour-side-pengepul-beranda" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('pengepul.dashboard') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-house w-5 text-center transition-colors {{ request()->routeIs('pengepul.dashboard') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Beranda Pengepul</span>
                </a>

                <!-- 2. Harga & Lapak -->
                <a href="{{ route('pengepul.harga') }}" id="tour-side-pengepul-harga" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('pengepul.harga*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-tags w-5 text-center transition-colors {{ request()->routeIs('pengepul.harga*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Harga &amp; Lapak</span>
                </a>

                <!-- 3. Daftar Petani -->
                <a href="{{ route('pengepul.petani') }}" id="tour-side-pengepul-petani" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('pengepul.petani*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-people-group w-5 text-center transition-colors {{ request()->routeIs('pengepul.petani*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Daftar Petani</span>
                </a>

                <!-- 4. Pesan Chat Petani -->
                <a href="{{ route('chat.index') }}" id="tour-side-pengepul-chat" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('chat.*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-comments w-5 text-center transition-colors {{ request()->routeIs('chat.*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                        <span>Pesan Chat</span>
                    </span>
                    <span data-chat-unread-badge class="{{ $unreadChatCount > 0 ? 'inline-flex' : 'hidden' }} items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-accent text-[#0D2E2B] text-[11px] font-extrabold shadow-xs">
                        {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                    </span>
                </a>
            @else
                <div class="text-[11px] font-bold text-emerald-200/80 uppercase tracking-wider px-3 mb-1.5">
                    <span>Menu Utama</span>
                </div>

                <!-- 1. Beranda -->
                <a href="{{ route('beranda') }}" id="tour-side-beranda" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('beranda') || request()->routeIs('dashboard') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-house w-5 text-center transition-colors {{ request()->routeIs('beranda') || request()->routeIs('dashboard') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Beranda</span>
                </a>

                <!-- 2. Cuaca & Rekomendasi Waktu Ngaret -->
                <a href="{{ route('cuaca') }}" id="tour-side-cuaca" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('cuaca*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-cloud-sun w-5 text-center transition-colors {{ request()->routeIs('cuaca*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Cuaca &amp; Rekomendasi</span>
                </a>

                <!-- 3. Catat Hasil Sadapan -->
                <a href="{{ route('catat-hasil') }}" id="tour-side-catat" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('catat-hasil*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-pen-to-square w-5 text-center transition-colors {{ request()->routeIs('catat-hasil*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Catat Hasil</span>
                </a>

                <!-- 4. Harga Getah & Penjualan -->
                <a href="{{ route('harga-getah') }}" id="tour-side-harga" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('harga-jual*') || request()->routeIs('harga-getah*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-tags w-5 text-center transition-colors {{ request()->routeIs('harga-jual*') || request()->routeIs('harga-getah*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Harga Getah</span>
                </a>

                <!-- 5. Riwayat Sadapan & Penjualan -->
                <a href="{{ route('riwayat') }}" id="tour-side-riwayat" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('riwayat*') || request()->routeIs('hasil-sadapan*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-clock-rotate-left w-5 text-center transition-colors {{ request()->routeIs('riwayat*') || request()->routeIs('hasil-sadapan*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Riwayat Sadapan</span>
                </a>

                <div class="text-[11px] font-bold text-emerald-200/80 uppercase tracking-wider px-3 mt-3.5 mb-1.5">Pengepul &amp; Komunikasi</div>

                <!-- 6. Direktori Pengepul -->
                <a href="{{ route('petani.pengepul') }}" id="tour-side-pengepul" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('petani.pengepul*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <i class="fa-solid fa-store w-5 text-center transition-colors {{ request()->routeIs('petani.pengepul*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                    <span>Daftar Pengepul</span>
                </a>

                <!-- 7. Pesan Chat Terhubung -->
                <a href="{{ route('chat.index') }}" id="tour-side-chat" class="flex items-center justify-between px-3 py-2 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('chat.*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-comments w-5 text-center transition-colors {{ request()->routeIs('chat.*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                        <span>Pesan Chat</span>
                    </span>
                    <span data-chat-unread-badge class="{{ $unreadChatCount > 0 ? 'inline-flex' : 'hidden' }} items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-accent text-[#0D2E2B] text-[11px] font-extrabold shadow-xs">
                        {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                    </span>
                </a>
            @endif

            @if($isAdminUser)
                <div class="text-[11px] font-bold text-emerald-200/80 uppercase tracking-wider px-3 mt-3.5 mb-1.5">Akun</div>
            @else
                <div class="text-[11px] font-bold text-emerald-200/80 uppercase tracking-wider px-3 mt-3.5 mb-1.5">Bantuan &amp; Panduan</div>

                <!-- Kontak & Bantuan (Membuka Modal Bantuan Cepat WhatsApp & Layanan) -->
                <button type="button" id="tour-side-bantuan" onclick="bukaModalBantuan()" class="w-full text-left flex items-center justify-between px-3 py-2 rounded-xl text-sm font-semibold text-emerald-50/90 hover:bg-white/10 hover:text-white transition-all group">
                    <div class="flex items-center gap-3">
                        <i class="fa-brands fa-whatsapp w-5 text-center text-emerald-300 text-base group-hover:scale-110 transition-transform"></i>
                        <span>Kontak &amp; Bantuan</span>
                    </div>
                </button>
            @endif

            <!-- Pengaturan Akun -->
            <a href="{{ route('akun') }}" id="tour-side-pengaturan-akun" class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm font-semibold transition-all group {{ request()->routeIs('akun*') ? 'bg-white/15 text-white shadow-inner font-bold border-l-4 border-accent' : 'text-emerald-50/90 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                <i class="fa-solid fa-user-gear w-5 text-center transition-colors {{ request()->routeIs('akun*') ? 'text-accent' : 'text-emerald-200 group-hover:text-accent' }}"></i>
                <span>Pengaturan Akun</span>
            </a>
        </div>

        <!-- Sidebar Footer / Info Akun & Tombol Keluar (Tanpa Link Ganda ke Pengaturan Akun) -->
        <div id="tour-side-akun" class="p-3 border-t border-white/10 bg-black/20 space-y-2">
            <div class="flex items-center gap-2.5 px-2 py-1.5 rounded-xl bg-white/5 border border-white/10">
                <div class="w-9 h-9 rounded-full overflow-hidden bg-primary-light/80 text-white flex items-center justify-center font-bold text-sm ring-1 ring-accent/40 shadow-xs shrink-0">
                    <img data-current-user-avatar-img src="{{ $authAvatarUrl ?: '' }}" alt="Foto profil"
                        class="w-full h-full object-cover {{ $authAvatarUrl ? '' : 'hidden' }}">
                    <i data-current-user-avatar-fallback class="fa-solid {{ $isAdminUser ? 'fa-shield-halved' : ($isPengepulUser ? 'fa-store' : 'fa-user') }} {{ $authAvatarUrl ? 'hidden' : '' }}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->nama_lengkap ?? 'Petani Karet' }}</p>
                    <p class="text-[11px] text-emerald-200/85 truncate">{{ auth()->user()->email ?? 'petani@gmail.com' }}</p>
                </div>
            </div>
            <button type="button" id="sidebar-logout-btn" onclick="bukaModalKeluar()"
                class="w-full py-2 px-3 rounded-xl bg-rose-500/15 hover:bg-rose-600 text-rose-100 hover:text-white border border-rose-400/25 text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors"
                title="Keluar dari Akun" aria-label="Keluar dari Akun">
                <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                <span>Keluar</span>
            </button>
        </div>
    </aside>

    <!-- Main Content Wrapper (Ringan tanpa layer blur berat; tanpa overflow-hidden agar modal fixed & sticky header stabil) -->
    <div class="flex-1 flex flex-col min-w-0 bg-[#F8FAFA] overflow-x-clip">
        <!-- Top Dashboard Header Bar -->
        <header class="h-16 bg-[#0D2E2B] bg-batik-daun lg:bg-white lg:before:hidden border-b border-white/10 lg:border-emerald-900/10 px-3 sm:px-6 flex items-center justify-between sticky top-0 z-30 shadow-xs overflow-hidden">
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Brand Logo on Mobile (Hijau Hutan Tua & Lime Selaras Header Publik) -->
                <a href="{{ $homeDashboardUrl }}" class="lg:hidden flex items-center gap-2 group" title="Kembali ke Beranda Dashboard">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-[#A1B307] to-[#B5C70B] flex items-center justify-center text-primary-dark shadow-xs shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-leaf text-white text-xs"></i>
                    </div>
                    <div>
                        <span class="text-base font-extrabold tracking-tight text-white leading-none block">SIP<span class="text-accent">Karet</span></span>
                        <span class="text-[10px] font-bold text-emerald-100 tracking-wide uppercase block">{{ $isAdminUser ? 'Administrator' : ($isPengepulUser ? 'Pengepul Getah' : 'Petani Karet') }}</span>
                    </div>
                </a>

                <!-- Title, Access Status Pill & Date on Desktop -->
                <div class="hidden lg:flex items-center gap-3">
                    <div>
                        <h1 class="text-sm sm:text-base font-bold text-slate-900 leading-tight">
                            @yield('header_title', 'Sistem Informasi Petani Karet')
                        </h1>
                        <p class="text-xs text-slate-600">
                            {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }} &bull; {{ auth()->user()?->kabupaten ?: 'Riau' }}
                        </p>
                    </div>
                    @if($isAdminUser)
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-purple-50 text-purple-800 border border-purple-200 text-[11px] font-bold hover:bg-purple-100 transition-colors" title="Panel Administrator">
                            <i class="fa-solid fa-shield-halved text-[10px]"></i>
                            <span>Administrator</span>
                        </a>
                    @elseif($isPengepulUser && auth()->user()?->hasTwoFactorEnabled())
                        <a href="{{ route('akun') }}#keamanan-2fa" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold hover:bg-emerald-100 transition-colors" title="Verifikasi 2 Langkah aktif">
                            <i class="fa-solid fa-store text-[10px]"></i>
                            <span>Pengepul Terverifikasi</span>
                        </a>
                    @elseif($isPengepulUser)
                        <a href="{{ route('akun') }}#keamanan-2fa" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-teal-50 text-teal-800 border border-teal-200/80 text-[11px] font-bold hover:bg-teal-100 transition-colors" title="Aktifkan Verifikasi 2 Langkah di Pengaturan Akun">
                            <i class="fa-solid fa-store text-[10px]"></i>
                            <span>Pengepul</span>
                        </a>
                    @elseif(auth()->user()?->hasTwoFactorEnabled())
                        <a href="{{ route('akun') }}#keamanan-2fa" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold hover:bg-emerald-100 transition-colors" title="Verifikasi 2 Langkah aktif">
                            <i class="fa-solid fa-circle-check text-[10px]"></i>
                            <span>Petani Terverifikasi</span>
                        </a>
                    @elseif(auth()->check() && ! auth()->user()->isAdmin())
                        <a href="{{ route('akun') }}#keamanan-2fa" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200/80 text-[11px] font-bold hover:bg-amber-100 transition-colors" title="Aktifkan Verifikasi 2 Langkah di Pengaturan Akun">
                            <span>Petani</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Aksi Topbar Khusus Mobile (Di Desktop seluruh fungsi ini sudah tersedia di Sidebar Kiri agar tidak duplikat) -->
            <div class="lg:hidden flex items-center gap-2">
                @if(! $isAdminUser)
                    <!-- Tombol Aktifkan Notifikasi HP 1-Ketuk (Otomatis hilang setelah diizinkan/ditolak) -->
                    <button type="button" data-notif-enable-btn onclick="window.sipkaretNotifications?.requestPermission()"
                        class="hidden inline-flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-bold border border-amber-300/80 shadow-2xs transition-all active:scale-95"
                        title="Aktifkan notifikasi chat di HP" aria-label="Aktifkan notifikasi chat di HP">
                        <i class="fa-solid fa-bell text-amber-700 text-xs"></i>
                        <span>Notif</span>
                    </button>

                    <!-- Tombol Bantuan Cepat WhatsApp -->
                    <button type="button" id="tour-dash-btn-bantuan" onclick="bukaModalBantuan()" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold border border-emerald-200/90 shadow-2xs transition-all active:scale-95" title="Bantuan Petani via WhatsApp">
                        <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i>
                    </button>
                @endif

                <!-- Tombol Keluar Langsung (Khusus Mobile) -->
                <button type="button" id="tour-dash-btn-keluar" onclick="bukaModalKeluar()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold border border-rose-200/90 shadow-2xs transition-all active:scale-95 group" title="Keluar dari Akun">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs text-rose-600 group-hover:translate-x-0.5 transition-transform"></i>
                    <span>Keluar</span>
                </button>
            </div>

            <!-- Sapaan Ramah Desktop (Informatif, Tanpa Tombol Duplikat) -->
            @php
                $jamWib = (int) \Carbon\Carbon::now('Asia/Jakarta')->format('H');
                $sapaanWaktu = match (true) {
                    $jamWib >= 4 && $jamWib < 11 => 'Selamat Pagi',
                    $jamWib >= 11 && $jamWib < 15 => 'Selamat Siang',
                    $jamWib >= 15 && $jamWib < 18 => 'Selamat Sore',
                    default => 'Selamat Malam',
                };
            @endphp
            <div class="hidden lg:flex items-center gap-3">
                @if(! $isAdminUser)
                    <button type="button" data-notif-enable-btn onclick="window.sipkaretNotifications?.requestPermission()"
                        class="hidden inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 hover:bg-amber-100 text-amber-800 text-[11px] font-bold border border-amber-200/90 transition-colors"
                        title="Aktifkan notifikasi pesan chat di perangkat ini">
                        <i class="fa-solid fa-bell text-amber-600 text-[11px]"></i>
                        <span>Aktifkan Notifikasi</span>
                    </button>
                @endif
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-800 leading-tight">
                        Halo, <span class="text-[#1A5A54]">{{ auth()->user()->nama_lengkap ?? 'Petani Karet' }}</span>
                    </p>
                    <p class="text-[11px] text-slate-500 leading-tight mt-0.5">
                        {{ $sapaanWaktu }} &bull; {{ auth()->user()?->kabupaten ? auth()->user()->kabupaten.', ' : '' }}{{ auth()->user()?->roleLabel() ?? 'Petani Karet' }}
                    </p>
                </div>
                <a href="{{ route('akun') }}" class="w-9 h-9 rounded-full overflow-hidden {{ $isAdminUser ? 'bg-purple-50 border-purple-200 text-purple-700' : 'bg-emerald-50 border-emerald-200/80 text-[#1A5A54]' }} border flex items-center justify-center text-sm shrink-0" title="Pengaturan Akun & Foto Profil">
                    <img data-current-user-avatar-img src="{{ $authAvatarUrl ?: '' }}" alt="Foto profil"
                        class="w-full h-full object-cover {{ $authAvatarUrl ? '' : 'hidden' }}">
                    <i data-current-user-avatar-fallback class="fa-solid {{ $isAdminUser ? 'fa-shield-halved' : ($isPengepulUser ? 'fa-store' : 'fa-seedling') }} {{ $authAvatarUrl ? 'hidden' : '' }}"></i>
                </a>
            </div>

            <!-- Scroll Progress Indicator (Sleek & Ultra-Responsive) -->
            <div id="scroll-progress-container" class="absolute bottom-0 inset-x-0 h-[2.5px] bg-slate-100/80 overflow-hidden pointer-events-none">
                <div id="scroll-progress-bar" class="h-full w-0 bg-gradient-to-r from-emerald-500 via-[#1A5A54] to-[#A1B307] transition-[width] duration-75 ease-out shadow-[0_0_8px_rgba(161,179,7,0.7)]"></div>
            </div>
        </header>

        <!-- Main Workspace Slot (Tanpa transform/z-index agar semua modal fixed selalu menempel pas di layar HP & Desktop) -->
        <main class="flex-1 {{ request()->routeIs('chat.*') ? 'p-0 pb-16 lg:pb-0' : 'p-3.5 sm:p-6 pb-24 lg:pb-8' }} w-full">
            @yield('subcontent')
        </main>
    </div>
</div>

<!-- Docked Bottom Navigation Bar Mobile (Akses 1-Sentuhan Jempol + Menu Panah Ke Atas pada Catat) -->
@php
    $isCatatGroupActive = request()->routeIs('catat-hasil*')
        || request()->routeIs('cuaca*')
        || request()->routeIs('harga-jual*')
        || request()->routeIs('harga-getah*')
        || request()->routeIs('riwayat*')
        || request()->routeIs('hasil-sadapan*');
@endphp
<nav id="tour-dash-bottom-nav"
     @if(! $isPengepulUser && ! $isAdminUser) x-data="{ openCatatMenu: false }" @keydown.escape.window="openCatatMenu = false" @endif
     class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/98 backdrop-blur-xl border-t border-slate-200 shadow-[0_-4px_25px_rgba(0,0,0,0.06)]"
     style="padding-bottom: env(safe-area-inset-bottom, 0px);">

    @if(! $isPengepulUser && ! $isAdminUser)
        <!-- Backdrop penutup drop-up menu saat tap area luar -->
        <div x-show="openCatatMenu" x-cloak @click="openCatatMenu = false"
             class="fixed inset-0 bottom-16 bg-slate-900/30 backdrop-blur-[1px] z-30"></div>

        <!-- Menu Panah Ke Atas untuk Catat, Cuaca, Harga, & Riwayat -->
        <div id="mobile-catat-dropup" x-show="openCatatMenu" x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-2 scale-95"
             role="menu" aria-label="Menu Aktivitas Kebun & Pembukuan"
             class="absolute bottom-full left-1/2 -translate-x-1/2 w-[calc(100%-1.5rem)] max-w-md mb-2.5 z-50">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl p-3">
                <div class="flex items-center justify-between px-1.5 pb-2 mb-2.5 border-b border-slate-100">
                    <span class="text-xs font-extrabold text-slate-700">Pilih Menu Aktivitas &amp; Catatan</span>
                    <button type="button" @click="openCatatMenu = false" class="text-slate-600 hover:text-slate-900 p-1" aria-label="Tutup menu">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <a href="{{ route('catat-hasil') }}" role="menuitem"
                       class="flex items-center gap-2.5 p-3 rounded-xl border transition-all {{ request()->routeIs('catat-hasil*') ? 'bg-emerald-50 border-primary/50 text-primary' : 'bg-slate-50 hover:bg-emerald-50/70 border-slate-200/80 text-slate-900' }}">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center text-sm shrink-0 {{ request()->routeIs('catat-hasil*') ? 'bg-primary text-white' : 'bg-white text-primary border border-slate-200' }}">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[13px] font-extrabold leading-tight truncate">Catat Hasil</span>
                            <span class="block text-[11px] text-slate-600 truncate mt-0.5">Input timbangan</span>
                        </span>
                    </a>

                    <a href="{{ route('cuaca') }}" id="tour-nav-cuaca" role="menuitem"
                       class="flex items-center gap-2.5 p-3 rounded-xl border transition-all {{ request()->routeIs('cuaca*') ? 'bg-emerald-50 border-primary/50 text-primary' : 'bg-slate-50 hover:bg-emerald-50/70 border-slate-200/80 text-slate-900' }}">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center text-sm shrink-0 {{ request()->routeIs('cuaca*') ? 'bg-primary text-white' : 'bg-white text-primary border border-slate-200' }}">
                            <i class="fa-solid fa-cloud-sun"></i>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[13px] font-extrabold leading-tight truncate">Cuaca &amp; Sadap</span>
                            <span class="block text-[11px] text-slate-600 truncate mt-0.5">Prakiraan kebun</span>
                        </span>
                    </a>

                    <a href="{{ route('harga-getah') }}" id="tour-nav-harga" role="menuitem"
                       class="flex items-center gap-2.5 p-3 rounded-xl border transition-all {{ request()->routeIs('harga-jual*') || request()->routeIs('harga-getah*') ? 'bg-emerald-50 border-primary/50 text-primary' : 'bg-slate-50 hover:bg-emerald-50/70 border-slate-200/80 text-slate-900' }}">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center text-sm shrink-0 {{ request()->routeIs('harga-jual*') || request()->routeIs('harga-getah*') ? 'bg-primary text-white' : 'bg-white text-primary border border-slate-200' }}">
                            <i class="fa-solid fa-tags"></i>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[13px] font-extrabold leading-tight truncate">Harga Getah</span>
                            <span class="block text-[11px] text-slate-600 truncate mt-0.5">Harga &amp; jual</span>
                        </span>
                    </a>

                    <a href="{{ route('riwayat') }}" id="tour-nav-riwayat" role="menuitem"
                       class="flex items-center gap-2.5 p-3 rounded-xl border transition-all {{ request()->routeIs('riwayat*') || request()->routeIs('hasil-sadapan*') ? 'bg-emerald-50 border-primary/50 text-primary' : 'bg-slate-50 hover:bg-emerald-50/70 border-slate-200/80 text-slate-900' }}">
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center text-sm shrink-0 {{ request()->routeIs('riwayat*') || request()->routeIs('hasil-sadapan*') ? 'bg-primary text-white' : 'bg-white text-primary border border-slate-200' }}">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[13px] font-extrabold leading-tight truncate">Riwayat</span>
                            <span class="block text-[11px] text-slate-600 truncate mt-0.5">Arsip &amp; Sampah</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    @endif

    @if($isAdminUser)
        <div class="grid grid-cols-3 items-center h-16 max-w-md mx-auto px-1 relative z-40 bg-white/98">
            <a href="{{ route('admin.dashboard') }}" id="tour-nav-admin-dashboard" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.index') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-chart-pie text-base mb-1 {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.index') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Admin</span>
            </a>

            <a href="{{ route('admin.users') }}" id="tour-nav-admin-users" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('admin.users*') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-users-gear text-base mb-1 {{ request()->routeIs('admin.users*') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Pengguna</span>
            </a>

            <a href="{{ route('akun') }}" id="tour-nav-admin-akun" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('akun*') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-user text-base mb-1 {{ request()->routeIs('akun*') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Akun</span>
            </a>
        </div>
    @elseif($isPengepulUser)
        <div class="grid grid-cols-5 items-center h-16 max-w-md mx-auto px-1 relative z-40 bg-white/98">
            <a href="{{ route('pengepul.dashboard') }}" id="tour-nav-pengepul-beranda" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('pengepul.dashboard') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-house text-base mb-1 {{ request()->routeIs('pengepul.dashboard') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Beranda</span>
            </a>

            <a href="{{ route('pengepul.harga') }}" id="tour-nav-pengepul-harga" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('pengepul.harga*') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-tags text-base mb-1 {{ request()->routeIs('pengepul.harga*') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Harga</span>
            </a>

            <a href="{{ route('pengepul.petani') }}" id="tour-nav-pengepul-petani" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('pengepul.petani*') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-people-group text-base mb-1 {{ request()->routeIs('pengepul.petani*') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Petani</span>
            </a>

            <a href="{{ route('chat.index') }}" id="tour-nav-pengepul-chat" class="relative flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('chat.*') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <span class="relative inline-flex">
                    <i class="fa-solid fa-comments text-base mb-1 {{ request()->routeIs('chat.*') ? 'text-primary' : 'text-slate-600' }}"></i>
                    <span data-chat-unread-badge class="{{ $unreadChatCount > 0 ? 'inline-flex' : 'hidden' }} -top-1 -right-2.5 absolute items-center justify-center min-w-[16px] h-4 px-1 rounded-full bg-rose-600 text-white text-[10px] font-extrabold">
                        {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                    </span>
                </span>
                <span class="text-[11px] leading-tight">Chat</span>
            </a>

            <a href="{{ route('akun') }}" id="tour-nav-pengepul-akun" class="flex flex-col items-center justify-center py-1 transition-all {{ request()->routeIs('akun*') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-user text-base mb-1 {{ request()->routeIs('akun*') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Akun</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-5 items-center h-16 max-w-md mx-auto px-1 relative z-40 bg-white/98">
            <!-- 1. Beranda -->
            <a href="{{ route('beranda') }}" id="tour-nav-beranda" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('beranda') || request()->routeIs('dashboard') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-house text-base mb-1 {{ request()->routeIs('beranda') || request()->routeIs('dashboard') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Beranda</span>
            </a>

            <!-- 2. Catat + Panah Ke Atas (Buka Catat, Cuaca, Harga, Riwayat) -->
            <button type="button" id="tour-nav-catat"
                    @click="openCatatMenu = !openCatatMenu"
                    :aria-expanded="openCatatMenu.toString()"
                    aria-controls="mobile-catat-dropup"
                    aria-haspopup="menu"
                    class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ $isCatatGroupActive ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <span class="relative inline-flex items-center">
                    <i class="fa-solid fa-pen-to-square text-base mb-1 {{ $isCatatGroupActive ? 'text-primary' : 'text-slate-600' }}"></i>
                    <i class="fa-solid fa-chevron-up text-[9px] -top-1 -right-2.5 absolute transition-transform duration-150 {{ $isCatatGroupActive ? 'text-primary' : 'text-slate-600' }}"
                       :class="openCatatMenu ? 'rotate-180' : ''"></i>
                </span>
                <span class="text-[11px] leading-tight">Catat</span>
            </button>

            <!-- 3. Daftar Pengepul -->
            <a href="{{ route('petani.pengepul') }}" id="tour-nav-pengepul" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('petani.pengepul*') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-store text-base mb-1 {{ request()->routeIs('petani.pengepul*') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Pengepul</span>
            </a>

            <!-- 4. Pesan Chat -->
            <a href="{{ route('chat.index') }}" id="tour-nav-chat" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('chat.*') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <span class="relative inline-flex">
                    <i class="fa-solid fa-comments text-base mb-1 {{ request()->routeIs('chat.*') ? 'text-primary' : 'text-slate-600' }}"></i>
                    <span data-chat-unread-badge class="{{ $unreadChatCount > 0 ? 'inline-flex' : 'hidden' }} -top-1 -right-2.5 absolute items-center justify-center min-w-[16px] h-4 px-1 rounded-full bg-rose-600 text-white text-[10px] font-extrabold">
                        {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                    </span>
                </span>
                <span class="text-[11px] leading-tight">Chat</span>
            </a>

            <!-- 5. Akun Saya -->
            <a href="{{ route('akun') }}" id="tour-nav-akun" class="flex flex-col items-center justify-center py-1 transition-all active:scale-95 {{ request()->routeIs('akun*') ? 'text-primary font-extrabold' : 'text-slate-600 hover:text-slate-900 font-semibold' }}">
                <i class="fa-solid fa-user text-base mb-1 {{ request()->routeIs('akun*') ? 'text-primary' : 'text-slate-600' }}"></i>
                <span class="text-[11px] leading-tight">Akun</span>
            </a>
        </div>
    @endif
</nav>

<!-- Modal Peringatan Sesi Akan Berakhir (Sesuai Figma P12-K3-Sesi-Peringatan) -->
<div id="modal-peringatan-sesi" class="fixed inset-0 z-[60] bg-slate-900/60 hidden flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="judul-peringatan-sesi">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-amber-100">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-bold mb-3">
            <i class="fa-solid fa-clock"></i>
            <span>Peringatan Keamanan Sesi</span>
        </span>
        <h3 id="judul-peringatan-sesi" class="text-lg font-extrabold text-slate-900 tracking-tight mb-1.5">
            Sesi Anda Akan Berakhir dalam <span id="hitung-mundur-sesi" class="text-amber-700 font-mono">02:00</span>
        </h3>
        <p class="text-xs text-slate-600 mb-6 leading-relaxed">
            Demi keamanan akun Anda, sesi akan berakhir otomatis jika tidak ada aktivitas. Jangan khawatir, isian formulir Anda tetap tersimpan sementara di perangkat ini.
        </p>
        <div class="flex items-center gap-3">
            <button type="button" onclick="perpanjangSesiAktif()" class="flex-1 py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs font-bold shadow-md shadow-[#144842]/20 transition-colors">
                Tetap Masuk
            </button>
            <form action="{{ route('logout') }}" method="POST" class="flex-1">
                @csrf
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-bold transition-colors">
                    Keluar Sekarang
                </button>
            </form>
        </div>
    </div>
</div>

@if(auth()->check() && ! auth()->user()->isAdmin() && auth()->user()->privacy_consent_at === null)
    <!-- Modal Persetujuan Privasi Granular (Sesuai Figma P13-K2-Consent-Dialog, Tanpa Dark Pattern) -->
    <div id="modal-persetujuan-privasi" class="fixed inset-0 z-[60] bg-slate-900/60 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="judul-privasi-modal">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 max-h-[92vh] overflow-y-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-bold mb-3">
                <i class="fa-solid fa-user-shield"></i>
                <span>Privasi Data</span>
            </span>
            <h3 id="judul-privasi-modal" class="text-lg font-extrabold text-slate-900 tracking-tight mb-1">
                Kelola Persetujuan Data Anda
            </h3>
            <p class="text-xs text-slate-600 mb-5 leading-relaxed">
                Pilih data yang Anda izinkan untuk digunakan oleh SIPKaret. Pilihan opsional nonaktif secara bawaan dan dapat diubah kapan saja melalui <a href="{{ route('akun') }}#pengaturan-privasi" class="text-[#144842] font-bold hover:underline">Pengaturan Akun</a>.
            </p>

            <form id="form-consent-granular" action="{{ route('akun.privasi') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="privacy_profil_privat" value="1">

                <!-- 1. Layanan Inti (Wajib) -->
                <div class="flex items-start justify-between gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                    <div>
                        <p class="text-xs font-bold text-slate-900">Layanan Inti (Wajib)</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Autentikasi akun dan penyimpanan catatan hasil kebun Anda.</p>
                    </div>
                    <input type="checkbox" checked disabled class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#144842]">
                </div>

                <!-- 2. Analitik Panen Anonim (Opsional, default OFF) -->
                <label class="flex items-start justify-between gap-3 p-3.5 rounded-xl bg-white border border-slate-200 hover:border-[#144842]/40 cursor-pointer transition-colors">
                    <div>
                        <p class="text-xs font-bold text-slate-900">Analitik Cuaca &amp; Panen Anonim</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Statistik tren panen wilayah tanpa menyertakan identitas pribadi Anda.</p>
                    </div>
                    <input type="checkbox" name="privacy_analitik_anonim" value="1" class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#144842] focus:ring-[#144842]">
                </label>

                <!-- 3. Info Harga & Penyuluhan (Opsional, default OFF) -->
                <label class="flex items-start justify-between gap-3 p-3.5 rounded-xl bg-white border border-slate-200 hover:border-[#144842]/40 cursor-pointer transition-colors">
                    <div>
                        <p class="text-xs font-bold text-slate-900">Info Harga &amp; Penyuluhan</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Notifikasi pembaruan harga getah daerah melalui email berkala.</p>
                    </div>
                    <input type="checkbox" name="privacy_notifikasi_harga" value="1" class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#144842] focus:ring-[#144842]">
                </label>

                <!-- Tombol Setara Secara Visual (Anti-Dark Pattern) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3">
                    <button type="submit" name="cabut_opsional" value="1"
                        class="w-full py-2.5 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 text-xs font-bold transition-colors">
                        Tolak Semua Opsional
                    </button>
                    <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs font-bold shadow-md shadow-[#144842]/20 transition-colors">
                        Simpan Pilihan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

<!-- Modal Konfirmasi Keluar (Sesuai Figma 05c_Konfirmasi_Keluar) -->
<div id="modal-keluar" class="fixed inset-0 z-[60] bg-slate-900/60 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 sm:p-7 text-center shadow-2xl border border-slate-100 transform transition-all">
        <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4 text-2xl shadow-xs ring-4 ring-rose-50/60">
            <i class="fa-solid fa-right-from-bracket"></i>
        </div>
        <h3 class="text-lg font-extrabold text-slate-900 tracking-tight mb-1.5">Keluar dari Akun</h3>
        <p class="text-xs text-slate-500 mb-6 leading-relaxed">
            Apakah Anda yakin ingin mengakhiri sesi dan keluar dari aplikasi SIPKaret?
        </p>
        <div class="flex items-center justify-center gap-3">
            <button onclick="tutupModalKeluar()" type="button" class="w-full py-2.5 rounded-xl border border-slate-300 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors">
                Batal
            </button>
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/20 transition-colors">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bantuan Petani (WhatsApp & Kontak Layanan) -->
<div id="modal-bantuan" class="fixed inset-0 z-[60] bg-slate-900/60 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 text-center shadow-2xl border border-slate-100 transform transition-all relative">
        <button onclick="tutupModalBantuan()" type="button" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100 transition-colors">
            <i class="fa-solid fa-xmark text-base"></i>
        </button>

        <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4 text-2xl shadow-sm">
            <i class="fa-brands fa-whatsapp"></i>
        </div>

        <h3 class="text-lg font-extrabold text-slate-900 tracking-tight mb-1">Pusat Bantuan SIPKaret</h3>
        <p class="text-xs text-slate-600 mb-6 leading-relaxed">
            Ada kendala saat menggunakan fitur aplikasi, masalah akun, atau pertanyaan lainnya? Hubungi kami langsung melalui WhatsApp atau halaman Kontak.
        </p>

        <div class="space-y-2.5 mb-5">
            <!-- Tombol Putar Ulang Tur Panduan Interaktif -->
            <button type="button" onclick="tutupModalBantuan(); mulaiTurDashboard();"
                class="w-full py-2.5 px-4 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-primary border border-emerald-200 text-xs sm:text-sm font-bold transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-compass text-sm"></i>
                <span>Putar Ulang Tur Panduan Aplikasi</span>
            </button>

            <!-- Tombol Chat WhatsApp Langsung (085181507600) -->
            <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Layanan SIPKaret, saya butuh bantuan terkait aplikasi.') }}"
                target="_blank" rel="noopener noreferrer"
                class="w-full py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs sm:text-sm font-bold shadow-md shadow-[#25D366]/25 transition-all flex items-center justify-center gap-2.5">
                <i class="fa-brands fa-whatsapp text-lg"></i>
                <span>Chat WhatsApp: 0851-8150-7600</span>
            </a>

            <!-- Tombol Email Resmi -->
            <a href="mailto:bantuansipkaret@gmail.com?subject={{ urlencode('Bantuan Aplikasi SIPKaret') }}"
                class="w-full py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-envelope text-sky-600 text-sm"></i>
                <span>Email: bantuansipkaret@gmail.com</span>
            </a>

            <!-- Tombol Buka Halaman Panduan & Kontak -->
            <div class="flex items-center justify-center gap-4 pt-1">
                <a href="{{ route('panduan') }}" target="_blank"
                    class="text-primary hover:text-primary-dark text-xs font-bold transition-all inline-flex items-center gap-1.5">
                    <span>Panduan Lengkap</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
                <span class="text-slate-300">&bull;</span>
                <a href="{{ route('kontak') }}" target="_blank"
                    class="text-primary hover:text-primary-dark text-xs font-bold transition-all inline-flex items-center gap-1.5">
                    <span>Halaman Kontak</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                </a>
            </div>
        </div>

        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-[11px] text-slate-500 text-left space-y-1">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-clock text-slate-400 text-xs"></i>
                <span><strong>Jam Layanan:</strong> Setiap Hari (07.00 - 18.00 WIB)</span>
            </div>
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-slate-400 text-xs"></i>
                <span><strong>Layanan:</strong> Riau & Seluruh Sentra Karet Indonesia</span>
            </div>
        </div>
    </div>
</div>

<script>
    function bukaModalBantuan() {
        document.getElementById('modal-bantuan').classList.remove('hidden');
    }

    function tutupModalBantuan() {
        document.getElementById('modal-bantuan').classList.add('hidden');
    }

    function bukaModalKeluar() {
        document.getElementById('modal-keluar').classList.remove('hidden');
    }

    function tutupModalKeluar() {
        document.getElementById('modal-keluar').classList.add('hidden');
    }

    // Pemantau Inaktivitas Sesi & Modal Peringatan 2 Menit Sebelum Sesi Berakhir
    (function initSessionTimeoutMonitor() {
        const modal = document.getElementById('modal-peringatan-sesi');
        const countdownEl = document.getElementById('hitung-mundur-sesi');
        if (!modal || !countdownEl) return;

        const sessionMinutes = Math.max(5, Number({{ (int) config('session.lifetime', 120) }}));
        const warningLeadMs = 2 * 60 * 1000;
        const idleBeforeWarningMs = Math.max(60000, sessionMinutes * 60 * 1000 - warningLeadMs);

        let idleTimer = null;
        let countdownTimer = null;
        let remainingSec = 120;

        function formatSec(sec) {
            const m = String(Math.floor(sec / 60)).padStart(2, '0');
            const s = String(sec % 60).padStart(2, '0');
            return m + ':' + s;
        }

        function showWarning() {
            remainingSec = 120;
            countdownEl.textContent = formatSec(remainingSec);
            modal.classList.remove('hidden');
            clearInterval(countdownTimer);
            countdownTimer = setInterval(function() {
                remainingSec--;
                countdownEl.textContent = formatSec(Math.max(0, remainingSec));
                if (remainingSec <= 0) {
                    clearInterval(countdownTimer);
                    window.location.href = '{{ route("login") }}';
                }
            }, 1000);
        }

        function resetIdle() {
            if (!modal.classList.contains('hidden')) return;
            clearTimeout(idleTimer);
            idleTimer = setTimeout(showWarning, idleBeforeWarningMs);
        }

        window.perpanjangSesiAktif = async function() {
            clearInterval(countdownTimer);
            try {
                const res = await fetch('{{ route("sesi.perpanjang") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data && data.csrf_token) {
                    document.querySelectorAll('input[name="_token"]').forEach(function(inp) {
                        inp.value = data.csrf_token;
                    });
                }
            } catch (e) {
                // Abaikan jika jaringan lambat; tetap lanjutkan sesi di klien
            }
            modal.classList.add('hidden');
            resetIdle();
        };

        ['click', 'keydown', 'scroll', 'touchstart'].forEach(function(evt) {
            window.addEventListener(evt, resetIdle, { passive: true });
        });
        resetIdle();
    })();

    function mulaiTurDashboard() {
        if (typeof window.driver === 'undefined' || typeof window.driver.js === 'undefined') {
            console.warn('Driver.js belum siap');
            return;
        }

        const isMobile = window.innerWidth < 1024;
        const userRole = @json($isAdminUser ? 'admin' : ($isPengepulUser ? 'pembeli' : 'petani'));
        const steps = [];

        // 1. Header Dashboard
        steps.push({
            element: 'header',
            popover: {
                title: 'Header Dashboard SIPKaret',
                description: isMobile
                    ? 'Bagian atas menampilkan logo peran Anda, tombol aktifkan Notif HP (bila belum aktif), pusat Bantuan WhatsApp (termasuk putar ulang tur ini), dan tombol Keluar.'
                    : 'Bagian atas menampilkan judul halaman aktif, tanggal hari ini, tombol Notifikasi pesan, serta profil cepat Anda.',
                side: 'bottom',
                align: 'start'
            }
        });

        // 2. Navigasi sesuai Peran & Ukuran Layar
        if (userRole === 'admin') {
            if (isMobile) {
                steps.push(
                    {
                        element: '#tour-nav-admin-dashboard',
                        popover: { title: 'Tab Dashboard Admin', description: 'Ringkasan total petani, pengepul aktif, catatan getah, dan statistik platform secara real-time.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-admin-users',
                        popover: { title: 'Tab Kelola Pengguna', description: 'Cari pengguna, ubah peran (Petani / Pengepul / Admin), moderasi status lapak, atau hapus akun.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-admin-akun',
                        popover: { title: 'Tab Akun Admin', description: 'Kelola foto profil, kata sandi, Verifikasi 2 Langkah (2FA), dan sesi perangkat aktif.', side: 'top', align: 'center' }
                    }
                );
            } else {
                steps.push(
                    {
                        element: '#tour-side-admin-dashboard',
                        popover: { title: 'Dashboard Admin', description: 'Pantau seluruh metrik utama platform SIPKaret dalam satu layar ringkas.', side: 'right', align: 'center' }
                    },
                    {
                        element: '#tour-side-admin-users',
                        popover: { title: 'Kelola Pengguna', description: 'Kelola peran, status lapak pengepul, dan informasi akun pengguna terdaftar.', side: 'right', align: 'center' }
                    }
                );
            }

            if (document.getElementById('tour-admin-hero')) {
                steps.push({
                    element: '#tour-admin-hero',
                    popover: { title: 'Panel Administrator', description: 'Akses cepat ke halaman Kelola Pengguna langsung dari spanduk atas.', side: 'bottom', align: 'start' }
                });
            }
            if (document.getElementById('tour-admin-stats')) {
                steps.push({
                    element: '#tour-admin-stats',
                    popover: { title: '6 Metrik Global Platform', description: 'Memantau jumlah petani, pengepul, lapak buka, pengguna online, wilayah terjangkau, dan obrolan aktif.', side: 'top', align: 'center' }
                });
            }
        } else if (userRole === 'pembeli') {
            if (isMobile) {
                steps.push(
                    {
                        element: '#tour-dash-bottom-nav',
                        popover: { title: 'Bar Menu Utama Pengepul', description: '5 tab praktis di bawah layar agar mudah diakses satu jempol saat mengelola lapak.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-pengepul-beranda',
                        popover: { title: 'Tab Beranda', description: 'Ringkasan 1 layar: status lapak buka/tutup, harga beli aktif, dan jumlah petani sekitar.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-pengepul-harga',
                        popover: { title: 'Tab Harga & Lapak', description: 'Perbarui harga beli getah harian per kg, nama lapak, alamat, dan status buka/tutup lapak.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-pengepul-petani',
                        popover: { title: 'Tab Daftar Petani', description: 'Lihat petani karet aktif per kabupaten dan langsung mulai obrolan chat.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-pengepul-chat',
                        popover: { title: 'Tab Pesan Chat (E2EE)', description: 'Chat real-time ala WhatsApp dengan petani: kirim foto, pesan suara, balas pesan, tautan, status Online & suara notifikasi khas.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-pengepul-akun',
                        popover: { title: 'Tab Pengaturan Akun', description: 'Atur foto profil galeri, keamanan 2FA, Kunci HP/PC, dan notifikasi HP.', side: 'top', align: 'center' }
                    }
                );
            } else {
                steps.push(
                    {
                        element: '#tour-side-pengepul-beranda',
                        popover: { title: 'Beranda Pengepul', description: 'Ringkasan singkat status lapak, harga beli aktif, dan aktivitas harian Anda.', side: 'right', align: 'center' }
                    },
                    {
                        element: '#tour-side-pengepul-harga',
                        popover: { title: 'Harga & Lapak', description: 'Atur harga beli per kg terbaru, nama usaha, alamat lapak, serta status buka/tutup.', side: 'right', align: 'center' }
                    },
                    {
                        element: '#tour-side-pengepul-petani',
                        popover: { title: 'Daftar Petani', description: 'Temukan petani karet di sekitar daerah Anda dan langsung ajak komunikasi.', side: 'right', align: 'center' }
                    },
                    {
                        element: '#tour-side-pengepul-chat',
                        popover: { title: 'Pesan Chat Terenkripsi (E2EE)', description: 'Terima tawaran getah, foto hasil panen (otomatis tajam & ringan), voice note, balasan ala WhatsApp, indikator Online, dan suara notif khas.', side: 'right', align: 'center' }
                    }
                );
            }

            if (document.getElementById('tour-pengepul-hero')) {
                steps.push({
                    element: '#tour-pengepul-hero',
                    popover: { title: 'Identitas Lapak Anda', description: 'Menampilkan foto profil, status Lapak Buka/Tutup, wilayah, dan nama lapak Anda.', side: 'bottom', align: 'start' }
                });
            }
            if (document.getElementById('tour-pengepul-stats')) {
                steps.push({
                    element: '#tour-pengepul-stats',
                    popover: { title: '4 Indikator Utama Pengepul', description: 'Ketuk kartu Harga Beli atau Status Lapak untuk langsung memperbarui info pembelian harian.', side: 'top', align: 'center' }
                });
            }
        } else {
            // Peran Petani Karet
            if (isMobile) {
                steps.push(
                    {
                        element: '#tour-dash-bottom-nav',
                        popover: { title: 'Bar Menu Utama di Bawah', description: 'Dirancang ergonomis di bawah layar agar mudah dijangkau satu jempol petani saat di kebun.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-beranda',
                        popover: { title: 'Tab Beranda', description: 'Ringkasan kebun: status cuaca hari ini, statistik panen bulanan, harga daerah, dan riwayat terakhir.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-catat',
                        popover: { title: 'Tab Catat & Menu Kebun (^)', description: 'Ketuk ikon Catat dengan panah ke atas untuk membuka Catat Hasil, Cuaca & Sadap, Harga Getah, dan Riwayat Sadapan.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-pengepul',
                        popover: { title: 'Tab Daftar Pengepul', description: 'Bandingkan harga beli harian dari pengepul aktif per kabupaten dan langsung mulai chat.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-chat',
                        popover: { title: 'Tab Pesan Chat (E2EE)', description: 'Chat langsung dengan pengepul ala WhatsApp: kirim kartu tawaran, foto, pesan suara, balas pesan (geser kanan / klik ⌄), status Online & suara notif khas.', side: 'top', align: 'center' }
                    },
                    {
                        element: '#tour-nav-akun',
                        popover: { title: 'Tab Pengaturan Akun', description: 'Ubah foto profil galeri, data kebun, keamanan 2FA, Kunci HP/PC, dan notifikasi HP.', side: 'top', align: 'center' }
                    }
                );
            } else {
                steps.push(
                    {
                        element: '#tour-sidebar-menu',
                        popover: { title: 'Sidebar Menu Utama', description: 'Navigasi lengkap untuk seluruh fitur kebun, harga daerah, daftar pengepul, dan chat.', side: 'right', align: 'start' }
                    },
                    {
                        element: '#tour-side-cuaca',
                        popover: { title: 'Cuaca & Rekomendasi', description: 'Prakiraan cuaca 10 sentra karet dan saran awal Sadap atau Tunda sebelum berangkat ke kebun.', side: 'right', align: 'center' }
                    },
                    {
                        element: '#tour-side-catat',
                        popover: { title: 'Catat Hasil Sadapan', description: 'Catat berat getah (kg) dan harga beli pengepul dengan kalkulator estimasi pendapatan otomatis.', side: 'right', align: 'center' }
                    },
                    {
                        element: '#tour-side-harga',
                        popover: { title: 'Harga Getah', description: 'Bandingkan harga beli pengepul aktif per daerah dan catatan penjualan petani sekitar.', side: 'right', align: 'center' }
                    },
                    {
                        element: '#tour-side-riwayat',
                        popover: { title: 'Riwayat Sadapan', description: 'Arsip pembukuan lengkap dengan filter bulan/tahun, detail transaksi, serta tombol ubah & hapus.', side: 'right', align: 'center' }
                    },
                    {
                        element: '#tour-side-pengepul',
                        popover: { title: 'Daftar Pengepul', description: 'Lihat daftar pengepul getah aktif lengkap dengan harga beli harian dan alamat lapaknya.', side: 'right', align: 'center' }
                    },
                    {
                        element: '#tour-side-chat',
                        popover: { title: 'Pesan Chat Terenkripsi (E2EE)', description: 'Chat real-time ala WhatsApp: kirim tawaran getah, foto (diperiksa sebelum kirim & klik untuk zoom), voice note, balas pesan, status Online & suara notifikasi khas.', side: 'right', align: 'center' }
                    }
                );
            }

            if (document.getElementById('tour-dash-hero')) {
                steps.push({
                    element: '#tour-dash-hero',
                    popover: { title: 'Kartu Selamat Datang Petani', description: 'Menampilkan profil kebun Anda beserta jalan pintas cepat untuk Cek Cuaca dan Catat Sadapan.', side: 'bottom', align: 'start' }
                });
            }
            if (document.getElementById('tour-dash-cuaca-summary')) {
                steps.push({
                    element: '#tour-dash-cuaca-summary',
                    popover: { title: 'Status Cuaca & Saran Hari Ini', description: 'Indikator cepat: hijau untuk SADAP (kondisi kondusif) atau merah untuk TUNDA saat berisiko hujan.', side: 'top', align: 'center' }
                });
            }
            if (document.getElementById('tour-dash-stats')) {
                steps.push({
                    element: '#tour-dash-stats',
                    popover: { title: 'Statistik & Indikator Pasar', description: '4 kartu pantau: Harga getah terkini, Total panen bulan ini, Sadapan hari ini, dan Waktu sadap terbaik.', side: 'top', align: 'center' }
                });
            }
        }

        // 3. Bantuan & Pengaturan Akun + Keluar
        steps.push({
            element: isMobile ? '#tour-dash-btn-bantuan' : '#tour-side-bantuan',
            popover: {
                title: 'Pusat Bantuan & Putar Ulang Tur',
                description: 'Butuh bantuan via WhatsApp atau ingin memutar ulang panduan interaktif ini kapan saja? Ketuk tombol Bantuan ini.',
                side: isMobile ? 'bottom' : 'right',
                align: 'center'
            }
        });

        if (!isMobile) {
            steps.push({
                element: '#tour-side-pengaturan-akun',
                popover: {
                    title: 'Pengaturan Akun & Keamanan',
                    description: 'Atur foto profil galeri, data wilayah, privasi, Verifikasi 2 Langkah (2FA), Kunci Perangkat, serta notifikasi.',
                    side: 'right',
                    align: 'center'
                }
            });
        }

        steps.push({
            element: isMobile ? '#tour-dash-btn-keluar' : '#sidebar-logout-btn',
            popover: {
                title: 'Tombol Keluar (Logout)',
                description: 'Gunakan tombol ini saat selesai memakai aplikasi pada perangkat bersama agar akun Anda tetap aman.',
                side: isMobile ? 'bottom' : 'right',
                align: 'end'
            }
        });

        const visibleSteps = steps.filter(function(step) {
            const el = document.querySelector(step.element);
            if (!el) return false;
            const rect = el.getBoundingClientRect();
            return rect.width > 0 && rect.height > 0;
        });

        if (visibleSteps.length === 0) return;

        const tourKey = 'sipkaret_dashboard_tour_v2_' + userRole;
        const driverObj = window.driver.js.driver({
            showProgress: true,
            animate: true,
            allowClose: true,
            overlayColor: 'rgba(13, 46, 43, 0.78)',
            popoverClass: 'sipkaret-tour-popover',
            nextBtnText: 'Lanjut &rarr;',
            prevBtnText: '&larr; Kembali',
            doneBtnText: 'Selesai &check;',
            progressText: '@{{current}} dari @{{total}}',
            steps: visibleSteps,
            onDestroyStarted: () => {
                driverObj.destroy();
                localStorage.setItem(tourKey, '1');
                localStorage.setItem('sipkaret_dashboard_tour_seen', '1');
            }
        });

        driverObj.drive();
    }

    // Auto-show tur interaktif saat Petani atau Pengepul pertama kali masuk beranda dashboard
    document.addEventListener('DOMContentLoaded', function() {
        const userRole = @json($isAdminUser ? 'admin' : ($isPengepulUser ? 'pembeli' : 'petani'));
        const isFirstRunHome = Boolean(document.getElementById('tour-dash-hero') || document.getElementById('tour-pengepul-hero'));
        const tourKey = 'sipkaret_dashboard_tour_v2_' + userRole;
        if (isFirstRunHome && !localStorage.getItem(tourKey) && !localStorage.getItem('sipkaret_dashboard_tour_seen')) {
            setTimeout(() => {
                mulaiTurDashboard();
            }, 1200);
        }
    });

    // Global sinkronisasi lencana pesan chat belum dibaca + Notifikasi HP (PWA Service Worker & Toast)
    window.updateSipkaretChatBadges = function(count) {
        const badges = document.querySelectorAll('[data-chat-unread-badge]');
        badges.forEach(function(badge) {
            if (count > 0) {
                badge.textContent = count > 99 ? '99+' : String(count);
                badge.classList.remove('hidden');
                badge.classList.add('inline-flex');
            } else {
                badge.textContent = '0';
                badge.classList.add('hidden');
                badge.classList.remove('inline-flex');
            }
        });
    };

    (function initSipkaretNotificationsAndPoller() {
        const isAdmin = {{ $isAdminUser ? 'true' : 'false' }};
        const currentUserId = {{ (int) ($authUser?->id_user ?? 0) }};
        const endpoint = @json(route('chat.unread'));
        const swUrl = @json(asset('sw.js'));
        const iconUrl = @json(asset('images/sipkaret-icon-192.png'));
        const storageKey = 'sipkaret_last_notified_msg_' + currentUserId;
        let swRegistration = null;
        let toastTimer = null;

        function getPermissionState() {
            if (!('Notification' in window)) {
                return 'unsupported';
            }
            return Notification.permission;
        }

        function registerServiceWorker() {
            if (!('serviceWorker' in navigator)) {
                return Promise.resolve(null);
            }
            if (swRegistration) {
                return Promise.resolve(swRegistration);
            }
            return navigator.serviceWorker.register(swUrl).then(function(reg) {
                swRegistration = reg;
                return reg;
            }).catch(function() {
                return null;
            });
        }

        const soundPrefKey = 'sipkaret_sound_enabled';
        const originalDocTitle = document.title;
        let titleBlinkTimer = null;
        let sharedAudioCtx = null;

        function ensureAudioContext() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return null;
                if (!sharedAudioCtx) {
                    sharedAudioCtx = new AudioCtx();
                }
                if (sharedAudioCtx.state === 'suspended') {
                    sharedAudioCtx.resume().catch(function() {});
                }
                return sharedAudioCtx;
            } catch (err) {
                return null;
            }
        }

        function unlockAudioOnFirstGesture() {
            const ctx = ensureAudioContext();
            if (ctx && ctx.state === 'running') {
                ['pointerdown', 'touchstart', 'keydown', 'click'].forEach(function(ev) {
                    window.removeEventListener(ev, unlockAudioOnFirstGesture, true);
                });
            }
        }
        ['pointerdown', 'touchstart', 'keydown', 'click'].forEach(function(ev) {
            window.addEventListener(ev, unlockAudioOnFirstGesture, true);
        });

        function playToneNote(ctx, freq, startOffset, duration, peakGain, waveType) {
            const now = ctx.currentTime + startOffset;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = waveType || 'sine';
            osc.frequency.setValueAtTime(freq, now);
            gain.gain.setValueAtTime(0.0001, now);
            gain.gain.linearRampToValueAtTime(peakGain, now + 0.014);
            gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start(now);
            osc.stop(now + duration + 0.02);
        }

        function isSoundEnabled() {
            return localStorage.getItem(soundPrefKey) !== '0';
        }

        function dispatchSoundState() {
            window.dispatchEvent(new CustomEvent('sipkaret:sound-state', { detail: { enabled: isSoundEnabled() } }));
        }

        window.sipkaretSound = {
            isEnabled: isSoundEnabled,
            setEnabled: function(enabled) {
                localStorage.setItem(soundPrefKey, enabled ? '1' : '0');
                dispatchSoundState();
            },
            toggle: function() {
                const next = !isSoundEnabled();
                localStorage.setItem(soundPrefKey, next ? '1' : '0');
                dispatchSoundState();
                if (next) {
                    this.playIncomingAlert(true);
                }
                return next;
            },
            // Nada khas SIPKaret "Tetesan Getah / Marimba 3-Ketuk" (G5 -> B5 -> D6) untuk notifikasi pesan masuk
            playIncomingAlert: function(force) {
                if (!force && !isSoundEnabled()) return;
                const ctx = ensureAudioContext();
                if (!ctx) return;
                const run = function() {
                    try {
                        playToneNote(ctx, 783.99, 0.00, 0.22, 0.13, 'triangle');
                        playToneNote(ctx, 1567.98, 0.00, 0.14, 0.035, 'sine');
                        playToneNote(ctx, 987.77, 0.095, 0.24, 0.12, 'triangle');
                        playToneNote(ctx, 1174.66, 0.19, 0.34, 0.14, 'sine');
                        playToneNote(ctx, 2349.32, 0.19, 0.18, 0.03, 'sine');
                    } catch (e) {}
                };
                if (ctx.state === 'suspended') {
                    ctx.resume().then(run).catch(function() {});
                } else {
                    run();
                }
            },
            // Nada lembut 2-ketuk khas saat pesan lawan masuk langsung di ruang chat yang sedang terbuka
            playInChatPop: function() {
                if (!isSoundEnabled()) return;
                const ctx = ensureAudioContext();
                if (!ctx) return;
                const run = function() {
                    try {
                        playToneNote(ctx, 698.46, 0.00, 0.13, 0.10, 'triangle');
                        playToneNote(ctx, 1046.50, 0.075, 0.22, 0.11, 'sine');
                        playToneNote(ctx, 2093.00, 0.075, 0.11, 0.025, 'sine');
                    } catch (e) {}
                };
                if (ctx.state === 'suspended') {
                    ctx.resume().then(run).catch(function() {});
                } else {
                    run();
                }
            },
            // Pop lembut & singkat saat pesan terkirim
            playSentPop: function() {
                if (!isSoundEnabled()) return;
                const ctx = ensureAudioContext();
                if (!ctx || ctx.state !== 'running') return;
                try {
                    const now = ctx.currentTime;
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(460, now);
                    osc.frequency.exponentialRampToValueAtTime(660, now + 0.055);
                    gain.gain.setValueAtTime(0.0001, now);
                    gain.gain.linearRampToValueAtTime(0.045, now + 0.01);
                    gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.085);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now);
                    osc.stop(now + 0.095);
                } catch (e) {}
            }
        };

        function stopTitleBlink() {
            if (titleBlinkTimer) {
                clearInterval(titleBlinkTimer);
                titleBlinkTimer = null;
            }
            document.title = originalDocTitle;
        }

        function startTitleBlink(senderName) {
            if (!document.hidden) return;
            stopTitleBlink();
            const alertTitle = '💬 Pesan baru dari ' + (senderName || 'SIPKaret');
            let toggle = false;
            document.title = alertTitle;
            titleBlinkTimer = setInterval(function() {
                if (!document.hidden) {
                    stopTitleBlink();
                    return;
                }
                toggle = !toggle;
                document.title = toggle ? originalDocTitle : alertTitle;
            }, 1400);
        }

        window.addEventListener('focus', stopTitleBlink);
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) stopTitleBlink();
        });

        function playGentleChime() {
            window.sipkaretSound.playIncomingAlert();
        }

        function showInAppChatToast(payload) {
            if (!payload || !payload.sender_name) return;
            const existing = document.getElementById('sipkaret-chat-toast');
            if (existing) existing.remove();

            const toast = document.createElement('div');
            toast.id = 'sipkaret-chat-toast';
            toast.className = 'fixed top-20 right-3 sm:right-5 z-50 w-[calc(100vw-1.5rem)] max-w-xs bg-[#0D2E2B] text-white rounded-2xl border border-emerald-400/30 shadow-xl p-3 flex items-center gap-3';

            const iconWrap = document.createElement('div');
            iconWrap.className = 'w-9 h-9 rounded-full bg-accent text-[#0D2E2B] flex items-center justify-center shrink-0 text-sm';
            iconWrap.innerHTML = '<i class="fa-solid fa-comments"></i>';

            const link = document.createElement('a');
            link.href = payload.url || @json(route('chat.index'));
            link.className = 'flex-1 min-w-0';

            const title = document.createElement('p');
            title.className = 'text-xs font-extrabold text-white truncate';
            title.textContent = 'Pesan baru • ' + payload.sender_name;

            const body = document.createElement('p');
            body.className = 'text-[11px] text-emerald-100/90 truncate mt-0.5';
            body.textContent = payload.preview || 'Ketuk untuk membuka chat';

            link.appendChild(title);
            link.appendChild(body);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'w-7 h-7 rounded-full text-emerald-200 hover:text-white hover:bg-white/10 flex items-center justify-center shrink-0';
            closeBtn.setAttribute('aria-label', 'Tutup notifikasi chat');
            closeBtn.innerHTML = '<i class="fa-solid fa-xmark text-xs"></i>';
            closeBtn.addEventListener('click', function() { toast.remove(); });

            toast.appendChild(iconWrap);
            toast.appendChild(link);
            toast.appendChild(closeBtn);
            document.body.appendChild(toast);

            if (toastTimer) clearTimeout(toastTimer);
            toastTimer = setTimeout(function() {
                if (toast && toast.parentNode) toast.remove();
            }, 7000);
        }

        async function showOsNotification(title, body, url, tag) {
            if (getPermissionState() !== 'granted') return false;
            const options = {
                body: body || 'Ketuk untuk membuka pesan di SIPKaret.',
                icon: iconUrl,
                badge: iconUrl,
                tag: tag || 'sipkaret-chat',
                renotify: true,
                silent: false,
                vibrate: [180, 80, 180],
                data: { url: url || @json(route('chat.index')) }
            };
            try {
                const reg = await registerServiceWorker();
                if (reg && typeof reg.showNotification === 'function') {
                    await reg.showNotification(title, options);
                    return true;
                }
            } catch (err) {}

            try {
                const n = new Notification(title, options);
                n.onclick = function() {
                    window.focus();
                    if (url) window.location.href = url;
                    n.close();
                };
                return true;
            } catch (err) {
                return false;
            }
        }

        function refreshNotificationUi() {
            const state = getPermissionState();
            const isDefault = state === 'default';
            document.querySelectorAll('[data-notif-enable-btn]').forEach(function(btn) {
                btn.classList.toggle('hidden', !isDefault);
                btn.classList.toggle('inline-flex', isDefault);
            });
            window.dispatchEvent(new CustomEvent('sipkaret:notif-state', { detail: { state: state } }));
        }

        window.sipkaretNotifications = {
            getState: getPermissionState,
            refreshUi: refreshNotificationUi,
            requestPermission: async function() {
                if (!('Notification' in window)) {
                    refreshNotificationUi();
                    return 'unsupported';
                }
                try {
                    await registerServiceWorker();
                    const perm = await Notification.requestPermission();
                    refreshNotificationUi();
                    if (perm === 'granted') {
                        playGentleChime();
                        await showOsNotification(
                            'Notifikasi SIPKaret Aktif',
                            'Pesan chat penting dari petani & pengepul akan muncul di HP Anda.',
                            @json(route('chat.index')),
                            'sipkaret-welcome'
                        );
                    }
                    return perm;
                } catch (err) {
                    refreshNotificationUi();
                    return getPermissionState();
                }
            },
            sendTestNotification: async function() {
                if (getPermissionState() !== 'granted') {
                    return this.requestPermission();
                }
                playGentleChime();
                await showOsNotification(
                    'Tes Notifikasi SIPKaret',
                    'Notifikasi HP aktif! Pesan chat baru akan langsung muncul seperti ini.',
                    @json(route('chat.index')),
                    'sipkaret-test-' + Date.now()
                );
                return 'granted';
            },
            markNotifiedMessageId: function(msgId) {
                const idNum = Number(msgId || 0);
                if (!idNum) return;
                const prevStored = Number(localStorage.getItem(storageKey) || '0');
                if (idNum > prevStored) {
                    localStorage.setItem(storageKey, String(idNum));
                }
            },
            showToastOnly: function(payload) {
                if (!payload || !payload.sender_name) return;
                showInAppChatToast(payload);
            },
            notifyIncomingChat: async function(payload) {
                if (!payload || !payload.id) return;
                const msgId = Number(payload.id);
                const prevStored = Number(localStorage.getItem(storageKey) || '0');
                if (msgId <= prevStored) return;
                localStorage.setItem(storageKey, String(msgId));

                const onSameChatPage = !document.hidden
                    && window.location.pathname === ('/chat/' + payload.conversation_id);
                if (onSameChatPage) return;

                playGentleChime();
                if (document.hidden) {
                    startTitleBlink(payload.sender_name);
                }

                if (getPermissionState() === 'granted') {
                    await showOsNotification(
                        'Pesan dari ' + (payload.sender_name || 'SIPKaret'),
                        payload.preview || 'Anda menerima pesan baru.',
                        payload.url || @json(route('chat.index')),
                        'sipkaret-chat-' + (payload.conversation_id || 'all')
                    );
                }
                if (!document.hidden) {
                    showInAppChatToast(payload);
                }
            }
        };

        registerServiceWorker();
        refreshNotificationUi();

        if (isAdmin) {
            return;
        }

        let initializedBaseline = localStorage.getItem(storageKey) !== null;
        let pollInFlight = false;

        async function refreshUnread() {
            if (pollInFlight) return;
            const inActiveChatRoom = Boolean(document.getElementById('chat-messages-box'));

            // Di dalam ruang chat aktif saat tab terbuka, polling ruang chat sudah menangani pesan & suara.
            // Saat tab tersembunyi (pindah tab lain) atau di halaman selain ruang chat aktif, cek ringan tetap berjalan agar suara & notif masuk langsung berbunyi.
            if (inActiveChatRoom && !document.hidden) {
                return;
            }

            pollInFlight = true;
            try {
                const reqUrl = document.hidden ? (endpoint + '?bg=1') : endpoint;
                const res = await fetch(reqUrl, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                if (data && typeof data.unread_count === 'number') {
                    window.updateSipkaretChatBadges(data.unread_count);
                }
                const latest = data && data.latest_unread ? data.latest_unread : null;
                if (latest && latest.id) {
                    if (!initializedBaseline) {
                        localStorage.setItem(storageKey, String(latest.id));
                        initializedBaseline = true;
                    } else {
                        await window.sipkaretNotifications.notifyIncomingChat(latest);
                    }
                } else if (!initializedBaseline) {
                    localStorage.setItem(storageKey, '0');
                    initializedBaseline = true;
                }
            } catch (err) {
            } finally {
                pollInFlight = false;
            }
        }

        // Cek awal ringan 3 detik setelah halaman tampil, lalu tiap 12 detik agar notifikasi suara & status Online selalu segar
        setTimeout(refreshUnread, 3000);
        setInterval(refreshUnread, 12000);
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                refreshUnread();
            }
        });
    })();

    // Scroll Progress Indicator (Smooth & Zero-Jank Fallback)
    (function initScrollProgress() {
        const progressBar = document.getElementById('scroll-progress-bar');
        if (!progressBar) return;

        let ticking = false;
        function updateProgress() {
            const scrollTop = window.scrollY || document.documentElement.scrollTop || document.body.scrollTop || 0;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const progress = scrollHeight > 0 ? (scrollTop / scrollHeight) * 100 : 0;
            progressBar.style.width = Math.min(100, Math.max(0, progress)) + '%';
            ticking = false;
        }

        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(updateProgress);
                ticking = true;
            }
        }, { passive: true });

        window.addEventListener('resize', updateProgress, { passive: true });
        updateProgress();
    })();
</script>
@endsection