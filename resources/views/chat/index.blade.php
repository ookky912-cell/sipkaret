@extends('layouts.dashboard')

@php
    $isPengepulUser = $user->isPengepul();
    $isAdminUser = $user->isAdmin();
    $hasActive = $activeConversation !== null && $counterpart !== null;
    $lastMessageId = $messages->last()?->id_message ?? 0;
@endphp

@section('title', 'Pesan Chat')
@section('header_title', $isAdminUser ? 'Pesan Chat Petani & Pengepul' : ($isPengepulUser ? 'Pesan Chat Petani' : 'Pesan Chat Pengepul'))

@section('subcontent')

<div class="w-full">
    @if($errors->has('chat') || $errors->has('body'))
        <div class="m-3 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>{{ $errors->first('chat') ?: $errors->first('body') }}</span>
        </div>
    @endif

    <!-- Container Utama Chat (Full Layar Edge-to-Edge di HP, Tablet & Desktop ala WhatsApp Web) -->
    <div class="bg-white overflow-hidden flex flex-col lg:flex-row h-[calc(100dvh-128px)] lg:h-[calc(100dvh-64px)] min-h-[420px] w-full">

        <!-- PANEL KIRI: Daftar Percakapan & Mulai Chat Baru -->
        <aside class="{{ $hasActive ? 'hidden lg:flex' : 'flex' }} w-full lg:w-[300px] xl:w-[340px] shrink-0 border-b lg:border-b-0 lg:border-r border-slate-200/80 flex-col min-h-0 bg-slate-50/40" x-data="{ cari: '', showBaru: false }">
            <div class="p-4 border-b border-slate-200/70 bg-white space-y-3 shrink-0">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Kotak Pesan</h2>
                        <p class="text-xs text-slate-600">
                            {{ $isPengepulUser ? 'Terhubung dengan petani karet' : 'Terhubung dengan pengepul getah' }}
                        </p>
                    </div>
                    <button type="button" @click="showBaru = !showBaru"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-primary text-primary hover:text-white border border-emerald-200 hover:border-primary text-xs font-bold transition-all">
                        <i class="fa-solid" :class="showBaru ? 'fa-xmark' : 'fa-plus'"></i>
                        <span x-text="showBaru ? 'Tutup' : 'Chat Baru'">Chat Baru</span>
                    </button>
                </div>

                <!-- Pencarian Percakapan -->
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass text-slate-500 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="search" x-model="cari" placeholder="Cari nama percakapan..."
                        class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white text-xs sm:text-sm text-slate-900 placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary">
                </div>

                <!-- Drawer Mulai Chat Baru -->
                <div x-show="showBaru" x-cloak class="p-3 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 space-y-2 max-h-56 overflow-y-auto">
                    <p class="text-[11px] font-extrabold uppercase tracking-wide text-emerald-900">
                        {{ $isPengepulUser ? 'Pilih Petani untuk Memulai Chat' : 'Pilih Pengepul' }}
                    </p>
                    @forelse($kontakTersedia as $kontak)
                        <form action="{{ route('chat.start') }}" method="POST">
                            @csrf
                            <input type="hidden" name="target_user_id" value="{{ $kontak->id_user }}">
                            <button type="submit" class="w-full text-left flex items-center justify-between gap-2 p-2.5 rounded-xl bg-white hover:bg-emerald-100/70 border border-emerald-200/70 transition-colors">
                                <div class="min-w-0">
                                    <p class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $kontak->displayName() }}</p>
                                    <p class="text-xs text-slate-600 truncate">
                                        {{ $kontak->kabupaten ?: 'Wilayah belum diisi' }}
                                        @if($kontak->isPengepul() && $kontak->harga_beli_per_kg)
                                            &bull; Rp {{ number_format($kontak->harga_beli_per_kg, 0, ',', '.') }}/Kg
                                        @endif
                                    </p>
                                </div>
                                <span class="text-xs font-extrabold text-primary shrink-0">Chat &rarr;</span>
                            </button>
                        </form>
                    @empty
                        <p class="text-xs text-slate-600">Belum ada kontak tersedia.</p>
                    @endforelse
                </div>
            </div>

            <!-- Daftar Percakapan -->
            <div id="chat-inbox-list" class="flex-1 overflow-y-auto divide-y divide-slate-100">
                @forelse($conversations as $conv)
                    @php
                        $other = $conv->counterpartFor((int) $user->id_user);
                        $isSelected = $hasActive && (int) $activeConversation->id_conversation === (int) $conv->id_conversation;
                        $otherName = $other?->displayName() ?? 'Pengguna';
                        $unread = (int) ($conv->unread_count ?? 0);
                        $otherIsOnline = $other !== null && in_array((int) $other->id_user, $onlineUserIds ?? [], true);
                        $latestMsg = $conv->latestMessage;
                        $latestIsE2eePreview = $latestMsg !== null
                            && $latestMsg->is_e2ee
                            && ! $latestMsg->isDeletedForEveryone()
                            && ! $latestMsg->is_view_once;
                    @endphp
                    <a href="{{ route('chat.show', $conv->id_conversation) }}"
                       data-conversation-item="{{ $conv->id_conversation }}"
                       data-conv-peer-key="{{ $other?->e2ee_public_key ?? '' }}"
                       data-conv-last-e2ee="{{ $latestIsE2eePreview ? '1' : '0' }}"
                       data-conv-last-cipher="{{ $latestIsE2eePreview ? $latestMsg->body : '' }}"
                       data-conv-last-has-attachment="{{ ($latestMsg !== null && ! $latestMsg->isDeletedForEveryone() && ! $latestMsg->isViewOnceOpened() && $latestMsg->hasAttachment()) ? '1' : '0' }}"
                       x-show="cari.trim() === '' || {{ Js::from(mb_strtolower($otherName.' '.($other?->kabupaten ?? ''))) }}.includes(cari.trim().toLowerCase())"
                       class="flex items-start gap-3 p-3.5 transition-all {{ $isSelected ? 'bg-emerald-50/90 border-l-4 border-primary' : 'hover:bg-white' }}">
                        @php $otherAvatarUrl = $other?->avatarUrl(); @endphp
                        <div class="relative shrink-0">
                            <div class="w-10 h-10 rounded-full overflow-hidden {{ $other?->isPengepul() ? 'bg-[#144842] text-accent' : 'bg-emerald-100 text-primary' }} flex items-center justify-center font-extrabold text-sm">
                                @if($otherAvatarUrl)
                                    <img src="{{ $otherAvatarUrl }}" alt="Foto {{ $otherName }}" loading="lazy" class="w-full h-full object-cover">
                                @elseif($other?->isPengepul())
                                    <i class="fa-solid fa-store text-xs"></i>
                                @else
                                    {{ strtoupper(substr($otherName, 0, 1)) }}
                                @endif
                            </div>
                            <span data-conv-online-dot class="{{ $otherIsOnline ? '' : 'hidden' }} absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-500 ring-2 ring-white" title="Sedang online"></span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <p class="text-sm font-extrabold text-slate-900 truncate">{{ $otherName }}</p>
                                    <span data-conv-online-label class="{{ $otherIsOnline ? 'inline-flex' : 'hidden' }} items-center text-[10px] font-extrabold text-emerald-600 shrink-0">Online</span>
                                </div>
                                <span data-conv-time class="text-[11px] font-medium text-slate-600 shrink-0">
                                    {{ $conv->latestMessage?->created_at?->timezone('Asia/Jakarta')->format('H:i') ?? '' }}
                                </span>
                            </div>
                            <p class="text-xs text-emerald-800 font-semibold truncate">
                                @if($other?->isPengepul())
                                    {{ $other->harga_beli_per_kg ? 'Rp '.number_format($other->harga_beli_per_kg, 0, ',', '.').'/Kg' : 'Pengepul' }}
                                    @if($other->kabupaten) &bull; {{ $other->kabupaten }} @endif
                                @else
                                    Petani{{ $other?->kabupaten ? ' • '.$other->kabupaten : '' }}
                                @endif
                            </p>
                            <div class="flex items-center justify-between gap-2 mt-1">
                                <p data-conv-preview class="text-xs text-slate-600 truncate">
                                    {{ $conv->latestMessage ? $conv->latestMessage->previewText(56) : 'Mulai percakapan...' }}
                                </p>
                                <span data-conv-unread class="{{ $unread > 0 ? 'inline-flex' : 'hidden' }} items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-primary text-white text-[11px] font-extrabold shrink-0">
                                    {{ $unread }}
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-8 text-center space-y-2.5">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-primary flex items-center justify-center mx-auto text-lg">
                            <i class="fa-regular fa-comments"></i>
                        </div>
                        <p class="text-sm font-extrabold text-slate-800">Belum Ada Percakapan</p>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Tekan tombol <strong>Chat Baru</strong> di atas untuk langsung menghubungi {{ $isPengepulUser ? 'petani karet' : 'pengepul getah' }}.
                        </p>
                    </div>
                @endforelse
            </div>
        </aside>

        <!-- PANEL KANAN: Ruang Obrolan Aktif -->
        <section id="chat-room-panel" class="{{ $hasActive ? 'flex' : 'hidden lg:flex' }} flex-1 min-w-0 flex-col min-h-0 bg-[#F4F8F7] transition-colors">
            @if($hasActive)
                <!-- Header Ruang Chat Minimalis ala WhatsApp (Klik Profil untuk Info Kontak, Kanan: Cari & Titik Tiga) -->
                <div class="relative px-3 sm:px-5 py-3 bg-white border-b border-slate-200/80 flex items-center justify-between gap-2 shrink-0 z-20">
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1">
                        <a href="{{ route('chat.index') }}" class="lg:hidden w-8 h-8 rounded-full hover:bg-slate-100 text-slate-700 flex items-center justify-center shrink-0 transition-colors" title="Kembali ke daftar percakapan" aria-label="Kembali">
                            <i class="fa-solid fa-arrow-left text-sm"></i>
                        </a>
                        @php
                            $counterpartAvatarUrl = $counterpart->avatarUrl();
                            $isCounterpartOnline = (bool) ($counterpartOnline ?? false);
                        @endphp
                        <button type="button" id="chat-contact-info-trigger" class="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1 text-left group focus:outline-none" title="Lihat info kontak">
                            <div class="relative shrink-0">
                                <div class="w-10 h-10 rounded-full overflow-hidden {{ $counterpart->isPengepul() ? 'bg-[#144842] text-accent' : 'bg-emerald-100 text-primary' }} flex items-center justify-center font-extrabold text-sm ring-1 ring-slate-200/70">
                                    @if($counterpartAvatarUrl)
                                        <img src="{{ $counterpartAvatarUrl }}" alt="Foto {{ $counterpart->displayName() }}" class="w-full h-full object-cover">
                                    @elseif($counterpart->isPengepul())
                                        <i class="fa-solid fa-store text-sm"></i>
                                    @else
                                        {{ strtoupper(substr($counterpart->displayName(), 0, 1)) }}
                                    @endif
                                </div>
                                <span id="chat-counterpart-online-dot" class="{{ $isCounterpartOnline ? '' : 'hidden' }} absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-500 ring-2 ring-white" title="Sedang online"></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 group-hover:text-primary truncate transition-colors">{{ $counterpart->displayName() }}</h3>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $counterpart->isPengepul() ? 'bg-teal-50 text-teal-800 border border-teal-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }} shrink-0">
                                        {{ $counterpart->isPengepul() ? 'Pengepul' : 'Petani' }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 truncate flex items-center gap-1.5">
                                    <span id="chat-counterpart-online-text" class="{{ $isCounterpartOnline ? 'inline-flex' : 'hidden' }} items-center gap-1 font-bold text-emerald-600 shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>Online</span>
                                    </span>
                                    <span id="chat-counterpart-meta-sep" class="{{ $isCounterpartOnline ? 'hidden sm:inline' : 'hidden' }} text-slate-400 shrink-0">&bull;</span>
                                    <span id="chat-counterpart-meta-text" class="{{ $isCounterpartOnline ? 'hidden sm:inline' : 'inline' }} truncate">
                                        @if($counterpart->isPengepul())
                                            {{ $counterpart->nama_lengkap }}
                                            @if($counterpart->kabupaten) &bull; {{ $counterpart->kabupaten }} @endif
                                            @if($counterpart->harga_beli_per_kg)
                                                &bull; <strong class="text-primary">Rp {{ number_format($counterpart->harga_beli_per_kg, 0, ',', '.') }}/Kg</strong>
                                            @endif
                                        @else
                                            {{ $counterpart->kabupaten ?: 'Wilayah belum diisi' }}
                                            @if($counterpart->privacy_profil_privat ?? true)
                                                &bull; <i class="fa-solid fa-lock text-[10px]"></i> Kontak Privat
                                            @elseif($counterpart->luas_lahan)
                                                &bull; Lahan {{ number_format((float) $counterpart->luas_lahan, 1) }} Ha
                                            @endif
                                        @endif
                                    </span>
                                </p>
                            </div>
                        </button>
                    </div>

                    <!-- Aksi Kanan Minimalis ala WhatsApp: Cari & Menu Titik Tiga -->
                    <div class="relative flex items-center gap-0.5 sm:gap-1 shrink-0">
                        <button type="button" id="chat-search-toggle-btn"
                                class="w-9 h-9 rounded-full hover:bg-slate-100 text-slate-600 hover:text-slate-900 inline-flex items-center justify-center transition-colors"
                                title="Cari pesan dalam obrolan" aria-label="Cari pesan">
                            <i class="fa-solid fa-magnifying-glass text-[15px]"></i>
                        </button>
                        <button type="button" id="chat-header-menu-btn"
                                aria-haspopup="menu" aria-expanded="false"
                                class="w-9 h-9 rounded-full hover:bg-slate-100 text-slate-600 hover:text-slate-900 inline-flex items-center justify-center transition-colors"
                                title="Menu obrolan lainnya" aria-label="Menu obrolan">
                            <i class="fa-solid fa-ellipsis-vertical text-[16px]"></i>
                        </button>

                        <!-- Dropdown Menu Titik Tiga ala WhatsApp -->
                        <div id="chat-header-menu" data-static-card role="menu"
                             class="hidden absolute right-0 top-full mt-2 w-60 rounded-2xl bg-white text-slate-800 border border-slate-200/90 shadow-2xl py-2 z-50">
                            <button type="button" data-header-action="contact-info" role="menuitem"
                                    class="w-full px-4 py-2.5 text-left text-[13px] font-semibold text-slate-800 hover:bg-slate-50 flex items-center gap-3 transition-colors">
                                <i class="fa-solid fa-circle-info text-slate-500 w-4 text-center"></i>
                                <span>Info kontak</span>
                            </button>
                            <button type="button" data-header-action="search" role="menuitem"
                                    class="w-full px-4 py-2.5 text-left text-[13px] font-semibold text-slate-800 hover:bg-slate-50 flex items-center gap-3 transition-colors">
                                <i class="fa-solid fa-magnifying-glass text-slate-500 w-4 text-center"></i>
                                <span>Cari</span>
                            </button>
                            <button type="button" data-header-action="select-messages" role="menuitem"
                                    class="w-full px-4 py-2.5 text-left text-[13px] font-semibold text-slate-800 hover:bg-slate-50 flex items-center gap-3 transition-colors">
                                <i class="fa-regular fa-square-check text-slate-500 w-4 text-center"></i>
                                <span>Pilih pesan</span>
                            </button>
                            <button type="button" id="chat-sound-toggle-btn" role="menuitem"
                                    class="w-full px-4 py-2.5 text-left text-[13px] font-semibold text-slate-800 hover:bg-slate-50 flex items-center justify-between gap-2 transition-colors">
                                <span class="flex items-center gap-3 min-w-0">
                                    <i id="chat-sound-toggle-icon" class="fa-regular fa-bell-slash text-slate-500 w-4 text-center"></i>
                                    <span id="chat-sound-toggle-label" class="truncate">Senyapkan notifikasi</span>
                                </span>
                            </button>
                            <div class="hidden" aria-hidden="true">
                                <button type="button" id="chat-e2ee-badge" tabindex="-1">
                                    <i id="chat-e2ee-badge-icon" class="fa-solid fa-lock"></i>
                                    <span id="chat-e2ee-badge-text">Enkripsi E2EE</span>
                                </button>
                            </div>
                            <button type="button" data-header-action="chat-theme" role="menuitem"
                                    class="w-full px-4 py-2.5 text-left text-[13px] font-semibold text-slate-800 hover:bg-slate-50 flex items-center gap-3 transition-colors">
                                <i class="fa-solid fa-palette text-slate-500 w-4 text-center"></i>
                                <span>Tema obrolan</span>
                            </button>
                            <button type="button" data-header-action="export-chat" role="menuitem"
                                    class="w-full px-4 py-2.5 text-left text-[13px] font-semibold text-slate-800 hover:bg-slate-50 flex items-center gap-3 transition-colors">
                                <i class="fa-solid fa-download text-slate-500 w-4 text-center"></i>
                                <span>Ekspor obrolan</span>
                            </button>
                            <a href="{{ route('chat.index') }}" role="menuitem"
                               class="w-full px-4 py-2.5 text-left text-[13px] font-semibold text-slate-800 hover:bg-slate-50 flex items-center gap-3 transition-colors">
                                <i class="fa-regular fa-circle-xmark text-slate-500 w-4 text-center"></i>
                                <span>Tutup obrolan</span>
                            </a>

                            <div class="my-1.5 border-t border-slate-100"></div>

                            <button type="button" data-header-action="clear-chat" role="menuitem"
                                    class="w-full px-4 py-2.5 text-left text-[13px] font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-3 transition-colors">
                                <i class="fa-solid fa-circle-minus text-rose-500 w-4 text-center"></i>
                                <span>Bersihkan obrolan</span>
                            </button>
                            <button type="button" data-header-action="delete-chat" role="menuitem"
                                    class="w-full px-4 py-2.5 text-left text-[13px] font-semibold text-rose-600 hover:bg-rose-50 flex items-center gap-3 transition-colors">
                                <i class="fa-regular fa-trash-can text-rose-500 w-4 text-center"></i>
                                <span>Hapus obrolan</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bar Pencarian Pesan dalam Obrolan (Muncul saat klik Cari 🔍) -->
                <div id="chat-in-room-search-bar" class="hidden px-3 sm:px-5 py-2.5 bg-slate-50 border-b border-slate-200 flex items-center gap-2 shrink-0">
                    <div class="relative flex-1 min-w-0">
                        <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="search" id="chat-in-room-search-input" placeholder="Cari teks pesan dalam obrolan ini..."
                               class="w-full pl-8 pr-3 py-1.5 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary">
                    </div>
                    <span id="chat-in-room-search-count" class="text-[11px] font-bold text-slate-500 shrink-0 min-w-[44px] text-center">0/0</span>
                    <button type="button" id="chat-in-room-search-prev" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-200 border border-slate-200 text-slate-700 inline-flex items-center justify-center shrink-0" title="Hasil sebelumnya" aria-label="Hasil sebelumnya">
                        <i class="fa-solid fa-chevron-up text-xs"></i>
                    </button>
                    <button type="button" id="chat-in-room-search-next" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-200 border border-slate-200 text-slate-700 inline-flex items-center justify-center shrink-0" title="Hasil berikutnya" aria-label="Hasil berikutnya">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>
                    <button type="button" id="chat-in-room-search-close" class="w-8 h-8 rounded-lg hover:bg-slate-200 text-slate-600 inline-flex items-center justify-center shrink-0" title="Tutup pencarian" aria-label="Tutup pencarian">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- Bar Mode Pilih Banyak Pesan (Muncul saat klik "Pilih pesan") -->
                <div id="chat-select-mode-bar" class="hidden px-3 sm:px-5 py-2.5 bg-emerald-50 border-b border-emerald-200 flex items-center justify-between gap-2 shrink-0">
                    <div class="flex items-center gap-2 min-w-0">
                        <button type="button" id="chat-select-cancel-btn" class="w-8 h-8 rounded-full hover:bg-emerald-100 text-primary inline-flex items-center justify-center shrink-0" title="Batal pilih pesan" aria-label="Batal">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                        <span id="chat-select-count-label" class="text-xs sm:text-sm font-extrabold text-primary truncate">0 dipilih</span>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" id="chat-select-copy-btn" disabled class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-emerald-100 disabled:opacity-45 border border-emerald-200 text-primary text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
                            <i class="fa-regular fa-copy text-[11px]"></i>
                            <span class="hidden sm:inline">Salin</span>
                        </button>
                        <button type="button" id="chat-select-delete-btn" disabled class="px-2.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 disabled:opacity-45 border border-rose-200 text-rose-600 text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
                            <i class="fa-solid fa-trash text-[11px]"></i>
                            <span>Hapus</span>
                        </button>
                    </div>
                </div>

                <!-- Area Pesan Scrollable -->
                <div id="chat-messages-box" role="log" aria-live="polite" aria-label="Riwayat pesan chat"
                     class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-3.5 custom-scroll">
                    <!-- Banner Pemberitahuan E2EE ala WhatsApp -->
                    <div id="chat-e2ee-banner" class="mx-auto max-w-lg px-3.5 py-2 rounded-2xl bg-emerald-50/90 border border-emerald-200/80 text-center text-[11px] sm:text-xs text-emerald-950 shadow-2xs flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock text-primary shrink-0"></i>
                        <span id="chat-e2ee-banner-text">
                            Pesan, foto, dan file dilindungi <strong>Enkripsi End-to-End (E2EE)</strong>. Hanya Anda dan <strong>{{ $counterpart->displayName() }}</strong> yang dapat membacanya.
                        </span>
                    </div>

                    @if($messages->isEmpty())
                        <div id="chat-empty-state" class="my-10 max-w-sm mx-auto text-center p-5 rounded-2xl bg-white/95 border border-slate-200 shadow-2xs space-y-2">
                            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-primary flex items-center justify-center mx-auto">
                                <i class="fa-solid fa-handshake"></i>
                            </div>
                            <p class="text-sm font-extrabold text-slate-900">Ruang Chat Siap Dipakai</p>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Tulis pesan pertama untuk membicarakan harga getah, perkiraan berat timbangan, atau jadwal antar/jemput. Anda juga dapat menekan tombol <strong>Tawaran</strong> di bawah.
                            </p>
                        </div>
                    @endif

                    @php $lastDateLabel = null; @endphp
                    @foreach($messages as $msg)
                        @php
                            $payload = $msg->toChatPayload();
                            $isMine = (int) $msg->sender_id === (int) $user->id_user;
                        @endphp

                        @if($lastDateLabel !== $payload['date_label'])
                            @php $lastDateLabel = $payload['date_label']; @endphp
                            <div class="flex justify-center my-2" data-date-separator="{{ $lastDateLabel }}">
                                <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold">
                                    {{ $lastDateLabel }}
                                </span>
                            </div>
                        @endif

                        <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}"
                             data-message-id="{{ $payload['id'] }}"
                             data-sender-id="{{ $payload['sender_id'] }}"
                             data-sender-name="{{ $isMine ? 'Anda' : $counterpart->displayName() }}"
                             data-is-e2ee="{{ $payload['is_e2ee'] ? '1' : '0' }}"
                             data-cipher-body="{{ $payload['is_e2ee'] ? $payload['body'] : '' }}"
                             data-message-body="{{ $payload['is_e2ee'] ? '' : $payload['body'] }}"
                             data-has-attachment="{{ $payload['has_attachment'] ? '1' : '0' }}"
                             data-attachment-url="{{ $payload['attachment_url'] ?? '' }}"
                             data-download-url="{{ $payload['is_e2ee'] ? '' : ($payload['attachment_url'] ?? '') }}"
                             data-download-name="{{ $payload['attachment_name'] ?? 'lampiran' }}"
                             data-attachment-meta-encrypted="{{ $payload['attachment_meta_encrypted'] ?? '' }}"
                             data-is-deleted-all="{{ $payload['is_deleted_for_everyone'] ? '1' : '0' }}"
                             data-is-view-once="{{ $payload['is_view_once'] ? '1' : '0' }}"
                             data-is-view-once-opened="{{ $payload['is_view_once_opened'] ? '1' : '0' }}"
                             data-view-once-url="{{ $payload['view_once_open_url'] ?? '' }}"
                             data-offer-kg="{{ $payload['offer_kg'] ?? '' }}"
                             data-offer-price="{{ $payload['offer_price'] ?? '' }}"
                             data-edit-url="{{ $payload['edit_url'] }}"
                             data-delete-url="{{ $payload['delete_url'] }}">
                            <div class="relative group max-w-[88%] sm:max-w-[74%] lg:max-w-[66%] rounded-2xl pl-3.5 sm:pl-4 pr-7 sm:pr-8 py-2.5 sm:py-3 shadow-2xs {{ $isMine ? 'bg-[#144842] text-white rounded-br-sm cursor-pointer select-text' : 'bg-white text-slate-900 border border-slate-200 rounded-bl-sm' }}"
                                 data-static-card
                                 data-chat-bubble="{{ $isMine ? 'mine' : 'other' }}">
                                <!-- Tombol Panah Pojok Kanan Atas ala WhatsApp (Emot, Balas, Salin, Teruskan, Unduh, Ubah, Hapus) -->
                                <button type="button" data-action="toggle-msg-menu" aria-label="Opsi pesan" aria-haspopup="menu" aria-expanded="false"
                                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full {{ $isMine ? 'bg-[#0F3632]/80 hover:bg-[#0B2825] text-emerald-100 hover:text-white' : 'bg-slate-100/90 hover:bg-slate-200 text-slate-500 hover:text-slate-900' }} flex items-center justify-center opacity-75 sm:opacity-0 sm:group-hover:opacity-100 focus:opacity-100 transition-opacity z-10">
                                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                                </button>

                                <!-- Menu Melayang ala WhatsApp (Emot Cepat + Balas + Salin + Teruskan + Unduh + Ubah/Hapus) -->
                                <div data-msg-menu data-static-card role="menu"
                                     class="hidden absolute {{ $isMine ? 'right-0' : 'left-0' }} top-full mt-1.5 w-48 rounded-2xl bg-white text-slate-800 border border-slate-200/90 shadow-xl py-1.5 z-[65]">
                                    <div data-menu-emoji-bar class="px-2.5 py-1.5 flex items-center justify-between gap-1 border-b border-slate-100">
                                        @foreach(['👍', '❤️', '😂', '😮', '🙏'] as $emoji)
                                            <button type="button" data-action="react-emoji" data-emoji="{{ $emoji }}"
                                                    class="w-7 h-7 rounded-full hover:bg-slate-100 active:scale-110 flex items-center justify-center text-sm transition-transform"
                                                    title="Beri reaksi {{ $emoji }}">{{ $emoji }}</button>
                                        @endforeach
                                    </div>
                                    <button type="button" data-action="reply-message" role="menuitem"
                                            class="w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors">
                                        <i class="fa-solid fa-reply text-[11px] text-primary w-3.5 text-center"></i>
                                        <span>Balas</span>
                                    </button>
                                    <button type="button" data-action="copy-message" role="menuitem"
                                            class="w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors">
                                        <i class="fa-regular fa-copy text-[11px] text-primary w-3.5 text-center"></i>
                                        <span>Salin</span>
                                    </button>
                                    <button type="button" data-action="forward-message" role="menuitem"
                                            class="w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors">
                                        <i class="fa-solid fa-share text-[11px] text-primary w-3.5 text-center"></i>
                                        <span>Teruskan</span>
                                    </button>
                                    @if($payload['has_attachment'] && ! $payload['is_view_once'])
                                        <button type="button" data-action="download-attachment" role="menuitem"
                                                class="w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors">
                                            <i class="fa-solid fa-download text-[11px] text-primary w-3.5 text-center"></i>
                                            <span>Unduh</span>
                                        </button>
                                    @endif
                                    @if($isMine && ! $payload['is_deleted_for_everyone'] && ! $payload['is_view_once'])
                                        @if($payload['body'] !== '' || ! $payload['has_attachment'])
                                            <button type="button" data-action="edit-message" role="menuitem"
                                                    class="w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors">
                                                <i class="fa-solid fa-pen text-[11px] text-primary w-3.5 text-center"></i>
                                                <span>Ubah Pesan</span>
                                            </button>
                                        @endif
                                    @endif
                                    <div data-menu-delete-divider class="my-1 border-t border-slate-100"></div>
                                    <button type="button" data-action="delete-message" role="menuitem"
                                            class="w-full px-3.5 py-2 text-left text-xs font-bold text-rose-600 hover:bg-rose-50 flex items-center gap-2.5 transition-colors">
                                        <i class="fa-solid fa-trash text-[11px] text-rose-600 w-3.5 text-center"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                                <div data-forwarded-slot></div>
                                <div data-reply-quote-slot></div>
                                @if($payload['is_deleted_for_everyone'])
                                    <p data-deleted-placeholder class="text-xs sm:text-sm italic flex items-center gap-1.5 {{ $isMine ? 'text-emerald-100/80' : 'text-slate-500' }}">
                                        <i class="fa-solid fa-ban text-xs opacity-75"></i>
                                        <span>{{ $isMine ? 'Anda telah menghapus pesan ini' : 'Pesan ini telah dihapus' }}</span>
                                    </p>
                                @else
                                    @if($payload['offer_kg'] !== null || $payload['offer_price'] !== null)
                                        <div data-offer-card class="mb-2 p-2.5 rounded-xl text-xs {{ $isMine ? 'bg-white/10 border border-white/20 text-emerald-50' : 'bg-emerald-50 border border-emerald-200 text-emerald-950' }}">
                                            <div class="flex items-center gap-1.5 font-extrabold uppercase tracking-wider text-[11px] {{ $isMine ? 'text-[#D9EF1A]' : 'text-primary' }} mb-1">
                                                <i class="fa-solid fa-scale-balanced"></i>
                                                <span>Rincian Tawaran Getah</span>
                                            </div>
                                            <div class="flex flex-wrap items-center gap-x-3 gap-y-0.5 font-bold">
                                                @if($payload['offer_kg'] !== null)
                                                    <span>Berat: {{ number_format($payload['offer_kg'], 1, ',', '.') }} Kg</span>
                                                @endif
                                                @if($payload['offer_price'] !== null)
                                                    <span>Harga: Rp {{ number_format($payload['offer_price'], 0, ',', '.') }}/Kg</span>
                                                @endif
                                            </div>
                                            @if($payload['offer_total'] !== null)
                                                <div class="mt-1 pt-1 border-t {{ $isMine ? 'border-white/20 text-[#D9EF1A]' : 'border-emerald-200 text-primary' }} font-extrabold">
                                                    Perkiraan Total: Rp {{ number_format($payload['offer_total'], 0, ',', '.') }}
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    @if($payload['is_view_once'])
                                        <div class="mb-1.5" data-view-once-slot>
                                            @if($payload['is_view_once_opened'])
                                                <div class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border text-xs italic {{ $isMine ? 'bg-white/10 border-white/15 text-emerald-100/80' : 'bg-slate-50 border-slate-200 text-slate-500' }}">
                                                    <span class="w-5 h-5 rounded-full border border-dashed {{ $isMine ? 'border-emerald-200/70' : 'border-slate-400' }} inline-flex items-center justify-center text-[10px]">
                                                        <i class="fa-solid fa-check text-[9px]"></i>
                                                    </span>
                                                    <span>Dibuka</span>
                                                </div>
                                            @elseif($isMine)
                                                <div class="inline-flex items-center gap-2.5 px-3 py-2 rounded-xl bg-white/10 border border-white/20 text-emerald-50 text-xs font-bold">
                                                    <span class="w-6 h-6 rounded-full border-2 border-dashed border-[#D9EF1A] text-[#D9EF1A] inline-flex items-center justify-center text-[11px] font-black shrink-0">1</span>
                                                    <span>Foto &middot; Sekali lihat</span>
                                                </div>
                                            @else
                                                <button type="button" data-action="open-view-once"
                                                        class="inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-primary text-xs font-extrabold transition-colors">
                                                    <span class="w-6 h-6 rounded-full border-2 border-dashed border-primary text-primary inline-flex items-center justify-center text-[11px] font-black shrink-0">1</span>
                                                    <span class="text-left">
                                                        <span class="block leading-tight">Foto</span>
                                                        <span class="block text-[10px] font-semibold text-emerald-700/90">Ketuk untuk lihat sekali</span>
                                                    </span>
                                                </button>
                                            @endif
                                        </div>
                                    @elseif($payload['has_attachment'])
                                        @if($payload['is_e2ee'])
                                            <div class="mb-2" data-e2ee-attachment>
                                                <div class="flex items-center gap-2.5 p-2.5 rounded-xl border {{ $isMine ? 'bg-white/10 border-white/20 text-emerald-100' : 'bg-slate-50 border-slate-200 text-slate-700' }} text-xs">
                                                    <i class="fa-solid fa-lock text-xs shrink-0"></i>
                                                    <span>Mendekripsi lampiran terenkripsi...</span>
                                                </div>
                                            </div>
                                        @else
                                            <div class="mb-2" data-plain-attachment>
                                                @if($payload['is_image'])
                                                    <button type="button" data-action="open-image-viewer"
                                                            data-image-src="{{ $payload['attachment_url'] }}"
                                                            data-image-name="{{ $payload['attachment_name'] }}"
                                                            data-image-size="{{ $payload['attachment_size_label'] }}"
                                                            class="relative inline-block max-w-full overflow-hidden rounded-xl border {{ $isMine ? 'border-white/20 bg-black/15' : 'border-slate-200 bg-slate-100' }} cursor-zoom-in group text-left align-top focus:outline-none focus:ring-2 focus:ring-primary/50"
                                                            title="Ketuk untuk melihat foto penuh">
                                                        <img src="{{ $payload['attachment_url'] }}" alt="{{ $payload['attachment_name'] }}" loading="lazy"
                                                             class="block max-h-72 max-w-[235px] sm:max-w-[290px] w-auto h-auto rounded-xl object-contain group-hover:opacity-95 transition-opacity">
                                                        <span class="pointer-events-none absolute bottom-2 right-2 w-7 h-7 rounded-full bg-black/55 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                                            <i class="fa-solid fa-magnifying-glass-plus text-xs"></i>
                                                        </span>
                                                    </button>
                                                    <div class="mt-1 max-w-[235px] sm:max-w-[290px] flex items-center justify-between gap-2 text-[11px] {{ $isMine ? 'text-emerald-100' : 'text-slate-600' }}">
                                                        <span class="truncate">{{ $payload['attachment_name'] }}</span>
                                                        <span class="shrink-0">{{ $payload['attachment_size_label'] }}</span>
                                                    </div>
                                                @elseif($payload['is_audio'] ?? false)
                                                    <div data-vn-player-src="{{ $payload['attachment_url'] }}"
                                                         data-vn-name="{{ $payload['attachment_name'] }}"
                                                         data-vn-mine="{{ $isMine ? '1' : '0' }}"></div>
                                                @else
                                                    <a href="{{ $payload['attachment_url'] }}" target="_blank" rel="noopener noreferrer"
                                                       class="flex items-center gap-2.5 p-2.5 rounded-xl border transition-colors {{ $isMine ? 'bg-white/10 hover:bg-white/15 border-white/20 text-white' : 'bg-slate-50 hover:bg-emerald-50 border-slate-200 text-slate-900' }}">
                                                        <span class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 {{ $isMine ? 'bg-white/15 text-[#D9EF1A]' : 'bg-emerald-100 text-primary' }}">
                                                            <i class="fa-solid fa-file-arrow-down text-sm"></i>
                                                        </span>
                                                        <span class="min-w-0 flex-1">
                                                            <span class="block text-xs font-bold truncate">{{ $payload['attachment_name'] }}</span>
                                                            <span class="block text-[11px] {{ $isMine ? 'text-emerald-100' : 'text-slate-600' }}">{{ $payload['attachment_size_label'] }} &middot; Ketuk untuk unduh</span>
                                                        </span>
                                                        <i class="fa-solid fa-download text-xs shrink-0 {{ $isMine ? 'text-emerald-100' : 'text-primary' }}"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        @endif
                                    @endif

                                    @if($payload['body'] !== '')
                                        <p data-message-body class="text-sm sm:text-[15px] leading-relaxed whitespace-pre-line break-words {{ $payload['is_e2ee'] ? 'italic opacity-80' : '' }}">{{ $payload['is_e2ee'] ? '🔒 Mendekripsi pesan...' : $payload['body'] }}</p>
                                    @endif
                                @endif

                                <div data-message-footer class="mt-1.5 flex items-center justify-end gap-1.5 text-[11px] {{ $isMine ? 'text-emerald-100' : 'text-slate-600' }}">
                                    @if($payload['is_edited'])
                                        <span data-edited-badge class="italic opacity-85">Diedit &middot;</span>
                                    @endif
                                    <span>{{ $payload['time_label'] }} WIB</span>
                                    @if($isMine)
                                        <span data-read-receipt="{{ $payload['id'] }}" title="{{ $payload['is_read'] ? 'Sudah dibaca' : 'Terkirim' }}">
                                            @if($payload['is_read'])
                                                <i class="fa-solid fa-check-double text-[#D9EF1A]"></i>
                                            @else
                                                <i class="fa-solid fa-check"></i>
                                            @endif
                                        </span>
                                    @endif
                                </div>
                                <div data-reaction-pill class="hidden absolute -bottom-2.5 {{ $isMine ? 'left-2.5' : 'right-2.5' }} px-1.5 py-0.5 rounded-full bg-white border border-slate-200 shadow-xs text-xs leading-none"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Form Pengirim Pesan + Foto / File + Kartu Tawaran -->
                <div class="p-3 sm:p-4 bg-white border-t border-slate-200/80 shrink-0" x-data="{ showOffer: false, kg: '', harga: '{{ $counterpart->isPengepul() && $counterpart->harga_beli_per_kg ? (int) $counterpart->harga_beli_per_kg : ($user->isPengepul() && $user->harga_beli_per_kg ? (int) $user->harga_beli_per_kg : '') }}' }">
                    <form id="chat-send-form" action="{{ route('chat.send', $activeConversation->id_conversation) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5">
                        @csrf

                        <!-- Input File Tersembunyi untuk Foto / Dokumen -->
                        <input type="file" id="chat-attachment-input" name="attachment" class="hidden"
                               accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.doc,.docx,.xls,.xlsx,.txt,.csv,.zip">

                        <!-- Pratinjau Foto / File Terpilih Sebelum Dikirim (Klik untuk Inspect Penuh) -->
                        <div id="chat-attachment-preview" class="hidden p-2.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2.5">
                            <button type="button" id="chat-attachment-inspect-trigger" class="flex items-center gap-2.5 min-w-0 flex-1 text-left group focus:outline-none" title="Ketuk untuk periksa foto atau file sebelum dikirim">
                                <img id="chat-attachment-thumb" src="" alt="Pratinjau foto" class="hidden w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0 group-hover:opacity-90 transition-opacity">
                                <div id="chat-attachment-icon" class="w-10 h-10 rounded-xl bg-emerald-100 text-primary flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-paperclip text-sm"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p id="chat-attachment-name" class="text-xs font-bold text-slate-900 group-hover:text-primary truncate transition-colors"></p>
                                    <p id="chat-attachment-size" class="text-[11px] text-slate-600 truncate"></p>
                                </div>
                            </button>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" id="chat-view-once-toggle-btn"
                                        class="hidden px-2.5 py-1.5 rounded-lg bg-white hover:bg-emerald-50 border border-slate-300 text-slate-700 text-xs font-bold inline-flex items-center gap-1.5 transition-colors"
                                        title="Aktifkan foto sekali lihat (otomatis terhapus setelah dibuka penerima)"
                                        aria-pressed="false">
                                    <span class="w-4 h-4 rounded-full border border-dashed border-current inline-flex items-center justify-center text-[10px] font-black leading-none">1</span>
                                    <span class="hidden sm:inline">Sekali Lihat</span>
                                </button>
                                <button type="button" id="chat-attachment-inspect-btn" class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-[#144842] border border-emerald-200 text-primary hover:text-white text-xs font-bold inline-flex items-center gap-1 transition-colors" title="Periksa foto atau file sebelum dikirim">
                                    <i class="fa-solid fa-eye text-[11px]"></i>
                                    <span>Lihat</span>
                                </button>
                                <button type="button" id="chat-attachment-clear" class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-rose-50 border border-slate-200 text-slate-600 hover:text-rose-600 text-xs font-bold inline-flex items-center gap-1 transition-colors" title="Batalkan lampiran">
                                    <i class="fa-solid fa-xmark"></i>
                                    <span class="hidden sm:inline">Hapus</span>
                                </button>
                            </div>
                        </div>

                        <!-- Panel Opsional Kartu Tawaran Getah (input dinonaktifkan saat ditutup agar tidak ikut terkirim) -->
                        <div x-show="showOffer" x-cloak class="p-3 rounded-2xl bg-emerald-50/90 border border-emerald-200 grid grid-cols-1 sm:grid-cols-3 gap-2.5 items-end">
                            <div>
                                <label for="offer_kg" class="block text-xs font-bold text-emerald-950 mb-1">Perkiraan Berat (Kg)</label>
                                <input type="number" step="0.5" min="0.5" id="offer_kg" name="offer_kg" x-model="kg" :disabled="!showOffer" placeholder="Contoh: 30"
                                    class="w-full px-3 py-2 rounded-xl border border-emerald-300 bg-white text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>
                            <div>
                                <label for="offer_price" class="block text-xs font-bold text-emerald-950 mb-1">Harga Tawaran (Rp/Kg)</label>
                                <input type="number" step="100" min="1000" id="offer_price" name="offer_price" x-model="harga" :disabled="!showOffer" placeholder="Masukkan harga"
                                    class="w-full px-3 py-2 rounded-xl border border-emerald-300 bg-white text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
                            </div>
                            <div class="flex items-center justify-between sm:block">
                                <span class="block text-xs font-bold text-emerald-900">Perkiraan Total</span>
                                <span class="text-sm font-extrabold text-primary" x-text="(Number(kg) > 0 && Number(harga) > 0) ? ('Rp ' + Math.round(Number(kg) * Number(harga)).toLocaleString('id-ID')) : '-'">-</span>
                            </div>
                        </div>

                        <!-- Bar Rekaman Pesan Suara ala WhatsApp -->
                        <div id="chat-vn-recording-bar" class="hidden p-2.5 sm:p-3 rounded-2xl bg-rose-50 border border-rose-200 flex items-center justify-between gap-2.5">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-3 h-3 rounded-full bg-rose-600 animate-pulse shrink-0"></span>
                                <span class="text-xs font-extrabold text-rose-800 truncate">Merekam suara...</span>
                                <span id="chat-vn-timer" class="px-2 py-0.5 rounded-full bg-white border border-rose-200 text-rose-700 font-mono text-xs font-extrabold shrink-0">00:00</span>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" id="chat-vn-cancel-btn"
                                    class="px-2.5 py-1.5 rounded-xl bg-white hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold inline-flex items-center gap-1 transition-colors"
                                    title="Batalkan rekaman suara">
                                    <i class="fa-solid fa-trash-can text-[11px]"></i>
                                    <span class="hidden sm:inline">Batal</span>
                                </button>
                                <button type="button" id="chat-vn-send-btn"
                                    class="px-3 py-1.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs font-bold inline-flex items-center gap-1.5 shadow-xs transition-colors"
                                    title="Hentikan &amp; kirim pesan suara">
                                    <i class="fa-solid fa-paper-plane text-[11px]"></i>
                                    <span>Kirim VN</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-end gap-1.5 sm:gap-2">
                            <button type="button" id="chat-attach-btn" onclick="document.getElementById('chat-attachment-input').click()"
                                class="h-10 sm:h-11 px-2.5 sm:px-3 rounded-xl border border-slate-300 bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-primary text-xs sm:text-sm font-bold transition-all shrink-0 inline-flex items-center gap-1.5"
                                title="Kirim Foto atau File (Maks. 5 MB)">
                                <i class="fa-solid fa-paperclip text-sm"></i>
                                <span class="hidden md:inline">File</span>
                            </button>

                            <button type="button" id="chat-offer-toggle-btn" @click="showOffer = !showOffer"
                                class="h-10 sm:h-11 px-2.5 sm:px-3 rounded-xl border text-xs sm:text-sm font-bold transition-all shrink-0 inline-flex items-center gap-1.5"
                                :class="showOffer ? 'bg-primary text-white border-primary' : 'bg-slate-50 hover:bg-emerald-50 text-slate-700 hover:text-primary border-slate-300'"
                                title="Sisipkan tawaran berat dan harga getah">
                                <i class="fa-solid fa-scale-balanced text-xs"></i>
                                <span class="hidden xl:inline">Tawaran</span>
                            </button>

                            <div class="flex-1 min-w-0 rounded-2xl border border-slate-300 bg-white focus-within:ring-2 focus-within:ring-primary focus-within:border-primary overflow-hidden transition-all">
                                <!-- Bar Balasan (Reply Quote) terpadu di atas kotak ketik persis WhatsApp -->
                                <div id="chat-reply-bar" class="hidden relative m-1.5 mb-0 rounded-xl bg-emerald-50/95 border-l-4 border-[#144842] overflow-hidden items-stretch justify-between gap-2">
                                    <div class="px-2.5 py-1.5 min-w-0 flex-1 pr-6">
                                        <p id="chat-reply-sender" class="text-[11px] font-extrabold text-[#144842] truncate"></p>
                                        <p id="chat-reply-snippet" class="text-xs text-slate-700 line-clamp-2 leading-snug mt-0.5 break-words"></p>
                                    </div>
                                    <img id="chat-reply-thumb" src="" alt="Foto balasan" class="hidden w-12 h-12 object-cover shrink-0 self-center">
                                    <button type="button" id="chat-reply-clear" class="absolute top-1 right-1 w-5 h-5 rounded-full bg-slate-900/65 hover:bg-slate-900/85 text-white flex items-center justify-center shrink-0 transition-colors" title="Batalkan balasan" aria-label="Batalkan balasan">
                                        <i class="fa-solid fa-xmark text-[10px]"></i>
                                    </button>
                                </div>

                                <label for="chat-body-input" class="sr-only">Tulis pesan</label>
                                <textarea id="chat-body-input" name="body" rows="1" maxlength="1000"
                                    placeholder="Ketik pesan..."
                                    class="w-full px-3 sm:px-3.5 py-2 sm:py-2.5 bg-transparent text-sm text-slate-900 placeholder:text-slate-500 focus:outline-none resize-none max-h-28 block"></textarea>
                            </div>

                            <button type="button" id="chat-vn-btn"
                                class="h-10 sm:h-11 w-10 sm:w-11 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-[#144842] text-[#144842] hover:text-white transition-all shrink-0 inline-flex items-center justify-center"
                                title="Rekam Pesan Suara" aria-label="Rekam Pesan Suara">
                                <i class="fa-solid fa-microphone text-sm"></i>
                            </button>

                            <button type="submit" id="chat-send-btn"
                                class="h-10 sm:h-11 px-3.5 sm:px-4 rounded-xl bg-[#144842] hover:bg-[#0F3632] disabled:opacity-60 text-white text-xs sm:text-sm font-bold shadow-sm transition-all shrink-0 inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-paper-plane text-xs"></i>
                                <span class="hidden sm:inline">Kirim</span>
                            </button>
                        </div>
                        <p id="chat-send-error" class="hidden text-xs font-semibold text-rose-600"></p>
                    </form>
                </div>
            @else
                <!-- Empty State Panel Kanan (Desktop) -->
                <div class="flex-1 flex flex-col items-center justify-center p-8 text-center space-y-3">
                    <div class="w-16 h-16 rounded-3xl bg-white border border-slate-200 shadow-xs text-primary flex items-center justify-center text-2xl">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">
                        {{ $isAdminUser ? 'Ruang Chat Petani & Pengepul' : ($isPengepulUser ? 'Ruang Chat dengan Petani' : 'Ruang Chat dengan Pengepul') }}
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 max-w-md leading-relaxed">
                        Pilih salah satu nama di sebelah kiri atau tekan <strong>Chat Baru</strong> untuk membicarakan harga getah dan jadwal timbang.
                    </p>
                    <a href="{{ $isPengepulUser ? route('pengepul.petani') : route('petani.pengepul') }}"
                       class="mt-2 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs sm:text-sm font-bold shadow-sm transition-all">
                        <i class="fa-solid {{ $isPengepulUser ? 'fa-people-group' : 'fa-store' }}"></i>
                        <span>{{ $isPengepulUser ? 'Lihat Daftar Petani' : 'Bandingkan Harga Pengepul' }}</span>
                    </a>
                </div>
            @endif
        </section>
    </div>
</div>

@if($hasActive)
<!-- Modal Inspect Foto / File Sebelum Dikirim -->
<div id="chat-attachment-inspect-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-3 sm:p-4 bg-slate-900/75" role="dialog" aria-modal="true" aria-labelledby="chat-inspect-title">
    <div class="w-full max-w-2xl rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[90dvh]">
        <div class="px-4 sm:px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <h3 id="chat-inspect-title" class="text-sm font-extrabold text-slate-900 truncate">Periksa Lampiran</h3>
                <p id="chat-inspect-meta" class="text-[11px] text-slate-500 truncate"></p>
            </div>
            <button type="button" id="chat-inspect-close-btn" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center shrink-0" aria-label="Tutup pratinjau">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        <div id="chat-inspect-stage" class="flex-1 overflow-y-auto p-4 bg-slate-50 flex items-center justify-center min-h-[220px]"></div>
        <div class="px-4 sm:px-5 py-3 border-t border-slate-100 bg-white flex flex-wrap items-center justify-between gap-2 shrink-0">
            <button type="button" id="chat-inspect-change-btn" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrows-rotate text-[11px]"></i>
                <span>Ganti File</span>
            </button>
            <div class="flex items-center gap-2">
                <button type="button" id="chat-inspect-cancel-btn" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-bold">
                    Tutup
                </button>
                <button type="button" id="chat-inspect-send-btn" class="px-4 py-2 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs font-bold shadow-xs inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-paper-plane text-[11px]"></i>
                    <span>Kirim Sekarang</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Penampil Foto Penuh (Lightbox) ala WhatsApp -->
<div id="chat-image-viewer-modal" class="hidden fixed inset-0 z-[70] flex flex-col bg-black/95 text-white" role="dialog" aria-modal="true" aria-labelledby="chat-image-viewer-sender">
    <div class="px-3.5 sm:px-5 py-3 bg-black/70 border-b border-white/10 flex items-center justify-between gap-3 shrink-0">
        <div class="min-w-0 flex items-center gap-2.5">
            <span id="chat-image-viewer-viewonce-badge" class="hidden px-2.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/50 text-emerald-200 text-[11px] font-extrabold inline-flex items-center gap-1.5 shrink-0">
                <span class="w-4 h-4 rounded-full border border-dashed border-emerald-300 inline-flex items-center justify-center text-[10px]">1</span>
                <span>Sekali Lihat</span>
            </span>
            <div class="min-w-0">
                <h3 id="chat-image-viewer-sender" class="text-sm font-extrabold text-white truncate">Foto</h3>
                <p id="chat-image-viewer-meta" class="text-[11px] text-slate-300 truncate"></p>
            </div>
        </div>
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            <button type="button" id="chat-image-viewer-zoom-btn"
                class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors"
                title="Perbesar / perkecil foto" aria-label="Perbesar atau perkecil foto">
                <i id="chat-image-viewer-zoom-icon" class="fa-solid fa-magnifying-glass-plus text-sm"></i>
            </button>
            <button type="button" id="chat-image-viewer-download-btn"
                class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors"
                title="Unduh foto" aria-label="Unduh foto">
                <i class="fa-solid fa-download text-sm"></i>
            </button>
            <button type="button" id="chat-image-viewer-close-btn"
                class="w-9 h-9 rounded-full bg-white/10 hover:bg-rose-500/80 text-white flex items-center justify-center transition-colors"
                title="Tutup" aria-label="Tutup penampil foto">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>
    </div>
    <div id="chat-image-viewer-stage" class="flex-1 overflow-auto flex items-center justify-center p-3 sm:p-6">
        <img id="chat-image-viewer-img" src="" alt="Pratinjau foto"
             class="max-h-[80dvh] max-w-[94vw] w-auto h-auto object-contain rounded-lg shadow-2xl select-none cursor-zoom-in transition-transform duration-200">
    </div>
    <div id="chat-image-viewer-caption-bar" class="hidden px-4 sm:px-6 py-3 bg-black/75 border-t border-white/10 text-center shrink-0">
        <p id="chat-image-viewer-caption" class="text-xs sm:text-sm text-white/95 max-w-2xl mx-auto whitespace-pre-line break-words"></p>
    </div>
</div>

<!-- Modal Ubah Pesan Chat -->
<div id="chat-edit-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60" role="dialog" aria-modal="true" aria-labelledby="chat-edit-modal-title">
    <div class="w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl p-5 sm:p-6 space-y-4">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-primary border border-emerald-200 flex items-center justify-center">
                    <i class="fa-solid fa-pen text-sm"></i>
                </span>
                <div>
                    <h3 id="chat-edit-modal-title" class="text-sm sm:text-base font-extrabold text-slate-900">Ubah Pesan</h3>
                    <p class="text-xs text-slate-600">Perbarui teks pesan Anda agar tampil akurat.</p>
                </div>
            </div>
            <button type="button" id="chat-edit-close-btn" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form id="chat-edit-form" class="space-y-3">
            <div>
                <label for="chat-edit-textarea" class="block text-xs font-bold text-slate-700 mb-1.5">Isi Pesan</label>
                <textarea id="chat-edit-textarea" rows="4" maxlength="1000"
                    class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary resize-y"></textarea>
                <p id="chat-edit-hint" class="mt-1 text-[11px] text-slate-500">Maksimal 1.000 karakter.</p>
            </div>
            <p id="chat-edit-error" class="hidden text-xs font-semibold text-rose-600"></p>
            <div class="flex items-center justify-end gap-2 pt-1">
                <button type="button" id="chat-edit-cancel-btn" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold transition-colors">
                    Batal
                </button>
                <button type="submit" id="chat-edit-save-btn" class="px-4 py-2 rounded-xl bg-[#144842] hover:bg-[#0F3632] disabled:opacity-60 text-white text-xs sm:text-sm font-bold shadow-sm transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Teruskan Pesan ala WhatsApp (Multi-Penerima + E2EE Penuh) -->
@php
    $forwardTargets = collect();
    $seenTargetUserIds = [];
    foreach ($conversations as $fConv) {
        $fOther = $fConv->counterpartFor((int) $user->id_user);
        if ($fOther === null) {
            continue;
        }
        $seenTargetUserIds[(int) $fOther->id_user] = true;
        $forwardTargets->push([
            'conv_id' => (int) $fConv->id_conversation,
            'user_id' => (int) $fOther->id_user,
            'name' => $fOther->displayName(),
            'sub' => $fOther->isPengepul()
                ? ('Pengepul'.($fOther->kabupaten ? ' • '.$fOther->kabupaten : ''))
                : ('Petani'.($fOther->kabupaten ? ' • '.$fOther->kabupaten : '')),
            'avatar' => $fOther->avatarUrl(),
            'is_pengepul' => $fOther->isPengepul(),
            'send_url' => route('chat.send', $fConv->id_conversation),
            'show_url' => route('chat.show', $fConv->id_conversation),
            'peer_key' => $fOther->e2ee_public_key ?? '',
            'is_current' => (int) $fConv->id_conversation === (int) $activeConversation->id_conversation,
        ]);
    }
    foreach ($kontakTersedia as $fKontak) {
        if (isset($seenTargetUserIds[(int) $fKontak->id_user])) {
            continue;
        }
        $forwardTargets->push([
            'conv_id' => 0,
            'user_id' => (int) $fKontak->id_user,
            'name' => $fKontak->displayName(),
            'sub' => $fKontak->isPengepul()
                ? ('Pengepul'.($fKontak->kabupaten ? ' • '.$fKontak->kabupaten : ''))
                : ('Petani'.($fKontak->kabupaten ? ' • '.$fKontak->kabupaten : '')),
            'avatar' => $fKontak->avatarUrl(),
            'is_pengepul' => $fKontak->isPengepul(),
            'send_url' => '',
            'show_url' => '',
            'peer_key' => $fKontak->e2ee_public_key ?? '',
            'is_current' => false,
        ]);
    }
@endphp
<div id="chat-forward-modal" class="hidden fixed inset-0 z-[65] flex items-center justify-center p-4 bg-slate-900/65" role="dialog" aria-modal="true" aria-labelledby="chat-forward-modal-title">
    <div class="w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[88dvh]">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-primary border border-emerald-200 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-share text-sm"></i>
                </span>
                <div class="min-w-0">
                    <h3 id="chat-forward-modal-title" class="text-sm sm:text-base font-extrabold text-slate-900">Teruskan Pesan</h3>
                    <p class="text-[11px] text-slate-600 truncate">Pilih satu atau lebih penerima tujuan</p>
                </div>
            </div>
            <button type="button" id="chat-forward-close-btn" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center shrink-0" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div class="px-5 pt-3.5 pb-2.5 space-y-2.5 border-b border-slate-100 shrink-0 bg-slate-50/60">
            <div id="chat-forward-preview" class="p-2.5 rounded-2xl bg-white border border-slate-200 flex items-center gap-2.5">
                <img id="chat-forward-preview-thumb" src="" alt="Foto" class="hidden w-11 h-11 rounded-xl object-cover shrink-0 border border-slate-200">
                <div class="min-w-0 flex-1">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-primary flex items-center gap-1">
                        <i class="fa-solid fa-share text-[9px]"></i>
                        <span>Pesan yang Diteruskan</span>
                    </p>
                    <p id="chat-forward-preview-text" class="text-xs text-slate-700 line-clamp-2 mt-0.5 break-words"></p>
                </div>
            </div>
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="search" id="chat-forward-search" placeholder="Cari nama penerima..."
                    class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary">
            </div>
        </div>

        <div id="chat-forward-list" class="flex-1 overflow-y-auto divide-y divide-slate-100 px-3 py-2 custom-scroll">
            @forelse($forwardTargets as $ft)
                <label data-forward-item
                       data-forward-conv-id="{{ $ft['conv_id'] }}"
                       data-forward-user-id="{{ $ft['user_id'] }}"
                       data-forward-send-url="{{ $ft['send_url'] }}"
                       data-forward-show-url="{{ $ft['show_url'] }}"
                       data-forward-peer-key="{{ $ft['peer_key'] }}"
                       data-forward-name="{{ $ft['name'] }}"
                       data-forward-search="{{ mb_strtolower($ft['name'].' '.$ft['sub']) }}"
                       class="flex items-center gap-3 p-2.5 rounded-2xl hover:bg-emerald-50/70 cursor-pointer transition-colors">
                    <input type="checkbox" data-forward-checkbox class="w-4 h-4 rounded border-slate-300 text-[#144842] focus:ring-primary shrink-0">
                    <div class="w-9 h-9 rounded-full overflow-hidden {{ $ft['is_pengepul'] ? 'bg-[#144842] text-accent' : 'bg-emerald-100 text-primary' }} flex items-center justify-center font-extrabold text-xs shrink-0">
                        @if($ft['avatar'])
                            <img src="{{ $ft['avatar'] }}" alt="{{ $ft['name'] }}" class="w-full h-full object-cover">
                        @elseif($ft['is_pengepul'])
                            <i class="fa-solid fa-store text-xs"></i>
                        @else
                            {{ strtoupper(substr($ft['name'], 0, 1)) }}
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs sm:text-sm font-bold text-slate-900 truncate">
                            {{ $ft['name'] }}
                            @if($ft['is_current'])
                                <span class="ml-1 text-[10px] font-extrabold text-primary bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded-full">Chat Ini</span>
                            @endif
                        </p>
                        <p class="text-[11px] text-slate-500 truncate">{{ $ft['sub'] }}</p>
                    </div>
                </label>
            @empty
                <p class="p-6 text-center text-xs text-slate-500">Belum ada kontak tujuan tersedia.</p>
            @endforelse
        </div>

        <p id="chat-forward-error" class="hidden px-5 py-2 text-xs font-semibold text-rose-600 bg-rose-50 border-t border-rose-100 shrink-0"></p>

        <div class="px-5 py-3.5 border-t border-slate-100 bg-white flex items-center justify-between gap-2 shrink-0">
            <span id="chat-forward-count" class="text-xs font-bold text-slate-600">0 dipilih</span>
            <div class="flex items-center gap-2">
                <button type="button" id="chat-forward-cancel-btn" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors">
                    Batal
                </button>
                <button type="button" id="chat-forward-submit-btn" disabled class="px-4 py-2 rounded-xl bg-[#144842] hover:bg-[#0F3632] disabled:opacity-50 text-white text-xs font-bold shadow-sm inline-flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-share text-[11px]"></i>
                    <span id="chat-forward-submit-label">Teruskan</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Pesan ala WhatsApp (Hapus untuk Semua / Hapus untuk Saya) -->
<div id="chat-delete-modal" class="hidden fixed inset-0 z-[65] flex items-center justify-center p-4 bg-slate-900/60" role="dialog" aria-modal="true" aria-labelledby="chat-delete-modal-title">
    <div class="w-full max-w-sm rounded-3xl bg-white border border-slate-200 shadow-2xl p-5 sm:p-6 space-y-4">
        <div class="flex items-start gap-3">
            <span class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-trash-can text-sm"></i>
            </span>
            <div>
                <h3 id="chat-delete-modal-title" class="text-sm sm:text-base font-extrabold text-slate-900">Hapus Pesan?</h3>
                <p id="chat-delete-modal-desc" class="text-xs text-slate-600 mt-1 leading-relaxed">Pilih apakah ingin menghapus untuk semua orang atau hanya untuk tampilan Anda.</p>
            </div>
        </div>

        <div id="chat-delete-preview" class="p-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-700 line-clamp-3 break-words"></div>
        <p id="chat-delete-error" class="hidden text-xs font-semibold text-rose-600"></p>

        <div class="flex flex-col gap-2">
            <button type="button" id="chat-delete-everyone-btn" class="hidden w-full px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-60 text-white text-xs sm:text-sm font-bold shadow-sm transition-colors">
                Hapus untuk Semua Orang
            </button>
            <button type="button" id="chat-delete-me-btn" class="w-full px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 disabled:opacity-60 text-rose-700 text-xs sm:text-sm font-bold transition-colors">
                Hapus untuk Saya
            </button>
            <button type="button" id="chat-delete-cancel-btn" class="w-full px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-bold transition-colors">
                Batal
            </button>
        </div>
    </div>
</div>

<!-- Modal Info Kontak ala WhatsApp -->
<div id="chat-contact-info-modal" class="hidden fixed inset-0 z-[65] flex items-center justify-center p-4 bg-slate-900/65" role="dialog" aria-modal="true" aria-labelledby="chat-contact-info-title">
    <div class="w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[88dvh]">
        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <h3 id="chat-contact-info-title" class="text-sm sm:text-base font-extrabold text-slate-900">Info Kontak</h3>
            <button type="button" id="chat-contact-info-close" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto p-5 space-y-4 custom-scroll">
            <div class="text-center space-y-2.5">
                <div class="w-20 h-20 mx-auto rounded-full overflow-hidden {{ $counterpart->isPengepul() ? 'bg-[#144842] text-accent' : 'bg-emerald-100 text-primary' }} flex items-center justify-center text-2xl font-extrabold ring-4 ring-emerald-50 shadow-sm">
                    @if($counterpart->avatarUrl())
                        <img src="{{ $counterpart->avatarUrl() }}" alt="Foto {{ $counterpart->displayName() }}" class="w-full h-full object-cover">
                    @elseif($counterpart->isPengepul())
                        <i class="fa-solid fa-store"></i>
                    @else
                        {{ strtoupper(substr($counterpart->displayName(), 0, 1)) }}
                    @endif
                </div>
                <div>
                    <h4 class="text-base font-extrabold text-slate-900">{{ $counterpart->displayName() }}</h4>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $counterpart->isPengepul() ? 'Pengepul Getah Karet' : 'Petani Karet' }}
                        &bull; <span id="chat-live-status" class="text-emerald-700 font-bold">Terhubung</span>
                    </p>
                </div>
            </div>

            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500 font-semibold">Wilayah</span>
                    <span class="font-bold text-slate-900">{{ $counterpart->kabupaten ?: 'Belum diisi' }}</span>
                </div>
                @if($counterpart->isPengepul())
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Pemilik</span>
                        <span class="font-bold text-slate-900">{{ $counterpart->nama_lengkap }}</span>
                    </div>
                    @if($counterpart->harga_beli_per_kg)
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500 font-semibold">Harga Beli</span>
                            <span class="font-extrabold text-primary">Rp {{ number_format($counterpart->harga_beli_per_kg, 0, ',', '.') }}/Kg</span>
                        </div>
                    @endif
                    @if($counterpart->alamat_lapak)
                        <div class="pt-1.5 border-t border-slate-200/70">
                            <span class="text-slate-500 font-semibold block">Alamat Lapak</span>
                            <span class="font-semibold text-slate-800">{{ $counterpart->alamat_lapak }}</span>
                        </div>
                    @endif
                @else
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500 font-semibold">Privasi Kontak</span>
                        <span class="font-bold text-slate-900">{{ ($counterpart->privacy_profil_privat ?? true) ? 'Kontak Privat' : 'Terbuka' }}</span>
                    </div>
                    @if(! ($counterpart->privacy_profil_privat ?? true) && $counterpart->luas_lahan)
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-slate-500 font-semibold">Luas Kebun</span>
                            <span class="font-bold text-slate-900">{{ number_format((float) $counterpart->luas_lahan, 1) }} Ha</span>
                        </div>
                    @endif
                @endif
            </div>

            <button type="button" id="chat-contact-info-e2ee-btn"
                    class="w-full p-3.5 rounded-2xl bg-emerald-50/90 hover:bg-emerald-100/80 border border-emerald-200 text-left flex items-center justify-between gap-3 transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 rounded-xl bg-white text-primary border border-emerald-200 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-emerald-950">Enkripsi End-to-End</p>
                        <p class="text-[11px] text-emerald-800/90 truncate">Ketuk untuk verifikasi kode keamanan &amp; PIN</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-xs text-primary shrink-0"></i>
            </button>

            <div class="space-y-2">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Foto dalam Obrolan Ini</p>
                <div id="chat-contact-info-media" class="grid grid-cols-4 gap-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tema Obrolan ala WhatsApp -->
