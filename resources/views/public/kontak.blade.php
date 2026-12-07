@extends('layouts.public')

@section('title', 'Pusat Bantuan & Kontak')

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
            <span>Layanan Petani Karet Indonesia</span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight">
            <span data-typewriter="Pusat Bantuan &amp; Kontak Langsung|WhatsApp &amp; Email Resmi|Layanan Petani Karet">Pusat Bantuan &amp; Kontak Langsung</span><span class="sip-type-cursor" aria-hidden="true"></span>
        </h1>
        <p class="text-emerald-100 text-sm sm:text-base max-w-2xl mx-auto mt-3 font-normal leading-relaxed">
            Ada kendala teknis saat mencatat getah, pertanyaan rekomendasi cuaca, atau butuh bantuan penggunaan akun? Kami siap membantu Anda secara langsung via WhatsApp dan Email.
        </p>
    </div>
</section>

<!-- Contact Channels & Direct WA Form Section -->
<section class="py-16 sm:py-20 bg-slate-50/50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: Saluran Komunikasi Resmi -->
            <div class="lg:col-span-5 space-y-5">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-primary bg-primary/10 px-3 py-1 rounded-full">
                        Saluran Resmi
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-2.5">
                        Hubungi Kami Secara Langsung
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                        Kami menyediakan saluran komunikasi yang cepat dan mudah diakses oleh petani karet dari telepon genggam.
                    </p>
                </div>

                <!-- Kartu WhatsApp Utama -->
                <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Admin SIPKaret, saya butuh bantuan terkait aplikasi.') }}"
                    target="_blank" rel="noopener noreferrer"
                    class="block p-5 rounded-2xl bg-white border-2 border-emerald-500/30 hover:border-emerald-500 shadow-md hover:shadow-xl transition-all group relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-emerald-50 rounded-full -mr-8 -mt-8 pointer-events-none transition-transform group-hover:scale-125"></div>
                    <div class="flex items-start gap-4 relative z-10">
                        <div class="w-12 h-12 rounded-2xl bg-[#25D366] text-white flex items-center justify-center text-2xl flex-shrink-0 shadow-md shadow-[#25D366]/25 group-hover:scale-110 transition-transform">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Respon Tercepat</span>
                                <span class="flex items-center gap-1.5 text-[10px] text-emerald-700 bg-emerald-50 font-bold px-2 py-0.5 rounded-full border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                                    Aktif
                                </span>
                            </div>
                            <h3 class="text-base font-extrabold text-slate-900 mt-0.5 group-hover:text-emerald-700 transition-colors">
                                WhatsApp Bantuan
                            </h3>
                            <p class="text-sm font-bold text-emerald-800 mt-1">
                                0851-8150-7600
                            </p>
                            <p class="text-xs text-slate-500 mt-1">
                                Klik untuk langsung membuka obrolan di WhatsApp
                            </p>
                            <div class="mt-3.5 inline-flex items-center gap-1.5 text-xs font-bold text-white bg-[#25D366] hover:bg-[#20ba59] px-3.5 py-1.5 rounded-xl shadow-xs transition-colors">
                                <span>Chat WhatsApp Sekarang</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Kartu Email Resmi -->
                <a href="mailto:bantuansipkaret@gmail.com?subject={{ urlencode('Bantuan Aplikasi SIPKaret') }}"
                    class="block p-5 rounded-2xl bg-white border border-slate-200 hover:border-primary/50 shadow-xs hover:shadow-lg transition-all group">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-primary text-white flex items-center justify-center text-xl flex-shrink-0 shadow-md shadow-primary/25 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-envelope text-accent"></i>
                        </div>
                        <div class="flex-1">
                            <span class="text-xs font-bold uppercase tracking-wider text-primary">Email Resmi</span>
                            <h3 class="text-base font-extrabold text-slate-900 mt-0.5 group-hover:text-primary transition-colors">
                                Dukungan Email
                            </h3>
                            <p class="text-xs sm:text-sm font-bold text-primary-dark mt-1 break-all">
                                bantuansipkaret@gmail.com
                            </p>
                            <p class="text-xs text-slate-500 mt-1">
                                Cocok untuk pengaduan formal, saran, atau pertanyaan kemitraan
                            </p>
                            <div class="mt-3 inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:text-primary-dark">
                                <span>Kirim Email Langsung</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Info Jam Layanan & Lokasi -->
                <div class="p-4 rounded-2xl bg-white border border-slate-200/90 text-xs text-slate-600 space-y-2">
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-clock text-slate-400 text-sm"></i>
                        <span><strong>Jam Pelayanan:</strong> Setiap Hari (07.00 - 18.00 WIB)</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i class="fa-solid fa-location-dot text-slate-400 text-sm"></i>
                        <span><strong>Wilayah:</strong> Bengkalis, Riau &bull; Seluruh Indonesia</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Form Kirim Pesan Langsung ke WhatsApp & Email -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-lg">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900">Kirim Pesan ke WhatsApp / Email</h3>
                        <p class="text-xs text-slate-600">Tuliskan pertanyaan atau kendala Anda, lalu kirim langsung melalui WhatsApp atau Email resmi kami.</p>
                    </div>
                </div>

                <div class="h-px bg-slate-100 my-4"></div>

                <form onsubmit="kirimPesanKeWA(event)" class="space-y-4">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="wa-nama" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="wa-nama" value="{{ auth()->user()?->nama_lengkap }}" required
                            placeholder="Contoh: Pak Budi"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                    </div>

                    <!-- Kategori Topik Bantuan -->
                    <div>
                        <label for="wa-topik" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Topik Pertanyaan / Kendala
                        </label>
                        <select id="wa-topik"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all cursor-pointer">
                            <option value="Catat Hasil Sadapan Getah">Pencatatan Hasil Sadapan Getah</option>
                            <option value="Prakiraan Cuaca & Rekomendasi Sadap">Prakiraan Cuaca &amp; Rekomendasi Sadap</option>
                            <option value="Informasi Harga Getah Karet">Informasi Harga Getah Karet</option>
                            <option value="Bantuan Akun & Lupa Kata Sandi">Bantuan Akun &amp; Lupa Kata Sandi</option>
                            <option value="Saran Pengembangan Fitur">Saran Pengembangan Fitur</option>
                            <option value="Pertanyaan Umum Lainnya">Pertanyaan Umum Lainnya</option>
                        </select>
                    </div>

                    <!-- Isi Pesan -->
                    <div>
                        <label for="wa-pesan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Tuliskan Pertanyaan atau Kendala Anda <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="wa-pesan" rows="4" required
                            placeholder="Jelaskan pertanyaan atau kendala yang Anda alami saat menggunakan SIPKaret..."
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all"></textarea>
                    </div>

                    <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="submit"
                            class="w-full py-3 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white font-extrabold text-xs sm:text-sm shadow-md shadow-[#25D366]/20 transition-all flex items-center justify-center gap-2">
                            <i class="fa-brands fa-whatsapp text-base"></i>
                            <span>Kirim via WhatsApp</span>
                        </button>
                        <button type="button" onclick="kirimPesanKeEmail()"
                            class="w-full py-3 rounded-xl bg-primary hover:bg-primary-dark text-white font-extrabold text-xs sm:text-sm shadow-md shadow-primary/20 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-envelope text-accent"></i>
                            <span>Kirim via Email</span>
                        </button>
                    </div>
                    <p id="wa-inline-error" class="hidden text-xs font-semibold text-rose-600 text-center"></p>
                    <p class="text-xs text-center text-slate-500">
                        Pesan tersusun rapi dan langsung dibuka di aplikasi WhatsApp atau Email perangkat Anda.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    function ambilIsianKontak() {
        const nama = document.getElementById('wa-nama').value.trim();
        const topik = document.getElementById('wa-topik').value;
        const pesan = document.getElementById('wa-pesan').value.trim();
        const errEl = document.getElementById('wa-inline-error');

        if (!nama || !pesan) {
            if (errEl) {
                errEl.textContent = 'Mohon lengkapi nama lengkap dan isi pertanyaan Anda terlebih dahulu.';
                errEl.classList.remove('hidden');
            }
            return null;
        }
        if (errEl) errEl.classList.add('hidden');
        return { nama, topik, pesan };
    }

    function kirimPesanKeWA(e) {
        if (e) e.preventDefault();
        const isian = ambilIsianKontak();
        if (!isian) return;

        const template = `Halo Layanan Bantuan SIPKaret,\n\nNama: ${isian.nama}\nTopik: ${isian.topik}\nPertanyaan/Kendala:\n${isian.pesan}\n\n(Terkirim dari Web SIPKaret)`;
        const waUrl = `https://wa.me/6285181507600?text=${encodeURIComponent(template)}`;
        window.open(waUrl, '_blank', 'noopener,noreferrer');
    }

    function kirimPesanKeEmail() {
        const isian = ambilIsianKontak();
        if (!isian) return;

        const subject = `[SIPKaret] ${isian.topik} - ${isian.nama}`;
        const body = `Halo Layanan Bantuan SIPKaret,\n\nNama: ${isian.nama}\nTopik: ${isian.topik}\n\nPertanyaan/Kendala:\n${isian.pesan}`;
        window.location.href = `mailto:bantuansipkaret@gmail.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
    }
</script>
@endsection
