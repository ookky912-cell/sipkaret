@extends('layouts.app')

@section('title', session('status') === 'cek-email' ? 'Cek Email' : 'Lupa Sandi')
@section('body_class', 'bg-[#134E48]')

@section('content')
<div class="relative w-full min-h-screen flex items-center justify-center p-4 overflow-hidden bg-gradient-to-br from-[#134E48] via-[#1A675C] to-[#0F3E38] bg-batik-daun">
    <!-- Ambient glow decorative circles (Terkunci dalam container overflow-hidden) -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#23736B]/30 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#A1B307]/15 rounded-full blur-3xl"></div>
    </div>

    <!-- Floating White Card (Lupa Sandi + Opsi Pemulihan / Masuk Alternatif) -->
    <div class="relative z-10 w-full max-w-[430px] bg-white rounded-3xl shadow-2xl p-7 sm:p-8 border border-slate-100 sip-enter">
        <!-- Logo SIPKaret -->
        <div class="text-center mb-5">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 mb-3 group">
                <div class="w-10 h-10 rounded-xl bg-[#A1B307] flex items-center justify-center shadow-md shadow-[#A1B307]/25 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-leaf text-white text-base"></i>
                </div>
                <div class="text-left">
                    <span class="text-lg font-extrabold tracking-tight text-[#1A5A54] block leading-tight">SIP<span class="text-slate-800">Karet</span></span>
                    <span class="text-[9px] font-bold text-slate-400 tracking-wider uppercase block">PETANI KARET</span>
                </div>
            </a>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">
                {{ session('status') === 'cek-email' ? 'Cek Email' : 'Lupa Sandi' }}
            </h2>
            <span class="sr-only">Pemulihan Kata Sandi</span>
            <span class="sr-only">Lupa Kata Sandi</span>
            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                {{ session('status') === 'cek-email' ? 'Tautan atur ulang kata sandi sudah dikirim. Berlaku 30 menit.' : 'Pilih cara pemulihan atau masuk akun: Tautan Reset, Kode Email, atau Kunci HP/PC.' }}
            </p>
        </div>

        @if(session('status') === 'cek-email')
            <!-- ======================================================== -->
            <!-- STATE: CEK EMAIL -->
            <!-- ======================================================== -->
            <div class="text-center space-y-4">
                <div class="py-2">
                    <div class="w-16 h-16 mx-auto rounded-full bg-[#E6F4F1] border border-[#BCE3DB] flex items-center justify-center text-[#1A5A54] text-2xl shadow-xs">
                        <i class="fa-regular fa-envelope"></i>
                    </div>
                </div>

                @if(session('email'))
                    <p class="text-xs text-slate-600">
                        Terkirim ke: <strong class="text-slate-900">{{ session('email') }}</strong>
                    </p>
                @endif

                <div class="space-y-2.5 pt-2">
                    <a href="{{ route('login') }}"
                        class="sip-btn w-full py-3 rounded-xl bg-[#1A5A54] hover:bg-[#134540] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-[#1A5A54]/20 transition-all flex items-center justify-center">
                        KEMBALI KE MASUK
                    </a>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Periksa kotak masuk atau folder <strong>Spam</strong> di email Anda, lalu klik tautan resmi yang kami kirimkan untuk membuat sandi baru.
                </p>

                <div class="pt-3 text-center">
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#1A5A54] hover:underline">
                        Kirim ulang tautan
                    </a>
                </div>
            </div>
        @else
            @php
                $isGuest = ! auth()->check();
                $metodeLupa = $isGuest ? old('metode_login', 'tautan') : 'tautan';
                if (! in_array($metodeLupa, ['tautan', 'otp', 'perangkat'], true)) {
                    $metodeLupa = 'tautan';
                }
            @endphp

            @if($errors->any())
                <div class="mb-4 p-2.5 rounded-xl bg-[#FFF1F2] border border-[#FECDD3] text-[#BE123C] text-xs font-semibold text-center flex items-center justify-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-sm flex-shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @guest
                <!-- Pilihan Cara Pemulihan / Masuk Tanpa Kata Sandi (Khusus Pengguna yang Belum Masuk) -->
                <div class="mb-4 flex flex-wrap gap-1.5 p-1 rounded-2xl bg-slate-100 border border-slate-200/80">
                    <button type="button" id="tab-lupa-tautan" onclick="pilihMetodeLupa('tautan')"
                        class="flex-1 min-w-[85px] py-2 px-2.5 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 {{ $metodeLupa === 'tautan' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <i class="fa-solid fa-link text-[11px] text-primary"></i>
                        <span>Tautan Reset</span>
                    </button>
                    <button type="button" id="tab-lupa-otp" onclick="pilihMetodeLupa('otp')"
                        class="flex-1 min-w-[85px] py-2 px-2.5 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 {{ $metodeLupa === 'otp' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <i class="fa-solid fa-envelope text-[11px] text-primary"></i>
                        <span>Kode Email</span>
                    </button>
                    <button type="button" id="tab-lupa-perangkat" onclick="pilihMetodeLupa('perangkat')"
                        class="{{ $metodeLupa === 'perangkat' ? 'flex' : 'hidden' }} flex-1 min-w-[100px] py-2 px-2.5 rounded-xl text-xs font-bold transition-all items-center justify-center gap-1.5 {{ $metodeLupa === 'perangkat' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <i class="fa-solid fa-fingerprint text-xs text-primary"></i>
                        <span>Kunci HP/PC</span>
                    </button>
                </div>
            @endguest

            <!-- Panel 1: Tautan Reset Kata Sandi (Default) -->
            <form id="panel-lupa-tautan" action="{{ route('password.email') }}" method="POST" class="space-y-4 {{ $metodeLupa === 'tautan' ? '' : 'hidden' }}">
                @csrf

                <div>
                    <label for="email_tautan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        EMAIL <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" id="email_tautan" name="email" value="{{ old('email', auth()->user()?->email) }}" required autofocus
                        oninput="syncLupaEmail(this.value)"
                        placeholder="contoh@email.com"
                        class="w-full px-3.5 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/20' : 'border-slate-300 bg-white' }} text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="sip-btn w-full py-3 rounded-xl bg-[#1A5A54] hover:bg-[#134540] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-[#1A5A54]/20 transition-all">
                    KIRIM TAUTAN
                </button>
            </form>

            @guest
                <!-- Panel 2 & 3: Masuk Alternatif via Kode Email (OTP) atau Kunci HP/PC -->
                <form id="form-login-alternatif" action="{{ route('login.submit') }}" method="POST" class="space-y-4 {{ $metodeLupa !== 'tautan' ? '' : 'hidden' }}">
                    @csrf
                    <input type="hidden" id="alt_metode_login" name="metode_login" value="{{ $metodeLupa === 'perangkat' ? 'perangkat' : 'otp' }}">
                    <input type="hidden" id="alt_credential_id" name="credential_id">
                    <input type="hidden" id="alt_client_data_json" name="client_data_json">
                    <input type="hidden" id="alt_authenticator_data" name="authenticator_data">

                    <div>
                        <label for="email_alternatif" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            EMAIL AKUN <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" id="email_alternatif" name="email" value="{{ old('email') }}" required
                            oninput="syncLupaEmail(this.value)"
                            placeholder="contoh@email.com"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1A5A54] focus:border-[#1A5A54] transition-all">
                    </div>

                    <!-- Sub-panel Kode Email OTP -->
                    <div id="subpanel-lupa-otp" class="space-y-3 {{ $metodeLupa === 'otp' ? '' : 'hidden' }}">
                        <div class="p-3.5 rounded-xl bg-teal-50/80 border border-teal-200/80 text-xs text-slate-700 space-y-2.5">
                            <p class="leading-relaxed">Lupa kata sandi? Masuk langsung menggunakan <strong>kode 6 digit</strong> yang dikirim ke email Anda (berlaku 10 menit).</p>
                            <button type="button" id="btn-kirim-otp-lupa" onclick="kirimOtpDariLupa()"
                                class="sip-btn w-full py-2.5 px-3 rounded-xl bg-white hover:bg-[#1A5A54] text-[#1A5A54] hover:text-white border border-[#1A5A54]/30 font-bold text-xs transition-colors flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-paper-plane text-[11px]"></i>
                                <span>Kirim Kode Masuk ke Email</span>
                            </button>
                            <p id="status-otp-lupa" class="hidden text-xs font-semibold"></p>
                        </div>

                        <div>
                            <label for="kode_otp_lupa" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                KODE 6 DIGIT DARI EMAIL <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="kode_otp_lupa" name="kode_otp" inputmode="numeric" maxlength="6" {{ $metodeLupa === 'otp' ? 'required' : '' }}
                                placeholder="Contoh: 123456"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-center font-mono text-base font-extrabold tracking-[0.35em] text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#1A5A54]">
                        </div>

                        <button type="submit" class="sip-btn w-full py-3 rounded-xl bg-[#1A5A54] hover:bg-[#134540] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-[#1A5A54]/20 transition-all">
                            VERIFIKASI &amp; MASUK
                        </button>
                    </div>

                    <!-- Sub-panel Kunci Layar HP / PC -->
                    <div id="subpanel-lupa-perangkat" class="space-y-3 {{ $metodeLupa === 'perangkat' ? '' : 'hidden' }}">
                        <div class="p-3.5 rounded-xl bg-emerald-50/80 border border-emerald-200/80 text-xs text-slate-700 space-y-2 leading-relaxed">
                            <p class="font-bold text-slate-900 flex items-center gap-1.5">
                                <i class="fa-solid fa-fingerprint text-primary text-sm"></i>
                                <span>Sidik Jari / Face ID / Pola / PIN Perangkat</span>
                            </p>
                            <p>Jika Anda pernah mendaftarkan <strong>Kunci HP/PC</strong> di menu Akun, tekan tombol di bawah untuk langsung masuk tanpa kata sandi.</p>
                            <p id="status-biometrik-lupa" class="hidden text-xs font-semibold"></p>
                        </div>

                        <button type="button" id="btn-lupa-perangkat" onclick="masukDenganKunciDariLupa()"
                            class="sip-btn w-full py-3 px-4 rounded-xl bg-[#1A5A54] hover:bg-[#134540] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-[#1A5A54]/20 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-fingerprint text-sm text-[#D9EF1A]"></i>
                            <span>Masuk dengan Kunci HP/PC</span>
                        </button>
                    </div>
                </form>
            @endguest

            <!-- Tautan Kembali -->
            <div class="mt-5 text-center">
                @auth
                    <a href="{{ route('akun') }}" class="text-xs font-semibold text-[#1A5A54] hover:underline">
                        Kembali ke Pengaturan Akun
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-[#1A5A54] hover:underline">
                        Kembali ke Masuk
                    </a>
                @endauth
            </div>
        @endif
    </div>
</div>

@if(session('status') !== 'cek-email')
<script>
    function syncLupaEmail(val) {
        const a = document.getElementById('email_tautan');
        const b = document.getElementById('email_alternatif');
        if (a && a.value !== val) a.value = val;
        if (b && b.value !== val) b.value = val;
    }

    function pilihMetodeLupa(metode) {
        const formTautan = document.getElementById('panel-lupa-tautan');
        const formAlt = document.getElementById('form-login-alternatif');
        const subOtp = document.getElementById('subpanel-lupa-otp');
        const subPerangkat = document.getElementById('subpanel-lupa-perangkat');
        const hiddenMetode = document.getElementById('alt_metode_login');
        const otpInput = document.getElementById('kode_otp_lupa');

        const tabs = {
            tautan: document.getElementById('tab-lupa-tautan'),
            otp: document.getElementById('tab-lupa-otp'),
            perangkat: document.getElementById('tab-lupa-perangkat'),
        };

        Object.keys(tabs).forEach((k) => {
            if (!tabs[k]) return;
            if (k === metode) {
                tabs[k].classList.add('bg-white', 'text-slate-900', 'shadow-xs');
                tabs[k].classList.remove('text-slate-600');
            } else {
                tabs[k].classList.remove('bg-white', 'text-slate-900', 'shadow-xs');
                tabs[k].classList.add('text-slate-600');
            }
        });

        if (metode === 'tautan') {
            if (formTautan) formTautan.classList.remove('hidden');
            if (formAlt) formAlt.classList.add('hidden');
            if (otpInput) otpInput.required = false;
        } else {
            if (formTautan) formTautan.classList.add('hidden');
            if (formAlt) formAlt.classList.remove('hidden');
            if (subOtp) subOtp.classList.toggle('hidden', metode !== 'otp');
            if (subPerangkat) subPerangkat.classList.toggle('hidden', metode !== 'perangkat');
            if (hiddenMetode) hiddenMetode.value = metode;
            if (otpInput) otpInput.required = (metode === 'otp');
        }
    }

    async function kirimOtpDariLupa() {
        const emailInput = document.getElementById('email_alternatif');
        const btn = document.getElementById('btn-kirim-otp-lupa');
        const status = document.getElementById('status-otp-lupa');
        if (!emailInput || !btn || !status) return;

        const email = emailInput.value.trim();
        if (!email) {
            status.className = 'text-xs font-semibold text-rose-600';
            status.textContent = 'Masukkan alamat email akun Anda terlebih dahulu.';
            emailInput.focus();
            return;
        }

        btn.disabled = true;
        btn.classList.add('opacity-60');
        status.className = 'text-xs font-semibold text-slate-600';
        status.textContent = 'Mengirim kode masuk ke email...';

        try {
            const res = await fetch('{{ route("login.otp") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: email })
            });
            const data = await res.json();
            status.className = 'text-xs font-semibold ' + (res.ok && data.ok ? 'text-emerald-700' : 'text-rose-600');
            status.textContent = data.message || (data.errors && data.errors.email && data.errors.email[0]) || 'Gagal mengirim kode.';
        } catch (e) {
            status.className = 'text-xs font-semibold text-rose-600';
            status.textContent = 'Koneksi terganggu. Coba lagi.';
        } finally {
            btn.disabled = false;
            btn.classList.remove('opacity-60');
        }
    }

    function b64UrlToUint8Lupa(b64) {
        const pad = '='.repeat((4 - (b64.length % 4)) % 4);
        const raw = atob((b64 + pad).replace(/-/g, '+').replace(/_/g, '/'));
        const arr = new Uint8Array(raw.length);
        for (let i = 0; i < raw.length; i++) arr[i] = raw.charCodeAt(i);
        return arr;
    }

    function bufToB64UrlLupa(buf) {
        const bytes = new Uint8Array(buf);
        let str = '';
        for (let i = 0; i < bytes.byteLength; i++) str += String.fromCharCode(bytes[i]);
        return btoa(str).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    }

    async function masukDenganKunciDariLupa() {
        const emailInput = document.getElementById('email_alternatif');
        const btn = document.getElementById('btn-lupa-perangkat');
        const status = document.getElementById('status-biometrik-lupa');
        if (!emailInput || !btn || !status) return;

        const email = emailInput.value.trim();
        if (!email) {
            status.className = 'text-xs font-semibold text-rose-600';
            status.textContent = 'Masukkan alamat email akun Anda terlebih dahulu.';
            emailInput.focus();
            return;
        }

        btn.disabled = true;
        btn.classList.add('opacity-60');
        status.className = 'text-xs font-semibold text-slate-600';
        status.textContent = 'Menyiapkan verifikasi kunci layar perangkat...';

        try {
            const chRes = await fetch('{{ route("login.biometrik.challenge") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: email })
            });
            const chData = await chRes.json();
            if (!chRes.ok || !chData.ok) {
                throw new Error(chData.message || (chData.errors && chData.errors.email && chData.errors.email[0]) || 'Kunci HP/PC belum terdaftar.');
            }

            status.textContent = 'Silakan verifikasi Sidik Jari / Face ID / Pola / PIN perangkat Anda...';
            const assertion = await navigator.credentials.get({
                publicKey: {
                    challenge: b64UrlToUint8Lupa(chData.challenge),
                    rpId: chData.rpId,
                    allowCredentials: [{
                        id: b64UrlToUint8Lupa(chData.credentialId),
                        type: 'public-key',
                        transports: ['internal']
                    }],
                    userVerification: 'required',
                    timeout: 60000
                }
            });

            document.getElementById('alt_metode_login').value = 'perangkat';
            document.getElementById('alt_credential_id').value = bufToB64UrlLupa(assertion.rawId);
            document.getElementById('alt_client_data_json').value = bufToB64UrlLupa(assertion.response.clientDataJSON);
            document.getElementById('alt_authenticator_data').value = bufToB64UrlLupa(assertion.response.authenticatorData);
            document.getElementById('form-login-alternatif').submit();
        } catch (err) {
            status.className = 'text-xs font-semibold text-rose-600';
            status.textContent = err && err.name === 'NotAllowedError'
                ? 'Verifikasi kunci perangkat dibatalkan atau tidak dikenali.'
                : (err.message || 'Gagal memverifikasi kunci perangkat.');
            btn.disabled = false;
            btn.classList.remove('opacity-60');
        }
    }

    document.addEventListener('DOMContentLoaded', async function() {
        const tabPerangkat = document.getElementById('tab-lupa-perangkat');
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
@endif
@endsection