<div id="chat-theme-modal" class="hidden fixed inset-0 z-[65] flex items-center justify-center p-4 bg-slate-900/65" role="dialog" aria-modal="true" aria-labelledby="chat-theme-title">
    <div class="w-full max-w-sm rounded-3xl bg-white border border-slate-200 shadow-2xl p-5 space-y-4">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h3 id="chat-theme-title" class="text-sm sm:text-base font-extrabold text-slate-900">Tema Obrolan</h3>
                <p class="text-[11px] text-slate-500">Pilih warna latar belakang ruang chat Anda</p>
            </div>
            <button type="button" id="chat-theme-close" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>
        <div class="grid grid-cols-2 gap-2.5">
            <button type="button" data-chat-theme-opt="default" class="p-3 rounded-2xl border border-slate-200 hover:border-primary text-left flex items-center gap-2.5 transition-colors">
                <span class="w-7 h-7 rounded-full bg-[#F4F8F7] border border-slate-300 shrink-0"></span>
                <span class="text-xs font-bold text-slate-800">Default</span>
            </button>
            <button type="button" data-chat-theme-opt="sage" class="p-3 rounded-2xl border border-slate-200 hover:border-primary text-left flex items-center gap-2.5 transition-colors">
                <span class="w-7 h-7 rounded-full bg-[#E5F2EE] border border-emerald-300 shrink-0"></span>
                <span class="text-xs font-bold text-slate-800">Hijau Daun</span>
            </button>
            <button type="button" data-chat-theme-opt="warm" class="p-3 rounded-2xl border border-slate-200 hover:border-primary text-left flex items-center gap-2.5 transition-colors">
                <span class="w-7 h-7 rounded-full bg-[#F5EFE6] border border-amber-300 shrink-0"></span>
                <span class="text-xs font-bold text-slate-800">Krem WA</span>
            </button>
            <button type="button" data-chat-theme-opt="sky" class="p-3 rounded-2xl border border-slate-200 hover:border-primary text-left flex items-center gap-2.5 transition-colors">
                <span class="w-7 h-7 rounded-full bg-[#EAF3FA] border border-sky-300 shrink-0"></span>
                <span class="text-xs font-bold text-slate-800">Biru Sejuk</span>
            </button>
            <button type="button" data-chat-theme-opt="dark" class="col-span-2 p-3 rounded-2xl border border-slate-200 hover:border-primary text-left flex items-center gap-2.5 transition-colors">
                <span class="w-7 h-7 rounded-full bg-[#0F1E1C] border border-emerald-700 shrink-0"></span>
                <span class="text-xs font-bold text-slate-800">Mode Gelap (Dark Chat)</span>
            </button>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Bersihkan / Hapus Obrolan -->
<div id="chat-clear-modal" class="hidden fixed inset-0 z-[65] flex items-center justify-center p-4 bg-slate-900/65" role="dialog" aria-modal="true" aria-labelledby="chat-clear-title">
    <div class="w-full max-w-sm rounded-3xl bg-white border border-slate-200 shadow-2xl p-5 sm:p-6 space-y-4">
        <div class="flex items-start gap-3">
            <span class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-trash-can text-sm"></i>
            </span>
            <div>
                <h3 id="chat-clear-title" class="text-sm sm:text-base font-extrabold text-slate-900">Bersihkan Obrolan?</h3>
                <p id="chat-clear-desc" class="text-xs text-slate-600 mt-1 leading-relaxed">Seluruh isi obrolan ini akan dibersihkan hanya dari tampilan Anda. Lawan bicara tetap dapat melihat riwayat pesannya.</p>
            </div>
        </div>
        <p id="chat-clear-error" class="hidden text-xs font-semibold text-rose-600"></p>
        <div class="flex items-center justify-end gap-2">
            <button type="button" id="chat-clear-cancel-btn" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors">
                Batal
            </button>
            <button type="button" id="chat-clear-confirm-btn" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-60 text-white text-xs font-bold shadow-sm transition-colors">
                Bersihkan
            </button>
        </div>
    </div>
