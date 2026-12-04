@extends('layouts.app')

@section('title', 'Verifikasi 2 Langkah')
@section('body_class', 'bg-[#0D2E2B]')

@section('content')
<div class="relative w-full min-h-screen flex items-center justify-center p-4 sm:p-6 overflow-hidden bg-gradient-to-br from-[#0D2E2B] via-[#134540] to-[#0F3E38] bg-batik-daun">
    <div class="relative z-10 w-full max-w-[480px] bg-white rounded-3xl shadow-2xl p-7 sm:p-10 border border-white/15">
        <!-- Logo SIPKaret Persis login.blade.php -->
        <div class="text-center mb-6">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 mb-4 group">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#A1B307] to-[#B5C70B] flex items-center justify-center shadow-md shadow-[#A1B307]/25 group-hover:scale-105 transition-transform">
                    <i class="fa-solid fa-leaf text-white text-lg"></i>
                </div>
                <div class="text-left">
                    <span class="text-xl font-extrabold tracking-tight text-[#1A5A54] block leading-tight">SIP<span class="text-slate-900">Karet</span></span>
                    <span class="text-[9px] font-bold text-slate-400 tracking-[0.18em] uppercase block">PETANI KARET</span>
                </div>
            </a>

            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Verifikasi 2 Langkah</h1>
            <p id="subtitle-2fa" class="text-xs sm:text-sm text-slate-500 mt-1.5 leading-relaxed">
                Masukkan 6 digit kode dari aplikasi autentikator di ponsel Anda.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation text-sm flex-shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        @php
            $useRecovery = old('method') === 'recovery' || $errors->has('recovery_code');
        @endphp

        <form id="form-2fa-verify" action="{{ route('two-factor.verify') }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" id="twofa-method" name="method" value="{{ $useRecovery ? 'recovery' : 'totp' }}">
            <input type="hidden" id="twofa-code-hidden" name="code" value="{{ old('code') }}">

            <!-- Panel 1: 6 Kotak Digit OTP -->
            <div id="panel-totp" class="{{ $useRecovery ? 'hidden' : '' }} space-y-4">
                <div class="grid grid-cols-6 gap-2 sm:gap-3" role="group" aria-label="6 digit kode verifikasi">
                    @for($i = 0; $i < 6; $i++)
                        <input type="text"
                            inputmode="numeric"
                            maxlength="1"
                            autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                            data-otp-index="{{ $i }}"
                            class="otp-digit-input w-full h-[52px] sm:h-14 text-center text-xl font-extrabold text-slate-900 bg-slate-50 border-2 border-slate-200 rounded-xl focus:outline-none focus:border-[#144842] focus:bg-white focus:ring-2 focus:ring-[#144842]/15 transition-all"
                            {{ $i === 0 && ! $useRecovery ? 'autofocus' : '' }}>
                    @endfor
                </div>

                <p class="text-[11px] text-slate-400 text-center">
                    Kode diperbarui otomatis setiap 30 detik di aplikasi autentikator Anda.
                </p>
            </div>

            <!-- Panel 2: Metode Alternatif (Kode Cadangan Sekali Pakai) -->
            <div id="panel-recovery" class="{{ $useRecovery ? '' : 'hidden' }} space-y-2">
                <label for="recovery_code" class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                    Kode Cadangan
                </label>
                <input type="text" id="recovery_code" name="recovery_code" value="{{ old('recovery_code') }}"
                    placeholder="Contoh: A8K2-91LP"
                    class="w-full px-4 py-3 rounded-xl border border-slate-300 text-center font-mono text-sm font-bold tracking-widest uppercase text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#144842] focus:border-[#144842]">
                <p class="text-[11px] text-slate-500">
                    Masukkan salah satu kode cadangan yang Anda simpan saat mengaktifkan Verifikasi 2 Langkah.
                </p>
            </div>

            <!-- Checkbox Percayai Perangkat (Tidak Tercentang Default) -->
            <label class="flex items-center justify-center gap-2.5 text-xs text-slate-600 cursor-pointer select-none">
                <input type="checkbox" name="trust_device" value="1"
                    class="w-4 h-4 rounded border-slate-300 text-[#144842] focus:ring-[#144842]">
                <span>Percayai perangkat ini selama 30 hari</span>
            </label>

            <button type="submit"
                class="w-full py-3.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-[#144842]/20 transition-all">
                Verifikasi Kode
            </button>
        </form>

        <div class="mt-5 text-center space-y-2.5">
            <button type="button" id="btn-toggle-2fa-method" onclick="toggleTwoFactorMethod()"
                class="text-xs font-bold text-[#144842] hover:underline">
                {{ $useRecovery ? 'Kembali ke kode 6 digit autentikator' : 'Gunakan metode verifikasi lain' }}
            </button>
            <div>
                <a href="{{ route('login') }}" class="text-[11px] font-semibold text-slate-400 hover:text-slate-600">
                    &larr; Kembali ke halaman masuk
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    (function initOtpInputs() {
        const inputs = Array.from(document.querySelectorAll('.otp-digit-input'));
        const hidden = document.getElementById('twofa-code-hidden');

        function syncHidden() {
            if (hidden) {
                hidden.value = inputs.map((el) => el.value.replace(/\D/g, '')).join('');
            }
        }

        inputs.forEach((input, idx) => {
            input.addEventListener('input', (e) => {
                const val = e.target.value.replace(/\D/g, '');
                e.target.value = val.slice(-1);
                syncHidden();
                if (e.target.value && idx < inputs.length - 1) {
                    inputs[idx + 1].focus();
                }
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && idx > 0) {
                    inputs[idx - 1].focus();
                }
            });

            input.addEventListener('paste', (e) => {
                const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                if (!pasted) return;
                e.preventDefault();
                pasted.split('').forEach((digit, i) => {
                    if (inputs[i]) inputs[i].value = digit;
                });
                syncHidden();
                const focusIdx = Math.min(pasted.length, inputs.length - 1);
                inputs[focusIdx].focus();
            });
        });

        const form = document.getElementById('form-2fa-verify');
        if (form) {
            form.addEventListener('submit', syncHidden);
        }
    })();

    function toggleTwoFactorMethod() {
        const methodInput = document.getElementById('twofa-method');
        const panelTotp = document.getElementById('panel-totp');
        const panelRecovery = document.getElementById('panel-recovery');
        const btnToggle = document.getElementById('btn-toggle-2fa-method');
        const subtitle = document.getElementById('subtitle-2fa');

        if (methodInput.value === 'totp') {
            methodInput.value = 'recovery';
            panelTotp.classList.add('hidden');
            panelRecovery.classList.remove('hidden');
            btnToggle.textContent = 'Kembali ke kode 6 digit autentikator';
            subtitle.textContent = 'Kehilangan ponsel? Masuk menggunakan salah satu kode cadangan Anda.';
            document.getElementById('recovery_code')?.focus();
        } else {
            methodInput.value = 'totp';
            panelRecovery.classList.add('hidden');
            panelTotp.classList.remove('hidden');
            btnToggle.textContent = 'Gunakan metode verifikasi lain';
            subtitle.textContent = 'Masukkan 6 digit kode dari aplikasi autentikator di ponsel Anda.';
            document.querySelector('.otp-digit-input')?.focus();
        }
    }
</script>
@endsection
