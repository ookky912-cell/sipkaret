@extends('layouts.dashboard')

@section('title', 'Akun Saya')
@section('header_title', 'Pengaturan Akun & Profil')

@section('subcontent')
<div class="max-w-4xl space-y-6">
    <!-- Header Halaman -->
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Akun &amp; Pengaturan</h2>
        <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
            {{ $user->isAdmin() ? 'Kelola identitas akun dan keamanan kata sandi Administrator Anda' : 'Kelola identitas akun, lokasi kabupaten, dan keamanan kata sandi Anda' }}
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
            <i class="fa-solid fa-circle-check text-base text-emerald-600 flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 text-teal-900 text-xs font-semibold flex items-center gap-2.5 shadow-xs">
            <i class="fa-solid fa-circle-info text-base text-primary flex-shrink-0"></i>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    <!-- 1. Bagian Profil Pengguna (Adaptif: Admin / Pembeli / Petani) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
        <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-5">
            <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-lg">
                <i class="fa-solid {{ $user->isAdmin() ? 'fa-shield-halved' : ($user->isPengepul() ? 'fa-store' : 'fa-user-pen') }}"></i>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-900">
                    {{ $user->isAdmin() ? 'Profil Administrator' : ($user->isPengepul() ? 'Profil Pembeli' : 'Profil Petani') }}
                </h3>
                <p class="text-xs text-slate-600">
                    {{ $user->isAdmin() ? 'Informasi identitas akun Administrator SIPKaret' : ($user->isPengepul() ? 'Informasi nama lapak, harga beli harian, dan lokasi Anda' : 'Informasi nama dan luas lahan perkebunan karet Anda') }}
                </p>
            </div>
        </div>

        <form action="{{ route('akun.profil') }}" method="POST" onsubmit="return confirm('Simpan perubahan data profil?');" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Email Akun (Readonly) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Email Akun
                    </label>
                    <input type="email" value="{{ $user->email }}" readonly disabled
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-700 cursor-not-allowed">
                    <span class="text-xs text-slate-600 mt-1 block">Email terdaftar bersifat tetap untuk masuk dan keamanan akun.</span>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label for="nama_lengkap" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required
                        class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                    @error('nama_lengkap')
                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                @if($user->isPengepul())
                    <div>
                        <label for="nama_usaha" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Lapak / Usaha
                        </label>
                        <input type="text" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha', $user->nama_usaha) }}"
                            placeholder="Contoh: Lapak Karet Sumber Makmur"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        @error('nama_usaha')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="harga_beli_per_kg" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Harga Beli Hari Ini (Rp/Kg)
                        </label>
                        <input type="number" step="100" min="1000" id="harga_beli_per_kg" name="harga_beli_per_kg" value="{{ old('harga_beli_per_kg', $user->harga_beli_per_kg) }}"
                            placeholder="12800"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        @error('harga_beli_per_kg')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="alamat_lapak" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat / Lokasi Lapak
                        </label>
                        <input type="text" id="alamat_lapak" name="alamat_lapak" value="{{ old('alamat_lapak', $user->alamat_lapak) }}"
                            placeholder="Contoh: Jl. Lintas Bantan, Bengkalis"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        @error('alamat_lapak')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                @elseif(! $user->isAdmin())
                    <!-- Luas Lahan (Hektar) khusus Petani -->
                    <div>
                        <label for="luas_lahan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Luas Lahan yang Disadap (Hektar)
                        </label>
                        <div class="relative">
                            <input type="number" step="0.1" min="0" id="luas_lahan" name="luas_lahan" value="{{ old('luas_lahan', $user->luas_lahan) }}"
                                placeholder="Contoh: 1.0"
                                class="w-full pl-3 pr-12 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                            <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                                Ha
                            </span>
                        </div>
                        @error('luas_lahan')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                @if(! $user->isAdmin())
                    <!-- Kabupaten / Daerah Kebun atau Lapak -->
                    <div>
                        <label for="kabupaten" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            {{ $user->isPengepul() ? 'Kabupaten Operasional' : 'Kabupaten / Daerah Kebun' }}
                        </label>
                        <select id="kabupaten" name="kabupaten"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                            <option value="">-- Pilih Kabupaten / Kota --</option>
                            @foreach($daftarKabupaten ?? [] as $provinsi => $kabupatenList)
                                <optgroup label="{{ $provinsi }}">
                                    @foreach($kabupatenList as $kab)
                                        <option value="{{ $kab }}" {{ old('kabupaten', $user->kabupaten) === $kab ? 'selected' : '' }}>{{ $kab }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <span class="text-xs text-slate-600 mt-1 block">{{ $user->isPengepul() ? 'Membantu petani di sekitar wilayah Anda menemukan lapak pembelian Anda.' : 'Dipakai untuk membandingkan harga jual Anda dengan petani lain di daerah yang sama.' }}</span>
                        @error('kabupaten')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                @if($user->isPengepul())
                    <div class="sm:col-span-2">
                        <label for="catatan_pembelian" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan / Syarat Pembelian Getah
                        </label>
                        <input type="text" id="catatan_pembelian" name="catatan_pembelian" value="{{ old('catatan_pembelian', $user->catatan_pembelian) }}"
                            placeholder="Contoh: Terima getah bersih kadar kering baik, bisa jemput langsung ke kebun"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                        @error('catatan_pembelian')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                        <label class="inline-flex items-center gap-2 mt-2.5 cursor-pointer">
                            <input type="hidden" name="status_beli_aktif" value="0">
                            <input type="checkbox" name="status_beli_aktif" value="1" {{ old('status_beli_aktif', $user->status_beli_aktif ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded text-primary focus:ring-primary border-slate-300">
                            <span class="text-xs font-semibold text-slate-700">Lapak sedang buka pembelian getah</span>
                        </label>
                    </div>
                @endif
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-primary/20 transition-all text-center">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- 2. Bagian Keamanan (Ganti Kata Sandi) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
        <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fa-solid fa-lock"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Ubah Kata Sandi</h3>
                <p class="text-[11px] text-slate-500">Perbarui kata sandi akun untuk menjaga keamanan akses</p>
            </div>
        </div>

        @if(str_ends_with($user->email, '@facebook.com'))
            <div class="p-4 sm:p-5 rounded-2xl bg-sky-50/70 border border-sky-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#1877F2]/10 text-[#1877F2] flex items-center justify-center text-lg flex-shrink-0 mt-0.5">
                        <i class="fa-brands fa-facebook"></i>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-slate-900">Akun Terhubung dengan Facebook</p>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Akun Anda terdaftar melalui <strong>Facebook</strong> tanpa alamat email lokal, sehingga kata sandi dan keamanan login dikelola langsung oleh akun Facebook Anda. Anda cukup selalu masuk lewat tombol <strong>Facebook</strong> di halaman Login.
                        </p>
                    </div>
                </div>
                <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Layanan SIPKaret, saya petani pemilik akun Facebook ' . $user->nama_lengkap . ' butuh bantuan terkait akses akun.') }}"
                    target="_blank" rel="noopener noreferrer"
                    class="px-4 py-2.5 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold shadow-xs transition-colors whitespace-nowrap flex items-center justify-center gap-2 flex-shrink-0">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Bantuan WhatsApp</span>
                </a>
            </div>
        @else
            <form action="{{ route('akun.password') }}" method="POST" onsubmit="return confirm('Simpan kata sandi baru?');" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Sandi Saat Ini -->
                    <div>
                        <label for="current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kata Sandi Saat Ini
                        </label>
                        <div class="relative">
                            <input type="password" id="current_password" name="current_password" required
                                placeholder="Masukkan sandi lama"
                                class="w-full pl-3 pr-10 py-2.5 rounded-xl border {{ $errors->has('current_password') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                            <button type="button" onclick="toggleVisibility('current_password', 'icon_current_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                <i id="icon_current_password" class="fa-solid fa-eye text-xs"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Sandi Baru -->
                    <div>
                        <label for="new_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kata Sandi Baru
                        </label>
                        <div class="relative">
                            <input type="password" id="new_password" name="password" required
                                placeholder="Minimal 8 karakter (boleh pakai spasi)"
                                oninput="cekKekuatanSandiAkun(this.value)"
                                class="w-full pl-3 pr-10 py-2.5 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                            <button type="button" onclick="toggleVisibility('new_password', 'icon_new_password')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                <i id="icon_new_password" class="fa-solid fa-eye text-xs"></i>
                            </button>
                        </div>
                        <p id="hint-kekuatan-sandi" class="text-xs text-slate-600 mt-1">Min. 8 karakter; boleh memakai spasi agar lebih kuat.</p>
                        @error('password')
                            <p class="text-[11px] text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Konfirmasi Sandi Baru -->
                    <div>
                        <label for="new_password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Konfirmasi Sandi Baru
                        </label>
                        <div class="relative">
                            <input type="password" id="new_password_confirmation" name="password_confirmation" required
                                placeholder="Ulangi sandi baru"
                                class="w-full pl-3 pr-10 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary transition-all">
                            <button type="button" onclick="toggleVisibility('new_password_confirmation', 'icon_new_password_confirmation')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                <i id="icon_new_password_confirmation" class="fa-solid fa-eye text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- In-card Bantuan Jika Lupa Sandi Lama / Login Sosial -->
                <div class="mt-4 p-3.5 rounded-xl bg-teal-50/70 border border-teal-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="flex items-start gap-2.5">
                        <i class="fa-solid fa-shield-halved text-primary text-base mt-0.5 flex-shrink-0"></i>
                        <div>
                            <p class="font-bold text-slate-900">Lupa sandi lama atau masuk lewat Google / Facebook?</p>
                            <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
                                Klik <strong>Kirim Tautan Reset</strong> untuk membuat atau mengatur ulang kata sandi melalui tautan verifikasi yang dikirim ke email terdaftar Anda.
                            </p>
                        </div>
                    </div>
                    <button type="button" onclick="bukaModalLupaSandi()"
                        class="px-4 py-2 rounded-xl bg-white hover:bg-primary text-primary hover:text-white border border-primary/30 font-bold text-xs shadow-2xs transition-colors whitespace-nowrap flex items-center justify-center gap-1.5 flex-shrink-0">
                        <i class="fa-solid fa-envelope text-[11px]"></i>
                        <span>Kirim Tautan Reset</span>
                    </button>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-primary/20 transition-all flex items-center justify-center gap-2 text-center">
                        <i class="fa-solid fa-check text-accent text-xs"></i>
                        <span>Ganti Kata Sandi</span>
                    </button>
                </div>
            </form>
        @endif
    </div>

    <!-- Modal Lupa Kata Sandi Saat Ini -->
    <div id="modal-lupa-sandi" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 text-center shadow-2xl border border-slate-100 transform transition-all relative">
            <button onclick="tutupModalLupaSandi()" type="button" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100 transition-colors">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>

            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center mx-auto mb-4 text-2xl shadow-sm">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <h3 class="text-lg font-extrabold text-slate-900 tracking-tight mb-1">Verifikasi Atur Ulang Sandi</h3>
            @if(str_ends_with($user->email, '@facebook.com'))
                <p class="text-xs text-slate-600 mb-5 leading-relaxed">
                    Akun ini terdaftar menggunakan <strong>Facebook</strong> tanpa alamat email aktif. Anda tidak perlu membuat kata sandi lokal—cukup masuk kembali menggunakan tombol <strong>Facebook</strong>.
                </p>
                <div class="space-y-3 mb-5">
                    <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Layanan SIPKaret, saya petani pemilik akun Facebook ' . $user->nama_lengkap . ' butuh bantuan terkait akses akun.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="w-full py-2.5 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold shadow-sm transition-all flex items-center justify-center gap-2">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Bantuan via WhatsApp (0851-8150-7600)</span>
                    </a>
                </div>
            @else
                <p class="text-xs text-slate-600 mb-4 leading-relaxed">
                    Demi keamanan, kami akan mengirimkan tautan verifikasi (berlaku 30 menit) ke email terdaftar Anda:
                    <strong class="block text-slate-900 font-bold mt-1.5 text-xs sm:text-sm bg-slate-100 py-1.5 px-3 rounded-xl border border-slate-200 break-all">{{ $user->email }}</strong>
                </p>

                <div class="space-y-3 mb-5">
                    <!-- Opsi 1: Kirim Tautan Verifikasi Resmi ke Email -->
                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ $user->email }}">
                        <button type="submit"
                            class="w-full py-3 px-4 rounded-xl bg-primary hover:bg-primary-dark text-white text-xs sm:text-sm font-bold shadow-md shadow-primary/20 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-paper-plane text-accent text-xs"></i>
                            <span>Kirim Tautan Reset ke Email</span>
                        </button>
                    </form>

                    <!-- Opsi 2: Chat Bantuan WhatsApp Langsung -->
                    <a href="https://wa.me/6285181507600?text={{ urlencode('Halo Layanan SIPKaret, saya petani pemilik akun ' . $user->nama_lengkap . ' (' . $user->email . ') lupa kata sandi lama akun saya. Mohon bantuan untuk atur ulang kata sandi.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="w-full py-2.5 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white text-xs font-bold shadow-sm transition-all flex items-center justify-center gap-2">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Bantuan via WhatsApp (0851-8150-7600)</span>
                    </a>
                </div>
            @endif

            <button onclick="tutupModalLupaSandi()" type="button"
                class="w-full py-2 rounded-xl text-slate-500 hover:text-slate-800 text-xs font-semibold transition-colors">
                Kembali ke Pengaturan Akun
            </button>
        </div>
    </div>

    <!-- 3. Verifikasi 2 Langkah (Sesuai Figma day12 K2) -->
    <div id="keamanan-2fa" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100 mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-slate-900">Verifikasi 2 Langkah</h3>
                        @if($user->hasTwoFactorEnabled())
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Aktif</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">Belum Aktif</span>
                        @endif
                    </div>
                    <p class="text-[11px] text-slate-500">Tambahkan lapisan keamanan ekstra dengan aplikasi autentikator saat masuk akun</p>
                </div>
            </div>

            @if(! $user->hasTwoFactorEnabled() && empty($pendingSecret))
                <form action="{{ route('akun.two-factor.start') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs shadow-sm transition-colors whitespace-nowrap">
                        Aktifkan Verifikasi 2 Langkah
                    </button>
                </form>
            @endif
        </div>

        @if(is_array($freshRecoveryCodes ?? null) && count($freshRecoveryCodes) > 0)
            <!-- Tampilkan 8 Kode Cadangan Baru Saja Dibuat -->
            <div class="mb-5 p-4 sm:p-5 rounded-2xl bg-emerald-50/70 border border-emerald-200 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <p class="text-xs sm:text-sm font-extrabold text-emerald-950">Simpan Kode Cadangan Anda Sekarang</p>
                        <p class="text-[11px] text-emerald-800 mt-0.5">Gunakan salah satu kode ini jika ponsel Anda hilang atau tidak dapat membuka aplikasi autentikator. Setiap kode berlaku 1 kali pakai.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" onclick="salinKodeCadangan()" class="px-3 py-1.5 rounded-xl bg-white hover:bg-emerald-100 text-emerald-900 border border-emerald-300 text-xs font-bold transition-colors">
                            Salin Kode
                        </button>
                        <button type="button" onclick="unduhKodeCadangan()" class="px-3 py-1.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs font-bold transition-colors">
                            Unduh .txt
                        </button>
                    </div>
                </div>
                <div id="daftar-kode-cadangan" class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach($freshRecoveryCodes as $rc)
                        <div class="px-3 py-2 rounded-xl bg-white border border-emerald-200/80 text-center font-mono text-xs font-bold text-slate-800 tracking-wider">
                            {{ $rc }}
                        </div>
                    @endforeach
                </div>
                <p id="status-salin-kode" class="hidden text-[11px] font-bold text-emerald-700"></p>
            </div>
        @endif

        @if(! $user->hasTwoFactorEnabled() && ! empty($pendingSecret))
            <!-- Langkah Aktivasi: QR Code + Kode Manual + Konfirmasi 6 Digit -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-center">
                <div class="md:col-span-5 flex flex-col items-center p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-center space-y-2.5">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=10&ecc=M&data={{ urlencode($pendingOtpAuthUri) }}"
                        alt="QR Code Verifikasi 2 Langkah SIPKaret"
                        class="w-44 h-44 rounded-xl bg-white p-2 border border-slate-200 shadow-xs">
                    <div class="w-full space-y-1.5">
                        <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wider block">Atau Salin Kunci Manual (Tanpa Strip)</span>
                        <div class="flex items-center gap-1.5">
                            <div id="kunci-2fa-manual" class="flex-1 px-3 py-1.5 rounded-lg bg-white border border-slate-200 font-mono text-xs font-bold text-slate-900 select-all truncate" title="{{ $pendingSecretFormatted }}">
                                {{ $pendingSecret }}
                            </div>
                            <button type="button" onclick="navigator.clipboard?.writeText('{{ $pendingSecret }}').then(() => { this.textContent = 'Tersalin'; setTimeout(() => this.textContent = 'Salin', 1800); })"
                                class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-emerald-50 border border-slate-300 text-slate-700 hover:text-primary text-xs font-bold transition-colors shrink-0">
                                Salin
                            </button>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-7 space-y-4">
                    <div class="space-y-1">
                        <p class="text-xs sm:text-sm font-bold text-slate-900">1. Pindai di Aplikasi Autentikator (Bukan Kamera Biasa)</p>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Buka <strong>Google Authenticator</strong> atau <strong>Microsoft Authenticator</strong> &rarr; tekan <strong>+</strong> &rarr; pilih <strong>Pindai kode QR</strong>. Jika gagal, pilih <em>Masukkan kunci penyiapan</em> dan tempel kunci di samping.
                        </p>
                    </div>

                    <form action="{{ route('akun.two-factor.confirm') }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label for="two_factor_code" class="block text-xs font-bold text-slate-700 mb-1.5">
                                2. Masukkan 6 Digit Kode Pertama untuk Mengaktifkan
                            </label>
                            <input type="text" id="two_factor_code" name="two_factor_code" inputmode="numeric" maxlength="6" required
                                placeholder="Contoh: 482910"
                                class="w-full sm:max-w-xs px-4 py-2.5 rounded-xl border {{ $errors->has('two_factor_code') ? 'border-rose-400 bg-rose-50/30' : 'border-slate-300' }} text-center font-mono text-base font-extrabold tracking-[0.35em] text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('two_factor_code')
                                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-primary/20 transition-colors">
                                Verifikasi &amp; Aktifkan
                            </button>
                            <button type="submit" form="form-batal-2fa" formnovalidate
                                class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors">
                                Batalkan
                            </button>
                        </div>
                    </form>
                    <form id="form-batal-2fa" action="{{ route('akun.two-factor.cancel') }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        @elseif($user->hasTwoFactorEnabled())
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/80">
                <div class="text-xs text-emerald-900 leading-relaxed">
                    <p class="font-bold">Akun Anda terlindungi oleh Verifikasi 2 Langkah.</p>
                    <p class="text-[11px] text-emerald-800 mt-0.5">Diaktifkan sejak {{ $user->two_factor_confirmed_at?->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WIB.</p>
                </div>
                <form action="{{ route('akun.two-factor.disable') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                    @csrf
                    @method('DELETE')
                    <input type="password" name="password_disable_2fa" required placeholder="Konfirmasi kata sandi"
                        class="px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500">
                    <button type="submit" class="px-4 py-2 rounded-xl border border-rose-200 bg-white hover:bg-rose-600 text-rose-700 hover:text-white font-bold text-xs transition-colors whitespace-nowrap">
                        Nonaktifkan
                    </button>
                </form>
            </div>
            @error('password_disable_2fa')
                <p class="text-[11px] text-rose-600 mt-2 font-semibold">{{ $message }}</p>
            @enderror
        @else
            <p class="text-xs text-slate-600 leading-relaxed">
                Dengan mengaktifkan Verifikasi 2 Langkah, akun Anda tetap aman dari akses tidak sah meskipun kata sandi diketahui orang lain. Anda juga akan menerima <strong>8 kode cadangan</strong> sebagai jalur masuk darurat bila ponsel hilang.
            </p>
        @endif
    </div>

    <!-- 3B. Kunci Layar HP / PC untuk Login Cepat -->
    <div id="keamanan-perangkat" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-lg flex-shrink-0">
                    <i class="fa-solid fa-fingerprint"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm sm:text-base font-bold text-slate-900">Kunci Layar HP / PC (Login Cepat)</h3>
                        <span id="badge-kunci-perangkat" class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ ! empty($user->biometric_credential_id) ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ ! empty($user->biometric_credential_id) ? 'Terdaftar' : 'Belum Terdaftar' }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                        Gunakan Sidik Jari, Face ID, Pola, PIN HP, atau Windows Hello untuk masuk cepat di halaman <strong>Lupa Sandi</strong> tanpa mengetik kata sandi.
                    </p>
                    <p id="status-daftar-perangkat" class="hidden text-xs font-semibold mt-1.5"></p>
                </div>
            </div>
            <button type="button" id="btn-daftar-perangkat" onclick="daftarKunciLoginPerangkat()"
                class="sip-btn px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs shadow-sm transition-colors whitespace-nowrap shrink-0">
                {{ ! empty($user->biometric_credential_id) ? 'Perbarui Kunci Perangkat' : 'Daftarkan Kunci HP/PC' }}
            </button>
        </div>
    </div>

    <!-- 4. Perangkat & Sesi Aktif (Sesuai Figma P12-K3-Sesi-Aktif) -->
    <div id="perangkat-sesi" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100 mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-base flex-shrink-0">
                    <i class="fa-solid fa-laptop-mobile"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Perangkat &amp; Sesi Aktif</h3>
                    <p class="text-[11px] text-slate-500">Kelola perangkat yang sedang masuk ke akun SIPKaret Anda</p>
                </div>
            </div>

            <form action="{{ route('akun.sesi.revoke-others') }}" method="POST" onsubmit="return confirm('Keluar dari seluruh perangkat lain yang sedang login?');" class="shrink-0">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 font-bold text-xs transition-colors whitespace-nowrap">
                    Keluar dari Semua Perangkat Lain
                </button>
            </form>
        </div>

        <div class="space-y-2.5">
            @forelse($deviceSessions ?? [] as $sess)
                @php
                    $isCurrent = $sess->session_id === ($currentSessionId ?? '');
                @endphp
                <div class="p-3.5 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $isCurrent ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50 border-slate-200/80' }}">
                    <div class="min-w-0">
                        <p class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $sess->device_name }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Aktif {{ $sess->last_active_at?->locale('id')->diffForHumans() ?? 'baru saja' }}
                            @if($sess->ip_address)
                                &bull; IP {{ $sess->ip_address }}
                            @endif
                        </p>
                    </div>
                    <div class="shrink-0">
                        @if($isCurrent)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">
                                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                <span>Perangkat Ini &bull; Aktif</span>
                            </span>
                        @else
                            <form action="{{ route('akun.sesi.revoke', $sess->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 font-bold text-xs transition-colors">
                                    Akhiri Sesi
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-slate-900">Perangkat Saat Ini</p>
                        <p class="text-[11px] text-slate-500">Sesi aktif sekarang</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">Perangkat Ini &bull; Aktif</span>
                </div>
            @endforelse
        </div>
    </div>

    @if(! $user->isAdmin())
        <!-- 5. Kontrol Privasi & Visibilitas Akun (Sesuai Figma P13-K2-Privacy-Settings) -->
        <div id="pengaturan-privasi" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6">
        <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200/70 flex items-center justify-center text-base flex-shrink-0">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Kontrol Privasi &amp; Visibilitas Akun</h3>
                <p class="text-[11px] text-slate-500">Atur visibilitas profil dan kelola persetujuan penggunaan data opsional kapan saja</p>
            </div>
        </div>

        <form action="{{ route('akun.privasi') }}" method="POST" class="space-y-3">
            @csrf

            <!-- Toggle 1: Profil Privat (Default ON) -->
            <label class="flex items-center justify-between gap-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer">
                <div>
                    <p class="text-xs font-bold text-slate-900">Profil &amp; Nomor HP Privat</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Hanya Anda yang dapat melihat detail identitas kontak akun Anda.</p>
                </div>
                <input type="hidden" name="privacy_profil_privat" value="0">
                <input type="checkbox" name="privacy_profil_privat" value="1" {{ ($user->privacy_profil_privat ?? true) ? 'checked' : '' }}
                    class="w-5 h-5 rounded border-slate-300 text-[#144842] focus:ring-[#144842] shrink-0">
            </label>

            <!-- Toggle 2: Analitik Panen Anonim (Default OFF) -->
            <label class="flex items-center justify-between gap-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer">
                <div>
                    <p class="text-xs font-bold text-slate-900">Analitik Panen Anonim</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Bagikan ringkasan hasil panen wilayah secara anonim tanpa nama Anda.</p>
                </div>
                <input type="hidden" name="privacy_analitik_anonim" value="0">
                <input type="checkbox" name="privacy_analitik_anonim" value="1" {{ ($user->privacy_analitik_anonim ?? false) ? 'checked' : '' }}
                    class="w-5 h-5 rounded border-slate-300 text-[#144842] focus:ring-[#144842] shrink-0">
            </label>

            <!-- Toggle 3: Notifikasi Email Harga Getah (Default OFF) -->
            <label class="flex items-center justify-between gap-4 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer">
                <div>
                    <p class="text-xs font-bold text-slate-900">Notifikasi Email Harga Getah</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Terima informasi pembaruan harga getah daerah secara berkala.</p>
                </div>
                <input type="hidden" name="privacy_notifikasi_harga" value="0">
                <input type="checkbox" name="privacy_notifikasi_harga" value="1" {{ ($user->privacy_notifikasi_harga ?? false) ? 'checked' : '' }}
                    class="w-5 h-5 rounded border-slate-300 text-[#144842] focus:ring-[#144842] shrink-0">
            </label>

            <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                <button type="submit" name="cabut_opsional" value="1"
                    class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs transition-colors">
                    Cabut Semua Opsional
                </button>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-primary/20 transition-colors">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
    @endif

    @if(! $user->isAdmin())
        <!-- 3. Zona Berbahaya: Penghapusan Akun & Data Mandiri (User Data Deletion) -->
        <div class="bg-white rounded-2xl border border-rose-200/90 shadow-xs p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 border border-rose-200/70 flex items-center justify-center text-base flex-shrink-0">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Hapus Akun Permanen</h3>
                        <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
                            Hapus akun serta seluruh riwayat timbangan dan transaksi penjualan Anda secara otomatis dan permanen dari server SIPKaret. Tindakan ini tidak dapat dibatalkan.
                        </p>
                        @error('konfirmasi_hapus')
                            <p class="text-[11px] text-rose-600 mt-1.5 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <button type="button" onclick="bukaModalHapusAkun()"
                    class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 font-bold text-xs uppercase tracking-wider transition-colors whitespace-nowrap flex items-center justify-center gap-2 flex-shrink-0">
                    <i class="fa-solid fa-triangle-exclamation text-xs"></i>
                    <span>Hapus Akun</span>
                </button>
            </div>
        </div>

        @php
            $isFbTanpaEmail = str_ends_with(strtolower($user->email), '@facebook.com');
        @endphp

        <!-- Modal Konfirmasi Hapus Akun Permanen (Multi-Metode: Kata Sandi / OTP Email / Kunci Layar Perangkat) -->
        <div id="modal-hapus-akun" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs {{ $errors->has('konfirmasi_hapus') || $errors->has('password_hapus') || $errors->has('kode_otp') ? '' : 'hidden' }} flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-7 shadow-2xl border border-rose-100 relative max-h-[92vh] overflow-y-auto">
                <button onclick="tutupModalHapusAkun()" type="button" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1.5 rounded-full hover:bg-slate-100 transition-colors">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>

                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-3 text-xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 text-center">Verifikasi Hapus Akun Permanen</h3>
                <p class="text-xs text-slate-600 text-center mt-1.5 leading-relaxed">
                    Seluruh data profil, riwayat timbangan, dan penjualan untuk <strong>{{ $user->email }}</strong> akan dihapus permanen. Pilih metode verifikasi identitas Anda:
                </p>

                <!-- Pilihan Metode Verifikasi -->
                <div class="mt-4 flex flex-wrap gap-1.5 p-1 rounded-2xl bg-slate-100 border border-slate-200/80">
                    @if(! $isFbTanpaEmail)
                        <button type="button" id="tab-hapus-password" onclick="pilihMetodeHapus('password')"
                            class="flex-1 min-w-[90px] py-2 px-2.5 rounded-xl text-[11px] font-bold transition-all bg-white text-slate-900 shadow-xs flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-key text-[10px] text-primary"></i>
                            <span>Kata Sandi</span>
                        </button>
                        <button type="button" id="tab-hapus-otp" onclick="pilihMetodeHapus('otp')"
                            class="flex-1 min-w-[90px] py-2 px-2.5 rounded-xl text-[11px] font-bold transition-all text-slate-600 hover:text-slate-900 flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-envelope text-[10px] text-primary"></i>
                            <span>Kode Email</span>
                        </button>
                    @else
                        <button type="button" id="tab-hapus-fb" onclick="pilihMetodeHapus('facebook_tanpa_email')"
                            class="flex-1 min-w-[90px] py-2 px-2.5 rounded-xl text-[11px] font-bold transition-all bg-white text-slate-900 shadow-xs flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-keyboard text-[10px] text-primary"></i>
                            <span>Konfirmasi</span>
                        </button>
                    @endif
                    <!-- Otomatis muncul HANYA jika perangkat mendukung Kunci Layar / Sidik Jari / Pola / PIN / Face ID -->
                    <button type="button" id="tab-hapus-perangkat" onclick="pilihMetodeHapus('perangkat')"
                        class="hidden flex-1 min-w-[110px] py-2 px-2.5 rounded-xl text-[11px] font-bold transition-all text-slate-600 hover:text-slate-900 items-center justify-center gap-1.5">
                        <i class="fa-solid fa-fingerprint text-[11px] text-primary"></i>
                        <span>Kunci HP/PC</span>
                    </button>
                </div>

                @if($errors->has('konfirmasi_hapus') || $errors->has('password_hapus') || $errors->has('kode_otp'))
                    <div class="mt-3 p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-semibold">
                        {{ $errors->first('konfirmasi_hapus') ?: ($errors->first('password_hapus') ?: $errors->first('kode_otp')) }}
                    </div>
                @endif

                <form id="form-hapus-akun" action="{{ route('akun.hapus') }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" id="metode_verifikasi" name="metode_verifikasi" value="{{ $isFbTanpaEmail ? 'facebook_tanpa_email' : 'password' }}">
                    <input type="hidden" id="webauthn_credential_id" name="credential_id">
                    <input type="hidden" id="webauthn_client_data_json" name="client_data_json">
                    <input type="hidden" id="webauthn_authenticator_data" name="authenticator_data">

                    @if(! $isFbTanpaEmail)
                        <!-- Panel 1: Verifikasi Kata Sandi -->
                        <div id="panel-hapus-password" class="space-y-2.5">
                            <label for="password_hapus" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                                Kata Sandi Akun SIPKaret
                            </label>
                            <div class="relative">
                                <input type="password" id="password_hapus" name="password_hapus" autocomplete="current-password"
                                    placeholder="Masukkan kata sandi Anda"
                                    class="w-full pl-3 pr-10 py-2.5 rounded-xl border border-slate-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                                <button type="button" onclick="toggleVisibility('password_hapus', 'icon_password_hapus')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600">
                                    <i id="icon_password_hapus" class="fa-solid fa-eye text-xs"></i>
                                </button>
                            </div>
                            <p class="text-[10px] text-slate-500">Login lewat Google / Facebook tanpa sandi lokal? Pilih tab <strong>Kode Email</strong> atau <strong>Kunci HP/PC</strong>.</p>
                        </div>

                        <!-- Panel 2: Verifikasi Kode OTP 6 Digit via Email -->
                        <div id="panel-hapus-otp" class="hidden space-y-3">
                            <div class="p-3 rounded-xl bg-teal-50/70 border border-teal-200/80 text-[11px] text-slate-700 space-y-2">
                                <p>Kirim kode verifikasi 6 digit ke <strong>{{ $user->email }}</strong> (berlaku 10 menit).</p>
                                <button type="button" id="btn-kirim-otp-hapus" onclick="kirimOtpHapusAkun()"
                                    class="w-full py-2 px-3 rounded-xl bg-white hover:bg-primary text-primary hover:text-white border border-primary/30 font-bold text-xs transition-colors flex items-center justify-center gap-1.5">
                                    <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                    <span>Kirim Kode Verifikasi ke Email</span>
                                </button>
                                <p id="status-otp-hapus" class="hidden text-[11px] font-semibold"></p>
                            </div>
                            <div>
                                <label for="kode_otp" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1">
                                    Masukkan Kode 6 Digit
                                </label>
                                <input type="text" id="kode_otp" name="kode_otp" inputmode="numeric" maxlength="6" autocomplete="one-time-code"
                                    placeholder="Contoh: 123456"
                                    class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-center tracking-[0.35em] font-extrabold text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                            </div>
                        </div>
                    @else
                        <!-- Panel Fallback khusus Facebook tanpa email -->
                        <div id="panel-hapus-fb" class="space-y-2">
                            <label for="konfirmasi_hapus" class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">
                                Ketik <span class="text-rose-600">HAPUS</span> untuk konfirmasi
                            </label>
                            <input type="text" id="konfirmasi_hapus" name="konfirmasi_hapus" autocomplete="off"
                                placeholder="Ketik HAPUS"
                                class="w-full px-3 py-2.5 rounded-xl border border-rose-300 text-xs sm:text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                        </div>
                    @endif

                    <!-- Panel 3: Verifikasi Kunci Layar Perangkat (Sidik Jari / Pola / PIN / Face ID / Windows Hello) -->
                    <div id="panel-hapus-perangkat" class="hidden space-y-3">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-center space-y-2">
                            <div class="w-11 h-11 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mx-auto text-xl">
                                <i class="fa-solid fa-fingerprint"></i>
                            </div>
                            <p class="text-xs font-bold text-slate-900">Kunci Layar Perangkat</p>
                            <p class="text-[11px] text-slate-600 leading-relaxed">
                                Gunakan <strong>Sidik Jari, Face ID, Pola, PIN, atau Sandi Perangkat</strong> yang aktif di HP/laptop Anda untuk mengonfirmasi penghapusan akun.
                            </p>
                            <p id="status-biometrik-hapus" class="hidden text-[11px] font-semibold"></p>
                        </div>
                        <button type="button" id="btn-verifikasi-perangkat" onclick="verifikasiKunciPerangkat()"
                            class="w-full py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/20 transition-colors flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock-open text-xs"></i>
                            <span>Verifikasi Kunci Layar &amp; Hapus Akun</span>
                        </button>
                    </div>

                    <div id="bar-aksi-hapus-standar" class="flex items-center gap-3 pt-1">
                        <button type="button" onclick="tutupModalHapusAkun()"
                            class="flex-1 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-bold text-xs transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-md shadow-rose-600/20 transition-colors">
                            Ya, Hapus Permanen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        function cekKekuatanSandiAkun(val) {
            const hint = document.getElementById('hint-kekuatan-sandi');
            if (!hint) return;
            if (!val) {
                hint.className = 'text-[10px] text-slate-400 mt-1';
                hint.textContent = 'Min. 8 karakter; frasa ber-spasi diizinkan & lebih kuat.';
                return;
            }
            if (val.length < 8) {
                hint.className = 'text-[10px] text-rose-600 font-semibold mt-1';
                hint.textContent = 'Terlalu pendek (' + val.length + '/8 karakter minimum).';
            } else if (val.length >= 12) {
                hint.className = 'text-[10px] text-emerald-700 font-semibold mt-1';
                hint.textContent = 'Sangat kuat (' + val.length + ' karakter).';
            } else {
                hint.className = 'text-[10px] text-teal-700 font-semibold mt-1';
                hint.textContent = 'Cukup kuat (' + val.length + ' karakter).';
            }
        }

        function salinKodeCadangan() {
            const box = document.getElementById('daftar-kode-cadangan');
            const status = document.getElementById('status-salin-kode');
            if (!box) return;
            const codes = Array.from(box.children).map((el) => el.textContent.trim()).join('\n');
            navigator.clipboard?.writeText(codes).then(() => {
                if (status) {
                    status.classList.remove('hidden');
                    status.textContent = 'Semua kode cadangan berhasil disalin ke clipboard.';
                }
            });
        }

        function unduhKodeCadangan() {
            const box = document.getElementById('daftar-kode-cadangan');
            if (!box) return;
            const codes = Array.from(box.children).map((el) => el.textContent.trim()).join('\n');
            const content = 'KODE CADANGAN SIPKARET (SEKALI PAKAI)\nSimpan di tempat aman dan jangan bagikan ke siapa pun:\n\n' + codes + '\n';
            const blob = new Blob([content], { type: 'text/plain;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'kode-cadangan-sipkaret.txt';
            a.click();
            URL.revokeObjectURL(url);
        }

        function toggleVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function bukaModalLupaSandi() {
            document.getElementById('modal-lupa-sandi').classList.remove('hidden');
        }

        function tutupModalLupaSandi() {
            document.getElementById('modal-lupa-sandi').classList.add('hidden');
        }

        function bukaModalHapusAkun() {
            const modal = document.getElementById('modal-hapus-akun');
            if (modal) modal.classList.remove('hidden');
        }

        function tutupModalHapusAkun() {
            const modal = document.getElementById('modal-hapus-akun');
            if (modal) modal.classList.add('hidden');
        }

        function pilihMetodeHapus(metode) {
            const inputMetode = document.getElementById('metode_verifikasi');
            if (inputMetode) inputMetode.value = metode;

            const panels = {
                password: 'panel-hapus-password',
                otp: 'panel-hapus-otp',
                perangkat: 'panel-hapus-perangkat',
                facebook_tanpa_email: 'panel-hapus-fb'
            };
            const tabs = {
                password: 'tab-hapus-password',
                otp: 'tab-hapus-otp',
                perangkat: 'tab-hapus-perangkat',
                facebook_tanpa_email: 'tab-hapus-fb'
            };

            Object.keys(panels).forEach(function(k) {
                const p = document.getElementById(panels[k]);
                if (p) p.classList.toggle('hidden', k !== metode);
                const t = document.getElementById(tabs[k]);
                if (t) {
                    if (k === metode) {
                        t.classList.add('bg-white', 'text-slate-900', 'shadow-xs');
                        t.classList.remove('text-slate-600');
                    } else {
                        t.classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                        t.classList.add('text-slate-600');
                    }
                }
            });

            const barStandar = document.getElementById('bar-aksi-hapus-standar');
            if (barStandar) {
                barStandar.classList.toggle('hidden', metode === 'perangkat');
            }
        }

        async function kirimOtpHapusAkun() {
            const btn = document.getElementById('btn-kirim-otp-hapus');
            const status = document.getElementById('status-otp-hapus');
            if (!btn || !status) return;
            btn.disabled = true;
            btn.classList.add('opacity-60');
            status.className = 'text-[11px] font-semibold text-slate-600';
            status.textContent = 'Mengirim kode verifikasi ke email...';
            try {
                const res = await fetch('{{ route("akun.hapus.otp") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                status.className = 'text-[11px] font-semibold ' + (data.ok ? 'text-emerald-700' : 'text-rose-600');
                status.textContent = data.message || 'Gagal mengirim kode.';
            } catch (e) {
                status.className = 'text-[11px] font-semibold text-rose-600';
                status.textContent = 'Koneksi terganggu. Coba lagi.';
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-60');
            }
        }

        function b64UrlToUint8(b64) {
            const pad = '='.repeat((4 - (b64.length % 4)) % 4);
            const raw = atob((b64 + pad).replace(/-/g, '+').replace(/_/g, '/'));
            const arr = new Uint8Array(raw.length);
            for (let i = 0; i < raw.length; i++) arr[i] = raw.charCodeAt(i);
            return arr;
        }

        function bufToB64Url(buf) {
            const bytes = new Uint8Array(buf);
            let str = '';
            for (let i = 0; i < bytes.byteLength; i++) str += String.fromCharCode(bytes[i]);
            return btoa(str).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
        }

        async function verifikasiKunciPerangkat() {
            const btn = document.getElementById('btn-verifikasi-perangkat');
            const status = document.getElementById('status-biometrik-hapus');
            if (!btn || !status) return;
            btn.disabled = true;
            btn.classList.add('opacity-60');
            status.className = 'text-[11px] font-semibold text-slate-600';
            status.textContent = 'Menyiapkan verifikasi kunci layar perangkat...';

            try {
                // 1. Ambil challenge dari server
                let chRes = await fetch('{{ route("akun.biometrik.challenge") }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                let chData = await chRes.json();
                if (!chData.ok) throw new Error(chData.message || 'Gagal membuat sesi verifikasi.');

                // 2. Jika perangkat belum pernah didaftarkan, daftarkan kunci layar perangkat dulu (Sidik Jari / Pola / PIN)
                if (!chData.credentialId) {
                    status.textContent = 'Konfirmasi kunci layar perangkat Anda untuk mendaftarkan verifikasi...';
                    const cred = await navigator.credentials.create({
                        publicKey: {
                            challenge: b64UrlToUint8(chData.challenge),
                            rp: { name: chData.rpName, id: chData.rpId },
                            user: {
                                id: b64UrlToUint8(chData.userId),
                                name: chData.userName,
                                displayName: chData.userDisplayName
                            },
                            pubKeyCredParams: [{ type: 'public-key', alg: -7 }, { type: 'public-key', alg: -257 }],
                            authenticatorSelection: {
                                authenticatorAttachment: 'platform',
                                userVerification: 'required'
                            },
                            timeout: 60000
                        }
                    });
                    const regRes = await fetch('{{ route("akun.biometrik.register") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            credential_id: bufToB64Url(cred.rawId),
                            client_data_json: bufToB64Url(cred.response.clientDataJSON)
                        })
                    });
                    const regData = await regRes.json();
                    if (!regData.ok) throw new Error(regData.message || 'Gagal menyimpan kunci perangkat.');

                    // Ambil challenge baru khusus untuk konfirmasi hapus
                    chRes = await fetch('{{ route("akun.biometrik.challenge") }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                    });
                    chData = await chRes.json();
                }

                // 3. Minta verifikasi kunci layar (Sidik Jari / Face ID / Pola / PIN) untuk hapus akun
                status.textContent = 'Silakan verifikasi Sidik Jari / Pola / PIN perangkat Anda...';
                const assertion = await navigator.credentials.get({
                    publicKey: {
                        challenge: b64UrlToUint8(chData.challenge),
                        rpId: chData.rpId,
                        allowCredentials: [{
                            id: b64UrlToUint8(chData.credentialId),
                            type: 'public-key',
                            transports: ['internal']
                        }],
                        userVerification: 'required',
                        timeout: 60000
                    }
                });

                document.getElementById('metode_verifikasi').value = 'perangkat';
                document.getElementById('webauthn_credential_id').value = bufToB64Url(assertion.rawId);
                document.getElementById('webauthn_client_data_json').value = bufToB64Url(assertion.response.clientDataJSON);
                document.getElementById('webauthn_authenticator_data').value = bufToB64Url(assertion.response.authenticatorData);
                document.getElementById('form-hapus-akun').submit();
            } catch (err) {
                status.className = 'text-[11px] font-semibold text-rose-600';
                status.textContent = err && err.name === 'NotAllowedError'
                    ? 'Verifikasi kunci perangkat dibatalkan atau tidak dikenali.'
                    : (err.message || 'Perangkat tidak mendukung kunci layar WebAuthn. Gunakan Kata Sandi atau Kode Email.');
                btn.disabled = false;
                btn.classList.remove('opacity-60');
            }
        }

        async function daftarKunciLoginPerangkat() {
            const btn = document.getElementById('btn-daftar-perangkat');
            const status = document.getElementById('status-daftar-perangkat');
            const badge = document.getElementById('badge-kunci-perangkat');
            if (!btn || !status) return;

            if (!window.PublicKeyCredential) {
                status.className = 'text-xs font-semibold text-rose-600 mt-1.5';
                status.textContent = 'Browser atau perangkat ini belum mendukung kunci layar WebAuthn.';
                return;
            }

            btn.disabled = true;
            btn.classList.add('opacity-60');
            status.className = 'text-xs font-semibold text-slate-600 mt-1.5';
            status.textContent = 'Menyiapkan pendaftaran kunci perangkat...';

            try {
                const chRes = await fetch('{{ route("akun.biometrik.challenge") }}', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                });
                const chData = await chRes.json();
                if (!chRes.ok || !chData.ok) throw new Error(chData.message || 'Gagal menyiapkan tantangan perangkat.');

                status.textContent = 'Konfirmasi Sidik Jari / Face ID / PIN / Pola pada perangkat Anda...';
                const cred = await navigator.credentials.create({
                    publicKey: {
                        challenge: b64UrlToUint8(chData.challenge),
                        rp: { name: chData.rpName, id: chData.rpId },
                        user: {
                            id: b64UrlToUint8(chData.userId),
                            name: chData.userName,
                            displayName: chData.userDisplayName
                        },
                        pubKeyCredParams: [
                            { type: 'public-key', alg: -7 },
                            { type: 'public-key', alg: -257 }
                        ],
                        authenticatorSelection: {
                            authenticatorAttachment: 'platform',
                            userVerification: 'required'
                        },
                        timeout: 60000
                    }
                });

                const regRes = await fetch('{{ route("akun.biometrik.register") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        credential_id: bufToB64Url(cred.rawId),
                        client_data_json: bufToB64Url(cred.response.clientDataJSON)
                    })
                });
                const regData = await regRes.json();
                if (!regRes.ok || !regData.ok) throw new Error(regData.message || 'Gagal menyimpan kunci perangkat.');

                status.className = 'text-xs font-semibold text-emerald-700 mt-1.5';
                status.textContent = 'Kunci HP/PC berhasil didaftarkan! Sekarang Anda bisa masuk tanpa sandi di halaman Login.';
                btn.textContent = 'Perbarui Kunci Perangkat';
                if (badge) {
                    badge.className = 'px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800';
                    badge.textContent = 'Terdaftar';
                }
            } catch (err) {
                status.className = 'text-xs font-semibold text-rose-600 mt-1.5';
                status.textContent = err && err.name === 'NotAllowedError'
                    ? 'Pendaftaran kunci perangkat dibatalkan.'
                    : (err.message || 'Perangkat tidak mendukung kunci layar WebAuthn.');
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-60');
            }
        }

        // Deteksi otomatis kemampuan Kunci Layar Perangkat (Sidik Jari / Face ID / Pola / PIN / Windows Hello)
        document.addEventListener('DOMContentLoaded', async function() {
            const tabPerangkat = document.getElementById('tab-hapus-perangkat');
            if (!tabPerangkat) return;
            try {
                if (window.PublicKeyCredential && typeof PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable === 'function') {
                    const available = await PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable();
                    if (available) {
                        tabPerangkat.classList.remove('hidden');
                        tabPerangkat.classList.add('flex');
                    }
                }
            } catch (e) {}
        });
    </script>
</div>
@endsection
