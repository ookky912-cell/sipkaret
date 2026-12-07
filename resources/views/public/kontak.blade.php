@extends('layouts.public')

@section('title', 'Pusat Bantuan & Kontak')

@section('subcontent')
<!-- Editorial Masthead (Warm Paper, Left-Aligned) -->
<section class="pt-28 sm:pt-32 pb-12 bg-[#F5F2EB] border-b border-[#102822]/12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
            <div class="lg:col-span-7">
                <h1 data-gsap-words="hero" class="font-editorial text-4xl sm:text-5xl font-semibold text-[#102822] tracking-tight leading-[1.08]">
                    Pusat Bantuan &amp; Kontak Langsung
                </h1>
            </div>
            <div class="lg:col-span-5">
                <p class="text-base text-[#4D625C] leading-relaxed">
                    Ada kendala saat mencatat getah, pertanyaan soal prakiraan cuaca, atau bantuan akun? Hubungi kami langsung lewat WhatsApp maupun Email.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Channels & Direct Message Form -->
<section class="py-14 sm:py-20 bg-[#F5F2EB]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            <!-- Left Column: Saluran Resmi -->
            <div class="lg:col-span-5 space-y-6">
                <h2 data-gsap-words="scroll" class="font-editorial text-2xl font-semibold text-[#102822]">
                    Hubungi Kami Secara Langsung
                </h2>

                <div class="divide-y divide-[#102822]/12 border-t border-b border-[#102822]/12">
                    <div class="py-5 space-y-2">
                        <p class="text-xs text-[#4D625C]">WhatsApp bantuan (respon tercepat)</p>
                        <p class="font-tabular text-xl font-semibold text-[#102822]">0851-8150-7600</p>
                        <p class="text-sm text-[#4D625C]">Setiap hari, pukul 07.00 hingga 18.00 WIB.</p>
                        <div class="pt-1">
                            <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Admin SIPKaret, saya butuh bantuan terkait aplikasi.') }}"
                               target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 text-sm font-semibold text-[#174B41] hover:text-[#0F2B24] underline underline-offset-4 decoration-[#174B41]/40 hover:decoration-[#174B41] transition-colors">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span>Buka obrolan WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <div class="py-5 space-y-2">
                        <p class="text-xs text-[#4D625C]">Dukungan email resmi</p>
                        <p class="text-base font-semibold text-[#102822] break-all">bantuansipkaret@gmail.com</p>
                        <p class="text-sm text-[#4D625C]">Untuk pengaduan formal, saran fitur, atau pertanyaan kemitraan.</p>
                        <div class="pt-1">
                            <a href="mailto:bantuansipkaret@gmail.com?subject={{ urlencode('Bantuan Aplikasi SIPKaret') }}"
                               class="inline-flex items-center gap-2 text-sm font-semibold text-[#174B41] hover:text-[#0F2B24] underline underline-offset-4 decoration-[#174B41]/40 hover:decoration-[#174B41] transition-colors">
                                <i class="fa-solid fa-envelope text-xs"></i>
                                <span>Kirim email langsung</span>
                            </a>
                        </div>
                    </div>

                    <div class="py-5 space-y-1">
                        <p class="text-xs text-[#4D625C]">Wilayah layanan</p>
                        <p class="text-sm font-semibold text-[#102822]">Bengkalis, Riau dan seluruh sentra karet Indonesia</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Form Pesan -->
            <div class="lg:col-span-7 bg-white rounded-xl p-6 sm:p-8 border border-[#102822]/12">
                <div class="pb-5 border-b border-[#102822]/12">
                    <h3 class="font-editorial text-2xl font-semibold text-[#102822]">Kirim pesan langsung</h3>
                    <p class="text-sm text-[#4D625C] mt-1">
                        Tuliskan pertanyaan atau kendala Anda, lalu kirim melalui WhatsApp atau Email resmi kami.
                    </p>
                </div>

                <form onsubmit="kirimPesanKeWA(event)" class="space-y-4 pt-5">
                    <div>
                        <label for="wa-nama" class="block text-sm font-semibold text-[#102822] mb-1.5">
                            Nama lengkap <span class="text-[#B42336]">*</span>
                        </label>
                        <input type="text" id="wa-nama" value="{{ auth()->user()?->nama_lengkap }}" required
                            placeholder="Contoh: Pak Budi"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-[#102822]/20 bg-[#FAF8F3] text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors">
                    </div>

                    <div>
                        <label for="wa-topik" class="block text-sm font-semibold text-[#102822] mb-1.5">
                            Topik pertanyaan atau kendala
                        </label>
                        <select id="wa-topik"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-[#102822]/20 bg-[#FAF8F3] text-sm text-[#102822] focus:bg-white focus:border-[#174B41] transition-colors cursor-pointer">
                            <option value="Catat Hasil Sadapan Getah">Pencatatan Hasil Sadapan Getah</option>
                            <option value="Prakiraan Cuaca & Rekomendasi Sadap">Prakiraan Cuaca &amp; Rekomendasi Sadap</option>
                            <option value="Informasi Harga Getah Karet">Informasi Harga Getah Karet</option>
                            <option value="Bantuan Akun & Lupa Kata Sandi">Bantuan Akun &amp; Lupa Kata Sandi</option>
                            <option value="Saran Pengembangan Fitur">Saran Pengembangan Fitur</option>
                            <option value="Pertanyaan Umum Lainnya">Pertanyaan Umum Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label for="wa-pesan" class="block text-sm font-semibold text-[#102822] mb-1.5">
                            Isi pertanyaan atau kendala <span class="text-[#B42336]">*</span>
                        </label>
                        <textarea id="wa-pesan" rows="4" required
                            placeholder="Jelaskan pertanyaan atau kendala yang Anda alami saat menggunakan SIPKaret..."
                            class="w-full px-3.5 py-2.5 rounded-lg border border-[#102822]/20 bg-[#FAF8F3] text-sm text-[#102822] placeholder:text-[#4D625C]/60 focus:bg-white focus:border-[#174B41] transition-colors"></textarea>
                    </div>

                    <div class="pt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button type="submit"
                            class="w-full py-3 px-4 rounded-lg bg-[#0F2B24] hover:bg-[#174B41] text-[#F5F2EB] font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>Kirim via WhatsApp</span>
                        </button>
                        <button type="button" onclick="kirimPesanKeEmail()"
                            class="w-full py-3 px-4 rounded-lg border border-[#102822]/20 hover:bg-[#F5F2EB] text-[#102822] font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                            <i class="fa-solid fa-envelope text-xs"></i>
                            <span>Kirim via Email</span>
                        </button>
                    </div>

                    <p id="wa-inline-error" class="hidden text-xs font-semibold text-[#B42336]"></p>
                    <p class="text-xs text-[#4D625C]">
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