</div>

<!-- Modal Info Keamanan & Cadangan Kunci E2EE -->
<div id="chat-e2ee-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60" role="dialog" aria-modal="true" aria-labelledby="chat-e2ee-modal-title">
    <div class="w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl p-5 sm:p-6 space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-10 h-10 rounded-xl bg-emerald-50 text-primary border border-emerald-200 flex items-center justify-center">
                    <i class="fa-solid fa-shield-halved text-base"></i>
                </span>
                <div>
                    <h3 id="chat-e2ee-modal-title" class="text-sm sm:text-base font-extrabold text-slate-900">Enkripsi End-to-End (E2EE)</h3>
                    <p class="text-xs text-slate-600">ECDH P-256 &bull; HKDF-SHA256 &bull; AES-256-GCM</p>
                </div>
            </div>
            <button type="button" id="chat-e2ee-close-btn" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-colors" aria-label="Tutup">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div id="chat-e2ee-modal-status" class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 leading-relaxed">
            Memeriksa status kunci enkripsi...
        </div>

        <div id="chat-e2ee-safety-wrap" class="hidden p-3.5 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-600">Kode Keamanan Percakapan</p>
            <p id="chat-e2ee-safety-code" class="font-mono text-sm font-extrabold tracking-widest text-slate-900 break-words"></p>
            <p class="text-[11px] text-slate-500">Cocokkan kode ini dengan lawan bicara Anda untuk memverifikasi enkripsi ujung-ke-ujung.</p>
        </div>

        <!-- Form Cadangan Kunci Pemulihan dengan PIN (Zero-Knowledge) -->
        <form id="chat-e2ee-backup-form" class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
            <div>
                <h4 class="text-xs sm:text-sm font-extrabold text-slate-900">Cadangan Kunci Lintas Perangkat (PIN)</h4>
                <p id="chat-e2ee-backup-desc" class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
                    Kunci privat Anda disimpan di perangkat ini. Buat <strong>PIN Pemulihan</strong> (min. 6 karakter) agar pesan terenkripsi tetap bisa dibuka jika Anda login di HP/PC lain. Server tidak mengetahui PIN Anda.
                </p>
            </div>
            <div>
                <label for="chat-e2ee-pin" class="block text-xs font-bold text-slate-700 mb-1">PIN Pemulihan E2EE</label>
                <input type="password" id="chat-e2ee-pin" minlength="6" maxlength="64" required
                       placeholder="Minimal 6 angka atau huruf"
                       class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <p id="chat-e2ee-backup-msg" class="hidden text-xs font-semibold"></p>
            <button type="submit" id="chat-e2ee-backup-btn" class="w-full py-2.5 rounded-xl bg-[#144842] hover:bg-[#0F3632] disabled:opacity-60 text-white text-xs sm:text-sm font-bold shadow-xs transition-colors">
                Simpan Cadangan Terenkripsi
            </button>
        </form>
    </div>
</div>

<!-- Modal Pulihkan Kunci Chat E2EE di Perangkat Baru -->
<div id="chat-e2ee-unlock-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60" role="dialog" aria-modal="true" aria-labelledby="chat-e2ee-unlock-title">
    <div class="w-full max-w-sm rounded-3xl bg-white border border-slate-200 shadow-2xl p-5 sm:p-6 space-y-4">
        <div class="flex items-start gap-3">
            <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-key text-sm"></i>
            </span>
            <div>
                <h3 id="chat-e2ee-unlock-title" class="text-sm sm:text-base font-extrabold text-slate-900">Buka Kunci Chat Terenkripsi</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">Masukkan <strong>PIN Pemulihan E2EE</strong> Anda untuk membuka riwayat pesan dan lampiran terenkripsi di perangkat ini.</p>
            </div>
        </div>

        <form id="chat-e2ee-unlock-form" class="space-y-3">
            <div>
                <label for="chat-e2ee-unlock-pin" class="block text-xs font-bold text-slate-700 mb-1">PIN Pemulihan E2EE</label>
                <input type="password" id="chat-e2ee-unlock-pin" minlength="6" maxlength="64" required
                       placeholder="Masukkan PIN Anda"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>
            <p id="chat-e2ee-unlock-error" class="hidden text-xs font-semibold text-rose-600"></p>
            <div class="flex items-center justify-end gap-2">
                <button type="button" id="chat-e2ee-unlock-cancel-btn" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold">
                    Nanti Saja
                </button>
                <button type="submit" id="chat-e2ee-unlock-submit-btn" class="px-4 py-2 rounded-xl bg-[#144842] hover:bg-[#0F3632] text-white text-xs font-bold shadow-xs">
                    Buka Kunci
                </button>
            </div>
        </form>

        <div class="pt-2 border-t border-slate-100 text-center">
            <button type="button" id="chat-e2ee-reset-key-btn" class="text-[11px] font-semibold text-rose-600 hover:underline">
                Lupa PIN? Buat kunci baru (pesan E2EE lama tidak bisa didekripsi)
            </button>
        </div>
    </div>
</div>

<script src="{{ asset('js/sipkaret-e2ee.js') }}?v=1"></script>

