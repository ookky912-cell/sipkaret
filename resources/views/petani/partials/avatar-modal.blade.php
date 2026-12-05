@php
    $userAvatarUrl = $userAvatarUrl ?? $user->avatarUrl();
    $defaultAvatarIcon = $defaultAvatarIcon ?? ($user->isAdmin() ? 'fa-shield-halved' : ($user->isPengepul() ? 'fa-store' : 'fa-user'));
@endphp

<!-- Modal Ubah Foto Profil dari Galeri -->
<div id="modal-foto-profil" class="fixed inset-0 z-[60] bg-slate-900/55 hidden flex items-center justify-center p-4"
     role="dialog" aria-modal="true" aria-labelledby="judul-modal-foto" onclick="if(event.target === this) tutupModalFotoProfil()">
    <div class="w-full max-w-sm bg-white rounded-3xl border border-slate-200 shadow-2xl p-5 space-y-4 max-h-[88dvh] overflow-y-auto">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h3 id="judul-modal-foto" class="text-base font-extrabold text-slate-900">Foto Profil</h3>
                <p class="text-[11px] text-slate-500">Pilih foto dari galeri HP atau komputer Anda</p>
            </div>
            <button type="button" onclick="tutupModalFotoProfil()" class="w-8 h-8 rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center" aria-label="Tutup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="flex flex-col items-center gap-2 py-1">
            <div class="w-36 h-36 rounded-full overflow-hidden bg-gradient-to-br from-[#144842] to-[#1A5A54] text-white flex items-center justify-center text-4xl ring-4 ring-emerald-50 border border-emerald-200 shadow-sm">
                <img id="foto-preview-img" src="{{ $userAvatarUrl ?: '' }}" alt="Pratinjau foto profil"
                    class="w-full h-full object-cover {{ $userAvatarUrl ? '' : 'hidden' }}">
                <i id="foto-preview-fallback" class="fa-solid {{ $defaultAvatarIcon }} {{ $userAvatarUrl ? 'hidden' : '' }}"></i>
            </div>
            <p id="foto-status-text" class="text-[11px] font-semibold text-slate-500 text-center min-h-[16px]">
                Otomatis dipotong persegi &amp; dikompres ringan sebelum diunggah.
            </p>
        </div>

        <input type="file" id="input-foto-galeri" accept="image/jpeg,image/png,image/webp" class="hidden">

        <div class="space-y-2">
            <button type="button" id="btn-simpan-foto" onclick="simpanFotoProfil()"
                class="hidden w-full py-2.5 px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white font-bold text-xs shadow-sm inline-flex items-center justify-center gap-2 transition-colors">
                <i class="fa-solid fa-check"></i>
                <span>Simpan Foto Profil</span>
            </button>

            <button type="button" id="btn-pilih-galeri" onclick="document.getElementById('input-foto-galeri').click()"
                class="w-full py-2.5 px-4 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-primary border border-emerald-200 font-bold text-xs inline-flex items-center justify-center gap-2 transition-colors">
                <i class="fa-solid fa-images"></i>
                <span>Pilih Foto dari Galeri</span>
            </button>

            <button type="button" id="btn-hapus-foto" onclick="hapusFotoProfil()"
                class="{{ $userAvatarUrl ? 'inline-flex' : 'hidden' }} w-full py-2.5 px-4 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 font-bold text-xs items-center justify-center gap-2 transition-colors">
                <i class="fa-solid fa-trash-can"></i>
                <span>Hapus Foto Profil</span>
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function initAvatarModalModule() {
        if (window.__sipkaretAvatarModalReady) return;
        window.__sipkaretAvatarModalReady = true;

        let pendingAvatarBlob = null;
        let currentSavedAvatarUrl = @json($userAvatarUrl);

        function setAvatarModalStatus(text, tone) {
            const el = document.getElementById('foto-status-text');
            if (!el) return;
            el.textContent = text;
            el.className = 'text-[11px] font-semibold text-center min-h-[16px] ' + (
                tone === 'error' ? 'text-rose-600' : (tone === 'success' ? 'text-emerald-700' : 'text-slate-500')
            );
        }

        function setPreviewAvatar(url) {
            const img = document.getElementById('foto-preview-img');
            const fallback = document.getElementById('foto-preview-fallback');
            if (!img || !fallback) return;
            if (url) {
                img.src = url;
                img.classList.remove('hidden');
                fallback.classList.add('hidden');
            } else {
                img.src = '';
                img.classList.add('hidden');
                fallback.classList.remove('hidden');
            }
        }

        function syncCurrentUserAvatars(url) {
            currentSavedAvatarUrl = url || null;
            document.querySelectorAll('[data-current-user-avatar-img]').forEach(function(img) {
                if (url) {
                    img.src = url;
                    img.classList.remove('hidden');
                } else {
                    img.src = '';
                    img.classList.add('hidden');
                }
            });
            document.querySelectorAll('[data-current-user-avatar-fallback]').forEach(function(icon) {
                icon.classList.toggle('hidden', Boolean(url));
            });
            const btnHapus = document.getElementById('btn-hapus-foto');
            if (btnHapus) {
                btnHapus.classList.toggle('hidden', !url);
                btnHapus.classList.toggle('inline-flex', Boolean(url));
            }
        }

        window.bukaModalFotoProfil = function() {
            pendingAvatarBlob = null;
            setPreviewAvatar(currentSavedAvatarUrl);
            const btnSimpan = document.getElementById('btn-simpan-foto');
            if (btnSimpan) btnSimpan.classList.add('hidden');
            const input = document.getElementById('input-foto-galeri');
            if (input) input.value = '';
            setAvatarModalStatus('Otomatis dipotong persegi & dikompres ringan sebelum diunggah.', 'info');
            document.getElementById('modal-foto-profil')?.classList.remove('hidden');
        };

        window.tutupModalFotoProfil = function() {
            document.getElementById('modal-foto-profil')?.classList.add('hidden');
        };

        function cropAndCompressAvatar(file) {
            return new Promise(function(resolve, reject) {
                const reader = new FileReader();
                reader.onerror = function() { reject(new Error('Gagal membaca gambar dari galeri.')); };
                reader.onload = function() {
                    const img = new Image();
                    img.onerror = function() { reject(new Error('File bukan gambar yang valid.')); };
                    img.onload = function() {
                        const size = 320;
                        const canvas = document.createElement('canvas');
                        canvas.width = size;
                        canvas.height = size;
                        const ctx = canvas.getContext('2d');
                        if (!ctx) {
                            reject(new Error('Browser tidak mendukung pemrosesan gambar.'));
                            return;
                        }
                        const minSide = Math.min(img.naturalWidth || img.width, img.naturalHeight || img.height);
                        const sx = Math.floor(((img.naturalWidth || img.width) - minSide) / 2);
                        const sy = Math.floor(((img.naturalHeight || img.height) - minSide) / 2);
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, size, size);
                        ctx.drawImage(img, sx, sy, minSide, minSide, 0, 0, size, size);

                        canvas.toBlob(function(blob) {
                            if (!blob) {
                                reject(new Error('Gagal mengompres foto profil.'));
                                return;
                            }
                            resolve({ blob: blob, previewUrl: canvas.toDataURL('image/jpeg', 0.86) });
                        }, 'image/jpeg', 0.86);
                    };
                    img.src = reader.result;
                };
                reader.readAsDataURL(file);
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const inputFoto = document.getElementById('input-foto-galeri');
            if (!inputFoto) return;

            inputFoto.addEventListener('change', async function() {
                const file = inputFoto.files && inputFoto.files[0];
                if (!file) return;
                if (!/^image\/(jpeg|png|webp)$/i.test(file.type)) {
                    setAvatarModalStatus('Format harus JPG, PNG, atau WEBP.', 'error');
                    return;
                }
                if (file.size > 15 * 1024 * 1024) {
                    setAvatarModalStatus('Ukuran file galeri terlalu besar (maks. 15 MB).', 'error');
                    return;
                }
                setAvatarModalStatus('Memproses foto...', 'info');
                try {
                    const result = await cropAndCompressAvatar(file);
                    pendingAvatarBlob = result.blob;
                    setPreviewAvatar(result.previewUrl);
                    const kb = Math.max(1, Math.round(result.blob.size / 1024));
                    setAvatarModalStatus('Siap disimpan (' + kb + ' KB). Ketuk "Simpan Foto Profil".', 'success');
                    const btnSimpan = document.getElementById('btn-simpan-foto');
                    if (btnSimpan) btnSimpan.classList.remove('hidden');
                } catch (err) {
                    pendingAvatarBlob = null;
                    setAvatarModalStatus(err.message || 'Gagal memproses foto.', 'error');
                }
            });
        });

        window.simpanFotoProfil = async function() {
            if (!pendingAvatarBlob) return;
            const btnSimpan = document.getElementById('btn-simpan-foto');
            if (btnSimpan) {
                btnSimpan.disabled = true;
                btnSimpan.classList.add('opacity-60');
            }
            setAvatarModalStatus('Mengunggah foto profil...', 'info');
            try {
                const formData = new FormData();
                formData.append('avatar', pendingAvatarBlob, 'avatar.jpg');
                const res = await fetch('{{ route("akun.avatar.update") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || (data.errors && data.errors.avatar ? data.errors.avatar[0] : 'Gagal menyimpan foto profil.'));
                }
                syncCurrentUserAvatars(data.avatar_url);
                pendingAvatarBlob = null;
                if (btnSimpan) btnSimpan.classList.add('hidden');
                setAvatarModalStatus('Foto profil berhasil diperbarui!', 'success');
                setTimeout(window.tutupModalFotoProfil, 650);
            } catch (err) {
                setAvatarModalStatus(err.message || 'Gagal mengunggah foto profil.', 'error');
            } finally {
                if (btnSimpan) {
                    btnSimpan.disabled = false;
                    btnSimpan.classList.remove('opacity-60');
                }
            }
        };

        window.hapusFotoProfil = async function() {
            if (!confirm('Hapus foto profil akun Anda?')) return;
            const btnHapus = document.getElementById('btn-hapus-foto');
            if (btnHapus) btnHapus.disabled = true;
            setAvatarModalStatus('Menghapus foto profil...', 'info');
            try {
                const res = await fetch('{{ route("akun.avatar.destroy") }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal menghapus foto profil.');
                pendingAvatarBlob = null;
                syncCurrentUserAvatars(null);
                setPreviewAvatar(null);
                document.getElementById('btn-simpan-foto')?.classList.add('hidden');
                setAvatarModalStatus('Foto profil telah dihapus.', 'success');
                setTimeout(window.tutupModalFotoProfil, 650);
            } catch (err) {
                setAvatarModalStatus(err.message || 'Gagal menghapus foto profil.', 'error');
            } finally {
                if (btnHapus) btnHapus.disabled = false;
            }
        };
    })();
</script>
@endpush
