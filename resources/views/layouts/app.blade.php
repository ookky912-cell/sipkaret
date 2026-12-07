<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#144842">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SIPKaret">
    <link rel="manifest" href="{{ asset('manifest.json') }}?v=3">
    <title>@yield('title', 'SIPKaret') - Sistem Informasi & Tata Niaga Karet Indonesia</title>

    <!-- Open Graph & Pratinjau Tautan (WhatsApp / Media Sosial) sesuai branding web SIPKaret -->
    <meta name="description" content="Platform pencatatan hasil sadapan, prakiraan cuaca kebun, perbandingan harga getah pengepul per daerah, dan chat terenkripsi End-to-End.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="SIPKaret">
    <meta property="og:title" content="@yield('title', 'SIPKaret') - Sistem Informasi & Tata Niaga Karet Indonesia">
    <meta property="og:description" content="Pantau cuaca kebun, catat hasil sadapan, bandingkan harga getah pengepul per daerah, dan chat langsung secara terenkripsi.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/logo-icon-1024.png') }}?v=3">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1024">
    <meta property="og:image:height" content="1024">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title', 'SIPKaret') - Sistem Informasi & Tata Niaga Karet Indonesia">
    <meta name="twitter:description" content="Pantau cuaca kebun, catat hasil sadapan, bandingkan harga getah pengepul per daerah, dan chat langsung secara terenkripsi.">
    <meta name="twitter:image" content="{{ asset('images/logo-icon-1024.png') }}?v=3">

    <!-- Favicon / Logo SIPKaret Tab Browser (Identik 100% dengan Logo Navbar) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20512%20512%22%20width%3D%22512%22%20height%3D%22512%22%3E%3Cdefs%3E%3ClinearGradient%20id%3D%22sipkaret-logo-grad%22%20x1%3D%220%25%22%20y1%3D%22100%25%22%20x2%3D%22100%25%22%20y2%3D%220%25%22%3E%3Cstop%20offset%3D%220%25%22%20stop-color%3D%22%23A1B307%22%20%2F%3E%3Cstop%20offset%3D%22100%25%22%20stop-color%3D%22%23B5C70B%22%20%2F%3E%3C%2FlinearGradient%3E%3C%2Fdefs%3E%3Crect%20width%3D%22512%22%20height%3D%22512%22%20rx%3D%22170%22%20fill%3D%22url%28%23sipkaret-logo-grad%29%22%20%2F%3E%3Cg%20transform%3D%22translate%28144%2C%20156%29%20scale%280.388889%29%22%3E%3Cpath%20fill%3D%22%23ffffff%22%20d%3D%22M546.2%209.7c-5.6-12.5-21.6-13-28.3-1.2C486.9%2062.4%20431.4%2096%20368%2096h-80C182%2096%2096%20182%2096%20288c0%207%20.8%2013.7%201.5%2020.5C161.3%20262.8%20253.4%20224%20384%20224c8.8%200%2016%207.2%2016%2016s-7.2%2016-16%2016C132.6%20256%2026%20410.1%202.4%20468c-6.6%2016.3%201.2%2034.9%2017.5%2041.6%2016.4%206.8%2035-1.1%2041.8-17.3%201.5-3.6%2020.9-47.9%2071.9-90.6%2032.4%2043.9%2094%2085.8%20174.9%2077.2C465.5%20467.5%20573.6%20295.8%20576%2046.8c.7-6.8-2.1-13.6-7.8-17.1z%22%20%2F%3E%3C%2Fg%3E%3C%2Fsvg%3E">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/sipkaret-icon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/sipkaret-icon-32.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/sipkaret-icon-16.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/sipkaret-icon-192.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('images/sipkaret-icon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-icon-1024.png') }}?v=3">

    <!-- Preconnect CDN untuk koneksi HP yang lebih cepat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS CDN with Custom Theme Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1A5A54',
                        'primary-dark': '#134540',
                        'primary-light': '#23736B',
                        accent: '#A1B307',
                        'accent-hover': '#8c9c06',
                        secondary: '#1495D3',
                        'bg-soft': '#F3F5F5',
                        'slate-dark': '#1F2937',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        heading: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js (Interaktif ringan, defer agar tidak memblokir render) -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Adaptive Performance Engine: Otomatis menyesuaikan muatan skrip & efek visual dengan jaringan (2G/3G/Save-Data) & spesifikasi HP -->
    <script>
        (function () {
            function applyAdaptiveMode() {
                try {
                    var conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
                    var eff = conn && conn.effectiveType ? conn.effectiveType : '';
                    var saveData = !!(conn && (conn.saveData || eff === 'slow-2g' || eff === '2g'));
                    var slowNet = !!(conn && (saveData || eff === '3g' || (conn.downlink && conn.downlink < 1.5)));
                    var lowCpu = !!(navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 4);
                    var lowRam = !!(navigator.deviceMemory && navigator.deviceMemory <= 3);
                    var coarseTouch = !!(window.matchMedia && window.matchMedia('(pointer: coarse)').matches);
                    var smallScreen = window.innerWidth < 768;
                    var reducedMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

                    document.documentElement.classList.toggle('save-data', saveData);
                    document.documentElement.classList.toggle('lite-mode', slowNet || lowCpu || lowRam || reducedMotion);
                    document.documentElement.classList.toggle('mobile-lite', coarseTouch || smallScreen);

                    window.__sipPerf = {
                        saveData: saveData,
                        slowNet: slowNet,
                        lowSpec: lowCpu || lowRam,
                        isMobile: coarseTouch || smallScreen,
                        reducedMotion: reducedMotion,
                        heavyAllowed: !saveData && !slowNet && !lowCpu && !lowRam && !reducedMotion && !coarseTouch && !smallScreen
                    };
                } catch (e) {
                    window.__sipPerf = { saveData: false, slowNet: false, lowSpec: false, isMobile: false, reducedMotion: false, heavyAllowed: true };
                }
            }

            applyAdaptiveMode();
            var conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
            if (conn && typeof conn.addEventListener === 'function') {
                conn.addEventListener('change', applyAdaptiveMode);
            }

            // Hanya unduh GSAP + ScrollTrigger + Lenis di Desktop/perangkat bertenaga dengan jaringan cepat
            // Di HP / 2G / 3G / Save-Data: hemat ~120 KB bandwidth & pakai CSS 60fps murni (ringan!)
            if (window.__sipPerf && window.__sipPerf.heavyAllowed && !window.location.pathname.startsWith('/chat')) {
                [
                    'https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js',
                    'https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js',
                    'https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js'
                ].forEach(function (src) {
                    var s = document.createElement('script');
                    s.src = src;
                    s.async = false;
                    document.head.appendChild(s);
                });
            }
        })();
    </script>

    <!-- Driver.js (Hanya dimuat jika tur belum pernah dilihat & bukan mode hemat data) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.3.1/dist/driver.css" media="print" onload="this.media='all'"/>
    <script defer src="https://cdn.jsdelivr.net/npm/driver.js@1.3.1/dist/driver.js.iife.js"></script>

    <style>
        @view-transition {
            navigation: auto;
        }
        [x-cloak] {
            display: none !important;
        }
        [data-sip-tilt] {
            position: relative;
            transition: transform 240ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 240ms ease, border-color 240ms ease;
            will-change: transform;
        }
        [data-sip-tilt]::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), rgba(161, 179, 7, 0.14), transparent 72%);
            transition: opacity 220ms ease;
        }
        @media (hover: hover) and (pointer: fine) {
            [data-sip-tilt]:hover::after { opacity: 1; }
        }
        .sip-ripple-ink {
            position: absolute;
            border-radius: 9999px;
            transform: scale(0);
            background: rgba(161, 179, 7, 0.28);
            pointer-events: none;
            animation: sipRippleAnim 520ms cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes sipRippleAnim {
            to { transform: scale(2.8); opacity: 0; }
        }
        .sip-word-mask {
            display: inline-block;
            overflow: hidden;
            vertical-align: bottom;
            padding-bottom: 0.08em;
            margin-bottom: -0.08em;
        }
        .sip-word-inner {
            display: inline-block;
            will-change: transform, opacity;
        }
        .sip-text-reveal {
            opacity: 0;
            transform: translate3d(0, 22px, 0);
            transition: opacity 640ms cubic-bezier(0.22, 1, 0.36, 1), transform 640ms cubic-bezier(0.22, 1, 0.36, 1);
            transition-delay: var(--td, 0ms);
            will-change: opacity, transform;
        }
        .sip-text-reveal.is-inview {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            will-change: auto;
        }
        @keyframes sipCursorBlink {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }
        .sip-type-cursor {
            display: inline-block;
            width: 3px;
            height: 0.88em;
            margin-left: 3px;
            vertical-align: -0.08em;
            border-radius: 2px;
            background: #D9EF1A;
            animation: sipCursorBlink 1.05s steps(1) infinite;
        }
        @media (prefers-reduced-motion: reduce) {
            .sip-text-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            .sip-type-cursor {
                display: none !important;
            }
        }
        html.lenis, html.lenis body {
            height: auto;
        }
        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }
        html.lite-mode #sip-scroll-progress,
        html.lite-mode [data-sip-tilt]::after {
            display: none !important;
        }
        html, body {
            margin: 0;
            padding: 0;
            overflow-x: clip;
        }
        /* Motif Batik Daun Karet Halus (Kawung & Daun Hevea) untuk Header, Sidebar, Footer & Hero */
        .bg-batik-daun::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background-size: 64px 64px;
            background-repeat: repeat;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23A1B307' stroke-opacity='0.14' stroke-width='1.1'%3E%3Cpath d='M32 6 C38 14 38 24 32 32 C26 24 26 14 32 6 Z'/%3E%3Cpath d='M32 58 C38 50 38 40 32 32 C26 40 26 50 32 58 Z'/%3E%3Cpath d='M6 32 C14 26 24 26 32 32 C24 38 14 38 6 32 Z'/%3E%3Cpath d='M58 32 C50 26 40 26 32 32 C40 38 50 38 58 32 Z'/%3E%3Cpath d='M32 10 L32 28 M32 36 L32 54 M10 32 L28 32 M36 32 L54 32' stroke-opacity='0.09'/%3E%3C/g%3E%3Cg fill='%23D9EF1A' fill-opacity='0.14'%3E%3Ccircle cx='32' cy='32' r='2'/%3E%3Ccircle cx='0' cy='0' r='1.8'/%3E%3Ccircle cx='64' cy='0' r='1.8'/%3E%3Ccircle cx='0' cy='64' r='1.8'/%3E%3Ccircle cx='64' cy='64' r='1.8'/%3E%3C/g%3E%3Cg fill='none' stroke='%236EE7B7' stroke-opacity='0.10' stroke-width='1'%3E%3Cpath d='M0 0 C8 8 16 8 22 0 M64 0 C56 8 48 8 42 0 M0 64 C8 56 16 56 22 64 M64 64 C56 56 48 56 42 64'/%3E%3C/g%3E%3C/svg%3E");
        }
        .bg-batik-daun > *,
        .bg-batik-daun-light > * {
            position: relative;
            z-index: 1;
        }
        /* Varian Batik Daun Karet Putih/Rose untuk kartu peringatan merah (cuaca hujan) */
        .bg-batik-daun-light::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background-size: 64px 64px;
            background-repeat: repeat;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23FFFFFF' stroke-opacity='0.14' stroke-width='1.1'%3E%3Cpath d='M32 6 C38 14 38 24 32 32 C26 24 26 14 32 6 Z'/%3E%3Cpath d='M32 58 C38 50 38 40 32 32 C26 40 26 50 32 58 Z'/%3E%3Cpath d='M6 32 C14 26 24 26 32 32 C24 38 14 38 6 32 Z'/%3E%3Cpath d='M58 32 C50 26 40 26 32 32 C40 38 50 38 58 32 Z'/%3E%3Cpath d='M32 10 L32 28 M32 36 L32 54 M10 32 L28 32 M36 32 L54 32' stroke-opacity='0.09'/%3E%3C/g%3E%3Cg fill='%23FECDD3' fill-opacity='0.18'%3E%3Ccircle cx='32' cy='32' r='2'/%3E%3Ccircle cx='0' cy='0' r='1.8'/%3E%3Ccircle cx='64' cy='0' r='1.8'/%3E%3Ccircle cx='0' cy='64' r='1.8'/%3E%3Ccircle cx='64' cy='64' r='1.8'/%3E%3C/g%3E%3Cg fill='none' stroke='%23FDA4AF' stroke-opacity='0.12' stroke-width='1'%3E%3Cpath d='M0 0 C8 8 16 8 22 0 M64 0 C56 8 48 8 42 0 M0 64 C8 56 16 56 22 64 M64 64 C56 56 48 56 42 64'/%3E%3C/g%3E%3C/svg%3E");
        }
        /* Adaptive Lite Mode: matikan blur berat & animasi kontinu pada HP low-end / jaringan lambat */
        html.lite-mode *,
        html.lite-mode *::before,
        html.lite-mode *::after {
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }
        html.lite-mode .blur-3xl,
        html.lite-mode .blur-2xl {
            display: none !important;
        }
        html.lite-mode .animate-pulse,
        html.lite-mode .animate-ping {
            animation: none !important;
        }
        html.lite-mode .shadow-xl,
        html.lite-mode .shadow-2xl {
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08) !important;
        }
        html.save-data img[src*="kebun-karet"] {
            display: none !important;
        }
        html {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            scroll-behavior: smooth;
            -webkit-tap-highlight-color: transparent;
        }
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            background-color: #F8FAFA;
            color: #1F2937;
        }
        img {
            image-rendering: -webkit-optimize-contrast;
        }
        /* Sembunyikan icon mata native browser agar tidak ganda */
        input[type="password"]::-ms-reveal,
        input[type="password"]::-ms-clear {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
        .custom-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scroll::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .custom-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .custom-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .print-only {
                display: block !important;
            }
        }
        /* Driver.js Custom Styling (Menyesuaikan Brand SIPKaret: Hijau Tua & Aksen Lime) */
        .driver-popover.sipkaret-tour-popover {
            background-color: #ffffff !important;
            color: #1f2937 !important;
            border-radius: 1.25rem !important;
            padding: 1.35rem !important;
            box-shadow: 0 25px 50px -12px rgba(13, 46, 43, 0.35) !important;
            border: 1.5px solid #cbd5e1 !important;
            max-width: 360px !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-title {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 1.05rem !important;
            font-weight: 800 !important;
            color: #0D2E2B !important;
            margin-bottom: 0.45rem !important;
            padding-right: 1.5rem !important;
            text-shadow: none !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-description {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 0.875rem !important;
            font-weight: 500 !important;
            color: #1e293b !important;
            line-height: 1.6 !important;
            text-shadow: none !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-footer {
            margin-top: 1.1rem !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 0.5rem !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-progress-text {
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            color: #475569 !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-prev-btn,
        .driver-popover.sipkaret-tour-popover .driver-popover-next-btn {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 0.78rem !important;
            font-weight: 700 !important;
            padding: 0.45rem 0.95rem !important;
            border-radius: 0.65rem !important;
            text-shadow: none !important;
            transition: all 0.2s ease !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-next-btn {
            background-color: #134540 !important;
            color: #ffffff !important;
            border: none !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-next-btn:hover {
            background-color: #0D2E2B !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-prev-btn {
            background-color: #f1f5f9 !important;
            color: #1e293b !important;
            border: 1px solid #cbd5e1 !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-close-btn {
            color: #475569 !important;
            font-size: 1.15rem !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-close-btn:hover {
            color: #1f2937 !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-arrow-side-top {
            border-bottom-color: #ffffff !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-arrow-side-bottom {
            border-top-color: #ffffff !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-arrow-side-left {
            border-right-color: #ffffff !important;
        }
        .driver-popover.sipkaret-tour-popover .driver-popover-arrow-side-right {
            border-left-color: #ffffff !important;
        }
    </style>

    <!-- ===== Animasi Minimalis & Efek Interaktif ===== -->
    <style>
        html:has(body.bg-\[\#134E48\]), html.auth-page {
            background-color: #134E48 !important;
        }
        @keyframes sipFadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes sipSlideInRight {
            from { opacity: 0; transform: translateX(18px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes sipPopIn {
            from { opacity: 0; transform: scale(0.97) translateY(6px); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes sipFloatSoft {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }

        @keyframes sipFadeInOnly {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .sip-enter {
            animation: sipFadeInOnly 0.24s ease-out;
        }
        .sip-msg-in {
            animation: sipFadeInOnly 0.2s ease-out;
        }
        .sip-float-soft {
            animation: sipFloatSoft 6s ease-in-out infinite;
        }

        /* Muncul bertahap minimalis saat masuk layar */
        .reveal { opacity: 0; }
        .reveal.is-visible {
            animation: sipFadeUp 0.38s cubic-bezier(0.22, 1, 0.36, 1) both;
            animation-delay: var(--d, 0ms);
        }
        .reveal.revealed { opacity: 1; animation: none; }

        /* Kartu naik halus saat disentuh/hover (kecuali gelembung & menu chat agar tidak memicu stacking context) */
        .rounded-2xl.border:not(:has(table)):not([data-static-card]):not([data-chat-bubble]):not([data-msg-menu]) {
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .rounded-2xl.border:not(:has(table)):not([data-static-card]):not([data-chat-bubble]):not([data-msg-menu]):hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px -12px rgba(20, 72, 66, 0.18);
            border-color: rgba(26, 90, 84, 0.32);
        }

        /* Tabel: sorot baris halus */
        tbody tr { transition: background-color 0.16s ease; }
        tbody tr:hover { background-color: #f1f7f6; }

        /* Tombol & link terasa responsif */
        button, a.rounded-xl, .sip-btn {
            transition: transform 0.14s ease, background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }
        button:active, .sip-btn:active { transform: scale(0.97); }

        /* Menu sidebar bergeser halus */
        #main-sidebar a, #main-sidebar button {
            transition: transform 0.18s ease, background-color 0.18s ease, color 0.18s ease;
        }
        #main-sidebar a:hover { transform: translateX(3px); }

        /* Scroll Progress Indicator */
        @supports (animation-timeline: scroll()) {
            @keyframes growScrollProgress {
                from { width: 0%; }
                to { width: 100%; }
            }
            #scroll-progress-bar {
                animation: growScrollProgress auto linear !important;
                animation-timeline: scroll() !important;
            }
        }

        /* Input fokus halus */
        input, select, textarea { transition: box-shadow 0.18s ease, border-color 0.18s ease, background-color 0.18s ease; }

        /* Toast & pesan chat */
        #flash-toast, #error-toast { animation: sipSlideInRight 0.32s cubic-bezier(0.22, 1, 0.36, 1); }

        /* Lite mode & hormati pengaturan "kurangi gerakan" */
        html.lite-mode .sip-enter,
        html.lite-mode .sip-msg-in,
        html.lite-mode .sip-float-soft,
        html.lite-mode .reveal {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            .reveal, .sip-enter, .sip-msg-in { opacity: 1 !important; transform: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body class="@yield('body_class', 'bg-[#F8FAFA]') text-slate-800 antialiased min-h-screen flex flex-col">
    @yield('content')

    <!-- Flash message toasts (terangkat di atas nav bawah pada mobile) -->
    @if(session('success'))
        <div id="flash-toast" class="fixed bottom-20 lg:bottom-6 right-4 sm:right-6 z-50 flex items-center gap-3 bg-emerald-800 text-white px-4 sm:px-5 py-3.5 rounded-xl shadow-2xl max-w-[calc(100vw-2rem)] transition-all duration-300 transform translate-y-0">
            <i class="fa-solid fa-circle-check text-emerald-300 text-lg shrink-0"></i>
            <span class="text-xs sm:text-sm font-medium">{{ session('success') }}</span>
            <button onclick="document.getElementById('flash-toast').remove()" class="text-emerald-200 hover:text-white ml-1 shrink-0" aria-label="Tutup notifikasi">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('flash-toast');
                if (toast) {
                    toast.classList.add('opacity-0', 'translate-y-4');
                    setTimeout(() => toast.remove(), 400);
                }
            }, 4500);
        </script>
    @endif

    @if(session('error') || $errors->any())
        <div id="error-toast" class="fixed bottom-20 lg:bottom-6 right-4 sm:right-6 z-50 flex items-center gap-3 bg-rose-800 text-white px-4 sm:px-5 py-3.5 rounded-xl shadow-2xl max-w-[calc(100vw-2rem)] transition-all duration-300">
            <i class="fa-solid fa-triangle-exclamation text-rose-300 text-lg shrink-0"></i>
            <div class="text-xs sm:text-sm font-medium">
                @if(session('error'))
                    {{ session('error') }}
                @else
                    {{ $errors->first() }}
                @endif
            </div>
            <button onclick="document.getElementById('error-toast').remove()" class="text-rose-200 hover:text-white ml-1 shrink-0" aria-label="Tutup peringatan">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('error-toast');
                if (toast) {
                    toast.classList.add('opacity-0', 'translate-y-4');
                    setTimeout(() => toast.remove(), 400);
                }
            }, 5000);
        </script>
    @endif

    <!-- ===== Animasi adaptif: scroll-reveal teks & kartu 60fps ===== -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const isLiteMode = document.documentElement.classList.contains('lite-mode');
        const isChatPage = window.location.pathname.startsWith('/chat');

        // 0) Motion Teks Muncul Saat Scroll (ringan 60fps untuk semua perangkat, desktop & mobile)
        if (!reducedMotion && !isChatPage && 'IntersectionObserver' in window) {
            const textNodes = document.querySelectorAll('main h2, main h3, main section p, main blockquote, main section ul > li, [data-scroll-text]');
            const textIo = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-inview');
                    textIo.unobserve(entry.target);
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -36px 0px' });

            const vh = window.innerHeight || 800;
            textNodes.forEach((el) => {
                if (
                    el.closest('[x-cloak], [x-show], [role="dialog"], form, table, #mobile-catat-dropup, #chat-messages-box, .hidden') ||
                    el.hasAttribute('data-static-card') ||
                    el.classList.contains('sip-text-reveal')
                ) {
                    return;
                }
                const rect = el.getBoundingClientRect();
                if (rect.height === 0 || rect.top < vh * 0.92) {
                    return;
                }
                const siblings = el.parentElement ? Array.from(el.parentElement.children) : [];
                const idx = Math.max(0, siblings.indexOf(el));
                el.style.setProperty('--td', Math.min(idx * 55, 220) + 'ms');
                el.classList.add('sip-text-reveal');
                textIo.observe(el);
            });
        }

        // 0b) Universal Real Typewriter (Ketik & Hapus Berulang Halus)
        if (!reducedMotion && !isChatPage) {
            document.querySelectorAll('[data-typewriter]').forEach((el) => {
                const phrases = (el.getAttribute('data-typewriter') || '')
                    .split('|')
                    .map((s) => s.trim())
                    .filter(Boolean);
                if (phrases.length < 2) return;

                let pIdx = 0;
                let charIdx = phrases[0].length;
                let deleting = true;
                el.textContent = phrases[0];

                function loop() {
                    const current = phrases[pIdx];
                    if (deleting) {
                        charIdx = Math.max(0, charIdx - 1);
                        el.textContent = current.slice(0, charIdx);
                        if (charIdx === 0) {
                            deleting = false;
                            pIdx = (pIdx + 1) % phrases.length;
                            setTimeout(loop, 320);
                        } else {
                            setTimeout(loop, 36);
                        }
                    } else {
                        const nextText = phrases[pIdx];
                        charIdx = Math.min(nextText.length, charIdx + 1);
                        el.textContent = nextText.slice(0, charIdx);
                        if (charIdx === nextText.length) {
                            deleting = true;
                            setTimeout(loop, 2200);
                        } else {
                            setTimeout(loop, 68);
                        }
                    }
                }

                setTimeout(loop, 2200);
            });
        }

        if (isLiteMode || reducedMotion) {
            return;
        }

        // 1) Muncul bertahap saat masuk layar (khusus elemen di bawah fold, tanpa auto-reveal 700ms yang merusak scroll motion)
        const targets = document.querySelectorAll('main .rounded-2xl.border, main .rounded-2xl.shadow-lg, form.space-y-5 > div');
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (!e.isIntersecting) return;
                e.target.classList.add('is-visible');
                io.unobserve(e.target);
            });
        }, { threshold: 0.06, rootMargin: '0px 0px -28px 0px' });

        targets.forEach(el => {
            if (el.closest('[x-cloak], [x-show], [role="dialog"], #mobile-catat-dropup, #chat-messages-box, .hidden') || el.hasAttribute('data-static-card') || el.hasAttribute('data-chat-bubble') || el.hasAttribute('data-msg-menu') || el.querySelector('.fixed')) return;
            if (el.parentElement && el.parentElement.closest('.reveal')) return;
            const rect = el.getBoundingClientRect();
            if (rect.height === 0 || rect.top < (window.innerHeight || 800) * 0.92) return;
            const idx = el.parentElement ? Array.from(el.parentElement.children).indexOf(el) : 0;
            el.style.setProperty('--d', Math.min(idx * 55, 220) + 'ms');
            el.classList.add('reveal');
            el.addEventListener('animationend', () => {
                el.classList.remove('is-visible');
                el.classList.add('revealed');
            }, { once: true });
            io.observe(el);
        });

        // 2) Angka berhitung naik halus (Rp 12.500, 31,5, dst.)
        document.querySelectorAll('.text-2xl.font-extrabold, .text-3xl.font-extrabold').forEach(el => {
            const node = el.firstChild;
            if (!node || node.nodeType !== 3) return;
            const m = node.nodeValue.match(/^(\s*Rp\s*)?(\d{1,3}(?:\.\d{3})*|\d+)(?:,(\d+))?(\s*)$/);
            if (!m) return;
            const dec = m[3] ? m[3].length : 0;
            const end = parseFloat(m[2].replace(/\./g, '') + (m[3] ? '.' + m[3] : ''));
            if (!isFinite(end) || end === 0) return;

            const fmt = v => (m[1] || '') +
                v.toLocaleString('id-ID', { minimumFractionDigits: dec, maximumFractionDigits: dec }) + (m[4] || '');
            const dur = 650, t0 = performance.now();
            const tick = now => {
                const p = Math.min((now - t0) / dur, 1);
                node.nodeValue = fmt(end * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(tick);
            };
            node.nodeValue = fmt(0);
            requestAnimationFrame(tick);
        });

        // 3) Tombol Kembali ke Atas
        const topBtn = document.createElement('button');
        topBtn.type = 'button';
        topBtn.setAttribute('aria-label', 'Kembali ke atas');
        topBtn.className = 'opacity-0 pointer-events-none fixed bottom-20 lg:bottom-6 right-4 z-40 w-10 h-10 rounded-full bg-primary hover:bg-primary-dark text-white shadow-lg border border-white/20 flex items-center justify-center transition-all duration-300';
        topBtn.innerHTML = '<i class="fa-solid fa-arrow-up text-xs"></i>';
        document.body.appendChild(topBtn);

        let scrollTick = false;
        const syncScroll = () => {
            if (window.scrollY > 340) topBtn.classList.remove('opacity-0', 'pointer-events-none');
            else topBtn.classList.add('opacity-0', 'pointer-events-none');
            scrollTick = false;
        };
        window.addEventListener('scroll', () => {
            if (!scrollTick) { scrollTick = true; requestAnimationFrame(syncScroll); }
        }, { passive: true });
        syncScroll();
        topBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

        // 4) Tactile Ripple pada tombol interaktif
        document.addEventListener('pointerdown', (e) => {
            const btn = e.target.closest && e.target.closest('button, a.sip-ripple');
            if (!btn || btn.disabled || btn.closest('#chat-messages-box')) return;
            const style = window.getComputedStyle(btn);
            if (style.position === 'static') btn.style.position = 'relative';
            if (style.overflow !== 'hidden') btn.style.overflow = 'hidden';
            const rect = btn.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height) * 0.7;
            const ink = document.createElement('span');
            ink.className = 'sip-ripple-ink';
            ink.style.width = ink.style.height = size + 'px';
            ink.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ink.style.top = (e.clientY - rect.top - size / 2) + 'px';
            btn.appendChild(ink);
            setTimeout(() => ink.remove(), 540);
        }, { passive: true });

        // 5) 3D Perspective Tilt & Magnetic CTA di SEMUA menu (kecuali chat, modal, dan form input)
        const finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        if (finePointer && !window.location.pathname.startsWith('/chat')) {
            // Otomatis tandai kartu informasi di semua halaman agar interaktif saat di-hover
            document.querySelectorAll('main .rounded-2xl.border, main .rounded-3xl.border, main a.rounded-2xl').forEach((card) => {
                if (card.closest('[x-cloak], [role="dialog"], form, table, #chat-messages-box') || card.querySelector('input, textarea, select, table')) return;
                if (!card.hasAttribute('data-sip-tilt')) card.setAttribute('data-sip-tilt', '');
            });

            let activeTilt = null;
            document.addEventListener('pointermove', (e) => {
                const card = e.target.closest && e.target.closest('[data-sip-tilt]');
                if (activeTilt && activeTilt !== card) activeTilt.style.transform = '';
                activeTilt = card;
                if (!card) return;
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const rx = ((y / rect.height) - 0.5) * -5.5;
                const ry = ((x / rect.width) - 0.5) * 5.5;
                card.style.setProperty('--mx', x.toFixed(1) + 'px');
                card.style.setProperty('--my', y.toFixed(1) + 'px');
                card.style.transform = 'perspective(900px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) translateY(-3px)';
            }, { passive: true });
            document.addEventListener('pointerleave', () => {
                if (activeTilt) { activeTilt.style.transform = ''; activeTilt = null; }
            });

            // Magnetic buttons di navbar & CTA seluruh halaman
            document.querySelectorAll('[data-sip-magnetic], header a.bg-accent, main a.bg-accent, main button.bg-primary').forEach((el) => {
                if (el.closest('form') && el.tagName === 'BUTTON') return;
                if (window.gsap) {
                    const qx = window.gsap.quickTo(el, 'x', { duration: 0.42, ease: 'power3.out' });
                    const qy = window.gsap.quickTo(el, 'y', { duration: 0.42, ease: 'power3.out' });
                    el.addEventListener('pointermove', (e) => {
                        const rect = el.getBoundingClientRect();
                        qx((e.clientX - (rect.left + rect.width / 2)) * 0.16);
                        qy((e.clientY - (rect.top + rect.height / 2)) * 0.16);
                    });
                    el.addEventListener('pointerleave', () => { qx(0); qy(0); });
                }
            });
        }

        // 6) Engine GSAP + ScrollTrigger + Lenis Smooth Scroll KHUSUS Desktop berjaringan cepat
        const initHeavyMotion = () => {
        if (window.__sipHeavyMounted || !(window.__sipPerf && window.__sipPerf.heavyAllowed)) return;
        if (window.gsap && window.ScrollTrigger) {
            window.__sipHeavyMounted = true;
            const gsap = window.gsap;
            const ScrollTrigger = window.ScrollTrigger;
            gsap.registerPlugin(ScrollTrigger);

            // A. Lenis Smooth Inertia Scroll di semua halaman (kecuali /chat)
            const isChatPage = window.location.pathname.startsWith('/chat');
            if (window.Lenis && !isChatPage) {
                const lenis = new window.Lenis({
                    duration: 1.1,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    smoothWheel: true,
                    touchMultiplier: 1.35,
                });
                window.__sipLenis = lenis;
                lenis.on('scroll', ScrollTrigger.update);
                gsap.ticker.add((time) => lenis.raf(time * 1000));
                gsap.ticker.lagSmoothing(0);
            }

            // B. Split-Text Word-by-Word Reveal di SEMUA halaman (aman untuk span gradient bg-clip-text!)
            const autoHeadings = new Set([
                ...document.querySelectorAll('[data-gsap-words]'),
                ...(!isChatPage ? document.querySelectorAll('main h1, main section > div > h2, main section > div > div > h2') : [])
            ]);
            autoHeadings.forEach((heading) => {
                if (heading.closest('[x-cloak], [role="dialog"], .hidden') || heading.dataset.gsapSplitDone || heading.querySelector('[data-typewriter]')) return;
                heading.dataset.gsapSplitDone = '1';

                const isHero = heading.getAttribute('data-gsap-words') === 'hero' || heading.tagName === 'H1';
                const walker = document.createTreeWalker(heading, NodeFilter.SHOW_TEXT);
                const textNodes = [];
                let n;
                while ((n = walker.nextNode())) {
                    if (n.nodeValue && n.nodeValue.trim().length > 0) textNodes.push(n);
                }

                const wordEls = [];
                textNodes.forEach((tn) => {
                    const parentEl = tn.parentElement;
                    const isGradientClip = parentEl && parentEl.classList.contains('bg-clip-text');
                    // Salin kelas gradien ke setiap kata jika parent memakai bg-clip-text agar warna teks TIDAK hilang!
                    const gradientClasses = isGradientClip
                        ? Array.from(parentEl.classList).filter((c) => c.startsWith('bg-') || c.startsWith('from-') || c.startsWith('via-') || c.startsWith('to-') || c === 'text-transparent')
                        : [];

                    const frag = document.createDocumentFragment();
                    const tokens = tn.nodeValue.split(/(\s+)/);
                    tokens.forEach((tok) => {
                        if (!tok) return;
                        if (/^\s+$/.test(tok)) {
                            frag.appendChild(document.createTextNode(tok));
                        } else {
                            const mask = document.createElement('span');
                            mask.className = 'sip-word-mask';
                            const inner = document.createElement('span');
                            inner.className = 'sip-word-inner' + (gradientClasses.length ? ' ' + gradientClasses.join(' ') : '');
                            inner.textContent = tok;
                            mask.appendChild(inner);
                            frag.appendChild(mask);
                            wordEls.push(inner);
                        }
                    });
                    tn.parentNode.replaceChild(frag, tn);
                });

                if (!wordEls.length) return;
                const animConfig = {
                    yPercent: 110,
                    opacity: 0,
                    rotateZ: 1.5,
                    duration: 0.72,
                    stagger: 0.05,
                    ease: 'power4.out',
                    clearProps: 'transform,opacity'
                };
                if (isHero) {
                    gsap.from(wordEls, { ...animConfig, delay: 0.06 });
                } else {
                    gsap.from(wordEls, {
                        ...animConfig,
                        scrollTrigger: { trigger: heading, start: 'top 90%', once: true }
                    });
                }
            });

            // C. Scrub Parallax 3D untuk foto latar hero (Landing, Tentang Kami, Panduan, Kontak, dll.)
            document.querySelectorAll('[data-gsap-parallax], section > div.absolute.inset-0 > img').forEach((el) => {
                if (el.dataset.gsapParallaxDone) return;
                el.dataset.gsapParallaxDone = '1';
                const section = el.closest('section') || el.parentElement;
                gsap.fromTo(el,
                    { yPercent: -6, scale: 1.07 },
                    {
                        yPercent: 14,
                        scale: 1.14,
                        ease: 'none',
                        scrollTrigger: {
                            trigger: section,
                            start: 'top top',
                            end: 'bottom top',
                            scrub: 1.1
                        }
                    }
                );
            });

            // D. Hero Card Spring Entrance
            document.querySelectorAll('[data-gsap-hero-card], #tour-dash-hero').forEach((card) => {
                gsap.from(card, {
                    y: 34,
                    opacity: 0,
                    scale: 0.97,
                    duration: 0.82,
                    delay: 0.12,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity'
                });
            });

            // E. Staggered ScrollTrigger Reveal untuk SEMUA Grid Kartu di SEMUA Menu
            if (!isChatPage) {
                const groups = new Set([
                    ...document.querySelectorAll('[data-gsap-stagger-group]'),
                    ...document.querySelectorAll('main .grid')
                ]);
                groups.forEach((group) => {
                    if (group.closest('[x-cloak], [role="dialog"], .hidden, #chat-messages-box') || group.dataset.gsapGroupDone) return;
                    const explicitItems = group.querySelectorAll(':scope > [data-gsap-stagger-item]');
                    const items = explicitItems.length ? explicitItems : group.querySelectorAll(':scope > div, :scope > a, :scope > article');
                    if (items.length < 2) return;
                    group.dataset.gsapGroupDone = '1';
                    gsap.from(items, {
                        y: 30,
                        opacity: 0,
                        scale: 0.97,
                        duration: 0.68,
                        stagger: 0.065,
                        ease: 'power3.out',
                        clearProps: 'transform,opacity',
                        scrollTrigger: {
                            trigger: group,
                            start: 'top 89%',
                            once: true
                        }
                    });
                });
            }
        }
        };
        initHeavyMotion();
        window.addEventListener('load', initHeavyMotion, { once: true });

        // 7) Efek Kunang-Kunang Bercahaya KHUSUS Desktop berjaringan cepat (dimatikan di HP & lite-mode agar baterai & GPU HP enteng)
        if (!window.location.pathname.startsWith('/chat') && window.__sipPerf && window.__sipPerf.heavyAllowed) {
            const heroHosts = new Set([
                ...document.querySelectorAll('main section.relative.text-white, section.relative.text-white'),
                ...document.querySelectorAll('main .bg-batik-daun')
            ]);

            heroHosts.forEach((host) => {
                if (host.closest('header, footer, aside, nav') || host.dataset.sipFireflyMounted) return;
                host.dataset.sipFireflyMounted = '1';
                const computed = window.getComputedStyle(host);
                if (computed.position === 'static') host.style.position = 'relative';
                if (computed.overflow === 'visible') host.style.overflow = 'hidden';

                const ffCanvas = document.createElement('canvas');
                ffCanvas.setAttribute('aria-hidden', 'true');
                // Tepat di atas foto latar / batik, tetapi DI BELAKANG konten & kartu putih (z-[1] / z-0)
                ffCanvas.className = 'absolute inset-0 w-full h-full pointer-events-none';
                ffCanvas.style.zIndex = '1';
                host.prepend(ffCanvas);

                const fctx = ffCanvas.getContext('2d');
                if (!fctx) return;

                let fw = 0, fh = 0;
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                const ptr = { x: -999, y: -999 };
                const fireflies = [];
                const resizeFf = () => {
                    const rect = host.getBoundingClientRect();
                    fw = Math.max(240, Math.floor(rect.width));
                    fh = Math.max(100, Math.floor(rect.height));
                    ffCanvas.width = Math.floor(fw * dpr);
                    ffCanvas.height = Math.floor(fh * dpr);
                    fctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                };
                resizeFf();
                if ('ResizeObserver' in window) {
                    new ResizeObserver(resizeFf).observe(host);
                } else {
                    window.addEventListener('resize', resizeFf, { passive: true });
                }

                const ffCount = fh > 300 ? (window.innerWidth < 768 ? 20 : 38) : (window.innerWidth < 768 ? 10 : 18);
                for (let i = 0; i < ffCount; i++) {
                    fireflies.push({
                        x: Math.random() * fw,
                        y: Math.random() * fh,
                        vx: (Math.random() - 0.5) * 0.36,
                        vy: -0.14 - Math.random() * 0.28,
                        r: 1.4 + Math.random() * 2.1,
                        phase: Math.random() * Math.PI * 2,
                        pulseSpeed: 0.025 + Math.random() * 0.03,
                        isGold: i % 2 === 0
                    });
                }

                host.addEventListener('pointermove', (e) => {
                    const rect = host.getBoundingClientRect();
                    ptr.x = e.clientX - rect.left;
                    ptr.y = e.clientY - rect.top;
                }, { passive: true });
                host.addEventListener('pointerleave', () => { ptr.x = -999; ptr.y = -999; });

                let visible = true;
                if ('IntersectionObserver' in window) {
                    new IntersectionObserver((entries) => {
                        visible = entries[0]?.isIntersecting ?? true;
                    }, { threshold: 0.02 }).observe(host);
                }

                const tickFf = () => {
                    if (!visible || document.hidden) { requestAnimationFrame(tickFf); return; }
                    fctx.clearRect(0, 0, fw, fh);

                    for (let i = 0; i < fireflies.length; i++) {
                        const f = fireflies[i];
                        f.phase += f.pulseSpeed;
                        f.x += f.vx + Math.sin(f.phase * 0.6) * 0.16;
                        f.y += f.vy;

                        if (f.y < -12) { f.y = fh + 12; f.x = Math.random() * fw; }
                        if (f.x < -12) f.x = fw + 12;
                        if (f.x > fw + 12) f.x = -12;

                        const dx = f.x - ptr.x, dy = f.y - ptr.y;
                        const dist = Math.hypot(dx, dy);
                        if (dist < 115 && dist > 1) {
                            const push = (1 - dist / 115) * 1.6;
                            f.x += (dx / dist) * push;
                            f.y += (dy / dist) * push;
                        }

                        const glowAlpha = 0.28 + (Math.sin(f.phase) * 0.5 + 0.5) * 0.58;
                        const rgb = f.isGold ? '212, 232, 21' : '110, 231, 183';

                        const grad = fctx.createRadialGradient(f.x, f.y, 0, f.x, f.y, f.r * 3.2);
                        grad.addColorStop(0, 'rgba(' + rgb + ',' + glowAlpha.toFixed(2) + ')');
                        grad.addColorStop(0.5, 'rgba(' + rgb + ',' + (glowAlpha * 0.28).toFixed(2) + ')');
                        grad.addColorStop(1, 'rgba(' + rgb + ', 0)');
                        fctx.fillStyle = grad;
                        fctx.beginPath();
                        fctx.arc(f.x, f.y, f.r * 3.2, 0, Math.PI * 2);
                        fctx.fill();

                        fctx.fillStyle = f.isGold
                            ? 'rgba(236, 252, 130,' + Math.min(0.95, glowAlpha + 0.22).toFixed(2) + ')'
                            : 'rgba(167, 243, 208,' + Math.min(0.95, glowAlpha + 0.22).toFixed(2) + ')';
                        fctx.beginPath();
                        fctx.arc(f.x, f.y, f.r * 0.72, 0, Math.PI * 2);
                        fctx.fill();
                    }
                    requestAnimationFrame(tickFf);
                };
                requestAnimationFrame(tickFf);
            });
        }
    });
    </script>

    @stack('scripts')
</body>
</html>