<script>
    (function initLiveChat() {
        const currentUserId = {{ (int) $user->id_user }};
        const conversationId = {{ (int) $activeConversation->id_conversation }};
        const sendUrl = @json(route('chat.send', $activeConversation->id_conversation));
        const pollUrl = @json(route('chat.poll', $activeConversation->id_conversation));
        const e2eeSaveKeyUrl = @json(route('chat.e2ee.key'));
        const e2eeBackupUrl = @json(route('chat.e2ee.backup'));
        let counterpartPublicKey = @json($counterpart->e2ee_public_key);
        let serverUserPublicKey = @json($user->e2ee_public_key);
        let serverHasBackup = {{ $user->hasPinE2eeBackup() ? 'true' : 'false' }};
        let serverHasAutoSync = {{ $user->hasAutoSyncE2eeKey() ? 'true' : 'false' }};

        const box = document.getElementById('chat-messages-box');
        const form = document.getElementById('chat-send-form');
        const textarea = document.getElementById('chat-body-input');
        const sendBtn = document.getElementById('chat-send-btn');
        const errEl = document.getElementById('chat-send-error');
        const statusEl = document.getElementById('chat-live-status');

        const e2eeBadge = document.getElementById('chat-e2ee-badge');
        const e2eeBadgeIcon = document.getElementById('chat-e2ee-badge-icon');
        const e2eeBadgeText = document.getElementById('chat-e2ee-badge-text');
        const e2eeBannerText = document.getElementById('chat-e2ee-banner-text');
        const e2eeModal = document.getElementById('chat-e2ee-modal');
        const e2eeModalCloseBtn = document.getElementById('chat-e2ee-close-btn');
        const e2eeModalStatus = document.getElementById('chat-e2ee-modal-status');
        const e2eeSafetyWrap = document.getElementById('chat-e2ee-safety-wrap');
        const e2eeSafetyCode = document.getElementById('chat-e2ee-safety-code');
        const e2eeBackupForm = document.getElementById('chat-e2ee-backup-form');
        const e2eeBackupPin = document.getElementById('chat-e2ee-pin');
        const e2eeBackupMsg = document.getElementById('chat-e2ee-backup-msg');
        const e2eeBackupBtn = document.getElementById('chat-e2ee-backup-btn');
        const e2eeUnlockModal = document.getElementById('chat-e2ee-unlock-modal');
        const e2eeUnlockForm = document.getElementById('chat-e2ee-unlock-form');
        const e2eeUnlockPin = document.getElementById('chat-e2ee-unlock-pin');
        const e2eeUnlockError = document.getElementById('chat-e2ee-unlock-error');
        const e2eeUnlockCancelBtn = document.getElementById('chat-e2ee-unlock-cancel-btn');
        const e2eeResetKeyBtn = document.getElementById('chat-e2ee-reset-key-btn');

        let myPrivateKey = null;
        let myPrivateJwk = null;
        let myPublicJwk = null;
        let sharedKey = null;
        let e2eeNeedsUnlock = false;
        let cachedBackupPayload = null;
        const inboxKeyCache = new Map();

        let lastId = {{ (int) $lastMessageId }};
        let lastDateLabel = @json($lastDateLabel);
        let isPolling = false;
        let isSending = false;

        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        }

        function setE2eeUiState(mode, safetyCode) {
            if (!e2eeBadge || !e2eeBadgeText || !e2eeBadgeIcon) return;
            const baseMenuClass = 'w-full px-4 py-2.5 text-left text-[13px] font-semibold flex items-center justify-between gap-2 transition-colors';
            if (mode === 'active') {
                e2eeBadge.className = baseMenuClass + ' text-slate-800 hover:bg-slate-50';
                e2eeBadgeIcon.className = 'fa-solid fa-lock text-primary w-4 text-center';
                e2eeBadgeText.textContent = 'Enkripsi E2EE (Aktif)';
                if (e2eeBannerText) {
                    e2eeBannerText.innerHTML = 'Pesan, foto, dan file dilindungi <strong>Enkripsi End-to-End</strong>. Server tidak dapat membaca isi obrolan Anda.';
                }
                if (e2eeModalStatus) {
                    e2eeModalStatus.className = 'p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 leading-relaxed';
                    e2eeModalStatus.innerHTML = '<strong>Aktif:</strong> Seluruh pesan teks, editan, foto, dan file dienkripsi langsung di browser Anda sebelum dikirim ke server.' + (serverHasBackup ? ' Cadangan PIN pemulihan sudah aktif.' : ' Disarankan membuat PIN Pemulihan di bawah agar chat dapat dibuka di perangkat lain.');
                }
                if (e2eeSafetyWrap && e2eeSafetyCode && safetyCode) {
                    e2eeSafetyCode.textContent = safetyCode;
                    e2eeSafetyWrap.classList.remove('hidden');
                }
            } else if (mode === 'unlock') {
                e2eeBadge.className = baseMenuClass + ' text-rose-700 bg-rose-50/70 hover:bg-rose-50';
                e2eeBadgeIcon.className = 'fa-solid fa-key text-rose-600 w-4 text-center';
                e2eeBadgeText.textContent = 'Buka Kunci E2EE';
                if (e2eeModalStatus) {
                    e2eeModalStatus.className = 'p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-950 leading-relaxed';
                    e2eeModalStatus.textContent = 'Kunci privat Anda belum ada di perangkat ini. Masukkan PIN Pemulihan E2EE untuk membuka pesan terenkripsi.';
                }
            } else if (mode === 'waiting_peer') {
                e2eeBadge.className = baseMenuClass + ' text-amber-800 hover:bg-amber-50/70';
                e2eeBadgeIcon.className = 'fa-solid fa-shield-halved text-amber-600 w-4 text-center';
                e2eeBadgeText.textContent = 'Menunggu Kunci Lawan';
                if (e2eeBannerText) {
                    e2eeBannerText.innerHTML = 'Kunci E2EE Anda siap. E2EE penuh aktif otomatis begitu <strong>{{ e($counterpart->displayName()) }}</strong> membuka halaman Chat (sementara pesan tetap dienkripsi AES-256 di database).';
                }
                if (e2eeModalStatus) {
                    e2eeModalStatus.className = 'p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-950 leading-relaxed';
                    e2eeModalStatus.textContent = 'Kunci E2EE perangkat Anda sudah aktif. Enkripsi End-to-End penuh akan aktif otomatis begitu lawan bicara membuka halaman Chat sekali saja. Sementara ini pesan tetap terenkripsi AES-256 di database server.';
                }
                if (e2eeSafetyWrap) e2eeSafetyWrap.classList.add('hidden');
            } else {
                e2eeBadge.className = baseMenuClass + ' text-slate-700 hover:bg-slate-50';
                e2eeBadgeIcon.className = 'fa-solid fa-shield text-slate-500 w-4 text-center';
                e2eeBadgeText.textContent = 'Enkripsi Server';
            }
        }

        async function uploadPublicKeyToServer(publicJwk, backupPayload, resetBackup) {
            const payload = Object.assign(
                { public_key: JSON.stringify(publicJwk), reset_backup: Boolean(resetBackup) },
                backupPayload || {}
            );
            const res = await fetch(e2eeSaveKeyUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (!res.ok || !data.ok) {
                throw new Error(data.message || 'Gagal menyimpan kunci E2EE.');
            }
            serverUserPublicKey = data.public_key;
            serverHasBackup = Boolean(data.has_pin_backup);
            serverHasAutoSync = Boolean(data.has_auto_sync);
            return data;
        }

        async function refreshConversationKey(newPeerPubKey) {
            if (typeof newPeerPubKey === 'string' && newPeerPubKey !== '') {
                counterpartPublicKey = newPeerPubKey;
            }
            if (!myPrivateKey || !myPublicJwk) {
                if (e2eeNeedsUnlock) setE2eeUiState('unlock');
                return;
            }
            if (!counterpartPublicKey) {
                sharedKey = null;
                setE2eeUiState('waiting_peer');
                return;
            }
            try {
                sharedKey = await window.SipkaretE2EE.deriveConversationKey(myPrivateKey, counterpartPublicKey, conversationId);
                const code = await window.SipkaretE2EE.computeSafetyCode(myPublicJwk, counterpartPublicKey);
                setE2eeUiState('active', code);
                await decryptAllVisibleMessages();
            } catch (err) {
                sharedKey = null;
                setE2eeUiState('waiting_peer');
            }
        }

        async function renderDecryptedAttachment(row, isMine) {
            const container = row.querySelector('[data-e2ee-attachment]');
            const currentStatus = container ? container.getAttribute('data-decrypted') : '';
            if (!container || currentStatus === '1' || currentStatus === 'loading' || !sharedKey) return;

            const encMeta = row.getAttribute('data-attachment-meta-encrypted') || '';
            const attUrl = row.getAttribute('data-attachment-url') || '';
            if (!attUrl) return;

            container.setAttribute('data-decrypted', 'loading');
            try {
                let meta = { name: 'lampiran', mime: 'application/octet-stream', size: 0, is_image: false };
                if (encMeta && encMeta.startsWith(window.SipkaretE2EE.PREFIX)) {
                    const plainMetaJson = await window.SipkaretE2EE.decryptText(sharedKey, encMeta);
                    meta = Object.assign(meta, JSON.parse(plainMetaJson));
                }

                const res = await fetch(attUrl, { credentials: 'same-origin' });
                if (!res.ok) throw new Error('Lampiran tidak tersedia.');
                const encBuf = await res.arrayBuffer();
                const plainBlob = await window.SipkaretE2EE.decryptFileBytes(sharedKey, encBuf, meta.mime);
                const blobUrl = URL.createObjectURL(plainBlob);
                const sizeLabel = formatFileSizeLabel(meta.size || plainBlob.size || 0);
                row.setAttribute('data-download-url', blobUrl);
                row.setAttribute('data-download-name', meta.name || 'lampiran');

                const isAudioMeta = Boolean(
                    (meta.mime && String(meta.mime).toLowerCase().startsWith('audio/'))
                    || (meta.name && /^(vn-|voice-)/i.test(String(meta.name)))
                );
                container.innerHTML = '';
                if (meta.is_image) {
                    const imgBtn = document.createElement('button');
                    imgBtn.type = 'button';
                    imgBtn.setAttribute('data-action', 'open-image-viewer');
                    imgBtn.setAttribute('data-image-src', blobUrl);
                    imgBtn.setAttribute('data-image-name', meta.name || 'Foto');
                    imgBtn.setAttribute('data-image-size', sizeLabel);
                    imgBtn.title = 'Ketuk untuk melihat foto penuh';
                    imgBtn.className = 'relative inline-block max-w-full overflow-hidden rounded-xl border cursor-zoom-in group text-left align-top focus:outline-none focus:ring-2 focus:ring-primary/50 ' + (isMine
                        ? 'border-white/20 bg-black/15'
                        : 'border-slate-200 bg-slate-100');

                    const imgEl = document.createElement('img');
                    imgEl.src = blobUrl;
                    imgEl.alt = meta.name || 'Foto terenkripsi';
                    imgEl.className = 'block max-h-72 max-w-[235px] sm:max-w-[290px] w-auto h-auto rounded-xl object-contain group-hover:opacity-95 transition-opacity';
                    imgEl.addEventListener('load', () => scrollToBottom(false));
                    imgBtn.appendChild(imgEl);

                    const zoomHint = document.createElement('span');
                    zoomHint.className = 'pointer-events-none absolute bottom-2 right-2 w-7 h-7 rounded-full bg-black/55 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity';
                    zoomHint.innerHTML = '<i class="fa-solid fa-magnifying-glass-plus text-xs"></i>';
                    imgBtn.appendChild(zoomHint);
                    container.appendChild(imgBtn);

                    const imgCap = document.createElement('div');
                    imgCap.className = 'mt-1 max-w-[235px] sm:max-w-[290px] flex items-center justify-between gap-2 text-[11px] ' + (isMine ? 'text-emerald-100' : 'text-slate-600');
                    const nameSpan = document.createElement('span');
                    nameSpan.className = 'truncate';
                    nameSpan.textContent = meta.name || 'Foto';
                    const sizeSpan = document.createElement('span');
                    sizeSpan.className = 'shrink-0';
                    sizeSpan.textContent = sizeLabel;
                    imgCap.appendChild(nameSpan);
                    imgCap.appendChild(sizeSpan);
                    container.appendChild(imgCap);
                    refreshReplyThumbnailsForMessage(row.getAttribute('data-message-id'), blobUrl);
                } else if (isAudioMeta) {
                    container.appendChild(buildWhatsAppVnPlayer(blobUrl, isMine, meta.name || 'pesan-suara.webm'));
                } else {
                    const fileLink = document.createElement('a');
                    fileLink.href = blobUrl;
                    fileLink.download = meta.name || 'lampiran';
                    fileLink.className = 'flex items-center gap-2.5 p-2.5 rounded-xl border transition-colors ' + (isMine
                        ? 'bg-white/10 hover:bg-white/15 border-white/20 text-white'
                        : 'bg-slate-50 hover:bg-emerald-50 border-slate-200 text-slate-900');

                    const iconWrap = document.createElement('span');
                    iconWrap.className = 'w-9 h-9 rounded-lg flex items-center justify-center shrink-0 ' + (isMine
                        ? 'bg-white/15 text-[#D9EF1A]'
                        : 'bg-emerald-100 text-primary');
                    const fileIcon = document.createElement('i');
                    fileIcon.className = 'fa-solid fa-file-shield text-sm';
                    iconWrap.appendChild(fileIcon);

                    const infoWrap = document.createElement('span');
                    infoWrap.className = 'min-w-0 flex-1';
                    const fileTitle = document.createElement('span');
                    fileTitle.className = 'block text-xs font-bold truncate';
                    fileTitle.textContent = meta.name || 'Lampiran';
                    const fileMeta = document.createElement('span');
                    fileMeta.className = 'block text-[11px] ' + (isMine ? 'text-emerald-100' : 'text-slate-600');
                    fileMeta.textContent = sizeLabel + ' · Terenkripsi E2EE · Ketuk untuk unduh';
                    infoWrap.appendChild(fileTitle);
                    infoWrap.appendChild(fileMeta);

                    const dlIcon = document.createElement('i');
                    dlIcon.className = 'fa-solid fa-download text-xs shrink-0 ' + (isMine ? 'text-emerald-100' : 'text-primary');

                    fileLink.appendChild(iconWrap);
                    fileLink.appendChild(infoWrap);
                    fileLink.appendChild(dlIcon);
                    container.appendChild(fileLink);
                }
                container.setAttribute('data-decrypted', '1');
            } catch (err) {
                container.setAttribute('data-decrypted', 'err');
                container.innerHTML = '';
                const errBox = document.createElement('div');
                errBox.className = 'flex items-center justify-between gap-2 p-2.5 rounded-xl border border-amber-300/60 bg-amber-50/20 text-xs';
                errBox.innerHTML = '<span class="flex items-center gap-2 min-w-0"><i class="fa-solid fa-lock shrink-0"></i><span>Lampiran ini dienkripsi dengan kunci perangkat lama dan tidak dapat dibuka.</span></span>';
                const retryBtn = document.createElement('button');
                retryBtn.type = 'button';
                retryBtn.className = 'px-2 py-1 rounded-lg bg-white/80 hover:bg-white text-slate-800 border border-slate-300 text-[11px] font-bold shrink-0';
                retryBtn.textContent = 'Coba lagi';
                retryBtn.addEventListener('click', function(ev) {
                    ev.stopPropagation();
                    container.removeAttribute('data-decrypted');
                    renderDecryptedAttachment(row, isMine);
                });
                errBox.appendChild(retryBtn);
                container.appendChild(errBox);
            }
        }

        async function decryptRowInPlace(row) {
            if (!row || row.getAttribute('data-is-e2ee') !== '1') return;
            const bubble = row.firstElementChild;
            if (!bubble) return;
            const isMine = Number(row.getAttribute('data-sender-id')) === currentUserId;
            const cipherBody = row.getAttribute('data-cipher-body') || '';
            const bodyEl = bubble.querySelector('[data-message-body]');

            if (!sharedKey) {
                if (bodyEl && cipherBody) {
                    bodyEl.textContent = e2eeNeedsUnlock
                        ? '🔑 Masukkan PIN Pemulihan E2EE untuk membaca pesan ini.'
                        : '🔒 Pesan terenkripsi E2EE (menunggu kunci).';
                    bodyEl.classList.add('italic', 'opacity-80');
                }
                const attContainer = row.querySelector('[data-e2ee-attachment]');
                if (attContainer && attContainer.getAttribute('data-decrypted') !== '1') {
                    const attSpan = attContainer.querySelector('span');
                    if (attSpan) {
                        attSpan.textContent = e2eeNeedsUnlock
                            ? 'Masukkan PIN Pemulihan E2EE untuk membuka lampiran.'
                            : 'Lampiran terenkripsi E2EE (menunggu kunci).';
                    }
                }
                return;
            }

            if (cipherBody && cipherBody.startsWith(window.SipkaretE2EE.PREFIX)) {
                try {
                    const plain = await window.SipkaretE2EE.decryptText(sharedKey, cipherBody);
                    row.setAttribute('data-decrypted-cipher', cipherBody);
                    applyBodyAndReplyToRow(row, plain, isMine);
                } catch (err) {
                    row.removeAttribute('data-decrypted-cipher');
                    if (bodyEl) {
                        bodyEl.textContent = '🔒 Pesan ini dienkripsi dengan kunci E2EE berbeda.';
                        bodyEl.classList.add('italic', 'opacity-80');
                    }
                }
            }

            if (row.getAttribute('data-is-deleted-all') === '1') {
                return;
            }

            if (row.getAttribute('data-has-attachment') === '1' && row.getAttribute('data-is-view-once') !== '1') {
                await renderDecryptedAttachment(row, isMine);
            }
        }

        async function decryptAllVisibleMessages() {
            if (!box) return;
            const rows = Array.from(box.querySelectorAll('[data-message-id][data-is-e2ee="1"]'));
            for (const row of rows) {
                await decryptRowInPlace(row);
            }
        }

        async function getInboxConversationKey(convId, peerPubKey) {
            if (!myPrivateKey || !peerPubKey || !window.SipkaretE2EE) return null;
            if (Number(convId) === conversationId && sharedKey && peerPubKey === counterpartPublicKey) {
                return sharedKey;
            }
            const cacheKey = String(convId) + '|' + String(peerPubKey);
            if (inboxKeyCache.has(cacheKey)) {
                return inboxKeyCache.get(cacheKey);
            }
            try {
                const derived = await window.SipkaretE2EE.deriveConversationKey(myPrivateKey, peerPubKey, convId);
                inboxKeyCache.set(cacheKey, derived);
                return derived;
            } catch (err) {
                return null;
            }
        }

        async function decryptInboxPreview(convId, peerPubKey, lastCipher, hasAttachment, previewEl) {
            if (!previewEl) return;
            if (!lastCipher || !String(lastCipher).startsWith(window.SipkaretE2EE?.PREFIX || 'e2ee:v1:')) {
                if (hasAttachment) {
                    previewEl.textContent = '🔒 Lampiran terenkripsi';
                }
                return;
            }
            const key = await getInboxConversationKey(convId, peerPubKey);
            if (!key) return;
            try {
                const rawPlain = await window.SipkaretE2EE.decryptText(key, lastCipher);
                const parsed = parseReplyEnvelope(rawPlain);
                const plain = (parsed.text || '').replace(/\s+/g, ' ').trim();
                if (plain !== '') {
                    previewEl.textContent = plain.length > 56 ? plain.slice(0, 53) + '...' : plain;
                } else if (hasAttachment) {
                    previewEl.textContent = '🔒 Lampiran terenkripsi';
                }
            } catch (err) {
                // Biarkan label aman default dari server
            }
        }

        async function decryptAllInboxPreviews() {
            if (!myPrivateKey || !window.SipkaretE2EE) return;
            const items = Array.from(document.querySelectorAll('[data-conversation-item][data-conv-last-e2ee="1"]'));
            for (const item of items) {
                const convId = Number(item.getAttribute('data-conversation-item'));
                const peerKey = item.getAttribute('data-conv-peer-key') || '';
                const cipher = item.getAttribute('data-conv-last-cipher') || '';
                const hasAtt = item.getAttribute('data-conv-last-has-attachment') === '1';
                const previewEl = item.querySelector('[data-conv-preview]');
                await decryptInboxPreview(convId, peerKey, cipher, hasAtt, previewEl);
            }
        }

        async function bootstrapE2EE() {
            if (!window.SipkaretE2EE || !window.SipkaretE2EE.isSupported()) {
                setE2eeUiState('unsupported');
                return;
            }
            try {
                const localRecord = await window.SipkaretE2EE.getStoredKeyRecord(currentUserId);
                const serverFp = serverUserPublicKey ? window.SipkaretE2EE.publicKeyFingerprintInput(serverUserPublicKey) : null;
                const localFp = localRecord?.publicJwk ? window.SipkaretE2EE.publicKeyFingerprintInput(localRecord.publicJwk) : null;

                if (localRecord && localRecord.privateJwk && localRecord.publicJwk && (!serverFp || serverFp === localFp)) {
                    myPrivateJwk = localRecord.privateJwk;
                    myPublicJwk = localRecord.publicJwk;
                    myPrivateKey = await window.SipkaretE2EE.importPrivateKey(myPrivateJwk);
                    if (!serverFp || (!serverHasBackup && !serverHasAutoSync)) {
                        await uploadPublicKeyToServer(myPublicJwk, { auto_private_key: JSON.stringify(myPrivateJwk) });
                    }
                    await refreshConversationKey(counterpartPublicKey);
                    await decryptAllInboxPreviews();
                    return;
                }

                // Sinkronisasi otomatis lintas perangkat (HP / Laptop / PWA) agar kunci tidak berubah dan chat tidak rusak
                if (serverHasAutoSync) {
                    const syncRes = await fetch(e2eeBackupUrl, { headers: { 'Accept': 'application/json' } });
                    const syncData = await syncRes.json();
                    if (syncRes.ok && syncData.ok && syncData.is_auto_sync && syncData.auto_private_key) {
                        const syncedPrivateJwk = JSON.parse(syncData.auto_private_key);
                        const syncedPublicJwk = syncData.public_key
                            ? JSON.parse(syncData.public_key)
                            : { kty: syncedPrivateJwk.kty, crv: syncedPrivateJwk.crv, x: syncedPrivateJwk.x, y: syncedPrivateJwk.y, ext: true };
                        await window.SipkaretE2EE.saveStoredKeyRecord(currentUserId, syncedPublicJwk, syncedPrivateJwk);
                        myPrivateJwk = syncedPrivateJwk;
                        myPublicJwk = syncedPublicJwk;
                        myPrivateKey = await window.SipkaretE2EE.importPrivateKey(syncedPrivateJwk);
                        await refreshConversationKey(counterpartPublicKey);
                        await decryptAllInboxPreviews();
                        return;
                    }
                }

                if (serverHasBackup) {
                    e2eeNeedsUnlock = true;
                    setE2eeUiState('unlock');
                    const backupRes = await fetch(e2eeBackupUrl, { headers: { 'Accept': 'application/json' } });
                    const backupData = await backupRes.json();
                    if (backupRes.ok && backupData.ok && backupData.has_backup) {
                        cachedBackupPayload = backupData;
                        if (e2eeUnlockModal) e2eeUnlockModal.classList.remove('hidden');
                    }
                    await decryptAllVisibleMessages();
                    return;
                }

                // Belum punya kunci lokal maupun cadangan server: buat kunci ECDH P-256 otomatis & sinkronkan lintas perangkat
                const fresh = await window.SipkaretE2EE.generateKeyPair();
                await window.SipkaretE2EE.saveStoredKeyRecord(currentUserId, fresh.publicJwk, fresh.privateJwk);
                myPrivateJwk = fresh.privateJwk;
                myPublicJwk = fresh.publicJwk;
                myPrivateKey = fresh.privateKey;
                await uploadPublicKeyToServer(myPublicJwk, { auto_private_key: JSON.stringify(myPrivateJwk) });
                await refreshConversationKey(counterpartPublicKey);
                await decryptAllInboxPreviews();
            } catch (err) {
                setE2eeUiState('unsupported');
            }
        }

        function scrollToBottom(force) {
            if (!box) return;
            const nearBottom = (box.scrollHeight - box.scrollTop - box.clientHeight) < 120;
            if (force || nearBottom) {
                box.scrollTop = box.scrollHeight;
            }
        }

        let activeVnAudio = null;
        let activeReply = null;
        const reactionsStorageKey = 'sipkaret_chat_reactions_' + conversationId;
        const FWD_REGEX = /^\[\[fwd\]\]\r?\n?/;
        const REPLY_REGEX = /^\[\[reply:(\d+)\|([^\]|]*)\|([^\]]*)\]\]\r?\n?/;

        function parseReplyEnvelope(rawText) {
            let str = String(rawText || '');
            let isForwarded = false;
            let prefix = '';

            const fwdMatch = str.match(FWD_REGEX);
            if (fwdMatch) {
                isForwarded = true;
                prefix += fwdMatch[0];
                str = str.slice(fwdMatch[0].length);
            }

            const m = str.match(REPLY_REGEX);
            if (!m) {
                return { isForwarded: isForwarded, replyId: null, replySender: '', replySnippet: '', prefix: prefix, text: str };
            }
            return {
                isForwarded: isForwarded,
                replyId: m[1],
                replySender: m[2] || 'Pengguna',
                replySnippet: m[3] || 'Pesan',
                prefix: prefix + m[0],
                text: str.slice(m[0].length),
            };
        }

        function sanitizeReplyField(str, maxLen) {
            return String(str || '')
                .replace(/[\r\n|\[\]]+/g, ' ')
                .replace(/\s+/g, ' ')
                .trim()
                .slice(0, maxLen);
        }

        function buildReplyPrefix(replyObj) {
            if (!replyObj || !replyObj.id) return '';
            const safeSender = sanitizeReplyField(replyObj.sender || 'Pengguna', 40) || 'Pengguna';
            const safeSnippet = sanitizeReplyField(replyObj.snippet || 'Pesan', 90) || 'Pesan';
            return '[[reply:' + String(replyObj.id) + '|' + safeSender + '|' + safeSnippet + ']]\n';
        }

        function jumpToQuotedMessage(targetId) {
            if (!box || !targetId) return;
            const targetRow = box.querySelector('[data-message-id="' + targetId + '"]');
            if (!targetRow) return;
            targetRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
            const targetBubble = targetRow.querySelector('[data-chat-bubble]');
            if (targetBubble) {
                targetBubble.classList.add('ring-2', 'ring-accent', 'ring-offset-2');
                setTimeout(function() {
                    targetBubble.classList.remove('ring-2', 'ring-accent', 'ring-offset-2');
                }, 1400);
            }
        }

        function refreshReplyThumbnailsForMessage(msgId, imgSrc) {
            if (!box || !msgId || !imgSrc) return;
            box.querySelectorAll('[data-action="jump-reply"][data-reply-target="' + msgId + '"]').forEach(function(card) {
                let thumb = card.querySelector('img[data-reply-card-thumb]');
                if (!thumb) {
                    thumb = document.createElement('img');
                    thumb.setAttribute('data-reply-card-thumb', '1');
                    thumb.alt = 'Foto';
                    thumb.className = 'w-11 h-11 object-cover shrink-0 rounded-r-lg';
                    card.appendChild(thumb);
                }
                thumb.src = imgSrc;
            });
        }

        const CHAT_URL_REGEX = /(?:https?:\/\/|www\.)[^\s<>"'`]+/gi;

        function renderLinkifiedText(container, text, isMine) {
            if (!container) return;
            container.textContent = '';
            const str = String(text || '');
            if (str === '') return;

            CHAT_URL_REGEX.lastIndex = 0;
            let lastIdx = 0;
            let match;

            while ((match = CHAT_URL_REGEX.exec(str)) !== null) {
                const start = match.index;
                let rawUrl = match[0];

                // Pisahkan tanda baca penutup kalimat agar tidak ikut masuk ke URL
                let trailing = '';
                while (rawUrl.length > 0 && /[.,!?;:)\]]$/.test(rawUrl)) {
                    const lastChar = rawUrl.slice(-1);
                    if (lastChar === ')' && (rawUrl.match(/\(/g) || []).length >= (rawUrl.match(/\)/g) || []).length) {
                        break;
                    }
                    trailing = lastChar + trailing;
                    rawUrl = rawUrl.slice(0, -1);
                }

                if (start > lastIdx) {
                    container.appendChild(document.createTextNode(str.slice(lastIdx, start)));
                }

                const candidateHref = /^https?:\/\//i.test(rawUrl) ? rawUrl : ('https://' + rawUrl);
                let parsedUrl = null;
                try {
                    const u = new URL(candidateHref);
                    if (u.protocol === 'http:' || u.protocol === 'https:') {
                        parsedUrl = u;
                    }
                } catch (e) {
                    parsedUrl = null;
                }

                if (parsedUrl) {
                    const link = document.createElement('a');
                    link.href = parsedUrl.href;
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                    link.className = isMine
                        ? 'text-[#D9EF1A] underline decoration-[#D9EF1A]/75 hover:text-white break-all font-medium'
                        : 'text-sky-700 underline decoration-sky-500/75 hover:text-sky-900 break-all font-medium';
                    link.textContent = rawUrl;
                    container.appendChild(link);
                } else {
                    container.appendChild(document.createTextNode(rawUrl));
                }

                if (trailing) {
                    container.appendChild(document.createTextNode(trailing));
                }

                lastIdx = start + match[0].length;
            }

            if (lastIdx < str.length) {
                container.appendChild(document.createTextNode(str.slice(lastIdx)));
            }
        }

        function applyBodyAndReplyToRow(row, rawText, isMine) {
            if (!row) return;
            const parsed = parseReplyEnvelope(rawText);
            row.setAttribute('data-message-body', parsed.text);
            row.setAttribute('data-reply-prefix', parsed.prefix);

            const fwdSlot = row.querySelector('[data-forwarded-slot]');
            if (fwdSlot) {
                fwdSlot.innerHTML = '';
                if (parsed.isForwarded) {
                    const fwdBadge = document.createElement('div');
                    fwdBadge.className = 'mb-1 inline-flex items-center gap-1.5 text-[11px] italic font-semibold ' + (isMine ? 'text-emerald-200/90' : 'text-slate-500');
                    fwdBadge.innerHTML = '<i class="fa-solid fa-share text-[10px]"></i><span>Diteruskan</span>';
                    fwdSlot.appendChild(fwdBadge);
                }
            }

            const quoteSlot = row.querySelector('[data-reply-quote-slot]');
            if (quoteSlot) {
                quoteSlot.innerHTML = '';
                if (parsed.replyId) {
                    const card = document.createElement('button');
                    card.type = 'button';
                    card.setAttribute('data-action', 'jump-reply');
                    card.setAttribute('data-reply-target', parsed.replyId);
                    card.className = 'w-full text-left mb-2 rounded-xl border-l-[3px] transition-opacity hover:opacity-90 flex items-stretch justify-between gap-2 overflow-hidden ' + (isMine
                        ? 'bg-black/20 border-[#D9EF1A] text-emerald-50'
                        : 'bg-slate-100/95 border-primary text-slate-700');

                    const textWrap = document.createElement('span');
                    textWrap.className = 'px-2.5 py-1.5 min-w-0 flex-1 block';

                    const senderEl = document.createElement('span');
                    senderEl.className = 'block text-[11px] font-extrabold truncate ' + (isMine ? 'text-[#D9EF1A]' : 'text-primary');
                    senderEl.textContent = parsed.replySender;

                    const snippetEl = document.createElement('span');
                    snippetEl.className = 'block text-[11px] line-clamp-2 leading-snug opacity-90 mt-0.5 break-words';
                    snippetEl.textContent = parsed.replySnippet;

                    textWrap.appendChild(senderEl);
                    textWrap.appendChild(snippetEl);
                    card.appendChild(textWrap);

                    // Jika pesan yang dibalas memiliki foto, tampilkan thumbnail persegi di sisi kanan (persis WhatsApp)
                    const origRow = box ? box.querySelector('[data-message-id="' + parsed.replyId + '"]') : null;
                    const origImg = origRow ? origRow.querySelector('img:not([data-reply-card-thumb])') : null;
                    if (origImg && origImg.src) {
                        const thumb = document.createElement('img');
                        thumb.setAttribute('data-reply-card-thumb', '1');
                        thumb.src = origImg.src;
                        thumb.alt = 'Foto';
                        thumb.className = 'w-11 h-11 object-cover shrink-0 self-center';
                        card.appendChild(thumb);
                    }

                    quoteSlot.appendChild(card);
                }
            }

            const bodyEl = row.querySelector('[data-message-body]');
            if (bodyEl) {
                if (parsed.text !== '') {
                    renderLinkifiedText(bodyEl, parsed.text, isMine);
                    bodyEl.classList.remove('italic', 'opacity-80', 'hidden');
                } else {
                    bodyEl.textContent = '';
                    bodyEl.classList.add('hidden');
                }
            }
        }

        function loadStoredReactions() {
            try {
                return JSON.parse(localStorage.getItem(reactionsStorageKey) || '{}') || {};
            } catch (err) {
                return {};
            }
        }

        function saveStoredReactions(map) {
            try {
                localStorage.setItem(reactionsStorageKey, JSON.stringify(map));
            } catch (err) {}
        }

        function applyReactionToRow(row, emoji) {
            if (!row) return;
            const pill = row.querySelector('[data-reaction-pill]');
            if (!pill) return;
            if (emoji) {
                pill.textContent = emoji;
                pill.classList.remove('hidden');
            } else {
                pill.textContent = '';
                pill.classList.add('hidden');
            }
        }

        function toggleReactionOnRow(row, emoji) {
            if (!row) return;
            const msgId = String(row.getAttribute('data-message-id') || '');
            if (!msgId) return;
            const map = loadStoredReactions();
            const next = map[msgId] === emoji ? '' : emoji;
            if (next) {
                map[msgId] = next;
            } else {
                delete map[msgId];
            }
            saveStoredReactions(map);
            applyReactionToRow(row, next);
        }

        function formatVnDuration(seconds) {
            if (!isFinite(seconds) || seconds < 0) return '0:00';
            const total = Math.floor(seconds);
            const m = Math.floor(total / 60);
            const s = String(total % 60).padStart(2, '0');
            return m + ':' + s;
        }

        const myAvatarUrl = @json($user->avatarUrl());
        const counterpartAvatarUrl = @json($counterpart->avatarUrl());

        function buildWhatsAppVnPlayer(srcUrl, isMine, fileName) {
            const wrap = document.createElement('div');
            wrap.setAttribute('data-vn-player', '1');
            wrap.className = 'flex items-center gap-2.5 min-w-[235px] sm:min-w-[270px] py-0.5 select-none';

            const audio = document.createElement('audio');
            audio.preload = 'metadata';
            audio.src = srcUrl;
            audio.className = 'hidden';

            // 1. Avatar pengirim + lencana mikrofon kecil di pojok kanan bawah (seperti WhatsApp)
            const avatarWrap = document.createElement('div');
            avatarWrap.className = 'relative w-10 h-10 shrink-0';
            const avatarCircle = document.createElement('div');
            avatarCircle.className = 'w-10 h-10 rounded-full overflow-hidden flex items-center justify-center text-sm font-bold ' + (isMine
                ? 'bg-[#0C312D] text-sky-300 border border-white/15'
                : 'bg-emerald-100 text-primary border border-emerald-200');
            const avatarSrc = isMine ? myAvatarUrl : counterpartAvatarUrl;
            if (avatarSrc) {
                const avImg = document.createElement('img');
                avImg.src = avatarSrc;
                avImg.alt = 'Foto';
                avImg.className = 'w-full h-full object-cover';
                avatarCircle.appendChild(avImg);
            } else {
                avatarCircle.innerHTML = '<i class="fa-solid fa-user text-base"></i>';
            }
            const micBadge = document.createElement('span');
            micBadge.className = 'absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full flex items-center justify-center text-[9px] ' + (isMine
                ? 'bg-[#144842] text-emerald-300'
                : 'bg-white text-primary shadow-2xs');
            micBadge.innerHTML = '<i class="fa-solid fa-microphone"></i>';
            avatarWrap.appendChild(avatarCircle);
            avatarWrap.appendChild(micBadge);

            // 2. Tombol Play / Pause segitiga bersih ala WhatsApp
            const playBtn = document.createElement('button');
            playBtn.type = 'button';
            playBtn.setAttribute('aria-label', 'Putar pesan suara');
            playBtn.className = 'w-7 h-7 rounded-full flex items-center justify-center shrink-0 transition-transform active:scale-90 ' + (isMine
                ? 'text-white hover:bg-white/10'
                : 'text-slate-700 hover:bg-slate-100');
            playBtn.innerHTML = '<i class="fa-solid fa-play text-base ml-0.5"></i>';

            // 3. Area Gelombang Audio (Waveform) + Titik Playhead + Durasi & Kecepatan
            const middle = document.createElement('div');
            middle.className = 'flex-1 min-w-0 space-y-1';

            const waveWrap = document.createElement('div');
            waveWrap.className = 'relative h-7 flex items-center cursor-pointer';

            const barCount = 30;
            const barsRow = document.createElement('div');
            barsRow.className = 'w-full h-6 flex items-center justify-between gap-[2px]';
            const barEls = [];
            const defaultPattern = [18, 22, 20, 26, 30, 22, 20, 28, 36, 24, 20, 22, 26, 20, 18, 24, 34, 46, 62, 82, 95, 74, 58, 70, 88, 66, 52, 64, 48, 36];

            for (let i = 0; i < barCount; i++) {
                const bar = document.createElement('span');
                bar.className = 'w-[2.5px] rounded-full transition-colors duration-75';
                bar.style.height = Math.max(16, defaultPattern[i % defaultPattern.length]) + '%';
                bar.style.backgroundColor = isMine ? 'rgba(255,255,255,0.32)' : 'rgba(100,116,139,0.32)';
                barsRow.appendChild(bar);
                barEls.push(bar);
            }

            const playheadDot = document.createElement('span');
            playheadDot.className = 'absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-3 h-3 rounded-full shadow-xs pointer-events-none ' + (isMine
                ? 'bg-sky-400'
                : 'bg-[#144842]');
            playheadDot.style.left = '0%';

            waveWrap.appendChild(barsRow);
            waveWrap.appendChild(playheadDot);

            const metaRow = document.createElement('div');
            metaRow.className = 'flex items-center justify-between gap-2 text-[11px] leading-none ' + (isMine ? 'text-emerald-100/85' : 'text-slate-500');

            const timeSpan = document.createElement('span');
            timeSpan.className = 'font-mono font-semibold';
            timeSpan.textContent = '0:00';

            const speedBtn = document.createElement('button');
            speedBtn.type = 'button';
            speedBtn.className = 'px-1.5 py-0.5 rounded-full text-[10px] font-extrabold transition-colors ' + (isMine
                ? 'bg-white/15 hover:bg-white/25 text-white'
                : 'bg-slate-100 hover:bg-slate-200 text-slate-700');
            speedBtn.textContent = '1x';
            speedBtn.title = 'Ubah kecepatan putar';

            const speeds = [1, 1.5, 2];
            let speedIdx = 0;
            speedBtn.addEventListener('click', function(ev) {
                ev.stopPropagation();
                speedIdx = (speedIdx + 1) % speeds.length;
                audio.playbackRate = speeds[speedIdx];
                speedBtn.textContent = speeds[speedIdx] + 'x';
            });

            metaRow.appendChild(timeSpan);
            metaRow.appendChild(speedBtn);
            middle.appendChild(waveWrap);
            middle.appendChild(metaRow);

            // Decode waveform asli dari audio agar tinggi batang mengikuti suara sebenarnya
            (async function decodeRealWaveform() {
                try {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (!AudioCtx) return;
                    const res = await fetch(srcUrl);
                    if (!res.ok) return;
                    const arrBuf = await res.arrayBuffer();
                    const ctx = new AudioCtx();
                    const audioBuf = await ctx.decodeAudioData(arrBuf.slice(0));
                    const channel = audioBuf.getChannelData(0);
                    const step = Math.max(1, Math.floor(channel.length / barCount));
                    const peaks = [];
                    let maxPeak = 0.01;
                    for (let i = 0; i < barCount; i++) {
                        let peak = 0;
                        const start = i * step;
                        const end = Math.min(channel.length, start + step);
                        for (let j = start; j < end; j += 8) {
                            const v = Math.abs(channel[j]);
                            if (v > peak) peak = v;
                        }
                        peaks.push(peak);
                        if (peak > maxPeak) maxPeak = peak;
                    }
                    for (let i = 0; i < barCount; i++) {
                        const pct = Math.round(16 + (peaks[i] / maxPeak) * 84);
                        barEls[i].style.height = Math.min(100, Math.max(16, pct)) + '%';
                    }
                    if (isFinite(audioBuf.duration) && audioBuf.duration > 0) {
                        resolvedDuration = audioBuf.duration;
                        if (audio.paused && (audio.currentTime || 0) === 0) {
                            timeSpan.textContent = formatVnDuration(resolvedDuration);
                        }
                    }
                    ctx.close().catch(function() {});
                } catch (err) {
                    // Tetap gunakan pola waveform bawaan jika decode tidak tersedia
                }
            })();

            let resolvedDuration = 0;
            let rafId = null;
            let resolvingWebmDuration = false;

            function getExactDuration() {
                if (isFinite(audio.duration) && audio.duration > 0) {
                    resolvedDuration = audio.duration;
                    return resolvedDuration;
                }
                if (audio.seekable && audio.seekable.length > 0) {
                    const seekEnd = audio.seekable.end(audio.seekable.length - 1);
                    if (isFinite(seekEnd) && seekEnd > 0) {
                        resolvedDuration = seekEnd;
                        return resolvedDuration;
                    }
                }
                return resolvedDuration;
            }

            function setWaveProgress(pct) {
                const clamped = Math.min(100, Math.max(0, pct));
                playheadDot.style.left = clamped + '%';
                const activeColor = isMine ? '#38bdf8' : '#144842';
                const mutedColor = isMine ? 'rgba(255,255,255,0.32)' : 'rgba(100,116,139,0.32)';
                const activeUntil = Math.round((clamped / 100) * barCount);
                for (let i = 0; i < barCount; i++) {
                    barEls[i].style.backgroundColor = i < activeUntil ? activeColor : mutedColor;
                }
            }

            function syncProgress() {
                if (resolvingWebmDuration) return;
                const dur = getExactDuration();
                const cur = audio.currentTime || 0;
                if (dur > 0) {
                    setWaveProgress((cur / dur) * 100);
                }
                timeSpan.textContent = audio.paused && cur === 0 && dur > 0
                    ? formatVnDuration(dur)
                    : formatVnDuration(cur > 0 ? cur : dur);
            }

            function tickFrame() {
                syncProgress();
                if (!audio.paused && !audio.ended) {
                    rafId = window.requestAnimationFrame(tickFrame);
                } else {
                    rafId = null;
                }
            }

            function stopFrame() {
                if (rafId !== null) {
                    window.cancelAnimationFrame(rafId);
                    rafId = null;
                }
            }

            audio.addEventListener('loadedmetadata', function() {
                if (!isFinite(audio.duration) || audio.duration === Infinity) {
                    resolvingWebmDuration = true;
                    const finishResolve = function() {
                        audio.removeEventListener('timeupdate', finishResolve);
                        audio.removeEventListener('seeked', finishResolve);
                        getExactDuration();
                        audio.currentTime = 0;
                        resolvingWebmDuration = false;
                        setWaveProgress(0);
                        syncProgress();
                    };
                    audio.addEventListener('seeked', finishResolve, { once: true });
                    audio.addEventListener('timeupdate', finishResolve, { once: true });
                    try {
                        audio.currentTime = 1e7;
                    } catch (err) {
                        resolvingWebmDuration = false;
                        syncProgress();
                    }
                } else {
                    syncProgress();
                }
            });
            audio.addEventListener('durationchange', syncProgress);
            audio.addEventListener('timeupdate', syncProgress);
            audio.addEventListener('play', function() {
                playBtn.innerHTML = '<i class="fa-solid fa-pause text-base"></i>';
                stopFrame();
                rafId = window.requestAnimationFrame(tickFrame);
            });
            audio.addEventListener('pause', function() {
                stopFrame();
                playBtn.innerHTML = '<i class="fa-solid fa-play text-base ml-0.5"></i>';
                syncProgress();
            });
            audio.addEventListener('ended', function() {
                stopFrame();
                if (audio.currentTime > resolvedDuration) {
                    resolvedDuration = audio.currentTime;
                }
                setWaveProgress(0);
                audio.currentTime = 0;
                playBtn.innerHTML = '<i class="fa-solid fa-play text-base ml-0.5"></i>';
                syncProgress();
            });

            playBtn.addEventListener('click', function(ev) {
                ev.stopPropagation();
                if (activeVnAudio && activeVnAudio !== audio && !activeVnAudio.paused) {
                    activeVnAudio.pause();
                }
                if (audio.paused) {
                    activeVnAudio = audio;
                    audio.play().catch(function() {});
                } else {
                    audio.pause();
                }
            });

            waveWrap.addEventListener('click', function(ev) {
                ev.stopPropagation();
                const dur = getExactDuration();
                if (dur <= 0) return;
                const rect = waveWrap.getBoundingClientRect();
                const ratio = Math.min(1, Math.max(0, (ev.clientX - rect.left) / rect.width));
                audio.currentTime = ratio * dur;
                setWaveProgress(ratio * 100);
                syncProgress();
            });

            wrap.appendChild(audio);
            wrap.appendChild(avatarWrap);
            wrap.appendChild(playBtn);
            wrap.appendChild(middle);
            return wrap;
        }

        function hydrateStaticVnAndReactions() {
            if (!box) return;
            box.querySelectorAll('[data-vn-player-src]').forEach(function(slot) {
                if (slot.getAttribute('data-vn-ready') === '1') return;
                const src = slot.getAttribute('data-vn-player-src');
                const name = slot.getAttribute('data-vn-name') || 'pesan-suara.webm';
                const isMine = slot.getAttribute('data-vn-mine') === '1';
                if (!src) return;
                slot.innerHTML = '';
                slot.appendChild(buildWhatsAppVnPlayer(src, isMine, name));
                slot.setAttribute('data-vn-ready', '1');
            });

            const stored = loadStoredReactions();
            Object.keys(stored).forEach(function(msgId) {
                const row = box.querySelector('[data-message-id="' + msgId + '"]');
                if (row && stored[msgId]) {
                    applyReactionToRow(row, stored[msgId]);
                }
            });

            // Format kutipan balasan (Reply) & tautan yang dapat diklik untuk pesan non-E2EE yang sudah ter-render dari server
            box.querySelectorAll('[data-message-id][data-is-e2ee="0"]').forEach(function(row) {
                const raw = row.getAttribute('data-message-body') || '';
                if (raw !== '') {
                    const isMine = Number(row.getAttribute('data-sender-id')) === currentUserId;
                    applyBodyAndReplyToRow(row, raw, isMine);
                }
            });
        }

        function formatRupiah(num) {
            return 'Rp ' + Math.round(Number(num)).toLocaleString('id-ID');
        }

        function formatKg(num) {
            return Number(num).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
        }

        function buildViewOnceCard(isMine, isOpened) {
            const wrap = document.createElement('div');
            wrap.className = 'mb-1.5';
            wrap.setAttribute('data-view-once-slot', '1');

            if (isOpened) {
                const boxEl = document.createElement('div');
                boxEl.className = 'inline-flex items-center gap-2 px-3 py-2 rounded-xl border text-xs italic ' + (isMine
                    ? 'bg-white/10 border-white/15 text-emerald-100/80'
                    : 'bg-slate-50 border-slate-200 text-slate-500');
                boxEl.innerHTML = '<span class="w-5 h-5 rounded-full border border-dashed ' + (isMine ? 'border-emerald-200/70' : 'border-slate-400') + ' inline-flex items-center justify-center text-[10px]"><i class="fa-solid fa-check text-[9px]"></i></span><span>Dibuka</span>';
                wrap.appendChild(boxEl);
                return wrap;
            }

            if (isMine) {
                const boxEl = document.createElement('div');
                boxEl.className = 'inline-flex items-center gap-2.5 px-3 py-2 rounded-xl bg-white/10 border border-white/20 text-emerald-50 text-xs font-bold';
                boxEl.innerHTML = '<span class="w-6 h-6 rounded-full border-2 border-dashed border-[#D9EF1A] text-[#D9EF1A] inline-flex items-center justify-center text-[11px] font-black shrink-0">1</span><span>Foto &middot; Sekali lihat</span>';
                wrap.appendChild(boxEl);
                return wrap;
            }

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.setAttribute('data-action', 'open-view-once');
            btn.className = 'inline-flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-primary text-xs font-extrabold transition-colors';
            btn.innerHTML = '<span class="w-6 h-6 rounded-full border-2 border-dashed border-primary text-primary inline-flex items-center justify-center text-[11px] font-black shrink-0">1</span><span class="text-left"><span class="block leading-tight">Foto</span><span class="block text-[10px] font-semibold text-emerald-700/90">Ketuk untuk lihat sekali</span></span>';
            wrap.appendChild(btn);
            return wrap;
        }

        function markRowDeletedForEveryoneInUi(row) {
            if (!row) return;
            const bubble = row.firstElementChild;
            if (!bubble) return;
            const isMine = Number(row.getAttribute('data-sender-id')) === currentUserId;

            row.setAttribute('data-is-deleted-all', '1');
            row.setAttribute('data-is-e2ee', '0');
            row.setAttribute('data-message-body', '');
            row.setAttribute('data-cipher-body', '');
            row.setAttribute('data-has-attachment', '0');
            row.setAttribute('data-is-view-once', '0');
            row.setAttribute('data-is-view-once-opened', '0');
            row.removeAttribute('data-offer-kg');
            row.removeAttribute('data-offer-price');

            const fwdSlot = bubble.querySelector('[data-forwarded-slot]');
            if (fwdSlot) fwdSlot.innerHTML = '';
            const quoteSlot = bubble.querySelector('[data-reply-quote-slot]');
            if (quoteSlot) quoteSlot.innerHTML = '';

            bubble.querySelectorAll('[data-offer-card], [data-e2ee-attachment], [data-plain-attachment], [data-view-once-slot], [data-message-body], [data-deleted-placeholder]').forEach(function(el) {
                el.remove();
            });
            const editedBadge = bubble.querySelector('[data-edited-badge]');
            if (editedBadge) editedBadge.remove();
            const reactionPill = bubble.querySelector('[data-reaction-pill]');
            if (reactionPill) {
                reactionPill.textContent = '';
                reactionPill.classList.add('hidden');
            }

            const placeholder = document.createElement('p');
            placeholder.setAttribute('data-deleted-placeholder', '1');
            placeholder.className = 'text-xs sm:text-sm italic flex items-center gap-1.5 ' + (isMine ? 'text-emerald-100/80' : 'text-slate-500');
            placeholder.innerHTML = '<i class="fa-solid fa-ban text-xs opacity-75"></i><span>' + (isMine ? 'Anda telah menghapus pesan ini' : 'Pesan ini telah dihapus') + '</span>';

            const footerEl = bubble.querySelector('[data-message-footer]');
            if (footerEl) {
                bubble.insertBefore(placeholder, footerEl);
            } else {
                bubble.appendChild(placeholder);
            }
        }

        function markRowViewOnceOpenedInUi(row) {
            if (!row) return;
            const bubble = row.firstElementChild;
            if (!bubble) return;
            const isMine = Number(row.getAttribute('data-sender-id')) === currentUserId;
            row.setAttribute('data-is-view-once-opened', '1');
            row.setAttribute('data-has-attachment', '0');
            row.setAttribute('data-attachment-url', '');
            row.setAttribute('data-download-url', '');

            const oldSlot = bubble.querySelector('[data-view-once-slot]');
            const freshSlot = buildViewOnceCard(isMine, true);
            if (oldSlot) {
                oldSlot.replaceWith(freshSlot);
            }
        }

        function appendMessageBubble(msg) {
            if (!box || document.querySelector('[data-message-id="' + msg.id + '"]')) {
                return;
            }

            const emptyState = document.getElementById('chat-empty-state');
            if (emptyState) {
                emptyState.remove();
            }

            if (msg.date_label && msg.date_label !== lastDateLabel) {
                lastDateLabel = msg.date_label;
                const sep = document.createElement('div');
                sep.className = 'flex justify-center my-2';
                sep.setAttribute('data-date-separator', msg.date_label);
                const pill = document.createElement('span');
                pill.className = 'px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold';
                pill.textContent = msg.date_label;
                sep.appendChild(pill);
                box.appendChild(sep);
            }

            const isMine = Number(msg.sender_id) === currentUserId;
            const isDeletedAll = Boolean(msg.is_deleted_for_everyone);
            const isViewOnce = !isDeletedAll && Boolean(msg.is_view_once);
            const isViewOnceOpened = isViewOnce && Boolean(msg.is_view_once_opened);
            const isE2ee = !isDeletedAll && Boolean(msg.is_e2ee);

            const row = document.createElement('div');
            row.className = 'flex sip-msg-in ' + (isMine ? 'justify-end' : 'justify-start');
            row.setAttribute('data-message-id', String(msg.id));
            row.setAttribute('data-sender-id', String(msg.sender_id));
            row.setAttribute('data-sender-name', isMine ? 'Anda' : String(msg.sender_name || @json($counterpart->displayName())));
            row.setAttribute('data-is-e2ee', isE2ee ? '1' : '0');
            row.setAttribute('data-message-body', isE2ee ? '' : String(msg.body || ''));
            row.setAttribute('data-cipher-body', isE2ee ? String(msg.body || '') : '');
            row.setAttribute('data-has-attachment', (!isDeletedAll && !isViewOnceOpened && msg.has_attachment) ? '1' : '0');
            if (msg.attachment_url && !isDeletedAll && !isViewOnceOpened) row.setAttribute('data-attachment-url', String(msg.attachment_url));
            row.setAttribute('data-download-url', (!isE2ee && !isViewOnce && !isDeletedAll && msg.attachment_url) ? String(msg.attachment_url) : '');
            row.setAttribute('data-download-name', String(msg.attachment_name || 'lampiran'));
            if (msg.attachment_meta_encrypted && !isDeletedAll && !isViewOnceOpened) row.setAttribute('data-attachment-meta-encrypted', String(msg.attachment_meta_encrypted));
            row.setAttribute('data-is-deleted-all', isDeletedAll ? '1' : '0');
            row.setAttribute('data-is-view-once', isViewOnce ? '1' : '0');
            row.setAttribute('data-is-view-once-opened', isViewOnceOpened ? '1' : '0');
            if (msg.view_once_open_url) row.setAttribute('data-view-once-url', String(msg.view_once_open_url));
            if (msg.offer_kg !== null && msg.offer_kg !== undefined) row.setAttribute('data-offer-kg', String(msg.offer_kg));
            if (msg.offer_price !== null && msg.offer_price !== undefined) row.setAttribute('data-offer-price', String(msg.offer_price));
            if (msg.edit_url) row.setAttribute('data-edit-url', String(msg.edit_url));
            if (msg.delete_url) row.setAttribute('data-delete-url', String(msg.delete_url));

            const bubble = document.createElement('div');
            bubble.className = 'relative group max-w-[88%] sm:max-w-[74%] lg:max-w-[66%] rounded-2xl pl-3.5 sm:pl-4 pr-7 sm:pr-8 py-2.5 sm:py-3 shadow-2xs ' + (isMine
                ? 'bg-[#144842] text-white rounded-br-sm cursor-pointer select-text'
                : 'bg-white text-slate-900 border border-slate-200 rounded-bl-sm');
            bubble.setAttribute('data-static-card', '');
            bubble.setAttribute('data-chat-bubble', isMine ? 'mine' : 'other');

            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.setAttribute('data-action', 'toggle-msg-menu');
            toggleBtn.setAttribute('aria-label', 'Opsi pesan');
            toggleBtn.setAttribute('aria-haspopup', 'menu');
            toggleBtn.setAttribute('aria-expanded', 'false');
            toggleBtn.className = 'absolute top-1.5 right-1.5 w-6 h-6 rounded-full flex items-center justify-center opacity-75 sm:opacity-0 sm:group-hover:opacity-100 focus:opacity-100 transition-opacity z-10 ' + (isMine
                ? 'bg-[#0F3632]/80 hover:bg-[#0B2825] text-emerald-100 hover:text-white'
                : 'bg-slate-100/90 hover:bg-slate-200 text-slate-500 hover:text-slate-900');
            const chev = document.createElement('i');
            chev.className = 'fa-solid fa-chevron-down text-[10px]';
            toggleBtn.appendChild(chev);
            bubble.appendChild(toggleBtn);

            const menu = document.createElement('div');
            menu.setAttribute('data-msg-menu', '');
            menu.setAttribute('data-static-card', '');
            menu.setAttribute('role', 'menu');
            menu.className = 'hidden absolute ' + (isMine ? 'right-0' : 'left-0') + ' top-full mt-1.5 w-48 rounded-2xl bg-white text-slate-800 border border-slate-200/90 shadow-xl py-1.5 z-[65]';

            const emojiBar = document.createElement('div');
            emojiBar.setAttribute('data-menu-emoji-bar', '');
            emojiBar.className = 'px-2.5 py-1.5 flex items-center justify-between gap-1 border-b border-slate-100';
            ['👍', '❤️', '😂', '😮', '🙏'].forEach(function(emoji) {
                const emBtn = document.createElement('button');
                emBtn.type = 'button';
                emBtn.setAttribute('data-action', 'react-emoji');
                emBtn.setAttribute('data-emoji', emoji);
                emBtn.className = 'w-7 h-7 rounded-full hover:bg-slate-100 active:scale-110 flex items-center justify-center text-sm transition-transform';
                emBtn.textContent = emoji;
                emojiBar.appendChild(emBtn);
            });
            menu.appendChild(emojiBar);

            const replyBtn = document.createElement('button');
            replyBtn.type = 'button';
            replyBtn.setAttribute('data-action', 'reply-message');
            replyBtn.setAttribute('role', 'menuitem');
            replyBtn.className = 'w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors';
            replyBtn.innerHTML = '<i class="fa-solid fa-reply text-[11px] text-primary w-3.5 text-center"></i><span>Balas</span>';
            menu.appendChild(replyBtn);

            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.setAttribute('data-action', 'copy-message');
            copyBtn.setAttribute('role', 'menuitem');
            copyBtn.className = 'w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors';
            copyBtn.innerHTML = '<i class="fa-regular fa-copy text-[11px] text-primary w-3.5 text-center"></i><span>Salin</span>';
            menu.appendChild(copyBtn);

            const forwardBtn = document.createElement('button');
            forwardBtn.type = 'button';
            forwardBtn.setAttribute('data-action', 'forward-message');
            forwardBtn.setAttribute('role', 'menuitem');
            forwardBtn.className = 'w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors';
            forwardBtn.innerHTML = '<i class="fa-solid fa-share text-[11px] text-primary w-3.5 text-center"></i><span>Teruskan</span>';
            menu.appendChild(forwardBtn);

            if (msg.has_attachment && !isViewOnce && !isDeletedAll) {
                const dlBtn = document.createElement('button');
                dlBtn.type = 'button';
                dlBtn.setAttribute('data-action', 'download-attachment');
                dlBtn.setAttribute('role', 'menuitem');
                dlBtn.className = 'w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors';
                dlBtn.innerHTML = '<i class="fa-solid fa-download text-[11px] text-primary w-3.5 text-center"></i><span>Unduh</span>';
                menu.appendChild(dlBtn);
            }

            if (isMine && !isViewOnce && !isDeletedAll) {
                if ((msg.body && String(msg.body).trim() !== '') || !msg.has_attachment) {
                    const editBtn = document.createElement('button');
                    editBtn.type = 'button';
                    editBtn.setAttribute('data-action', 'edit-message');
                    editBtn.setAttribute('role', 'menuitem');
                    editBtn.className = 'w-full px-3.5 py-2 text-left text-xs font-bold text-slate-800 hover:bg-emerald-50 hover:text-primary flex items-center gap-2.5 transition-colors';
                    editBtn.innerHTML = '<i class="fa-solid fa-pen text-[11px] text-primary w-3.5 text-center"></i><span>Ubah Pesan</span>';
                    menu.appendChild(editBtn);
                }
            }

            const divider = document.createElement('div');
            divider.setAttribute('data-menu-delete-divider', '');
            divider.className = 'my-1 border-t border-slate-100';
            menu.appendChild(divider);

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.setAttribute('data-action', 'delete-message');
            delBtn.setAttribute('role', 'menuitem');
            delBtn.className = 'w-full px-3.5 py-2 text-left text-xs font-bold text-rose-600 hover:bg-rose-50 flex items-center gap-2.5 transition-colors';
            delBtn.innerHTML = '<i class="fa-solid fa-trash text-[11px] text-rose-600 w-3.5 text-center"></i><span>Hapus</span>';
            menu.appendChild(delBtn);
            bubble.appendChild(menu);

            const fwdSlot = document.createElement('div');
            fwdSlot.setAttribute('data-forwarded-slot', '');
            bubble.appendChild(fwdSlot);

            const replySlot = document.createElement('div');
            replySlot.setAttribute('data-reply-quote-slot', '');
            bubble.appendChild(replySlot);

            if (isDeletedAll) {
                const placeholder = document.createElement('p');
                placeholder.setAttribute('data-deleted-placeholder', '1');
                placeholder.className = 'text-xs sm:text-sm italic flex items-center gap-1.5 ' + (isMine ? 'text-emerald-100/80' : 'text-slate-500');
                placeholder.innerHTML = '<i class="fa-solid fa-ban text-xs opacity-75"></i><span>' + (isMine ? 'Anda telah menghapus pesan ini' : 'Pesan ini telah dihapus') + '</span>';
                bubble.appendChild(placeholder);
            } else {
                if (msg.offer_kg !== null || msg.offer_price !== null) {
                    const offerBox = document.createElement('div');
                    offerBox.setAttribute('data-offer-card', '1');
                    offerBox.className = 'mb-2 p-2.5 rounded-xl text-xs ' + (isMine
                        ? 'bg-white/10 border border-white/20 text-emerald-50'
                        : 'bg-emerald-50 border border-emerald-200 text-emerald-950');

                    const offerHead = document.createElement('div');
                    offerHead.className = 'flex items-center gap-1.5 font-extrabold uppercase tracking-wider text-[11px] mb-1 ' + (isMine ? 'text-[#D9EF1A]' : 'text-primary');
                    const icon = document.createElement('i');
                    icon.className = 'fa-solid fa-scale-balanced';
                    const headText = document.createElement('span');
                    headText.textContent = 'Rincian Tawaran Getah';
                    offerHead.appendChild(icon);
                    offerHead.appendChild(headText);
                    offerBox.appendChild(offerHead);

                    const detail = document.createElement('div');
                    detail.className = 'flex flex-wrap items-center gap-x-3 gap-y-0.5 font-bold';
                    if (msg.offer_kg !== null) {
                        const kgSpan = document.createElement('span');
                        kgSpan.textContent = 'Berat: ' + formatKg(msg.offer_kg) + ' Kg';
                        detail.appendChild(kgSpan);
                    }
                    if (msg.offer_price !== null) {
                        const priceSpan = document.createElement('span');
                        priceSpan.textContent = 'Harga: ' + formatRupiah(msg.offer_price) + '/Kg';
                        detail.appendChild(priceSpan);
                    }
                    offerBox.appendChild(detail);

                    if (msg.offer_total !== null) {
                        const totalEl = document.createElement('div');
                        totalEl.className = 'mt-1 pt-1 border-t font-extrabold ' + (isMine ? 'border-white/20 text-[#D9EF1A]' : 'border-emerald-200 text-primary');
                        totalEl.textContent = 'Perkiraan Total: ' + formatRupiah(msg.offer_total);
                        offerBox.appendChild(totalEl);
                    }
                    bubble.appendChild(offerBox);
                }

                if (isViewOnce) {
                    bubble.appendChild(buildViewOnceCard(isMine, isViewOnceOpened));
                } else if (msg.has_attachment && msg.attachment_url) {
                    const attWrap = document.createElement('div');
                    attWrap.className = 'mb-2';

                    if (isE2ee) {
                        attWrap.setAttribute('data-e2ee-attachment', '1');
                        const loadingBox = document.createElement('div');
                        loadingBox.className = 'flex items-center gap-2 p-2.5 rounded-xl border text-xs ' + (isMine
                            ? 'bg-white/10 border-white/20 text-emerald-100'
                            : 'bg-slate-50 border-slate-200 text-slate-600');
                        const lockIcon = document.createElement('i');
                        lockIcon.className = 'fa-solid fa-lock text-xs';
                        const loadingText = document.createElement('span');
                        loadingText.textContent = 'Mendekripsi lampiran terenkripsi...';
                        loadingBox.appendChild(lockIcon);
                        loadingBox.appendChild(loadingText);
                        attWrap.appendChild(loadingBox);
                    } else if (msg.is_image) {
                        attWrap.setAttribute('data-plain-attachment', '1');
                        const imgBtn = document.createElement('button');
                        imgBtn.type = 'button';
                        imgBtn.setAttribute('data-action', 'open-image-viewer');
                        imgBtn.setAttribute('data-image-src', msg.attachment_url);
                        imgBtn.setAttribute('data-image-name', msg.attachment_name || 'Foto');
                        imgBtn.setAttribute('data-image-size', msg.attachment_size_label || '');
                        imgBtn.title = 'Ketuk untuk melihat foto penuh';
                        imgBtn.className = 'relative inline-block max-w-full overflow-hidden rounded-xl border cursor-zoom-in group text-left align-top focus:outline-none focus:ring-2 focus:ring-primary/50 ' + (isMine
                            ? 'border-white/20 bg-black/15'
                            : 'border-slate-200 bg-slate-100');

                        const imgEl = document.createElement('img');
                        imgEl.src = msg.attachment_url;
                        imgEl.alt = msg.attachment_name || 'Foto lampiran';
                        imgEl.className = 'block max-h-72 max-w-[235px] sm:max-w-[290px] w-auto h-auto rounded-xl object-contain group-hover:opacity-95 transition-opacity';
                        imgEl.addEventListener('load', () => scrollToBottom(false));
                        imgBtn.appendChild(imgEl);

                        const zoomHint = document.createElement('span');
                        zoomHint.className = 'pointer-events-none absolute bottom-2 right-2 w-7 h-7 rounded-full bg-black/55 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity';
                        zoomHint.innerHTML = '<i class="fa-solid fa-magnifying-glass-plus text-xs"></i>';
                        imgBtn.appendChild(zoomHint);
                        attWrap.appendChild(imgBtn);

                        const imgCap = document.createElement('div');
                        imgCap.className = 'mt-1 max-w-[235px] sm:max-w-[290px] flex items-center justify-between gap-2 text-[11px] ' + (isMine ? 'text-emerald-100' : 'text-slate-600');
                        const nameSpan = document.createElement('span');
                        nameSpan.className = 'truncate';
                        nameSpan.textContent = msg.attachment_name || 'Foto';
                        const sizeSpan = document.createElement('span');
                        sizeSpan.className = 'shrink-0';
                        sizeSpan.textContent = msg.attachment_size_label || '';
                        imgCap.appendChild(nameSpan);
                        imgCap.appendChild(sizeSpan);
                        attWrap.appendChild(imgCap);
                    } else if (msg.is_audio) {
                        attWrap.setAttribute('data-plain-attachment', '1');
                        attWrap.appendChild(buildWhatsAppVnPlayer(msg.attachment_url, isMine, msg.attachment_name || 'pesan-suara.webm'));
                    } else {
                        attWrap.setAttribute('data-plain-attachment', '1');
                        const fileLink = document.createElement('a');
                        fileLink.href = msg.attachment_url;
                        fileLink.target = '_blank';
                        fileLink.rel = 'noopener noreferrer';
                        fileLink.className = 'flex items-center gap-2.5 p-2.5 rounded-xl border transition-colors ' + (isMine
                            ? 'bg-white/10 hover:bg-white/15 border-white/20 text-white'
                            : 'bg-slate-50 hover:bg-emerald-50 border-slate-200 text-slate-900');

                        const iconWrap = document.createElement('span');
                        iconWrap.className = 'w-9 h-9 rounded-lg flex items-center justify-center shrink-0 ' + (isMine
                            ? 'bg-white/15 text-[#D9EF1A]'
                            : 'bg-emerald-100 text-primary');
                        const fileIcon = document.createElement('i');
                        fileIcon.className = 'fa-solid fa-file-arrow-down text-sm';
                        iconWrap.appendChild(fileIcon);

                        const infoWrap = document.createElement('span');
                        infoWrap.className = 'min-w-0 flex-1';
                        const fileTitle = document.createElement('span');
                        fileTitle.className = 'block text-xs font-bold truncate';
                        fileTitle.textContent = msg.attachment_name || 'Lampiran';
                        const fileMeta = document.createElement('span');
                        fileMeta.className = 'block text-[11px] ' + (isMine ? 'text-emerald-100' : 'text-slate-600');
                        fileMeta.textContent = (msg.attachment_size_label || '') + ' · Ketuk untuk unduh';
                        infoWrap.appendChild(fileTitle);
                        infoWrap.appendChild(fileMeta);

                        const dlIcon = document.createElement('i');
                        dlIcon.className = 'fa-solid fa-download text-xs shrink-0 ' + (isMine ? 'text-emerald-100' : 'text-primary');

                        fileLink.appendChild(iconWrap);
                        fileLink.appendChild(infoWrap);
                        fileLink.appendChild(dlIcon);
                        attWrap.appendChild(fileLink);
                    }

                    bubble.appendChild(attWrap);
                }

                if (msg.body && String(msg.body).trim() !== '') {
                    const bodyP = document.createElement('p');
                    bodyP.setAttribute('data-message-body', '');
                    bodyP.className = 'text-sm sm:text-[15px] leading-relaxed whitespace-pre-line break-words' + (isE2ee ? ' italic opacity-80' : '');
                    bodyP.textContent = isE2ee ? '🔒 Mendekripsi pesan...' : msg.body;
                    bubble.appendChild(bodyP);
                }
            }

            const meta = document.createElement('div');
            meta.setAttribute('data-message-footer', '');
            meta.className = 'mt-1.5 flex items-center justify-end gap-1.5 text-[11px] ' + (isMine ? 'text-emerald-100' : 'text-slate-600');

            if (msg.is_edited && !isDeletedAll) {
                const editedBadge = document.createElement('span');
                editedBadge.setAttribute('data-edited-badge', '');
                editedBadge.className = 'italic opacity-85';
                editedBadge.textContent = 'Diedit ·';
                meta.appendChild(editedBadge);
            }

            const timeSpan = document.createElement('span');
            timeSpan.textContent = (msg.time_label || '') + ' WIB';
            meta.appendChild(timeSpan);

            if (isMine) {
                const receipt = document.createElement('span');
                receipt.setAttribute('data-read-receipt', String(msg.id));
                receipt.title = msg.is_read ? 'Sudah dibaca' : 'Terkirim';
                const checkIcon = document.createElement('i');
                checkIcon.className = msg.is_read ? 'fa-solid fa-check-double text-[#D9EF1A]' : 'fa-solid fa-check';
                receipt.appendChild(checkIcon);
                meta.appendChild(receipt);
            }

            bubble.appendChild(meta);

            const reactionPill = document.createElement('div');
            reactionPill.setAttribute('data-reaction-pill', '');
            reactionPill.className = 'hidden absolute -bottom-2.5 ' + (isMine ? 'left-2.5' : 'right-2.5') + ' px-1.5 py-0.5 rounded-full bg-white border border-slate-200 shadow-xs text-xs leading-none';
            bubble.appendChild(reactionPill);

            row.appendChild(bubble);
            box.appendChild(row);

            if (Number(msg.id) > lastId) {
                lastId = Number(msg.id);
            }

            if (!isDeletedAll) {
                if (isE2ee) {
                    decryptRowInPlace(row);
                } else if (msg.body && String(msg.body).trim() !== '') {
                    applyBodyAndReplyToRow(row, String(msg.body), isMine);
                }
            }
        }

        function syncMessageBodyAndEditedState(row, msg) {
            if (!row || !msg) return;
            if (msg.is_deleted_for_everyone) {
                if (row.getAttribute('data-is-deleted-all') !== '1') {
                    markRowDeletedForEveryoneInUi(row);
                }
                return;
            }
            if (msg.is_view_once && msg.is_view_once_opened) {
                if (row.getAttribute('data-is-view-once-opened') !== '1') {
                    markRowViewOnceOpenedInUi(row);
                }
                return;
            }
            const bubble = row.firstElementChild;
            if (!bubble) return;

            const isE2ee = Boolean(msg.is_e2ee);
            const rawBody = String(msg.body || '');
            const newBody = rawBody.trim();
            const prevCipher = row.getAttribute('data-cipher-body') || '';

            row.setAttribute('data-is-e2ee', isE2ee ? '1' : '0');
            if (isE2ee) {
                row.setAttribute('data-cipher-body', rawBody);
            } else {
                row.setAttribute('data-message-body', rawBody);
                row.setAttribute('data-cipher-body', '');
                row.removeAttribute('data-decrypted-cipher');
            }

            let bodyEl = bubble.querySelector('[data-message-body]');
            const footerEl = bubble.querySelector('[data-message-footer]');

            if (newBody !== '') {
                if (!bodyEl) {
                    bodyEl = document.createElement('p');
                    bodyEl.setAttribute('data-message-body', '');
                    bodyEl.className = 'text-sm sm:text-[15px] leading-relaxed whitespace-pre-line break-words';
                    if (footerEl) {
                        bubble.insertBefore(bodyEl, footerEl);
                    } else {
                        bubble.appendChild(bodyEl);
                    }
                }
                if (isE2ee) {
                    if (prevCipher !== rawBody || row.getAttribute('data-decrypted-cipher') !== rawBody) {
                        decryptRowInPlace(row);
                    }
                } else {
                    const isMine = Number(row.getAttribute('data-sender-id')) === currentUserId;
                    applyBodyAndReplyToRow(row, rawBody, isMine);
                }
            } else if (bodyEl) {
                bodyEl.remove();
            }

            if (msg.is_edited && footerEl) {
                let badge = footerEl.querySelector('[data-edited-badge]');
                if (!badge) {
                    badge = document.createElement('span');
                    badge.setAttribute('data-edited-badge', '');
                    badge.className = 'italic opacity-85';
                    badge.textContent = 'Diedit ·';
                    footerEl.insertBefore(badge, footerEl.firstChild);
                }
            }
        }

        function ensureEmptyStateIfNoMessages() {
            if (!box || box.querySelector('[data-message-id]')) return;
            box.querySelectorAll('[data-date-separator]').forEach((el) => el.remove());
            lastDateLabel = null;
            if (!document.getElementById('chat-empty-state')) {
                const empty = document.createElement('div');
                empty.id = 'chat-empty-state';
                empty.className = 'my-10 max-w-sm mx-auto text-center p-5 rounded-2xl bg-white/95 border border-slate-200 shadow-2xs space-y-2';

                const iconBox = document.createElement('div');
                iconBox.className = 'w-11 h-11 rounded-xl bg-emerald-50 text-primary flex items-center justify-center mx-auto';
                const icon = document.createElement('i');
                icon.className = 'fa-solid fa-handshake';
                iconBox.appendChild(icon);

                const title = document.createElement('p');
                title.className = 'text-sm font-extrabold text-slate-900';
                title.textContent = 'Ruang Chat Siap Dipakai';

                const desc = document.createElement('p');
                desc.className = 'text-xs text-slate-600 leading-relaxed';
                desc.textContent = 'Belum ada pesan tersisa di percakapan ini. Tulis pesan baru di bawah.';

                empty.appendChild(iconBox);
                empty.appendChild(title);
                empty.appendChild(desc);
                box.appendChild(empty);
            }
        }

        function cleanupOrphanedSeparators() {
            if (!box) return;
            const children = Array.from(box.children);
            children.forEach((child, idx) => {
                if (!child.hasAttribute('data-date-separator')) return;
                let hasMessageAfter = false;
                for (let j = idx + 1; j < children.length; j++) {
                    if (children[j].hasAttribute('data-date-separator')) break;
                    if (children[j].hasAttribute('data-message-id')) {
                        hasMessageAfter = true;
                        break;
                    }
                }
                if (!hasMessageAfter) {
                    child.remove();
                }
            });
            const remainingSeps = box.querySelectorAll('[data-date-separator]');
            lastDateLabel = remainingSeps.length > 0
                ? remainingSeps[remainingSeps.length - 1].getAttribute('data-date-separator')
                : null;
        }

        function removeMessageRow(row) {
            if (!row) return;
            row.remove();
            cleanupOrphanedSeparators();
            ensureEmptyStateIfNoMessages();
        }

        function updateReadReceipts(readIds) {
            if (!Array.isArray(readIds)) return;
            readIds.forEach(function(id) {
                const el = document.querySelector('[data-read-receipt="' + id + '"]');
                if (!el) return;
                el.title = 'Sudah dibaca';
                const icon = el.querySelector('i');
                if (icon) {
                    icon.className = 'fa-solid fa-check-double text-[#D9EF1A]';
                }
            });
        }

        function updateCounterpartOnlineUi(isOnline) {
            const online = Boolean(isOnline);
            const dot = document.getElementById('chat-counterpart-online-dot');
            const text = document.getElementById('chat-counterpart-online-text');
            const sep = document.getElementById('chat-counterpart-meta-sep');
            const metaText = document.getElementById('chat-counterpart-meta-text');

            if (dot) {
                dot.classList.toggle('hidden', !online);
            }
            if (text) {
                text.classList.toggle('hidden', !online);
                text.classList.toggle('inline-flex', online);
            }
            if (sep) {
                sep.classList.toggle('hidden', true);
                sep.classList.toggle('sm:inline', online);
            }
            if (metaText) {
                metaText.classList.toggle('hidden', online);
                metaText.classList.toggle('sm:inline', online);
                metaText.classList.toggle('inline', !online);
            }
        }

        function updateInboxMeta(inboxMeta) {
            if (!Array.isArray(inboxMeta)) return;
            inboxMeta.forEach(function(meta) {
                const item = document.querySelector('[data-conversation-item="' + meta.id + '"]');
                if (!item) return;
                const previewEl = item.querySelector('[data-conv-preview]');
                const timeEl = item.querySelector('[data-conv-time]');
                const unreadEl = item.querySelector('[data-conv-unread]');
                const onlineDot = item.querySelector('[data-conv-online-dot]');
                const onlineLabel = item.querySelector('[data-conv-online-label]');
                const isOnline = Boolean(meta.counterpart_online);
                if (onlineDot) {
                    onlineDot.classList.toggle('hidden', !isOnline);
                }
                if (onlineLabel) {
                    onlineLabel.classList.toggle('hidden', !isOnline);
                    onlineLabel.classList.toggle('inline-flex', isOnline);
                }
                if (meta.counterpart_public_key) {
                    item.setAttribute('data-conv-peer-key', meta.counterpart_public_key);
                }
                item.setAttribute('data-conv-last-e2ee', meta.last_is_e2ee ? '1' : '0');
                item.setAttribute('data-conv-last-cipher', meta.last_body_cipher || '');
                item.setAttribute('data-conv-last-has-attachment', meta.last_has_attachment ? '1' : '0');
                if (previewEl) {
                    if (meta.last_is_e2ee && myPrivateKey && meta.counterpart_public_key) {
                        decryptInboxPreview(meta.id, meta.counterpart_public_key, meta.last_body_cipher, Boolean(meta.last_has_attachment), previewEl);
                    } else {
                        previewEl.textContent = meta.last_preview;
                    }
                }
                if (timeEl) timeEl.textContent = meta.last_time;
                if (unreadEl) {
                    if (meta.unread_count > 0 && Number(meta.id) !== conversationId) {
                        unreadEl.textContent = String(meta.unread_count);
                        unreadEl.classList.remove('hidden');
                        unreadEl.classList.add('inline-flex');
                    } else {
                        unreadEl.classList.add('hidden');
                        unreadEl.classList.remove('inline-flex');
                    }
                }
            });

            // Naikkan percakapan terbaru ke paling atas (ala WhatsApp) sesuai urutan dari server
            const inboxListEl = document.getElementById('chat-inbox-list');
            if (inboxListEl) {
                const orderedItems = inboxMeta
                    .map(function(meta) { return inboxListEl.querySelector('[data-conversation-item="' + meta.id + '"]'); })
                    .filter(Boolean);
                const currentItems = Array.from(inboxListEl.querySelectorAll(':scope > [data-conversation-item]'));
                const orderChanged = orderedItems.some(function(el, i) { return currentItems[i] !== el; });
                if (orderChanged) {
                    const topBefore = inboxListEl.scrollTop;
                    orderedItems.forEach(function(el) { inboxListEl.appendChild(el); });
                    inboxListEl.scrollTop = topBefore;
                }
            }
        }

        function reconcileEditedMessages(editedMessages) {
            if (!Array.isArray(editedMessages) || !box) return;
            editedMessages.forEach(function(msg) {
                const row = box.querySelector('[data-message-id="' + msg.id + '"]');
                if (row) {
                    syncMessageBodyAndEditedState(row, msg);
                }
            });
        }

        function reconcileDeletedMessages(existingIds) {
            if (!Array.isArray(existingIds) || !box) return;
            const activeSet = new Set(existingIds.map(Number));
            const rows = Array.from(box.querySelectorAll('[data-message-id]'));
            let removedAny = false;
            rows.forEach(function(row) {
                const msgId = Number(row.getAttribute('data-message-id'));
                if (msgId > 0 && msgId <= lastId && !activeSet.has(msgId)) {
                    row.remove();
                    removedAny = true;
                }
            });
            if (removedAny) {
                cleanupOrphanedSeparators();
                ensureEmptyStateIfNoMessages();
            }
        }

        const prevInboxUnreadMap = new Map();
        document.querySelectorAll('[data-conversation-item]').forEach(function(item) {
            const cid = Number(item.getAttribute('data-conversation-item') || '0');
            const badge = item.querySelector('[data-conv-unread]');
            const cnt = badge && !badge.classList.contains('hidden') ? Number(badge.textContent || '0') : 0;
            if (cid > 0) prevInboxUnreadMap.set(cid, cnt);
        });

        // Sinkronisasi item senyapkan/aktifkan suara notifikasi di menu titik tiga chat
        (function initChatSoundToggle() {
            const btn = document.getElementById('chat-sound-toggle-btn');
            const icon = document.getElementById('chat-sound-toggle-icon');
            const label = document.getElementById('chat-sound-toggle-label');
            const headerMenu = document.getElementById('chat-header-menu');
            const headerMenuBtn = document.getElementById('chat-header-menu-btn');
            if (!btn || !icon) return;

            function syncUi(enabled) {
                icon.className = enabled
                    ? 'fa-regular fa-bell-slash text-slate-500 w-4 text-center'
                    : 'fa-regular fa-bell text-primary w-4 text-center';
                if (label) {
                    label.textContent = enabled ? 'Senyapkan notifikasi' : 'Aktifkan notifikasi';
                }
                btn.title = enabled
                    ? 'Suara notifikasi aktif (klik untuk membisukan)'
                    : 'Suara notifikasi dibisukan (klik untuk mengaktifkan & tes suara)';
            }

            syncUi(window.sipkaretSound ? window.sipkaretSound.isEnabled() : true);
            window.addEventListener('sipkaret:sound-state', function(ev) {
                syncUi(Boolean(ev.detail && ev.detail.enabled));
            });
            btn.addEventListener('click', function() {
                if (window.sipkaretSound) {
                    const nextEnabled = window.sipkaretSound.toggle();
                    syncUi(nextEnabled);
                    showChatActionToast(nextEnabled ? 'Suara notifikasi diaktifkan' : 'Notifikasi obrolan disenyapkan');
                }
                if (headerMenu) headerMenu.classList.add('hidden');
                if (headerMenuBtn) headerMenuBtn.setAttribute('aria-expanded', 'false');
            });
        })();

        async function pollMessages() {
            if (isPolling || document.hidden) return;
            isPolling = true;
            try {
                const res = await fetch(pollUrl + '?after_id=' + encodeURIComponent(lastId), {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data && data.ok) {
                    if (data.counterpart_public_key && (data.counterpart_public_key !== counterpartPublicKey || (!sharedKey && myPrivateKey))) {
                        await refreshConversationKey(data.counterpart_public_key);
                    }
                    if (Array.isArray(data.messages) && data.messages.length > 0) {
                        const incomingFromPeer = data.messages.filter(function(m) {
                            return Number(m.sender_id) !== currentUserId;
                        });
                        data.messages.forEach(appendMessageBubble);
                        scrollToBottom(false);
                        if (incomingFromPeer.length > 0) {
                            const newestPeerMsg = incomingFromPeer[incomingFromPeer.length - 1];
                            if (window.sipkaretNotifications && typeof window.sipkaretNotifications.markNotifiedMessageId === 'function') {
                                window.sipkaretNotifications.markNotifiedMessageId(newestPeerMsg.id);
                            }
                            if (window.sipkaretSound) {
                                window.sipkaretSound.playInChatPop();
                            }
                        }
                    }
                    reconcileEditedMessages(data.edited_messages);
                    reconcileDeletedMessages(data.existing_message_ids);
                    updateReadReceipts(data.read_message_ids);
                    if (typeof data.counterpart_online === 'boolean') {
                        updateCounterpartOnlineUi(data.counterpart_online);
                    }
                    if (Array.isArray(data.inbox_meta)) {
                        let newlyNotifiedOther = null;
                        data.inbox_meta.forEach(function(meta) {
                            const cid = Number(meta.id || 0);
                            const nextUnread = Number(meta.unread_count || 0);
                            const prevUnread = prevInboxUnreadMap.has(cid) ? prevInboxUnreadMap.get(cid) : nextUnread;
                            if (cid > 0 && cid !== conversationId && nextUnread > prevUnread) {
                                newlyNotifiedOther = meta;
                            }
                            if (cid > 0) prevInboxUnreadMap.set(cid, nextUnread);
                        });
                        if (newlyNotifiedOther) {
                            if (window.sipkaretSound) {
                                window.sipkaretSound.playIncomingAlert();
                            }
                            if (window.sipkaretNotifications && typeof window.sipkaretNotifications.showToastOnly === 'function') {
                                window.sipkaretNotifications.showToastOnly({
                                    sender_name: newlyNotifiedOther.counterpart_name || 'SIPKaret',
                                    preview: newlyNotifiedOther.last_is_e2ee ? 'Pesan terenkripsi E2EE' : (newlyNotifiedOther.last_preview || 'Pesan baru masuk'),
                                    url: '/chat/' + newlyNotifiedOther.id
                                });
                            }
                        }
                    }
                    updateInboxMeta(data.inbox_meta);
                    if (typeof window.updateSipkaretChatBadges === 'function' && typeof data.total_unread === 'number') {
                        window.updateSipkaretChatBadges(data.total_unread);
                    }
                    if (statusEl) {
                        statusEl.textContent = 'Terhubung';
                    }
                }
            } catch (err) {
                if (statusEl) {
                    statusEl.textContent = 'Menyambung ulang...';
                }
            } finally {
                isPolling = false;
            }
        }

        // Kelola Ubah & Hapus Pesan via Modal & Delegasi Klik
        const editModal = document.getElementById('chat-edit-modal');
        const editForm = document.getElementById('chat-edit-form');
        const editTextarea = document.getElementById('chat-edit-textarea');
        const editHint = document.getElementById('chat-edit-hint');
        const editError = document.getElementById('chat-edit-error');
        const editSaveBtn = document.getElementById('chat-edit-save-btn');
        const editCloseBtn = document.getElementById('chat-edit-close-btn');
        const editCancelBtn = document.getElementById('chat-edit-cancel-btn');

        const deleteModal = document.getElementById('chat-delete-modal');
        const deleteModalDesc = document.getElementById('chat-delete-modal-desc');
        const deletePreview = document.getElementById('chat-delete-preview');
        const deleteError = document.getElementById('chat-delete-error');
        const deleteEveryoneBtn = document.getElementById('chat-delete-everyone-btn');
        const deleteMeBtn = document.getElementById('chat-delete-me-btn');
        const deleteCancelBtn = document.getElementById('chat-delete-cancel-btn');

        const forwardModal = document.getElementById('chat-forward-modal');
        const forwardCloseBtn = document.getElementById('chat-forward-close-btn');
        const forwardCancelBtn = document.getElementById('chat-forward-cancel-btn');
        const forwardSubmitBtn = document.getElementById('chat-forward-submit-btn');
        const forwardSubmitLabel = document.getElementById('chat-forward-submit-label');
        const forwardCountEl = document.getElementById('chat-forward-count');
        const forwardSearchInput = document.getElementById('chat-forward-search');
        const forwardPreviewThumb = document.getElementById('chat-forward-preview-thumb');
        const forwardPreviewText = document.getElementById('chat-forward-preview-text');
        const forwardError = document.getElementById('chat-forward-error');
        const ensureConversationUrl = @json(route('chat.ensure'));

        let activeEditRow = null;
        let activeDeleteRow = null;
        let activeForwardRow = null;
        let chatToastTimer = null;

        function showChatActionToast(message, actionLabel, actionHref) {
            const prev = document.getElementById('sipkaret-chat-action-toast');
            if (prev) prev.remove();
            if (chatToastTimer) clearTimeout(chatToastTimer);

            const toast = document.createElement('div');
            toast.id = 'sipkaret-chat-action-toast';
            toast.className = 'fixed bottom-20 lg:bottom-6 left-1/2 -translate-x-1/2 z-[75] px-4 py-2.5 rounded-2xl bg-[#0D2E2B] text-white text-xs font-bold shadow-2xl border border-emerald-400/30 flex items-center gap-3 max-w-[92vw]';

            const icon = document.createElement('i');
            icon.className = 'fa-solid fa-circle-check text-[#D9EF1A] shrink-0';
            toast.appendChild(icon);

            const txt = document.createElement('span');
            txt.className = 'truncate';
            txt.textContent = message;
            toast.appendChild(txt);

            if (actionLabel && actionHref) {
                const link = document.createElement('a');
                link.href = actionHref;
                link.className = 'px-2.5 py-1 rounded-lg bg-[#D9EF1A] text-[#0D2E2B] text-[11px] font-extrabold shrink-0 hover:brightness-95 transition';
                link.textContent = actionLabel;
                toast.appendChild(link);
            }

            document.body.appendChild(toast);
            chatToastTimer = setTimeout(function() {
                if (toast && toast.parentNode) toast.remove();
            }, actionHref ? 4500 : 2200);
        }

        function buildCopyableTextForRow(row) {
            if (!row || row.getAttribute('data-is-deleted-all') === '1') return '';
            const plain = (row.getAttribute('data-message-body') || '').trim();
            if (plain !== '') return plain;
            const kg = row.getAttribute('data-offer-kg') || '';
            const price = row.getAttribute('data-offer-price') || '';
            if (kg || price) {
                const parts = ['Rincian Tawaran Getah'];
                if (kg) parts.push('Berat: ' + formatKg(kg) + ' Kg');
                if (price) parts.push('Harga: ' + formatRupiah(price) + '/Kg');
                if (kg && price) parts.push('Perkiraan Total: ' + formatRupiah(Number(kg) * Number(price)));
                return parts.join('\n');
            }
            return '';
        }

        async function copyMessageFromRow(row) {
            const text = buildCopyableTextForRow(row);
            if (!text) {
                showChatActionToast('Tidak ada teks untuk disalin.');
                return;
            }
            try {
                if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                    await navigator.clipboard.writeText(text);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.setAttribute('readonly', '');
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    ta.remove();
                }
                showChatActionToast('Pesan disalin ke clipboard');
            } catch (err) {
                showChatActionToast('Gagal menyalin pesan.');
            }
        }

        function closeEditModal() {
            if (editModal) editModal.classList.add('hidden');
            activeEditRow = null;
            if (editError) {
                editError.textContent = '';
                editError.classList.add('hidden');
            }
        }

        function closeDeleteModal() {
            if (deleteModal) deleteModal.classList.add('hidden');
            activeDeleteRow = null;
            if (deleteError) {
                deleteError.textContent = '';
                deleteError.classList.add('hidden');
            }
        }

        let openMessageMenu = null;

        function resetMessageMenuPosition(menu) {
            if (!menu) return;
            menu.classList.add('hidden');
            menu.classList.remove('fixed');
            menu.classList.add('absolute');
            menu.style.position = '';
            menu.style.top = '';
            menu.style.left = '';
            menu.style.right = '';
            menu.style.zIndex = '';
            menu.style.visibility = '';
            const bubble = menu.closest('[data-chat-bubble]');
            const row = menu.closest('[data-message-id]');
            if (bubble) bubble.classList.remove('z-40');
            if (row) row.classList.remove('relative', 'z-40');
            const btn = menu.parentElement?.querySelector('[data-action="toggle-msg-menu"]');
            if (btn) btn.setAttribute('aria-expanded', 'false');
            if (openMessageMenu === menu) {
                openMessageMenu = null;
            }
        }

        function closeAllMessageMenus(exceptMenu) {
            if (!box) return;
            if (!openMessageMenu && !exceptMenu) return;
            box.querySelectorAll('[data-msg-menu]').forEach(function(menu) {
                if (menu === exceptMenu) return;
                resetMessageMenuPosition(menu);
            });
            if (!exceptMenu) {
                openMessageMenu = null;
            }
        }

        function toggleMessageMenu(bubble) {
            if (!bubble) return;
            const menu = bubble.querySelector('[data-msg-menu]');
            const btn = bubble.querySelector('[data-action="toggle-msg-menu"]');
            const row = bubble.closest('[data-message-id]');
            if (!menu) return;

            const willOpen = menu.classList.contains('hidden');
            closeAllMessageMenus(willOpen ? menu : null);

            if (willOpen) {
                const isMine = bubble.getAttribute('data-chat-bubble') === 'mine';
                const isDeletedAll = row?.getAttribute('data-is-deleted-all') === '1';
                const isViewOnce = row?.getAttribute('data-is-view-once') === '1';
                const hasCopyableText = buildCopyableTextForRow(row) !== '';

                const emojiBarEl = menu.querySelector('[data-menu-emoji-bar]');
                const replyItem = menu.querySelector('[data-action="reply-message"]');
                const copyItem = menu.querySelector('[data-action="copy-message"]');
                const fwdItem = menu.querySelector('[data-action="forward-message"]');
                const dlItem = menu.querySelector('[data-action="download-attachment"]');
                const editItem = menu.querySelector('[data-action="edit-message"]');
                const delDiv = menu.querySelector('[data-menu-delete-divider]');

                if (emojiBarEl) emojiBarEl.classList.toggle('hidden', isDeletedAll);
                if (replyItem) replyItem.classList.toggle('hidden', isDeletedAll);
                if (copyItem) copyItem.classList.toggle('hidden', isDeletedAll || !hasCopyableText);
                if (fwdItem) fwdItem.classList.toggle('hidden', isDeletedAll || isViewOnce);
                if (dlItem) dlItem.classList.toggle('hidden', isDeletedAll || isViewOnce);
                if (editItem) editItem.classList.toggle('hidden', isDeletedAll || isViewOnce);
                if (delDiv) delDiv.classList.toggle('hidden', isDeletedAll);

                const bubbleRect = bubble.getBoundingClientRect();
                const anchorRect = btn ? btn.getBoundingClientRect() : bubbleRect;

                if (row) row.classList.add('relative', 'z-40');
                bubble.classList.add('z-40');

                menu.classList.remove('hidden', 'absolute', 'top-full', 'mt-1.5', 'bottom-full', 'mb-1.5', 'left-0', 'right-0');
                menu.classList.add('fixed');
                menu.style.position = 'fixed';
                menu.style.zIndex = '65';
                menu.style.visibility = 'hidden';
                menu.style.top = '0px';
                menu.style.left = '0px';
                menu.style.right = 'auto';

                const menuWidth = menu.offsetWidth || 192;
                const menuHeight = menu.offsetHeight || 180;
                const pad = 10;
                const vw = window.innerWidth;
                const vh = window.innerHeight;

                // Ala WhatsApp Web: menempel tepat di bawah tombol panah (⌄), atau ke atas jika dekat batas bawah layar
                let top;
                if (anchorRect.bottom + 6 + menuHeight <= vh - pad) {
                    top = anchorRect.bottom + 6;
                } else if (anchorRect.top - 6 - menuHeight >= pad) {
                    top = anchorRect.top - 6 - menuHeight;
                } else {
                    top = Math.max(pad, vh - menuHeight - pad);
                }
                top = Math.max(pad, Math.min(top, vh - menuHeight - pad));

                // Sejajarkan persis dekat tombol panah (⌄) di dalam lebar gelembung agar tidak pernah jauh terpisah
                let left;
                if (isMine) {
                    left = anchorRect.right - menuWidth;
                } else {
                    left = Math.max(bubbleRect.left, anchorRect.right - menuWidth);
                }
                left = Math.max(pad, Math.min(left, vw - menuWidth - pad));

                menu.style.top = Math.round(top) + 'px';
                menu.style.left = Math.round(left) + 'px';
                menu.style.visibility = '';
                openMessageMenu = menu;
                if (btn) btn.setAttribute('aria-expanded', 'true');
            } else {
                resetMessageMenuPosition(menu);
            }
        }

        // Modal Penampil Foto Penuh (Lightbox) ala WhatsApp (Mendukung Foto Biasa & Foto Sekali Lihat)
        const imageViewerModal = document.getElementById('chat-image-viewer-modal');
        const imageViewerImg = document.getElementById('chat-image-viewer-img');
        const imageViewerStage = document.getElementById('chat-image-viewer-stage');
        const imageViewerSender = document.getElementById('chat-image-viewer-sender');
        const imageViewerMeta = document.getElementById('chat-image-viewer-meta');
        const imageViewerViewOnceBadge = document.getElementById('chat-image-viewer-viewonce-badge');
        const imageViewerCaptionBar = document.getElementById('chat-image-viewer-caption-bar');
        const imageViewerCaption = document.getElementById('chat-image-viewer-caption');
        const imageViewerZoomBtn = document.getElementById('chat-image-viewer-zoom-btn');
        const imageViewerZoomIcon = document.getElementById('chat-image-viewer-zoom-icon');
        const imageViewerDownloadBtn = document.getElementById('chat-image-viewer-download-btn');
        const imageViewerCloseBtn = document.getElementById('chat-image-viewer-close-btn');
        let imageViewerZoomed = false;
        let imageViewerCurrentSrc = '';
        let imageViewerCurrentName = 'foto.jpg';
        let imageViewerActiveViewOnce = null;

        function setImageViewerZoom(zoomed) {
            imageViewerZoomed = Boolean(zoomed);
            if (!imageViewerImg) return;
            if (imageViewerZoomed) {
                imageViewerImg.classList.remove('max-h-[80dvh]', 'max-w-[94vw]', 'cursor-zoom-in');
                imageViewerImg.classList.add('max-w-none', 'max-h-none', 'cursor-zoom-out');
                imageViewerImg.style.width = Math.min(window.innerWidth * 1.8, Math.max(imageViewerImg.naturalWidth || 900, window.innerWidth)) + 'px';
            } else {
                imageViewerImg.classList.add('max-h-[80dvh]', 'max-w-[94vw]', 'cursor-zoom-in');
                imageViewerImg.classList.remove('max-w-none', 'max-h-none', 'cursor-zoom-out');
                imageViewerImg.style.width = '';
            }
            if (imageViewerZoomIcon) {
                imageViewerZoomIcon.className = imageViewerZoomed
                    ? 'fa-solid fa-magnifying-glass-minus text-sm'
                    : 'fa-solid fa-magnifying-glass-plus text-sm';
            }
        }

        function openChatImageViewer(trigger) {
            if (!imageViewerModal || !imageViewerImg || !trigger) return;
            const src = trigger.getAttribute('data-image-src') || trigger.querySelector('img')?.src || '';
            if (!src) return;
            const row = trigger.closest('[data-message-id]');
            const imgName = trigger.getAttribute('data-image-name') || row?.getAttribute('data-download-name') || 'Foto';
            const imgSize = trigger.getAttribute('data-image-size') || '';
            const senderName = row?.getAttribute('data-sender-name') || 'Foto';
            const footerTime = row?.querySelector('[data-message-footer]')?.textContent?.replace(/Diedit\s*·\s*/i, '').trim() || '';
            const caption = (row?.getAttribute('data-message-body') || '').trim();

            imageViewerActiveViewOnce = null;
            imageViewerCurrentSrc = src;
            imageViewerCurrentName = imgName;
            setImageViewerZoom(false);
            imageViewerImg.src = src;
            imageViewerImg.alt = imgName;

            if (imageViewerViewOnceBadge) imageViewerViewOnceBadge.classList.add('hidden');
            if (imageViewerDownloadBtn) imageViewerDownloadBtn.classList.remove('hidden');
            if (imageViewerSender) {
                imageViewerSender.textContent = senderName + (footerTime ? (' · ' + footerTime) : '');
            }
            if (imageViewerMeta) {
                imageViewerMeta.textContent = imgName + (imgSize ? (' · ' + imgSize) : '');
            }
            if (imageViewerCaptionBar && imageViewerCaption) {
                if (caption) {
                    imageViewerCaption.textContent = caption;
                    imageViewerCaptionBar.classList.remove('hidden');
                } else {
                    imageViewerCaption.textContent = '';
                    imageViewerCaptionBar.classList.add('hidden');
                }
            }

            closeAllMessageMenus(null);
            imageViewerModal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        async function openViewOncePhoto(row, triggerBtn) {
            if (!row || !imageViewerModal || !imageViewerImg) return;
            if (row.getAttribute('data-is-view-once-opened') === '1') {
                showChatActionToast('Foto sekali lihat ini sudah dibuka.');
                return;
            }
            const attUrl = row.getAttribute('data-attachment-url') || '';
            const openUrl = row.getAttribute('data-view-once-url') || '';
            if (!attUrl || !openUrl) {
                markRowViewOnceOpenedInUi(row);
                showChatActionToast('Foto sekali lihat sudah tidak tersedia.');
                return;
            }

            const isE2eeRow = row.getAttribute('data-is-e2ee') === '1';
            if (isE2eeRow && (!sharedKey || !window.SipkaretE2EE)) {
                showChatActionToast('Kunci E2EE belum aktif untuk membuka foto sekali lihat.');
                return;
            }

            if (triggerBtn) triggerBtn.disabled = true;
            try {
                const res = await fetch(attUrl, { credentials: 'same-origin' });
                if (!res.ok) {
                    markRowViewOnceOpenedInUi(row);
                    throw new Error('Foto sekali lihat sudah dibuka atau terhapus.');
                }

                let blobUrl = '';
                let displayName = row.getAttribute('data-download-name') || 'Foto sekali lihat';
                if (isE2eeRow) {
                    let meta = { name: displayName, mime: 'image/jpeg' };
                    const encMeta = row.getAttribute('data-attachment-meta-encrypted') || '';
                    if (encMeta && encMeta.startsWith(window.SipkaretE2EE.PREFIX)) {
                        const plainMetaJson = await window.SipkaretE2EE.decryptText(sharedKey, encMeta);
                        meta = Object.assign(meta, JSON.parse(plainMetaJson));
                    }
                    const encBuf = await res.arrayBuffer();
                    const plainBlob = await window.SipkaretE2EE.decryptFileBytes(sharedKey, encBuf, meta.mime || 'image/jpeg');
                    blobUrl = URL.createObjectURL(plainBlob);
                    displayName = meta.name || displayName;
                } else {
                    const plainBlob = await res.blob();
                    blobUrl = URL.createObjectURL(plainBlob);
                }

                // Segera konsumsikan di server agar file asli dihapus permanen dan pengirim melihat status "Dibuka"
                const csrfToken = getCsrfToken();
                fetch(openUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                }).then(function() {
                    pollMessages();
                }).catch(function() {});

                const senderName = row.getAttribute('data-sender-name') || 'Foto';
                const footerTime = row.querySelector('[data-message-footer]')?.textContent?.replace(/Diedit\s*·\s*/i, '').trim() || '';
                const caption = (row.getAttribute('data-message-body') || '').trim();

                imageViewerActiveViewOnce = { row: row, blobUrl: blobUrl };
                imageViewerCurrentSrc = '';
                imageViewerCurrentName = '';
                setImageViewerZoom(false);
                imageViewerImg.src = blobUrl;
                imageViewerImg.alt = displayName;

                if (imageViewerViewOnceBadge) imageViewerViewOnceBadge.classList.remove('hidden');
                if (imageViewerDownloadBtn) imageViewerDownloadBtn.classList.add('hidden');
                if (imageViewerSender) {
                    imageViewerSender.textContent = senderName + (footerTime ? (' · ' + footerTime) : '');
                }
                if (imageViewerMeta) {
                    imageViewerMeta.textContent = 'Otomatis hilang setelah ditutup';
                }
                if (imageViewerCaptionBar && imageViewerCaption) {
                    imageViewerCaption.textContent = caption
                        ? (caption + '\n(Foto sekali lihat · Tidak dapat dibuka kembali setelah ditutup)')
                        : 'Foto sekali lihat · Tidak dapat dibuka kembali setelah ditutup';
                    imageViewerCaptionBar.classList.remove('hidden');
                }

                closeAllMessageMenus(null);
                imageViewerModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } catch (err) {
                showChatActionToast(err.message || 'Gagal membuka foto sekali lihat.');
            } finally {
                if (triggerBtn) triggerBtn.disabled = false;
            }
        }

        function closeChatImageViewer() {
            if (!imageViewerModal) return;
            imageViewerModal.classList.add('hidden');
            setImageViewerZoom(false);
            if (imageViewerImg) imageViewerImg.src = '';
            if (imageViewerViewOnceBadge) imageViewerViewOnceBadge.classList.add('hidden');
            if (imageViewerDownloadBtn) imageViewerDownloadBtn.classList.remove('hidden');
            if (imageViewerActiveViewOnce) {
                const vo = imageViewerActiveViewOnce;
                imageViewerActiveViewOnce = null;
                if (vo.blobUrl) URL.revokeObjectURL(vo.blobUrl);
                if (vo.row) markRowViewOnceOpenedInUi(vo.row);
            }
            document.body.style.overflow = '';
        }

        if (imageViewerImg) {
            imageViewerImg.addEventListener('contextmenu', function(ev) {
                if (imageViewerActiveViewOnce) ev.preventDefault();
            });
        }

        // ===== Modal Teruskan Pesan (Forward) ala WhatsApp =====
        function closeForwardModal() {
            if (forwardModal) forwardModal.classList.add('hidden');
            activeForwardRow = null;
            if (forwardError) {
                forwardError.textContent = '';
                forwardError.classList.add('hidden');
            }
            if (forwardSearchInput) forwardSearchInput.value = '';
            document.querySelectorAll('[data-forward-item]').forEach(function(item) {
                item.classList.remove('hidden');
                const cb = item.querySelector('[data-forward-checkbox]');
                if (cb) cb.checked = false;
            });
            updateForwardSelectionCount();
        }

        function updateForwardSelectionCount() {
            const checked = document.querySelectorAll('[data-forward-checkbox]:checked').length;
            if (forwardCountEl) forwardCountEl.textContent = checked + ' dipilih';
            if (forwardSubmitBtn) forwardSubmitBtn.disabled = checked === 0;
            if (forwardSubmitLabel) {
                forwardSubmitLabel.textContent = checked > 0 ? ('Teruskan (' + checked + ')') : 'Teruskan';
            }
        }

        function openForwardModal(row) {
            if (!row || !forwardModal) return;
            if (row.getAttribute('data-is-deleted-all') === '1' || row.getAttribute('data-is-view-once') === '1') {
                showChatActionToast('Pesan ini tidak dapat diteruskan.');
                return;
            }
            const rowIsE2ee = row.getAttribute('data-is-e2ee') === '1';
            const rowHasCipher = Boolean(row.getAttribute('data-cipher-body'));
            if (rowIsE2ee && rowHasCipher && !row.getAttribute('data-decrypted-cipher')) {
                showChatActionToast('Pesan terenkripsi belum didekripsi sehingga belum bisa diteruskan.');
                return;
            }

            closeForwardModal();
            activeForwardRow = row;

            const plainBody = (row.getAttribute('data-message-body') || '').trim();
            const imgEl = row.querySelector('img:not([data-reply-card-thumb])');
            const thumbSrc = imgEl && imgEl.src ? imgEl.src : '';
            const hasAtt = row.getAttribute('data-has-attachment') === '1';
            const isVn = Boolean(row.querySelector('[data-vn-player]'));
            const kg = row.getAttribute('data-offer-kg') || '';
            const price = row.getAttribute('data-offer-price') || '';

            if (forwardPreviewThumb) {
                if (thumbSrc) {
                    forwardPreviewThumb.src = thumbSrc;
                    forwardPreviewThumb.classList.remove('hidden');
                } else {
                    forwardPreviewThumb.src = '';
                    forwardPreviewThumb.classList.add('hidden');
                }
            }
            if (forwardPreviewText) {
                if (thumbSrc) {
                    forwardPreviewText.textContent = plainBody ? ('📷 ' + plainBody) : ('📷 ' + (row.getAttribute('data-download-name') || 'Foto'));
                } else if (isVn) {
                    forwardPreviewText.textContent = '🎤 Pesan Suara';
                } else if (hasAtt) {
                    forwardPreviewText.textContent = '📎 ' + (row.getAttribute('data-download-name') || 'Lampiran') + (plainBody ? (' — ' + plainBody) : '');
                } else if (plainBody) {
                    forwardPreviewText.textContent = plainBody;
                } else if (kg || price) {
                    forwardPreviewText.textContent = '⚖️ Tawaran Getah' + (kg ? (' ' + formatKg(kg) + ' Kg') : '') + (price ? (' · ' + formatRupiah(price) + '/Kg') : '');
                } else {
                    forwardPreviewText.textContent = 'Pesan';
                }
            }

            forwardModal.classList.remove('hidden');
            if (forwardSearchInput) forwardSearchInput.focus();
        }

        if (forwardCloseBtn) forwardCloseBtn.addEventListener('click', closeForwardModal);
        if (forwardCancelBtn) forwardCancelBtn.addEventListener('click', closeForwardModal);
        if (forwardModal) {
            forwardModal.addEventListener('click', function(ev) {
                if (ev.target === forwardModal) closeForwardModal();
            });
        }
        if (forwardSearchInput) {
            forwardSearchInput.addEventListener('input', function() {
                const q = forwardSearchInput.value.trim().toLowerCase();
                document.querySelectorAll('[data-forward-item]').forEach(function(item) {
                    const hay = item.getAttribute('data-forward-search') || '';
                    item.classList.toggle('hidden', q !== '' && !hay.includes(q));
                });
            });
        }
        document.querySelectorAll('[data-forward-checkbox]').forEach(function(cb) {
            cb.addEventListener('change', updateForwardSelectionCount);
        });

        if (forwardSubmitBtn) {
            forwardSubmitBtn.addEventListener('click', async function() {
                if (!activeForwardRow) return;
                const selectedItems = Array.from(document.querySelectorAll('[data-forward-item]')).filter(function(item) {
                    const cb = item.querySelector('[data-forward-checkbox]');
                    return cb && cb.checked;
                });
                if (selectedItems.length === 0) return;

                forwardSubmitBtn.disabled = true;
                if (forwardSubmitLabel) forwardSubmitLabel.textContent = 'Meneruskan...';
                if (forwardError) forwardError.classList.add('hidden');

                try {
                    const row = activeForwardRow;
                    const plainBody = (row.getAttribute('data-message-body') || '').trim();
                    const offerKg = row.getAttribute('data-offer-kg') || '';
                    const offerPrice = row.getAttribute('data-offer-price') || '';
                    const hasAtt = row.getAttribute('data-has-attachment') === '1';
                    const csrfToken = getCsrfToken();

                    let forwardFile = null;
                    if (hasAtt) {
                        const dlUrl = row.getAttribute('data-download-url') || row.getAttribute('data-attachment-url') || '';
                        const dlName = row.getAttribute('data-download-name') || 'lampiran';
                        if (!dlUrl) {
                            throw new Error('Lampiran belum siap didekripsi. Tunggu sebentar lalu coba lagi.');
                        }
                        const fRes = await fetch(dlUrl, { credentials: 'same-origin' });
                        if (!fRes.ok) throw new Error('Gagal menyiapkan lampiran untuk diteruskan.');
                        const fBlob = await fRes.blob();
                        forwardFile = new File([fBlob], dlName, { type: fBlob.type || 'application/octet-stream' });
                    }

                    const outgoingPlain = '[[fwd]]' + (plainBody !== '' ? ('\n' + plainBody) : '');
                    let successCount = 0;
                    let lastOtherShowUrl = '';
                    let lastTargetName = '';

                    for (let i = 0; i < selectedItems.length; i++) {
                        const item = selectedItems[i];
                        let targetConvId = Number(item.getAttribute('data-forward-conv-id') || '0');
                        let targetSendUrl = item.getAttribute('data-forward-send-url') || '';
                        let targetShowUrl = item.getAttribute('data-forward-show-url') || '';
                        let targetPeerKey = item.getAttribute('data-forward-peer-key') || '';
                        const targetUserId = Number(item.getAttribute('data-forward-user-id') || '0');
                        const targetName = item.getAttribute('data-forward-name') || 'Penerima';

                        if (!targetConvId || !targetSendUrl) {
                            const ensureRes = await fetch(ensureConversationUrl, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: JSON.stringify({ target_user_id: targetUserId })
                            });
                            const ensureData = await ensureRes.json();
                            if (!ensureRes.ok || !ensureData.ok) {
                                throw new Error(ensureData.message || ('Gagal menyiapkan percakapan dengan ' + targetName));
                            }
                            targetConvId = Number(ensureData.conversation_id);
                            targetSendUrl = ensureData.send_url;
                            targetShowUrl = ensureData.show_url;
                            targetPeerKey = ensureData.counterpart_public_key || targetPeerKey;
                            item.setAttribute('data-forward-conv-id', String(targetConvId));
                            item.setAttribute('data-forward-send-url', targetSendUrl);
                            item.setAttribute('data-forward-show-url', targetShowUrl);
                            if (targetPeerKey) item.setAttribute('data-forward-peer-key', targetPeerKey);
                        }

                        const targetKey = (myPrivateKey && targetPeerKey && window.SipkaretE2EE)
                            ? await getInboxConversationKey(targetConvId, targetPeerKey)
                            : null;

                        const fd = new FormData();
                        if (offerKg) fd.set('offer_kg', offerKg);
                        if (offerPrice) fd.set('offer_price', offerPrice);

                        if (targetKey) {
                            fd.set('is_e2ee', '1');
                            const encBody = await window.SipkaretE2EE.encryptText(targetKey, outgoingPlain);
                            fd.set('body', encBody);
                            if (forwardFile) {
                                const encAtt = await window.SipkaretE2EE.encryptFile(targetKey, forwardFile);
                                fd.set('attachment_meta_encrypted', encAtt.encryptedMeta);
                                fd.set('attachment', encAtt.blob, 'lampiran-terenkripsi.enc');
                            }
                        } else {
                            fd.set('is_e2ee', '0');
                            fd.set('body', outgoingPlain);
                            if (forwardFile) {
                                fd.set('attachment', forwardFile, forwardFile.name);
                            }
                        }

                        const sendRes = await fetch(targetSendUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: fd
                        });
                        const sendData = await sendRes.json();
                        if (!sendRes.ok || !sendData.ok) {
                            const firstErr = sendData?.errors ? Object.values(sendData.errors)[0]?.[0] : null;
                            throw new Error(firstErr || sendData.message || ('Gagal meneruskan pesan ke ' + targetName));
                        }

                        successCount++;
                        lastTargetName = targetName;
                        if (targetConvId === conversationId && sendData.message) {
                            appendMessageBubble(sendData.message);
                            scrollToBottom(true);
                        } else if (targetShowUrl) {
                            lastOtherShowUrl = targetShowUrl;
                        }
                    }

                    closeForwardModal();
                    if (window.sipkaretSound) window.sipkaretSound.playSentPop();
                    pollMessages();

                    if (successCount === 1 && lastOtherShowUrl) {
                        showChatActionToast('Pesan diteruskan ke ' + lastTargetName, 'Buka', lastOtherShowUrl);
                    } else if (successCount === 1) {
                        showChatActionToast('Pesan diteruskan ke ' + lastTargetName);
                    } else {
                        showChatActionToast('Pesan diteruskan ke ' + successCount + ' penerima');
                    }
                } catch (err) {
                    if (forwardError) {
                        forwardError.textContent = err.message || 'Gagal meneruskan pesan.';
                        forwardError.classList.remove('hidden');
                    }
                    updateForwardSelectionCount();
                }
            });
        }

        if (imageViewerCloseBtn) imageViewerCloseBtn.addEventListener('click', closeChatImageViewer);
        if (imageViewerZoomBtn) imageViewerZoomBtn.addEventListener('click', function() { setImageViewerZoom(!imageViewerZoomed); });
        if (imageViewerImg) imageViewerImg.addEventListener('click', function(ev) { ev.stopPropagation(); setImageViewerZoom(!imageViewerZoomed); });
        if (imageViewerStage) {
            imageViewerStage.addEventListener('click', function(ev) {
                if (ev.target === imageViewerStage) closeChatImageViewer();
            });
        }
        if (imageViewerDownloadBtn) {
            imageViewerDownloadBtn.addEventListener('click', function() {
                if (!imageViewerCurrentSrc) return;
                const a = document.createElement('a');
                a.href = imageViewerCurrentSrc;
                a.download = imageViewerCurrentName || 'foto.jpg';
                document.body.appendChild(a);
                a.click();
                a.remove();
            });
        }

        if (box) {
            box.addEventListener('scroll', function() {
                if (openMessageMenu) closeAllMessageMenus(null);
            }, { passive: true });
        }
        window.addEventListener('resize', function() {
            if (openMessageMenu) closeAllMessageMenus(null);
        });

        if (box) {
            box.addEventListener('click', function(e) {
                const editBtn = e.target.closest('[data-action="edit-message"]');
                if (editBtn) {
                    closeAllMessageMenus(null);
                    const row = editBtn.closest('[data-message-id]');
                    if (!row || !editModal || !editTextarea) return;
                    const rowIsE2ee = row.getAttribute('data-is-e2ee') === '1';
                    const rowHasCipher = Boolean(row.getAttribute('data-cipher-body'));
                    if (rowIsE2ee && rowHasCipher && !row.getAttribute('data-decrypted-cipher')) {
                        if (e2eeNeedsUnlock && cachedBackupPayload && e2eeUnlockModal) {
                            e2eeUnlockModal.classList.remove('hidden');
                        } else if (errEl) {
                            errEl.textContent = 'Pesan terenkripsi E2EE belum dapat didekripsi dengan kunci perangkat ini sehingga tidak dapat diubah.';
                            errEl.classList.remove('hidden');
                        }
                        return;
                    }
                    activeEditRow = row;
                    editTextarea.value = row.getAttribute('data-message-body') || '';
                    const hasAttachment = row.getAttribute('data-has-attachment') === '1';
                    if (editHint) {
                        editHint.textContent = hasAttachment
                            ? 'Maksimal 1.000 karakter. Boleh dikosongkan karena pesan memiliki lampiran.'
                            : 'Maksimal 1.000 karakter. Isi pesan teks wajib diisi.';
                    }
                    if (editError) editError.classList.add('hidden');
                    editModal.classList.remove('hidden');
                    setTimeout(() => {
                        editTextarea.focus();
                        editTextarea.setSelectionRange(editTextarea.value.length, editTextarea.value.length);
                    }, 30);
                    return;
                }

                const deleteBtn = e.target.closest('[data-action="delete-message"]');
                if (deleteBtn) {
                    closeAllMessageMenus(null);
                    const row = deleteBtn.closest('[data-message-id]');
                    if (!row || !deleteModal) return;
                    activeDeleteRow = row;
                    const isMineRow = Number(row.getAttribute('data-sender-id')) === currentUserId;
                    const isDeletedAll = row.getAttribute('data-is-deleted-all') === '1';
                    const isViewOnceRow = row.getAttribute('data-is-view-once') === '1';
                    const msgText = (row.getAttribute('data-message-body') || '').trim();
                    const hasAttachment = row.getAttribute('data-has-attachment') === '1';
                    const rowIsE2ee = row.getAttribute('data-is-e2ee') === '1';

                    if (deleteEveryoneBtn) {
                        deleteEveryoneBtn.classList.toggle('hidden', !isMineRow || isDeletedAll);
                    }
                    if (deleteModalDesc) {
                        deleteModalDesc.textContent = (isMineRow && !isDeletedAll)
                            ? 'Hapus untuk Semua Orang akan menampilkan keterangan bahwa pesan telah dihapus, sedangkan Hapus untuk Saya hanya menghapus di layar Anda.'
                            : 'Pesan ini hanya akan dihapus dari tampilan chat Anda dan tetap terlihat oleh lawan bicara.';
                    }
                    if (deletePreview) {
                        if (isDeletedAll) {
                            deletePreview.textContent = 'Pesan ini telah dihapus';
                        } else if (isViewOnceRow) {
                            deletePreview.textContent = '① Foto sekali lihat';
                        } else if (msgText !== '') {
                            deletePreview.textContent = msgText;
                        } else if (rowIsE2ee && row.getAttribute('data-cipher-body')) {
                            deletePreview.textContent = '[Pesan terenkripsi E2EE]';
                        } else if (hasAttachment) {
                            deletePreview.textContent = '[Lampiran foto / file]';
                        } else {
                            deletePreview.textContent = '[Pesan tawaran]';
                        }
                    }
                    if (deleteError) deleteError.classList.add('hidden');
                    deleteModal.classList.remove('hidden');
                    return;
                }

                const jumpBtn = e.target.closest('[data-action="jump-reply"]');
                if (jumpBtn) {
                    e.stopPropagation();
                    jumpToQuotedMessage(jumpBtn.getAttribute('data-reply-target'));
                    return;
                }

                const replyBtn = e.target.closest('[data-action="reply-message"]');
                if (replyBtn) {
                    e.stopPropagation();
                    closeAllMessageMenus(null);
                    triggerReplyForRow(replyBtn.closest('[data-message-id]'));
                    return;
                }

                const copyBtn = e.target.closest('[data-action="copy-message"]');
                if (copyBtn) {
                    e.stopPropagation();
                    closeAllMessageMenus(null);
                    copyMessageFromRow(copyBtn.closest('[data-message-id]'));
                    return;
                }

                const forwardBtn = e.target.closest('[data-action="forward-message"]');
                if (forwardBtn) {
                    e.stopPropagation();
                    closeAllMessageMenus(null);
                    openForwardModal(forwardBtn.closest('[data-message-id]'));
                    return;
                }

                const viewOnceBtn = e.target.closest('[data-action="open-view-once"]');
                if (viewOnceBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    openViewOncePhoto(viewOnceBtn.closest('[data-message-id]'), viewOnceBtn);
                    return;
                }

                const reactBtn = e.target.closest('[data-action="react-emoji"]');
                if (reactBtn) {
                    e.stopPropagation();
                    const row = reactBtn.closest('[data-message-id]');
                    const emoji = reactBtn.getAttribute('data-emoji') || '';
                    toggleReactionOnRow(row, emoji);
                    closeAllMessageMenus(null);
                    return;
                }

                const downloadBtn = e.target.closest('[data-action="download-attachment"]');
                if (downloadBtn) {
                    e.stopPropagation();
                    closeAllMessageMenus(null);
                    const row = downloadBtn.closest('[data-message-id]');
                    if (!row) return;
                    const dlUrl = row.getAttribute('data-download-url') || row.getAttribute('data-attachment-url') || '';
                    const dlName = row.getAttribute('data-download-name') || 'lampiran';
                    if (!dlUrl) return;
                    const a = document.createElement('a');
                    a.href = dlUrl;
                    a.download = dlName;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    return;
                }

                const imageViewerTrigger = e.target.closest('[data-action="open-image-viewer"]');
                if (imageViewerTrigger) {
                    e.preventDefault();
                    e.stopPropagation();
                    openChatImageViewer(imageViewerTrigger);
                    return;
                }

                const toggleBtn = e.target.closest('[data-action="toggle-msg-menu"]');
                if (toggleBtn) {
                    e.stopPropagation();
                    toggleMessageMenu(toggleBtn.closest('[data-chat-bubble]'));
                    return;
                }

                // Klik langsung gelembung pesan (seperti WhatsApp), abaikan klik tautan lampiran, foto, sekali lihat, pemutar audio VN, kutipan balasan, atau seleksi teks
                if (e.target.closest('a, audio, [data-vn-player], [data-action="jump-reply"], [data-action="open-image-viewer"], [data-action="open-view-once"], [data-msg-menu]')) return;
                const selection = window.getSelection ? window.getSelection().toString() : '';
                if (selection && selection.length > 0) return;

                const myBubble = e.target.closest('[data-chat-bubble="mine"]');
                if (myBubble) {
                    toggleMessageMenu(myBubble);
                } else {
                    closeAllMessageMenus(null);
                }
            });
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('[data-chat-bubble]')) {
                closeAllMessageMenus(null);
            }
        });

        if (editCloseBtn) editCloseBtn.addEventListener('click', closeEditModal);
        if (editCancelBtn) editCancelBtn.addEventListener('click', closeEditModal);
        if (deleteCancelBtn) deleteCancelBtn.addEventListener('click', closeDeleteModal);
        if (editModal) {
            editModal.addEventListener('click', (e) => {
                if (e.target === editModal) closeEditModal();
            });
        }
        if (deleteModal) {
            deleteModal.addEventListener('click', (e) => {
                if (e.target === deleteModal) closeDeleteModal();
            });
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeAllMessageMenus(null);
                if (imageViewerModal && !imageViewerModal.classList.contains('hidden')) closeChatImageViewer();
                if (forwardModal && !forwardModal.classList.contains('hidden')) closeForwardModal();
                if (editModal && !editModal.classList.contains('hidden')) closeEditModal();
                if (deleteModal && !deleteModal.classList.contains('hidden')) closeDeleteModal();
                if (e2eeModal && !e2eeModal.classList.contains('hidden')) e2eeModal.classList.add('hidden');
                if (e2eeUnlockModal && !e2eeUnlockModal.classList.contains('hidden')) e2eeUnlockModal.classList.add('hidden');
            }
        });

        if (editForm && editTextarea) {
            editForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                if (!activeEditRow) return;
                const editUrl = activeEditRow.getAttribute('data-edit-url');
                if (!editUrl) return;

                const newBody = editTextarea.value.trim();
                const hasAttachment = activeEditRow.getAttribute('data-has-attachment') === '1';
                if (!newBody && !hasAttachment) {
                    if (editError) {
                        editError.textContent = 'Isi pesan tidak boleh kosong.';
                        editError.classList.remove('hidden');
                    }
                    return;
                }

                if (editSaveBtn) editSaveBtn.disabled = true;
                if (editError) editError.classList.add('hidden');

                try {
                    const rowIsE2ee = activeEditRow.getAttribute('data-is-e2ee') === '1';
                    const useE2ee = Boolean(sharedKey && window.SipkaretE2EE);
                    if (rowIsE2ee && !useE2ee) {
                        throw new Error('Kunci E2EE belum aktif di perangkat ini. Buka kunci E2EE terlebih dahulu.');
                    }

                    const existingReplyPrefix = activeEditRow.getAttribute('data-reply-prefix') || '';
                    const fullEditPlain = existingReplyPrefix + newBody;
                    let payloadBody = fullEditPlain;
                    if (fullEditPlain !== '' && useE2ee) {
                        payloadBody = await window.SipkaretE2EE.encryptText(sharedKey, fullEditPlain);
                    }

                    const csrfToken = getCsrfToken();
                    const res = await fetch(editUrl, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            body: payloadBody,
                            is_e2ee: useE2ee
                        })
                    });
                    const data = await res.json();
                    if (!res.ok || !data.ok) {
                        throw new Error(data.message || 'Gagal mengubah pesan.');
                    }
                    syncMessageBodyAndEditedState(activeEditRow, data.message);
                    closeEditModal();
                    pollMessages();
                } catch (err) {
                    if (editError) {
                        editError.textContent = err.message || 'Gagal mengubah pesan.';
                        editError.classList.remove('hidden');
                    }
                } finally {
                    if (editSaveBtn) editSaveBtn.disabled = false;
                }
            });
        }

        async function executeDeleteWithScope(scope) {
            if (!activeDeleteRow) return;
            const deleteUrl = activeDeleteRow.getAttribute('data-delete-url');
            if (!deleteUrl) return;

            if (deleteEveryoneBtn) deleteEveryoneBtn.disabled = true;
            if (deleteMeBtn) deleteMeBtn.disabled = true;
            if (deleteError) deleteError.classList.add('hidden');

            try {
                const csrfToken = getCsrfToken();
                const res = await fetch(deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ scope: scope })
                });
                const data = await res.json();
                if (!res.ok || !data.ok) {
                    throw new Error(data.message || 'Gagal menghapus pesan.');
                }
                if (scope === 'everyone' && data.message) {
                    syncMessageBodyAndEditedState(activeDeleteRow, data.message);
                    showChatActionToast('Pesan dihapus untuk semua orang');
                } else {
                    removeMessageRow(activeDeleteRow);
                    showChatActionToast('Pesan dihapus untuk Anda');
                }
                closeDeleteModal();
                pollMessages();
            } catch (err) {
                if (deleteError) {
                    deleteError.textContent = err.message || 'Gagal menghapus pesan.';
                    deleteError.classList.remove('hidden');
                }
            } finally {
                if (deleteEveryoneBtn) deleteEveryoneBtn.disabled = false;
                if (deleteMeBtn) deleteMeBtn.disabled = false;
            }
        }

        if (deleteEveryoneBtn) {
            deleteEveryoneBtn.addEventListener('click', function() { executeDeleteWithScope('everyone'); });
        }
        if (deleteMeBtn) {
            deleteMeBtn.addEventListener('click', function() { executeDeleteWithScope('me'); });
        }

        const replyBar = document.getElementById('chat-reply-bar');
        const replySenderEl = document.getElementById('chat-reply-sender');
        const replySnippetEl = document.getElementById('chat-reply-snippet');
        const replyThumbEl = document.getElementById('chat-reply-thumb');
        const replyClearBtn = document.getElementById('chat-reply-clear');

        function triggerReplyForRow(row) {
            if (!row || row.getAttribute('data-is-deleted-all') === '1') return;
            const msgId = row.getAttribute('data-message-id') || '';
            if (!msgId) return;
            const senderName = row.getAttribute('data-sender-name') || (Number(row.getAttribute('data-sender-id')) === currentUserId ? 'Anda' : @json($counterpart->displayName()));
            const plainBody = (row.getAttribute('data-message-body') || '').trim();
            const isViewOnceRow = row.getAttribute('data-is-view-once') === '1';
            const imgEl = !isViewOnceRow ? row.querySelector('img:not([data-reply-card-thumb])') : null;
            const thumbSrc = imgEl && imgEl.src ? imgEl.src : '';

            let snippet = plainBody;
            if (isViewOnceRow) {
                snippet = plainBody ? ('① Foto · ' + plainBody) : '① Foto sekali lihat';
            } else if (thumbSrc) {
                snippet = plainBody ? ('📷 ' + plainBody) : '📷 Foto';
            } else if (!snippet) {
                if (row.querySelector('[data-vn-player]')) {
                    snippet = '🎤 Pesan Suara';
                } else if (row.getAttribute('data-has-attachment') === '1') {
                    snippet = '📎 ' + (row.getAttribute('data-download-name') || 'Lampiran');
                } else {
                    snippet = 'Pesan';
                }
            }
            setReplySelection({ id: msgId, sender: senderName, snippet: snippet, thumbSrc: thumbSrc });
        }

        function setReplySelection(replyObj) {
            activeReply = replyObj;
            if (!replyBar) return;
            if (replySenderEl) replySenderEl.textContent = replyObj.sender || 'Pengguna';
            if (replySnippetEl) replySnippetEl.textContent = replyObj.snippet || 'Pesan';
            if (replyThumbEl) {
                if (replyObj.thumbSrc) {
                    replyThumbEl.src = replyObj.thumbSrc;
                    replyThumbEl.classList.remove('hidden');
                } else {
                    replyThumbEl.src = '';
                    replyThumbEl.classList.add('hidden');
                }
            }
            replyBar.classList.remove('hidden');
            replyBar.classList.add('flex');
            if (textarea) textarea.focus();
        }

        function clearReplySelection() {
            activeReply = null;
            if (replyBar) {
                replyBar.classList.add('hidden');
                replyBar.classList.remove('flex');
            }
            if (replyThumbEl) {
                replyThumbEl.src = '';
                replyThumbEl.classList.add('hidden');
            }
        }

        if (replyClearBtn) {
            replyClearBtn.addEventListener('click', clearReplySelection);
        }

        // Geser kanan (Swipe-to-Reply di HP) & klik ganda (Desktop) pada gelembung pesan ala WhatsApp
        if (box) {
            let swipeRow = null;
            let swipeBubble = null;
            let swipeStartX = 0;
            let swipeStartY = 0;
            let swipeDeltaX = 0;
            let swipeLockedHorizontal = false;

            box.addEventListener('touchstart', function(ev) {
                if (ev.touches.length !== 1) return;
                if (ev.target.closest('a, audio, [data-vn-player], [data-msg-menu], button')) return;
                const bubble = ev.target.closest('[data-chat-bubble]');
                const row = bubble ? bubble.closest('[data-message-id]') : null;
                if (!bubble || !row) return;
                swipeRow = row;
                swipeBubble = bubble;
                swipeStartX = ev.touches[0].clientX;
                swipeStartY = ev.touches[0].clientY;
                swipeDeltaX = 0;
                swipeLockedHorizontal = false;
            }, { passive: true });

            box.addEventListener('touchmove', function(ev) {
                if (!swipeBubble || ev.touches.length !== 1) return;
                const dx = ev.touches[0].clientX - swipeStartX;
                const dy = Math.abs(ev.touches[0].clientY - swipeStartY);
                if (!swipeLockedHorizontal) {
                    if (dy > 14 && dy > Math.abs(dx)) {
                        swipeBubble = null;
                        swipeRow = null;
                        return;
                    }
                    if (dx > 12) {
                        swipeLockedHorizontal = true;
                    }
                }
                if (swipeLockedHorizontal && dx > 0) {
                    swipeDeltaX = Math.min(54, dx);
                    swipeBubble.style.transform = 'translateX(' + swipeDeltaX + 'px)';
                }
            }, { passive: true });

            function finishSwipeReply() {
                if (!swipeBubble) return;
                const shouldReply = swipeDeltaX >= 40;
                const targetRow = swipeRow;
                swipeBubble.style.transition = 'transform 150ms ease';
                swipeBubble.style.transform = '';
                const b = swipeBubble;
                setTimeout(function() { b.style.transition = ''; }, 160);
                swipeBubble = null;
                swipeRow = null;
                swipeDeltaX = 0;
                swipeLockedHorizontal = false;
                if (shouldReply && targetRow) {
                    triggerReplyForRow(targetRow);
                }
            }

            box.addEventListener('touchend', finishSwipeReply, { passive: true });
            box.addEventListener('touchcancel', finishSwipeReply, { passive: true });

            box.addEventListener('dblclick', function(ev) {
                if (ev.target.closest('a, audio, [data-vn-player], [data-msg-menu], button')) return;
                const row = ev.target.closest('[data-message-id]');
                if (row) {
                    triggerReplyForRow(row);
                }
            });
        }

        const fileInput = document.getElementById('chat-attachment-input');
        const previewBox = document.getElementById('chat-attachment-preview');
        const previewThumb = document.getElementById('chat-attachment-thumb');
        const previewIcon = document.getElementById('chat-attachment-icon');
        const previewName = document.getElementById('chat-attachment-name');
        const previewSize = document.getElementById('chat-attachment-size');
        const previewClear = document.getElementById('chat-attachment-clear');
        const previewInspectTrigger = document.getElementById('chat-attachment-inspect-trigger');
        const previewInspectBtn = document.getElementById('chat-attachment-inspect-btn');

        const inspectModal = document.getElementById('chat-attachment-inspect-modal');
        const inspectTitle = document.getElementById('chat-inspect-title');
        const inspectMeta = document.getElementById('chat-inspect-meta');
        const inspectStage = document.getElementById('chat-inspect-stage');
        const inspectCloseBtn = document.getElementById('chat-inspect-close-btn');
        const inspectCancelBtn = document.getElementById('chat-inspect-cancel-btn');
        const inspectChangeBtn = document.getElementById('chat-inspect-change-btn');
        const inspectSendBtn = document.getElementById('chat-inspect-send-btn');

        const serverMaxUploadBytes = {{ (int) ($serverMaxUploadBytes ?? 2097152) }};
        const safeUploadBytes = Math.max(512 * 1024, serverMaxUploadBytes - 64 * 1024);
        const imageTargetMaxBytes = Math.min(1350 * 1024, Math.floor(safeUploadBytes * 0.78));

        let selectedInspectFile = null;
        let selectedInspectUrl = null;
        let preparedAttachmentFile = null;
        let attachmentPrepPromise = null;
        let attachmentPrepToken = 0;

        function formatFileSizeLabel(bytes) {
            if (bytes >= 1048576) {
                return (bytes / 1048576).toFixed(1).replace('.', ',') + ' MB';
            }
            return Math.max(1, Math.ceil(bytes / 1024)) + ' KB';
        }

        function isCompressibleImage(file) {
            if (!file) return false;
            const mime = String(file.type || '').toLowerCase();
            if (mime === 'image/jpeg' || mime === 'image/jpg' || mime === 'image/png' || mime === 'image/webp') {
                return true;
            }
            const name = String(file.name || '').toLowerCase();
            return /\.(jpe?g|png|webp)$/.test(name);
        }

        function canvasToBlobAsync(canvas, mime, quality) {
            return new Promise(function(resolve) {
                if (typeof canvas.toBlob === 'function') {
                    canvas.toBlob(function(blob) { resolve(blob); }, mime, quality);
                } else {
                    resolve(null);
                }
            });
        }

        async function optimizeChatImageFile(file) {
            if (!isCompressibleImage(file)) {
                return { file: file, wasCompressed: false, originalSize: file.size || 0 };
            }
            const origSize = file.size || 0;
            if (origSize <= 450 * 1024 && origSize <= imageTargetMaxBytes) {
                return { file: file, wasCompressed: false, originalSize: origSize };
            }

            const tempUrl = URL.createObjectURL(file);
            try {
                const img = await new Promise(function(resolve, reject) {
                    const el = new Image();
                    el.onload = function() { resolve(el); };
                    el.onerror = function() { reject(new Error('Gambar tidak dapat dibaca.')); };
                    el.src = tempUrl;
                });

                const natW = img.naturalWidth || img.width || 0;
                const natH = img.naturalHeight || img.height || 0;
                if (natW <= 0 || natH <= 0) {
                    return { file: file, wasCompressed: false, originalSize: origSize };
                }

                const maxSides = [1600, 1280, 960];
                const qualities = [0.85, 0.74, 0.62, 0.50];
                let bestBlob = null;

                for (let s = 0; s < maxSides.length; s++) {
                    const maxSide = maxSides[s];
                    const scale = Math.min(1, maxSide / Math.max(natW, natH));
                    const w = Math.max(1, Math.round(natW * scale));
                    const h = Math.max(1, Math.round(natH * scale));

                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    if (!ctx) break;
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, w, h);
                    ctx.drawImage(img, 0, 0, w, h);

                    for (let q = 0; q < qualities.length; q++) {
                        const blob = await canvasToBlobAsync(canvas, 'image/jpeg', qualities[q]);
                        if (!blob) continue;
                        if (!bestBlob || blob.size < bestBlob.size) {
                            bestBlob = blob;
                        }
                        if (blob.size <= imageTargetMaxBytes) {
                            break;
                        }
                    }
                    if (bestBlob && bestBlob.size <= imageTargetMaxBytes) {
                        break;
                    }
                }

                if (bestBlob && (bestBlob.size < origSize || origSize > safeUploadBytes)) {
                    const baseName = String(file.name || 'foto').replace(/\.[^.]+$/, '') || 'foto';
                    const optimizedFile = new File([bestBlob], baseName + '.jpg', {
                        type: 'image/jpeg',
                        lastModified: Date.now()
                    });
                    return { file: optimizedFile, wasCompressed: true, originalSize: origSize };
                }

                return { file: file, wasCompressed: false, originalSize: origSize };
            } catch (err) {
                return { file: file, wasCompressed: false, originalSize: origSize };
            } finally {
                URL.revokeObjectURL(tempUrl);
            }
        }

        function closeAttachmentInspectModal() {
            if (inspectModal) inspectModal.classList.add('hidden');
            if (inspectStage) inspectStage.innerHTML = '';
        }

        function revokeInspectUrl() {
            if (selectedInspectUrl) {
                URL.revokeObjectURL(selectedInspectUrl);
                selectedInspectUrl = null;
            }
        }

        async function openAttachmentInspectModal() {
            if (!selectedInspectFile || !inspectModal || !inspectStage) return;
            const file = selectedInspectFile;
            if (!selectedInspectUrl) {
                selectedInspectUrl = URL.createObjectURL(file);
            }
            const fileName = file.name || 'Lampiran';
            const sizeLabel = formatFileSizeLabel(file.size || 0);
            const mime = (file.type || '').toLowerCase();
            const ext = fileName.includes('.') ? fileName.split('.').pop().toLowerCase() : '';

            if (inspectTitle) inspectTitle.textContent = fileName;
            if (inspectMeta) inspectMeta.textContent = sizeLabel + (mime ? ' · ' + mime : '');
            inspectStage.innerHTML = '';

            if (mime.startsWith('image/')) {
                const img = document.createElement('img');
                img.src = selectedInspectUrl;
                img.alt = fileName;
                img.className = 'max-h-[66dvh] max-w-full rounded-2xl object-contain shadow-sm border border-slate-200 bg-white';
                img.addEventListener('load', function() {
                    if (inspectMeta && img.naturalWidth && img.naturalHeight) {
                        inspectMeta.textContent = img.naturalWidth + ' × ' + img.naturalHeight + ' px · ' + sizeLabel;
                    }
                });
                inspectStage.appendChild(img);
            } else if (mime === 'application/pdf' || ext === 'pdf') {
                const iframe = document.createElement('iframe');
                iframe.src = selectedInspectUrl;
                iframe.title = fileName;
                iframe.className = 'w-full h-[64dvh] rounded-2xl border border-slate-200 bg-white';
                inspectStage.appendChild(iframe);
            } else if (mime.startsWith('audio/')) {
                const audio = document.createElement('audio');
                audio.controls = true;
                audio.src = selectedInspectUrl;
                audio.className = 'w-full max-w-md';
                inspectStage.appendChild(audio);
            } else if (mime.startsWith('text/') || ['txt', 'csv'].includes(ext)) {
                const pre = document.createElement('pre');
                pre.className = 'w-full max-h-[60dvh] overflow-auto p-4 rounded-2xl bg-white border border-slate-200 text-xs text-slate-800 whitespace-pre-wrap break-words font-mono';
                try {
                    const text = await file.slice(0, 12288).text();
                    pre.textContent = text + (file.size > 12288 ? '\n\n... (pratinjau dipotong pada 12 KB pertama)' : '');
                } catch (err) {
                    pre.textContent = 'Pratinjau teks tidak tersedia.';
                }
                inspectStage.appendChild(pre);
            } else {
                const card = document.createElement('div');
                card.className = 'text-center space-y-3 p-6 max-w-sm';
                card.innerHTML = '<div class="w-14 h-14 rounded-2xl bg-emerald-50 text-primary border border-emerald-200 flex items-center justify-center text-2xl mx-auto"><i class="fa-solid fa-file-lines"></i></div>';
                const nameEl = document.createElement('p');
                nameEl.className = 'text-sm font-extrabold text-slate-900 break-all';
                nameEl.textContent = fileName;
                const infoEl = document.createElement('p');
                infoEl.className = 'text-xs text-slate-500';
                infoEl.textContent = 'Ukuran: ' + sizeLabel + (ext ? ' · Format .' + ext.toUpperCase() : '');
                const openLink = document.createElement('a');
                openLink.href = selectedInspectUrl;
                openLink.target = '_blank';
                openLink.rel = 'noopener noreferrer';
                openLink.className = 'inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-primary border border-emerald-200 text-xs font-bold transition-colors';
                openLink.innerHTML = '<i class="fa-solid fa-arrow-up-right-from-square text-[11px]"></i><span>Buka File untuk Diperiksa</span>';
                card.appendChild(nameEl);
                card.appendChild(infoEl);
                card.appendChild(openLink);
                inspectStage.appendChild(card);
            }

            inspectModal.classList.remove('hidden');
        }

        const viewOnceToggleBtn = document.getElementById('chat-view-once-toggle-btn');
        let isViewOnceSelected = false;

        function setViewOnceState(active) {
            isViewOnceSelected = Boolean(active);
            if (!viewOnceToggleBtn) return;
            viewOnceToggleBtn.setAttribute('aria-pressed', isViewOnceSelected ? 'true' : 'false');
            viewOnceToggleBtn.classList.toggle('bg-[#144842]', isViewOnceSelected);
            viewOnceToggleBtn.classList.toggle('text-white', isViewOnceSelected);
            viewOnceToggleBtn.classList.toggle('border-[#144842]', isViewOnceSelected);
            viewOnceToggleBtn.classList.toggle('bg-white', !isViewOnceSelected);
            viewOnceToggleBtn.classList.toggle('text-slate-700', !isViewOnceSelected);
            viewOnceToggleBtn.classList.toggle('border-slate-300', !isViewOnceSelected);
        }

        if (viewOnceToggleBtn) {
            viewOnceToggleBtn.addEventListener('click', function() {
                setViewOnceState(!isViewOnceSelected);
                showChatActionToast(isViewOnceSelected
                    ? 'Foto diatur ke mode Sekali Lihat'
                    : 'Mode Sekali Lihat dinonaktifkan');
            });
        }

        function clearAttachmentSelection() {
            attachmentPrepToken++;
            attachmentPrepPromise = null;
            preparedAttachmentFile = null;
            setViewOnceState(false);
            if (viewOnceToggleBtn) viewOnceToggleBtn.classList.add('hidden');
            closeAttachmentInspectModal();
            revokeInspectUrl();
            selectedInspectFile = null;
            if (fileInput) fileInput.value = '';
            if (previewBox) previewBox.classList.add('hidden');
            if (previewThumb) {
                previewThumb.src = '';
                previewThumb.classList.add('hidden');
            }
            if (previewIcon) previewIcon.classList.remove('hidden');
        }

        function showAttachmentSelection(file) {
            if (!file || !previewBox) return;
            const canCompress = isCompressibleImage(file);
            const isImageFile = Boolean((file.type && file.type.startsWith('image/')) || canCompress);
            const hardMaxBytes = canCompress ? (15 * 1024 * 1024) : safeUploadBytes;
            if (file.size > hardMaxBytes) {
                clearAttachmentSelection();
                if (errEl) {
                    errEl.textContent = canCompress
                        ? 'Ukuran foto terlalu besar (maksimal 15 MB sebelum dioptimalkan).'
                        : ('Ukuran file maksimal ' + formatFileSizeLabel(safeUploadBytes) + ' sesuai batas server.');
                    errEl.classList.remove('hidden');
                }
                return;
            }

            const token = ++attachmentPrepToken;
            revokeInspectUrl();
            setViewOnceState(false);
            if (viewOnceToggleBtn) {
                viewOnceToggleBtn.classList.toggle('hidden', !isImageFile);
            }
            selectedInspectFile = file;
            preparedAttachmentFile = file;
            selectedInspectUrl = URL.createObjectURL(file);

            if (errEl) errEl.classList.add('hidden');
            if (previewName) previewName.textContent = file.name || 'Lampiran';
            if (previewSize) {
                previewSize.textContent = (canCompress && file.size > 450 * 1024)
                    ? ('Mengoptimalkan foto (' + formatFileSizeLabel(file.size || 0) + ')...')
                    : (formatFileSizeLabel(file.size || 0) + ' · Ketuk untuk periksa');
            }
            previewBox.classList.remove('hidden');

            if (isImageFile && previewThumb) {
                previewThumb.src = selectedInspectUrl;
                previewThumb.classList.remove('hidden');
                if (previewIcon) previewIcon.classList.add('hidden');
            } else {
                if (previewThumb) previewThumb.classList.add('hidden');
                if (previewIcon) previewIcon.classList.remove('hidden');
            }

            if (canCompress && (file.size > 450 * 1024 || file.size > safeUploadBytes)) {
                attachmentPrepPromise = optimizeChatImageFile(file).then(function(result) {
                    if (token !== attachmentPrepToken) return null;
                    preparedAttachmentFile = result.file;
                    selectedInspectFile = result.file;
                    revokeInspectUrl();
                    selectedInspectUrl = URL.createObjectURL(result.file);
                    if (previewThumb) {
                        previewThumb.src = selectedInspectUrl;
                        previewThumb.classList.remove('hidden');
                    }
                    if (previewName) previewName.textContent = result.file.name || file.name || 'Foto';
                    if (previewSize) {
                        previewSize.textContent = result.wasCompressed
                            ? (formatFileSizeLabel(result.file.size) + ' (dioptimalkan dari ' + formatFileSizeLabel(result.originalSize) + ') · Ketuk untuk periksa')
                            : (formatFileSizeLabel(result.file.size) + ' · Ketuk untuk periksa');
                    }
                    return result.file;
                });
            } else {
                attachmentPrepPromise = Promise.resolve(file);
            }
        }

        if (previewInspectTrigger) previewInspectTrigger.addEventListener('click', openAttachmentInspectModal);
        if (previewInspectBtn) previewInspectBtn.addEventListener('click', openAttachmentInspectModal);
        if (inspectCloseBtn) inspectCloseBtn.addEventListener('click', closeAttachmentInspectModal);
        if (inspectCancelBtn) inspectCancelBtn.addEventListener('click', closeAttachmentInspectModal);
        if (inspectModal) {
            inspectModal.addEventListener('click', function(ev) {
                if (ev.target === inspectModal) closeAttachmentInspectModal();
            });
        }
        if (inspectChangeBtn && fileInput) {
            inspectChangeBtn.addEventListener('click', function() {
                closeAttachmentInspectModal();
                fileInput.click();
            });
        }
        if (inspectSendBtn && form) {
            inspectSendBtn.addEventListener('click', function() {
                closeAttachmentInspectModal();
                form.requestSubmit();
            });
        }
        document.addEventListener('keydown', function(ev) {
            if (ev.key === 'Escape' && inspectModal && !inspectModal.classList.contains('hidden')) {
                closeAttachmentInspectModal();
            }
        });

        if (fileInput) {
            fileInput.addEventListener('change', function() {
                const file = fileInput.files && fileInput.files[0];
                if (file) {
                    showAttachmentSelection(file);
                } else {
                    clearAttachmentSelection();
                }
            });
        }
        if (previewClear) {
            previewClear.addEventListener('click', clearAttachmentSelection);
        }

        if (form && textarea) {
            textarea.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    form.requestSubmit();
                }
            });

            textarea.addEventListener('paste', function(e) {
                const items = e.clipboardData?.items;
                if (!items || !fileInput) return;
                for (let i = 0; i < items.length; i++) {
                    if (items[i].kind === 'file') {
                        const pastedFile = items[i].getAsFile();
                        if (pastedFile) {
                            const dt = new DataTransfer();
                            dt.items.add(pastedFile);
                            fileInput.files = dt.files;
                            showAttachmentSelection(pastedFile);
                            break;
                        }
                    }
                }
            });

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                if (isSending) return;

                const bodyVal = textarea.value.trim();
                const hasFile = Boolean(fileInput && fileInput.files && fileInput.files.length > 0);
                if (!bodyVal && !hasFile) {
                    if (errEl) {
                        errEl.textContent = 'Tulis pesan atau pilih foto/file terlebih dahulu.';
                        errEl.classList.remove('hidden');
                    }
                    return;
                }

                isSending = true;
                if (sendBtn) sendBtn.disabled = true;
                if (errEl) {
                    errEl.textContent = '';
                    errEl.classList.add('hidden');
                }

                try {
                    if (hasFile && attachmentPrepPromise) {
                        await attachmentPrepPromise;
                    }
                    const fileToSend = hasFile ? (preparedAttachmentFile || (fileInput && fileInput.files ? fileInput.files[0] : null)) : null;
                    if (fileToSend && fileToSend.size > safeUploadBytes) {
                        throw new Error('Ukuran lampiran (' + formatFileSizeLabel(fileToSend.size) + ') melebihi batas unggah server (' + formatFileSizeLabel(safeUploadBytes) + '). Pilih file yang lebih kecil.');
                    }

                    const csrfToken = getCsrfToken();
                    const formData = new FormData(form);
                    const canEncrypt = Boolean(sharedKey && window.SipkaretE2EE);
                    const sendAsViewOnce = Boolean(fileToSend && isViewOnceSelected);
                    formData.set('is_view_once', sendAsViewOnce ? '1' : '0');

                    const replyPrefix = buildReplyPrefix(activeReply);
                    const outgoingPlainBody = (replyPrefix !== '' || bodyVal !== '') ? (replyPrefix + bodyVal) : '';

                    if (canEncrypt) {
                        formData.set('is_e2ee', '1');
                        if (outgoingPlainBody !== '') {
                            const cipherBody = await window.SipkaretE2EE.encryptText(sharedKey, outgoingPlainBody);
                            formData.set('body', cipherBody);
                        }
                        if (fileToSend) {
                            const enc = await window.SipkaretE2EE.encryptFile(sharedKey, fileToSend);
                            formData.set('attachment_meta_encrypted', enc.encryptedMeta);
                            formData.set('attachment', enc.blob, 'lampiran-terenkripsi.enc');
                        }
                    } else {
                        formData.set('is_e2ee', '0');
                        if (outgoingPlainBody !== '') {
                            formData.set('body', outgoingPlainBody);
                        }
                        if (fileToSend) {
                            formData.set('attachment', fileToSend, fileToSend.name || 'lampiran');
                        }
                    }

                    const res = await fetch(sendUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: formData
                    });
                    if (res.status === 413) {
                        throw new Error('Ukuran lampiran melebihi batas unggah server. Gunakan foto atau file yang lebih kecil.');
                    }
                    let data = null;
                    try {
                        data = await res.json();
                    } catch (parseErr) {
                        throw new Error('Server gagal memproses unggahan. Coba lagi atau gunakan ukuran file lebih kecil.');
                    }
                    if (!res.ok || !data.ok) {
                        const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                        throw new Error(firstErr || data.message || 'Pesan belum berhasil dikirim. Coba lagi.');
                    }

                    appendMessageBubble(data.message);
                    scrollToBottom(true);
                    if (window.sipkaretSound) {
                        window.sipkaretSound.playSentPop();
                    }

                    textarea.value = '';
                    clearAttachmentSelection();
                    clearReplySelection();
                    const offerKg = document.getElementById('offer_kg');
                    if (offerKg) {
                        offerKg.value = '';
                        offerKg.dispatchEvent(new Event('input', { bubbles: true }));
                    }
                    textarea.focus();

                    // Segarkan ringkasan inbox segera
                    pollMessages();
                } catch (err) {
                    if (errEl) {
                        errEl.textContent = err.message || 'Gagal mengirim pesan.';
                        errEl.classList.remove('hidden');
                    }
                } finally {
                    isSending = false;
                    if (sendBtn) sendBtn.disabled = false;
                }
            });
        }

        // ===== Rekam & Kirim Pesan Suara ala WhatsApp (Mendukung E2EE Penuh) =====
        (function initVoiceNoteRecorder() {
            const vnBtn = document.getElementById('chat-vn-btn');
            const vnBar = document.getElementById('chat-vn-recording-bar');
            const vnTimerEl = document.getElementById('chat-vn-timer');
            const vnCancelBtn = document.getElementById('chat-vn-cancel-btn');
            const vnSendBtn = document.getElementById('chat-vn-send-btn');
            if (!vnBtn || !vnBar) return;

            let mediaRecorder = null;
            let mediaStream = null;
            let audioChunks = [];
            let vnSeconds = 0;
            let vnTimerInterval = null;
            let shouldSendAfterStop = false;
            const maxVnSeconds = 120;

            function formatTimer(sec) {
                const m = String(Math.floor(sec / 60)).padStart(2, '0');
                const s = String(sec % 60).padStart(2, '0');
                return m + ':' + s;
            }

            function pickAudioMime() {
                if (typeof MediaRecorder === 'undefined' || typeof MediaRecorder.isTypeSupported !== 'function') {
                    return { mime: 'audio/webm', ext: 'webm' };
                }
                const candidates = [
                    { mime: 'audio/webm;codecs=opus', ext: 'webm' },
                    { mime: 'audio/webm', ext: 'webm' },
                    { mime: 'audio/mp4', ext: 'm4a' },
                    { mime: 'audio/ogg;codecs=opus', ext: 'ogg' },
                    { mime: 'audio/ogg', ext: 'ogg' }
                ];
                for (let i = 0; i < candidates.length; i++) {
                    if (MediaRecorder.isTypeSupported(candidates[i].mime)) {
                        return candidates[i];
                    }
                }
                return { mime: '', ext: 'webm' };
            }

            function stopStreamTracks() {
                if (mediaStream) {
                    mediaStream.getTracks().forEach(function(track) { track.stop(); });
                    mediaStream = null;
                }
                if (vnTimerInterval) {
                    clearInterval(vnTimerInterval);
                    vnTimerInterval = null;
                }
                vnBar.classList.add('hidden');
                vnBtn.classList.remove('bg-rose-600', 'text-white', 'border-rose-600');
                vnBtn.disabled = false;
            }

            async function sendVoiceNoteFile(vnFile) {
                if (isSending) return;
                isSending = true;
                if (sendBtn) sendBtn.disabled = true;
                if (vnBtn) vnBtn.disabled = true;
                if (errEl) {
                    errEl.textContent = '';
                    errEl.classList.add('hidden');
                }
                try {
                    const csrfToken = getCsrfToken();
                    const formData = new FormData();
                    const canEncrypt = Boolean(sharedKey && window.SipkaretE2EE);

                    const vnReplyPrefix = buildReplyPrefix(activeReply);
                    if (canEncrypt) {
                        formData.set('is_e2ee', '1');
                        if (vnReplyPrefix !== '') {
                            const cipherReply = await window.SipkaretE2EE.encryptText(sharedKey, vnReplyPrefix);
                            formData.set('body', cipherReply);
                        }
                        const enc = await window.SipkaretE2EE.encryptFile(sharedKey, vnFile);
                        formData.set('attachment_meta_encrypted', enc.encryptedMeta);
                        formData.set('attachment', enc.blob, 'lampiran-terenkripsi.enc');
                    } else {
                        formData.set('is_e2ee', '0');
                        if (vnReplyPrefix !== '') {
                            formData.set('body', vnReplyPrefix);
                        }
                        formData.set('attachment', vnFile, vnFile.name);
                    }

                    const res = await fetch(sendUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: formData
                    });
                    const data = await res.json();
                    if (!res.ok || !data.ok) {
                        const firstErr = data?.errors ? Object.values(data.errors)[0]?.[0] : null;
                        throw new Error(firstErr || data.message || 'Gagal mengirim pesan suara.');
                    }

                    appendMessageBubble(data.message);
                    scrollToBottom(true);
                    if (window.sipkaretSound) {
                        window.sipkaretSound.playSentPop();
                    }
                    clearReplySelection();
                    pollMessages();
                } catch (err) {
                    if (errEl) {
                        errEl.textContent = err.message || 'Gagal mengirim pesan suara.';
                        errEl.classList.remove('hidden');
                    }
                } finally {
                    isSending = false;
                    if (sendBtn) sendBtn.disabled = false;
                    if (vnBtn) vnBtn.disabled = false;
                }
            }

            async function startRecording() {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || typeof MediaRecorder === 'undefined') {
                    if (errEl) {
                        errEl.textContent = 'Browser atau perangkat ini belum mendukung rekaman pesan suara.';
                        errEl.classList.remove('hidden');
                    }
                    return;
                }
                if (errEl) errEl.classList.add('hidden');

                try {
                    mediaStream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    const picked = pickAudioMime();
                    const options = picked.mime ? { mimeType: picked.mime, audioBitsPerSecond: 32000 } : { audioBitsPerSecond: 32000 };
                    mediaRecorder = new MediaRecorder(mediaStream, options);
                    audioChunks = [];
                    vnSeconds = 0;
                    shouldSendAfterStop = false;

                    mediaRecorder.ondataavailable = function(ev) {
                        if (ev.data && ev.data.size > 0) {
                            audioChunks.push(ev.data);
                        }
                    };

                    mediaRecorder.onstop = async function() {
                        const sendNow = shouldSendAfterStop;
                        const chunksCopy = audioChunks.slice();
                        const actualMime = (mediaRecorder && mediaRecorder.mimeType) || picked.mime || 'audio/webm';
                        const ext = actualMime.includes('mp4') ? 'm4a' : (actualMime.includes('ogg') ? 'ogg' : picked.ext);
                        stopStreamTracks();
                        mediaRecorder = null;

                        if (!sendNow || chunksCopy.length === 0) {
                            return;
                        }
                        const blob = new Blob(chunksCopy, { type: actualMime.split(';')[0] });
                        if (blob.size < 200) {
                            if (errEl) {
                                errEl.textContent = 'Rekaman suara terlalu singkat. Coba rekam sedikit lebih lama.';
                                errEl.classList.remove('hidden');
                            }
                            return;
                        }
                        const vnFile = new File([blob], 'vn-' + Date.now() + '.' + ext, { type: blob.type || 'audio/webm' });
                        await sendVoiceNoteFile(vnFile);
                    };

                    mediaRecorder.start(250);
                    vnBar.classList.remove('hidden');
                    vnBtn.classList.add('bg-rose-600', 'text-white', 'border-rose-600');
                    if (vnTimerEl) vnTimerEl.textContent = '00:00';

                    vnTimerInterval = setInterval(function() {
                        vnSeconds += 1;
                        if (vnTimerEl) vnTimerEl.textContent = formatTimer(vnSeconds);
                        if (vnSeconds >= maxVnSeconds && mediaRecorder && mediaRecorder.state === 'recording') {
                            shouldSendAfterStop = true;
                            mediaRecorder.stop();
                        }
                    }, 1000);
                } catch (err) {
                    stopStreamTracks();
                    if (errEl) {
                        errEl.textContent = err && err.name === 'NotAllowedError'
                            ? 'Izin mikrofon ditolak. Izinkan akses mikrofon di browser untuk mengirim pesan suara.'
                            : 'Tidak dapat mengakses mikrofon perangkat.';
                        errEl.classList.remove('hidden');
                    }
                }
            }

            vnBtn.addEventListener('click', function() {
                if (mediaRecorder && mediaRecorder.state === 'recording') {
                    shouldSendAfterStop = true;
                    mediaRecorder.stop();
                } else {
                    startRecording();
                }
            });

            if (vnCancelBtn) {
                vnCancelBtn.addEventListener('click', function() {
                    shouldSendAfterStop = false;
                    if (mediaRecorder && mediaRecorder.state === 'recording') {
                        mediaRecorder.stop();
                    } else {
                        stopStreamTracks();
                    }
                });
            }

            if (vnSendBtn) {
                vnSendBtn.addEventListener('click', function() {
                    shouldSendAfterStop = true;
                    if (mediaRecorder && mediaRecorder.state === 'recording') {
                        mediaRecorder.stop();
                    }
                });
            }
        })();

        // Kontrol Modal Info E2EE, Cadangan PIN Pemulihan, dan Buka Kunci Perangkat Baru
        if (e2eeBadge) {
            e2eeBadge.addEventListener('click', function() {
                const headerMenuEl = document.getElementById('chat-header-menu');
                const headerMenuBtnEl = document.getElementById('chat-header-menu-btn');
                if (headerMenuEl) headerMenuEl.classList.add('hidden');
                if (headerMenuBtnEl) headerMenuBtnEl.setAttribute('aria-expanded', 'false');

                if (e2eeNeedsUnlock && cachedBackupPayload && e2eeUnlockModal) {
                    e2eeUnlockModal.classList.remove('hidden');
                    if (e2eeUnlockPin) setTimeout(() => e2eeUnlockPin.focus(), 30);
                } else if (e2eeModal) {
                    e2eeModal.classList.remove('hidden');
                }
            });
        }

        if (e2eeModalCloseBtn && e2eeModal) {
            e2eeModalCloseBtn.addEventListener('click', () => e2eeModal.classList.add('hidden'));
        }
        if (e2eeModal) {
            e2eeModal.addEventListener('click', (e) => {
                if (e.target === e2eeModal) e2eeModal.classList.add('hidden');
            });
        }
        if (e2eeUnlockCancelBtn && e2eeUnlockModal) {
            e2eeUnlockCancelBtn.addEventListener('click', () => e2eeUnlockModal.classList.add('hidden'));
        }
        if (e2eeUnlockModal) {
            e2eeUnlockModal.addEventListener('click', (e) => {
                if (e.target === e2eeUnlockModal) e2eeUnlockModal.classList.add('hidden');
            });
        }

        if (e2eeBackupForm && e2eeBackupPin) {
            e2eeBackupForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const pin = e2eeBackupPin.value.trim();
                if (pin.length < 6) {
                    if (e2eeBackupMsg) {
                        e2eeBackupMsg.textContent = 'PIN pemulihan minimal 6 karakter.';
                        e2eeBackupMsg.className = 'text-xs font-semibold text-rose-600';
                        e2eeBackupMsg.classList.remove('hidden');
                    }
                    return;
                }
                if (!myPrivateJwk || !myPublicJwk || !window.SipkaretE2EE) {
                    if (e2eeBackupMsg) {
                        e2eeBackupMsg.textContent = 'Kunci E2EE perangkat belum siap. Muat ulang halaman lalu coba lagi.';
                        e2eeBackupMsg.className = 'text-xs font-semibold text-rose-600';
                        e2eeBackupMsg.classList.remove('hidden');
                    }
                    return;
                }
                if (e2eeBackupBtn) e2eeBackupBtn.disabled = true;
                if (e2eeBackupMsg) e2eeBackupMsg.classList.add('hidden');

                try {
                    const wrapped = await window.SipkaretE2EE.encryptPrivateKeyWithPin(myPrivateJwk, pin);
                    await uploadPublicKeyToServer(myPublicJwk, wrapped, false);
                    e2eeBackupPin.value = '';
                    if (e2eeBackupMsg) {
                        e2eeBackupMsg.textContent = 'Cadangan PIN E2EE tersimpan aman (terenkripsi sebelum dikirim ke server).';
                        e2eeBackupMsg.className = 'text-xs font-semibold text-emerald-700';
                        e2eeBackupMsg.classList.remove('hidden');
                    }
                    if (sharedKey && counterpartPublicKey) {
                        const code = await window.SipkaretE2EE.computeSafetyCode(myPublicJwk, counterpartPublicKey);
                        setE2eeUiState('active', code);
                    }
                } catch (err) {
                    if (e2eeBackupMsg) {
                        e2eeBackupMsg.textContent = err.message || 'Gagal menyimpan cadangan PIN E2EE.';
                        e2eeBackupMsg.className = 'text-xs font-semibold text-rose-600';
                        e2eeBackupMsg.classList.remove('hidden');
                    }
                } finally {
                    if (e2eeBackupBtn) e2eeBackupBtn.disabled = false;
                }
            });
        }

        if (e2eeUnlockForm && e2eeUnlockPin) {
            e2eeUnlockForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const pin = e2eeUnlockPin.value.trim();
                const submitBtn = document.getElementById('chat-e2ee-unlock-submit-btn');
                if (!cachedBackupPayload || !window.SipkaretE2EE) return;
                if (pin.length < 6) {
                    if (e2eeUnlockError) {
                        e2eeUnlockError.textContent = 'Masukkan PIN Pemulihan minimal 6 karakter.';
                        e2eeUnlockError.classList.remove('hidden');
                    }
                    return;
                }
                if (submitBtn) submitBtn.disabled = true;
                if (e2eeUnlockError) e2eeUnlockError.classList.add('hidden');

                try {
                    const restoredPrivateJwk = await window.SipkaretE2EE.decryptPrivateKeyWithPin(
                        cachedBackupPayload.encrypted_private_key,
                        cachedBackupPayload.key_salt,
                        cachedBackupPayload.key_iv,
                        pin
                    );
                    const restoredPublicJwk = cachedBackupPayload.public_key
                        ? JSON.parse(cachedBackupPayload.public_key)
                        : {
                            kty: restoredPrivateJwk.kty,
                            crv: restoredPrivateJwk.crv,
                            x: restoredPrivateJwk.x,
                            y: restoredPrivateJwk.y,
                            ext: true,
                        };
                    await window.SipkaretE2EE.saveStoredKeyRecord(currentUserId, restoredPublicJwk, restoredPrivateJwk);
                    myPrivateJwk = restoredPrivateJwk;
                    myPublicJwk = restoredPublicJwk;
                    myPrivateKey = await window.SipkaretE2EE.importPrivateKey(restoredPrivateJwk);
                    e2eeNeedsUnlock = false;
                    e2eeUnlockPin.value = '';
                    if (e2eeUnlockModal) e2eeUnlockModal.classList.add('hidden');
                    inboxKeyCache.clear();
                    await refreshConversationKey(counterpartPublicKey);
                    await decryptAllInboxPreviews();
                } catch (err) {
                    if (e2eeUnlockError) {
                        e2eeUnlockError.textContent = 'PIN Pemulihan salah. Periksa kembali PIN Anda.';
                        e2eeUnlockError.classList.remove('hidden');
                    }
                } finally {
                    if (submitBtn) submitBtn.disabled = false;
                }
            });
        }

        if (e2eeResetKeyBtn) {
            e2eeResetKeyBtn.addEventListener('click', async function() {
                if (!window.SipkaretE2EE) return;
                const ok = window.confirm('Buat kunci E2EE baru? Pesan E2EE lama yang dienkripsi dengan kunci sebelumnya tidak akan bisa didekripsi lagi.');
                if (!ok) return;
                e2eeResetKeyBtn.disabled = true;
                try {
                    const fresh = await window.SipkaretE2EE.generateKeyPair();
                    await window.SipkaretE2EE.saveStoredKeyRecord(currentUserId, fresh.publicJwk, fresh.privateJwk);
                    await uploadPublicKeyToServer(fresh.publicJwk, null, true);
                    myPrivateJwk = fresh.privateJwk;
                    myPublicJwk = fresh.publicJwk;
                    myPrivateKey = fresh.privateKey;
                    e2eeNeedsUnlock = false;
                    cachedBackupPayload = null;
                    if (e2eeUnlockModal) e2eeUnlockModal.classList.add('hidden');
                    inboxKeyCache.clear();
                    await refreshConversationKey(counterpartPublicKey);
                    await decryptAllInboxPreviews();
                } catch (err) {
                    if (e2eeUnlockError) {
                        e2eeUnlockError.textContent = err.message || 'Gagal membuat kunci E2EE baru.';
                        e2eeUnlockError.classList.remove('hidden');
                    }
                } finally {
                    e2eeResetKeyBtn.disabled = false;
                }
            });
        }

        // =========================================================================
        // Header Chat ala WhatsApp: Info Kontak, Cari, Pilih Pesan, Tema, Ekspor,
        // Bersihkan Obrolan & Hapus Obrolan
        // =========================================================================
        (function initWhatsappHeaderFeatures() {
            const roomPanel = document.getElementById('chat-room-panel');
            const headerMenuBtn = document.getElementById('chat-header-menu-btn');
            const headerMenu = document.getElementById('chat-header-menu');
            const contactTrigger = document.getElementById('chat-contact-info-trigger');
            const searchToggleBtn = document.getElementById('chat-search-toggle-btn');

            const contactModal = document.getElementById('chat-contact-info-modal');
            const contactCloseBtn = document.getElementById('chat-contact-info-close');
            const contactE2eeBtn = document.getElementById('chat-contact-info-e2ee-btn');
            const contactMediaGrid = document.getElementById('chat-contact-info-media');

            const searchBar = document.getElementById('chat-in-room-search-bar');
            const searchInput = document.getElementById('chat-in-room-search-input');
            const searchCount = document.getElementById('chat-in-room-search-count');
            const searchPrevBtn = document.getElementById('chat-in-room-search-prev');
            const searchNextBtn = document.getElementById('chat-in-room-search-next');
            const searchCloseBtn = document.getElementById('chat-in-room-search-close');

            const selectBar = document.getElementById('chat-select-mode-bar');
            const selectCancelBtn = document.getElementById('chat-select-cancel-btn');
            const selectCountLabel = document.getElementById('chat-select-count-label');
            const selectCopyBtn = document.getElementById('chat-select-copy-btn');
            const selectDeleteBtn = document.getElementById('chat-select-delete-btn');

            const themeModal = document.getElementById('chat-theme-modal');
            const themeCloseBtn = document.getElementById('chat-theme-close');
            const themeOptBtns = Array.from(document.querySelectorAll('[data-chat-theme-opt]'));

            const clearModal = document.getElementById('chat-clear-modal');
            const clearTitle = document.getElementById('chat-clear-title');
            const clearDesc = document.getElementById('chat-clear-desc');
            const clearError = document.getElementById('chat-clear-error');
            const clearCancelBtn = document.getElementById('chat-clear-cancel-btn');
            const clearConfirmBtn = document.getElementById('chat-clear-confirm-btn');

            const clearChatUrl = @json(route('chat.clear', $activeConversation->id_conversation));
            const chatIndexUrl = @json(route('chat.index'));
            const counterpartDisplayName = @json($counterpart->displayName());

            function closeHeaderMenu() {
                if (headerMenu) headerMenu.classList.add('hidden');
                if (headerMenuBtn) headerMenuBtn.setAttribute('aria-expanded', 'false');
            }

            function toggleHeaderMenu() {
                if (!headerMenu) return;
                const willOpen = headerMenu.classList.contains('hidden');
                if (typeof closeAllMessageMenus === 'function') closeAllMessageMenus(null);
                headerMenu.classList.toggle('hidden', !willOpen);
                if (headerMenuBtn) headerMenuBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            }

            if (headerMenuBtn && headerMenu) {
                headerMenuBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    toggleHeaderMenu();
                });
                document.addEventListener('click', function(e) {
                    if (headerMenu.classList.contains('hidden')) return;
                    if (headerMenu.contains(e.target) || headerMenuBtn.contains(e.target)) return;
                    closeHeaderMenu();
                });
            }

            // 1) Info Kontak & Galeri Foto Obrolan
            function renderContactInfoMedia() {
                if (!contactMediaGrid || !box) return;
                contactMediaGrid.innerHTML = '';
                const triggers = Array.from(box.querySelectorAll('[data-image-viewer-trigger]')).filter(function(el) {
                    const row = el.closest('[data-message-id]');
                    if (!row || row.getAttribute('data-is-deleted-all') === '1' || row.getAttribute('data-is-view-once') === '1') {
                        return false;
                    }
                    const src = el.getAttribute('data-image-src') || el.querySelector('img')?.getAttribute('src') || '';
                    return Boolean(src);
                });

                if (triggers.length === 0) {
                    const empty = document.createElement('p');
                    empty.className = 'col-span-4 text-xs text-slate-500 py-2';
                    empty.textContent = 'Belum ada foto dalam obrolan ini.';
                    contactMediaGrid.appendChild(empty);
                    return;
                }

                triggers.slice(-12).reverse().forEach(function(sourceTrigger) {
                    const src = sourceTrigger.getAttribute('data-image-src') || sourceTrigger.querySelector('img')?.getAttribute('src') || '';
                    const thumbBtn = document.createElement('button');
                    thumbBtn.type = 'button';
                    thumbBtn.className = 'aspect-square rounded-xl overflow-hidden bg-slate-100 border border-slate-200 hover:opacity-90 transition-opacity focus:outline-none focus:ring-2 focus:ring-primary/50';
                    const img = document.createElement('img');
                    img.src = src;
                    img.alt = sourceTrigger.getAttribute('data-image-name') || 'Foto obrolan';
                    img.className = 'w-full h-full object-cover';
                    thumbBtn.appendChild(img);
                    thumbBtn.addEventListener('click', function() {
                        if (contactModal) contactModal.classList.add('hidden');
                        if (typeof openChatImageViewer === 'function') {
                            openChatImageViewer(sourceTrigger);
                        }
                    });
                    contactMediaGrid.appendChild(thumbBtn);
                });
            }

            function openContactInfoModal() {
                closeHeaderMenu();
                renderContactInfoMedia();
                if (contactModal) contactModal.classList.remove('hidden');
            }

            if (contactTrigger) {
                contactTrigger.addEventListener('click', openContactInfoModal);
            }
            if (contactCloseBtn && contactModal) {
                contactCloseBtn.addEventListener('click', function() { contactModal.classList.add('hidden'); });
            }
            if (contactModal) {
                contactModal.addEventListener('click', function(e) {
                    if (e.target === contactModal) contactModal.classList.add('hidden');
                });
            }
            if (contactE2eeBtn) {
                contactE2eeBtn.addEventListener('click', function() {
                    if (contactModal) contactModal.classList.add('hidden');
                    if (e2eeNeedsUnlock && cachedBackupPayload && e2eeUnlockModal) {
                        e2eeUnlockModal.classList.remove('hidden');
                        if (e2eeUnlockPin) setTimeout(function() { e2eeUnlockPin.focus(); }, 30);
                    } else if (e2eeModal) {
                        e2eeModal.classList.remove('hidden');
                    }
                });
            }

            // 2) Cari Pesan dalam Obrolan
            let searchMatches = [];
            let searchIndex = -1;

            function clearSearchHighlights() {
                if (!box) return;
                box.querySelectorAll('[data-chat-bubble]').forEach(function(bubble) {
                    bubble.classList.remove('ring-2', 'ring-amber-400', 'ring-offset-2', 'ring-amber-500');
                });
                searchMatches = [];
                searchIndex = -1;
                if (searchCount) searchCount.textContent = '0/0';
            }

            function focusSearchMatch(idx) {
                if (searchMatches.length === 0) {
                    if (searchCount) searchCount.textContent = '0/0';
                    return;
                }
                searchIndex = (idx + searchMatches.length) % searchMatches.length;
                searchMatches.forEach(function(row, i) {
                    const bubble = row.querySelector('[data-chat-bubble]');
                    if (!bubble) return;
                    bubble.classList.toggle('ring-amber-500', i === searchIndex);
                    bubble.classList.toggle('ring-offset-2', i === searchIndex);
                    bubble.classList.toggle('ring-amber-400', i !== searchIndex);
                });
                if (searchCount) {
                    searchCount.textContent = (searchIndex + 1) + '/' + searchMatches.length;
                }
                searchMatches[searchIndex].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }

            function runInRoomSearch() {
                clearSearchHighlights();
                if (!searchInput || !box) return;
                const q = searchInput.value.trim().toLowerCase();
                if (!q) return;

                const rows = Array.from(box.querySelectorAll('[data-message-id]'));
                rows.forEach(function(row) {
                    if (row.getAttribute('data-is-deleted-all') === '1') return;
                    const haystack = [
                        row.getAttribute('data-message-body') || '',
                        row.getAttribute('data-download-name') || '',
                        row.querySelector('[data-message-text]')?.textContent || '',
                        row.getAttribute('data-offer-kg') ? ('tawaran ' + row.getAttribute('data-offer-kg') + ' kg ' + (row.getAttribute('data-offer-price') || '')) : ''
                    ].join(' ').toLowerCase();
                    if (haystack.includes(q)) {
                        searchMatches.push(row);
                        const bubble = row.querySelector('[data-chat-bubble]');
                        if (bubble) bubble.classList.add('ring-2', 'ring-amber-400');
                    }
                });

                if (searchMatches.length > 0) {
                    focusSearchMatch(searchMatches.length - 1);
                }
            }

            function openInRoomSearch() {
                closeHeaderMenu();
                exitSelectMode();
                if (!searchBar) return;
                searchBar.classList.remove('hidden');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.select();
                }
            }

            function closeInRoomSearch() {
                if (searchBar) searchBar.classList.add('hidden');
                if (searchInput) searchInput.value = '';
                clearSearchHighlights();
            }

            if (searchToggleBtn) {
                searchToggleBtn.addEventListener('click', function() {
                    if (searchBar && !searchBar.classList.contains('hidden')) {
                        closeInRoomSearch();
                    } else {
                        openInRoomSearch();
                    }
                });
            }
            if (searchInput) {
                searchInput.addEventListener('input', runInRoomSearch);
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        if (searchMatches.length > 0) {
                            focusSearchMatch(e.shiftKey ? searchIndex - 1 : searchIndex + 1);
                        }
                    } else if (e.key === 'Escape') {
                        closeInRoomSearch();
                    }
                });
            }
            if (searchPrevBtn) {
                searchPrevBtn.addEventListener('click', function() { focusSearchMatch(searchIndex - 1); });
            }
            if (searchNextBtn) {
                searchNextBtn.addEventListener('click', function() { focusSearchMatch(searchIndex + 1); });
            }
            if (searchCloseBtn) {
                searchCloseBtn.addEventListener('click', closeInRoomSearch);
            }

            // 3) Mode Pilih Banyak Pesan
            let isSelectMode = false;
            const selectedMessageIds = new Set();

            function syncSelectModeUi() {
                const count = selectedMessageIds.size;
                if (selectCountLabel) selectCountLabel.textContent = count + ' dipilih';
                if (selectCopyBtn) selectCopyBtn.disabled = count === 0;
                if (selectDeleteBtn) selectDeleteBtn.disabled = count === 0;
            }

            function setRowSelectedStyle(row, selected) {
                row.classList.toggle('bg-emerald-100/70', selected);
                row.classList.toggle('rounded-2xl', selected);
                row.classList.toggle('px-2', selected);
                row.classList.toggle('py-1', selected);
            }

            function enterSelectMode() {
                closeHeaderMenu();
                closeInRoomSearch();
                isSelectMode = true;
                selectedMessageIds.clear();
                if (selectBar) selectBar.classList.remove('hidden');
                if (box) box.classList.add('cursor-pointer', 'select-none');
                syncSelectModeUi();
                showChatActionToast('Ketuk pesan yang ingin dipilih');
            }

            function exitSelectMode() {
                if (!isSelectMode) return;
                isSelectMode = false;
                selectedMessageIds.clear();
                if (selectBar) selectBar.classList.add('hidden');
                if (box) {
                    box.classList.remove('cursor-pointer', 'select-none');
                    box.querySelectorAll('[data-message-id]').forEach(function(row) {
                        setRowSelectedStyle(row, false);
                    });
                }
                syncSelectModeUi();
            }

            if (box) {
                box.addEventListener('click', function(e) {
                    if (!isSelectMode) return;
                    const row = e.target.closest('[data-message-id]');
                    if (!row) return;
                    e.preventDefault();
                    e.stopPropagation();
                    const id = String(row.getAttribute('data-message-id') || '');
                    if (!id) return;
                    if (selectedMessageIds.has(id)) {
                        selectedMessageIds.delete(id);
                        setRowSelectedStyle(row, false);
                    } else {
                        selectedMessageIds.add(id);
                        setRowSelectedStyle(row, true);
                    }
                    syncSelectModeUi();
                }, true);
            }

            if (selectCancelBtn) {
                selectCancelBtn.addEventListener('click', exitSelectMode);
            }

            if (selectCopyBtn) {
                selectCopyBtn.addEventListener('click', async function() {
                    if (!box || selectedMessageIds.size === 0) return;
                    const lines = [];
                    box.querySelectorAll('[data-message-id]').forEach(function(row) {
                        const id = String(row.getAttribute('data-message-id') || '');
                        if (!selectedMessageIds.has(id)) return;
                        const text = buildCopyableTextForRow(row);
                        if (text) {
                            const sender = row.getAttribute('data-sender-name') || '';
                            lines.push(selectedMessageIds.size > 1 && sender ? (sender + ': ' + text) : text);
                        }
                    });
                    if (lines.length === 0) {
                        showChatActionToast('Tidak ada teks pada pesan yang dipilih.');
                        return;
                    }
                    const combined = lines.join('\n');
                    try {
                        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                            await navigator.clipboard.writeText(combined);
                        } else {
                            const ta = document.createElement('textarea');
                            ta.value = combined;
                            ta.setAttribute('readonly', '');
                            ta.style.position = 'fixed';
                            ta.style.opacity = '0';
                            document.body.appendChild(ta);
                            ta.select();
                            document.execCommand('copy');
                            ta.remove();
                        }
                        showChatActionToast(lines.length + ' pesan disalin ke clipboard');
                        exitSelectMode();
                    } catch (err) {
                        showChatActionToast('Gagal menyalin pesan terpilih.');
                    }
                });
            }

            if (selectDeleteBtn) {
                selectDeleteBtn.addEventListener('click', async function() {
                    if (!box || selectedMessageIds.size === 0) return;
                    const rowsToDelete = Array.from(box.querySelectorAll('[data-message-id]')).filter(function(row) {
                        return selectedMessageIds.has(String(row.getAttribute('data-message-id') || ''));
                    });
                    if (rowsToDelete.length === 0) return;

                    selectDeleteBtn.disabled = true;
                    let deletedCount = 0;
                    const csrfToken = getCsrfToken();

                    for (const row of rowsToDelete) {
                        const deleteUrl = row.getAttribute('data-delete-url');
                        if (!deleteUrl) continue;
                        try {
                            const res = await fetch(deleteUrl, {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: JSON.stringify({ scope: 'me' })
                            });
                            if (res.ok) {
                                removeMessageRow(row);
                                deletedCount++;
                            }
                        } catch (err) {
                            // lanjutkan pesan berikutnya
                        }
                    }

                    exitSelectMode();
                    if (deletedCount > 0) {
                        showChatActionToast(deletedCount + ' pesan dihapus untuk Anda');
                        pollMessages();
                    } else {
                        showChatActionToast('Gagal menghapus pesan terpilih.');
                    }
                });
            }

            // 4) Tema Obrolan (Disimpan di localStorage)
            const THEME_STORAGE_KEY = 'sipkaret_chat_theme';
            const THEME_BG_MAP = {
                default: '#F4F8F7',
                sage: '#E5F2EE',
                warm: '#F5EFE6',
                sky: '#EAF3FA',
                dark: '#0F1E1C'
            };

            function applyChatTheme(themeKey, showFeedback) {
                const key = THEME_BG_MAP[themeKey] ? themeKey : 'default';
                if (roomPanel) {
                    roomPanel.style.backgroundColor = THEME_BG_MAP[key];
                    roomPanel.setAttribute('data-chat-theme', key);
                }
                themeOptBtns.forEach(function(btn) {
                    const active = btn.getAttribute('data-chat-theme-opt') === key;
                    btn.classList.toggle('border-primary', active);
                    btn.classList.toggle('ring-2', active);
                    btn.classList.toggle('ring-primary/30', active);
                    btn.classList.toggle('bg-emerald-50/60', active);
                });
                try {
                    localStorage.setItem(THEME_STORAGE_KEY, key);
                } catch (e) {}
                if (showFeedback) {
                    showChatActionToast('Tema obrolan berhasil diterapkan');
                }
            }

            try {
                const savedTheme = localStorage.getItem(THEME_STORAGE_KEY);
                if (savedTheme && THEME_BG_MAP[savedTheme]) {
                    applyChatTheme(savedTheme, false);
                } else {
                    applyChatTheme('default', false);
                }
            } catch (e) {
                applyChatTheme('default', false);
            }

            themeOptBtns.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    applyChatTheme(btn.getAttribute('data-chat-theme-opt') || 'default', true);
                    if (themeModal) themeModal.classList.add('hidden');
                });
            });
            if (themeCloseBtn && themeModal) {
                themeCloseBtn.addEventListener('click', function() { themeModal.classList.add('hidden'); });
            }
            if (themeModal) {
                themeModal.addEventListener('click', function(e) {
                    if (e.target === themeModal) themeModal.classList.add('hidden');
                });
            }

            // 5) Ekspor Obrolan (.txt)
            function exportChatToTxt() {
                closeHeaderMenu();
                if (!box) return;
                const lines = [
                    'Riwayat Obrolan SIPKaret',
                    'Kontak: ' + counterpartDisplayName,
                    'Diekspor pada: ' + new Date().toLocaleString('id-ID'),
                    '----------------------------------------',
                    ''
                ];
                let currentDate = '';
                let exportedCount = 0;

                Array.from(box.children).forEach(function(child) {
                    if (child.hasAttribute('data-date-sep')) {
                        const dateTxt = (child.textContent || '').trim();
                        if (dateTxt) {
                            currentDate = dateTxt;
                            lines.push('=== ' + currentDate + ' ===');
                        }
                        return;
                    }
                    if (!child.hasAttribute('data-message-id')) return;

                    const sender = child.getAttribute('data-sender-name') || 'Pengguna';
                    const timeTxt = (child.querySelector('[data-message-footer]')?.textContent || '')
                        .replace(/Diedit\s*·\s*/i, '')
                        .replace(/\s+/g, ' ')
                        .trim();
                    const isDeletedAll = child.getAttribute('data-is-deleted-all') === '1';
                    const isViewOnce = child.getAttribute('data-is-view-once') === '1';

                    let content = '';
                    if (isDeletedAll) {
                        content = '[Pesan telah dihapus]';
                    } else if (isViewOnce) {
                        content = '[Foto sekali lihat]';
                    } else {
                        const bodyTxt = buildCopyableTextForRow(child);
                        const fileName = child.getAttribute('data-download-name') || '';
                        if (bodyTxt && fileName) {
                            content = '[Lampiran: ' + fileName + '] ' + bodyTxt;
                        } else if (bodyTxt) {
                            content = bodyTxt;
                        } else if (fileName) {
                            content = '[Lampiran: ' + fileName + ']';
                        } else if (child.querySelector('[data-vn-player]')) {
                            content = '[Pesan suara]';
                        } else {
                            content = '[Media]';
                        }
                    }

                    lines.push('[' + (timeTxt || '-') + '] ' + sender + ': ' + content);
                    exportedCount++;
                });

                if (exportedCount === 0) {
                    showChatActionToast('Belum ada pesan untuk diekspor.');
                    return;
                }

                const blob = new Blob([lines.join('\n')], { type: 'text/plain;charset=utf-8' });
                const url = URL.createObjectURL(blob);
                const safeName = counterpartDisplayName.replace(/[^a-z0-9\-_]+/gi, '_').replace(/^_+|_+$/g, '') || 'Obrolan';
                const a = document.createElement('a');
                a.href = url;
                a.download = 'Obrolan_SIPKaret_' + safeName + '.txt';
                document.body.appendChild(a);
                a.click();
                a.remove();
                setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
                showChatActionToast('Obrolan berhasil diekspor (.txt)');
            }

            // 6) Bersihkan & Hapus Obrolan
            let clearModalMode = 'clear'; // 'clear' | 'delete'

            function openClearModal(mode) {
                closeHeaderMenu();
                clearModalMode = mode === 'delete' ? 'delete' : 'clear';
                if (clearError) clearError.classList.add('hidden');
                if (clearModalMode === 'delete') {
                    if (clearTitle) clearTitle.textContent = 'Hapus Obrolan?';
                    if (clearDesc) clearDesc.textContent = 'Seluruh pesan dalam obrolan bersama ' + counterpartDisplayName + ' akan dihapus dari akun Anda lalu kembali ke daftar Kotak Pesan. Lawan bicara tetap dapat melihat riwayat pesannya.';
                    if (clearConfirmBtn) clearConfirmBtn.textContent = 'Hapus Obrolan';
                } else {
                    if (clearTitle) clearTitle.textContent = 'Bersihkan Obrolan?';
                    if (clearDesc) clearDesc.textContent = 'Seluruh isi obrolan ini akan dibersihkan hanya dari tampilan Anda. Lawan bicara tetap dapat melihat riwayat pesannya.';
                    if (clearConfirmBtn) clearConfirmBtn.textContent = 'Bersihkan';
                }
                if (clearModal) clearModal.classList.remove('hidden');
            }

            function closeClearModal() {
                if (clearModal) clearModal.classList.add('hidden');
                if (clearError) clearError.classList.add('hidden');
            }

            if (clearCancelBtn) clearCancelBtn.addEventListener('click', closeClearModal);
            if (clearModal) {
                clearModal.addEventListener('click', function(e) {
                    if (e.target === clearModal) closeClearModal();
                });
            }

            if (clearConfirmBtn) {
                clearConfirmBtn.addEventListener('click', async function() {
                    clearConfirmBtn.disabled = true;
                    if (clearError) clearError.classList.add('hidden');
                    try {
                        const res = await fetch(clearChatUrl, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': getCsrfToken()
                            },
                            body: JSON.stringify({ mode: clearModalMode })
                        });
                        const data = await res.json();
                        if (!res.ok || !data.ok) {
                            throw new Error(data.message || 'Gagal membersihkan obrolan.');
                        }
                        closeClearModal();
                        if (clearModalMode === 'delete') {
                            window.location.href = chatIndexUrl;
                            return;
                        }
                        if (box) {
                            box.querySelectorAll('[data-message-id], [data-date-sep]').forEach(function(el) {
                                el.remove();
                            });
                            if (!document.getElementById('chat-empty-state')) {
                                const emptyDiv = document.createElement('div');
                                emptyDiv.id = 'chat-empty-state';
                                emptyDiv.className = 'h-full flex flex-col items-center justify-center text-center py-12 px-4';
                                emptyDiv.innerHTML = '<div class="w-14 h-14 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-primary mb-3 shadow-sm"><i class="fa-regular fa-comment-dots text-xl"></i></div><p class="text-sm font-bold text-slate-800">Obrolan dibersihkan</p><p class="text-xs text-slate-500 mt-1 max-w-sm">Kirim pesan baru kapan saja untuk melanjutkan percakapan.</p>';
                                box.appendChild(emptyDiv);
                            }
                        }
                        lastDateLabel = null;
                        showChatActionToast('Obrolan berhasil dibersihkan');
                        pollMessages();
                    } catch (err) {
                        if (clearError) {
                            clearError.textContent = err.message || 'Gagal membersihkan obrolan.';
                            clearError.classList.remove('hidden');
                        }
                    } finally {
                        clearConfirmBtn.disabled = false;
                    }
                });
            }

            // Delegasi klik item dropdown menu titik tiga
            if (headerMenu) {
                headerMenu.addEventListener('click', function(e) {
                    const item = e.target.closest('[data-header-action]');
                    if (!item) return;
                    const action = item.getAttribute('data-header-action');
                    if (action === 'contact-info') {
                        openContactInfoModal();
                    } else if (action === 'search') {
                        openInRoomSearch();
                    } else if (action === 'select-messages') {
                        enterSelectMode();
                    } else if (action === 'chat-theme') {
                        closeHeaderMenu();
                        if (themeModal) themeModal.classList.remove('hidden');
                    } else if (action === 'export-chat') {
                        exportChatToTxt();
                    } else if (action === 'clear-chat') {
                        openClearModal('clear');
                    } else if (action === 'delete-chat') {
                        openClearModal('delete');
                    }
                });
            }

            document.addEventListener('keydown', function(e) {
                if (e.key !== 'Escape') return;
                closeHeaderMenu();
                if (contactModal && !contactModal.classList.contains('hidden')) contactModal.classList.add('hidden');
                if (themeModal && !themeModal.classList.contains('hidden')) themeModal.classList.add('hidden');
                if (clearModal && !clearModal.classList.contains('hidden')) closeClearModal();
                if (isSelectMode) exitSelectMode();
                if (searchBar && !searchBar.classList.contains('hidden')) closeInRoomSearch();
            });
        })();

        hydrateStaticVnAndReactions();
        scrollToBottom(true);
        bootstrapE2EE();
        setInterval(pollMessages, 2500);
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                pollMessages();
            }
        });
    })();
</script>
@else
<script src="{{ asset('js/sipkaret-e2ee.js') }}?v=1"></script>
<script>
    (async function initIdleE2eeKey() {
        if (!window.SipkaretE2EE || !window.SipkaretE2EE.isSupported()) return;
        const currentUserId = {{ (int) $user->id_user }};
        const serverUserPublicKey = @json($user->e2ee_public_key);
        const serverHasPinBackup = {{ $user->hasPinE2eeBackup() ? 'true' : 'false' }};
        const serverHasAutoSync = {{ $user->hasAutoSyncE2eeKey() ? 'true' : 'false' }};
        const saveKeyUrl = @json(route('chat.e2ee.key'));
        const backupUrl = @json(route('chat.e2ee.backup'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        let inboxPrivKey = null;
        const fwdRe = /^\[\[fwd\]\]\r?\n?/;
        const replyRe = /^\[\[reply:(\d+)\|([^\]|]*)\|([^\]]*)\]\]\r?\n?/;

        async function decryptInboxItems() {
            if (!inboxPrivKey) return;
            const items = Array.from(document.querySelectorAll('[data-conversation-item][data-conv-last-e2ee="1"]'));
            for (const item of items) {
                const convId = Number(item.getAttribute('data-conversation-item') || '0');
                const peerKey = item.getAttribute('data-conv-peer-key') || '';
                const cipher = item.getAttribute('data-conv-last-cipher') || '';
                const hasAtt = item.getAttribute('data-conv-last-has-attachment') === '1';
                const previewEl = item.querySelector('[data-conv-preview]');
                if (!convId || !peerKey || !previewEl) continue;
                if (item.dataset.decryptedFor === cipher && cipher !== '') continue;
                if (!cipher || !cipher.startsWith(window.SipkaretE2EE.PREFIX)) {
                    if (hasAtt) previewEl.textContent = '🔒 Lampiran terenkripsi';
                    continue;
                }
                try {
                    const convKey = await window.SipkaretE2EE.deriveConversationKey(inboxPrivKey, peerKey, convId);
                    const rawPlain = await window.SipkaretE2EE.decryptText(convKey, cipher);
                    const cleaned = String(rawPlain || '').replace(fwdRe, '').replace(replyRe, '').replace(/\s+/g, ' ').trim();
                    if (cleaned !== '') {
                        previewEl.textContent = cleaned.length > 56 ? (cleaned.slice(0, 53) + '...') : cleaned;
                    } else if (hasAtt) {
                        previewEl.textContent = '🔒 Lampiran terenkripsi';
                    }
                    item.dataset.decryptedFor = cipher;
                } catch (e) {}
            }
        }
        window.addEventListener('sipkaret:inbox-updated', function() { decryptInboxItems(); });

        try {
            const localRecord = await window.SipkaretE2EE.getStoredKeyRecord(currentUserId);
            const serverFp = serverUserPublicKey ? window.SipkaretE2EE.publicKeyFingerprintInput(serverUserPublicKey) : null;
            const localFp = localRecord?.publicJwk ? window.SipkaretE2EE.publicKeyFingerprintInput(localRecord.publicJwk) : null;

            let pubJwkToPublish = null;
            let privJwkToSync = null;
            let activePrivateJwk = null;
            if (localRecord && localRecord.privateJwk && localRecord.publicJwk && (!serverFp || serverFp === localFp)) {
                activePrivateJwk = localRecord.privateJwk;
                if (!serverFp || (!serverHasPinBackup && !serverHasAutoSync)) {
                    pubJwkToPublish = localRecord.publicJwk;
                    privJwkToSync = localRecord.privateJwk;
                }
            } else if (serverHasAutoSync) {
                const syncRes = await fetch(backupUrl, { headers: { 'Accept': 'application/json' } });
                const syncData = await syncRes.json();
                if (syncRes.ok && syncData.ok && syncData.is_auto_sync && syncData.auto_private_key) {
                    const syncedPriv = JSON.parse(syncData.auto_private_key);
                    const syncedPub = syncData.public_key
                        ? JSON.parse(syncData.public_key)
                        : { kty: syncedPriv.kty, crv: syncedPriv.crv, x: syncedPriv.x, y: syncedPriv.y, ext: true };
                    await window.SipkaretE2EE.saveStoredKeyRecord(currentUserId, syncedPub, syncedPriv);
                    activePrivateJwk = syncedPriv;
                }
            } else if (!serverHasPinBackup) {
                const fresh = await window.SipkaretE2EE.generateKeyPair();
                await window.SipkaretE2EE.saveStoredKeyRecord(currentUserId, fresh.publicJwk, fresh.privateJwk);
                pubJwkToPublish = fresh.publicJwk;
                privJwkToSync = fresh.privateJwk;
                activePrivateJwk = fresh.privateJwk;
            }

            if (pubJwkToPublish) {
                const bodyObj = { public_key: JSON.stringify(pubJwkToPublish) };
                if (privJwkToSync) {
                    bodyObj.auto_private_key = JSON.stringify(privJwkToSync);
                }
                await fetch(saveKeyUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(bodyObj)
                });
            }

            // Dekripsi pratinjau pesan terakhir E2EE pada halaman daftar Kotak Pesan (ala WhatsApp)
            if (activePrivateJwk) {
                inboxPrivKey = await window.SipkaretE2EE.importPrivateKey(activePrivateJwk);
                await decryptInboxItems();
            }
        } catch (err) {
            // Biarkan fallback server berjalan senyap
        }
    })();

    // Polling cepat Kotak Pesan: pesan baru langsung menaikkan percakapan ke paling atas (ala WhatsApp)
    (function initIdleInboxLivePolling() {
        const listEl = document.getElementById('chat-inbox-list');
        if (!listEl) return;
        const inboxUrl = @json(route('chat.inbox'));
        let busy = false;

        function applyMeta(inboxMeta) {
            inboxMeta.forEach(function(meta) {
                const item = listEl.querySelector('[data-conversation-item="' + meta.id + '"]');
                if (!item) return;
                const previewEl = item.querySelector('[data-conv-preview]');
                const timeEl = item.querySelector('[data-conv-time]');
                const unreadEl = item.querySelector('[data-conv-unread]');
                const onlineDot = item.querySelector('[data-conv-online-dot]');
                const onlineLabel = item.querySelector('[data-conv-online-label]');
                const isOnline = Boolean(meta.counterpart_online);
                if (onlineDot) onlineDot.classList.toggle('hidden', !isOnline);
                if (onlineLabel) {
                    onlineLabel.classList.toggle('hidden', !isOnline);
                    onlineLabel.classList.toggle('inline-flex', isOnline);
                }
                if (meta.counterpart_public_key) item.setAttribute('data-conv-peer-key', meta.counterpart_public_key);

                const prevCipher = item.getAttribute('data-conv-last-cipher') || '';
                const nextCipher = meta.last_body_cipher || '';
                const changed = prevCipher !== nextCipher
                    || (timeEl && timeEl.textContent.trim() !== String(meta.last_time || '').trim());
                item.setAttribute('data-conv-last-e2ee', meta.last_is_e2ee ? '1' : '0');
                item.setAttribute('data-conv-last-cipher', nextCipher);
                item.setAttribute('data-conv-last-has-attachment', meta.last_has_attachment ? '1' : '0');
                if (previewEl && (changed || !meta.last_is_e2ee)) {
                    previewEl.textContent = meta.last_preview;
                }
                if (timeEl) timeEl.textContent = meta.last_time;
                if (unreadEl) {
                    const hasUnread = Number(meta.unread_count) > 0;
                    unreadEl.textContent = hasUnread ? String(meta.unread_count) : '';
                    unreadEl.classList.toggle('hidden', !hasUnread);
                    unreadEl.classList.toggle('inline-flex', hasUnread);
                }
            });

            const ordered = inboxMeta
                .map(function(meta) { return listEl.querySelector('[data-conversation-item="' + meta.id + '"]'); })
                .filter(Boolean);
            const current = Array.from(listEl.querySelectorAll(':scope > [data-conversation-item]'));
            if (ordered.some(function(el, i) { return current[i] !== el; })) {
                const top = listEl.scrollTop;
                ordered.forEach(function(el) { listEl.appendChild(el); });
                listEl.scrollTop = top;
            }
            window.dispatchEvent(new CustomEvent('sipkaret:inbox-updated'));
        }

        async function pollInbox() {
            if (busy || document.hidden) return;
            busy = true;
            try {
                const res = await fetch(inboxUrl, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                if (data && data.ok && Array.isArray(data.inbox_meta)) {
                    const knownCount = listEl.querySelectorAll('[data-conversation-item]').length;
                    if (data.inbox_meta.length !== knownCount) {
                        window.location.reload();
                        return;
                    }
                    applyMeta(data.inbox_meta);
                }
            } catch (e) {
                // abaikan gangguan jaringan sesaat
            } finally {
                busy = false;
            }
        }

        setInterval(pollInbox, 2000);
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) pollInbox();
        });
    })();
</script>
@endif
@endsection
