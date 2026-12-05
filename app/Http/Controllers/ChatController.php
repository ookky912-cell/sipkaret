<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatController extends Controller
{
    /**
     * Halaman utama Pesan Chat: menampilkan daftar percakapan ala WhatsApp tanpa langsung membuka isi obrolan.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $userId = (int) $user->id_user;

        $conversations = $this->loadUserConversations($userId);
        $onlineUserIds = $this->resolveOnlineCounterpartIds($conversations, $userId, null);
        $serverMaxUploadBytes = $this->resolveServerMaxUploadBytes();

        return view('chat.index', [
            'user' => $user,
            'conversations' => $conversations,
            'activeConversation' => null,
            'counterpart' => null,
            'counterpartOnline' => false,
            'onlineUserIds' => $onlineUserIds,
            'serverMaxUploadBytes' => $serverMaxUploadBytes,
            'messages' => collect(),
            'kontakTersedia' => $this->loadAvailableContacts($user),
        ]);
    }

    /**
     * Buka ruang percakapan tertentu antara Petani dan Pengepul.
     */
    public function show(ChatConversation $conversation): View
    {
        $user = Auth::user();
        $userId = (int) $user->id_user;

        abort_unless($conversation->hasParticipant($userId), 404);

        $this->markCounterpartMessagesAsRead($conversation, $userId);
        $conversation->load(['petani', 'pengepul']);

        $conversations = $this->loadUserConversations($userId);
        $messages = $this->visibleMessagesQuery($conversation, $userId)->with('sender')->get();

        $counterpart = $conversation->counterpartFor($userId);
        $onlineUserIds = $this->resolveOnlineCounterpartIds($conversations, $userId, $counterpart);
        $serverMaxUploadBytes = $this->resolveServerMaxUploadBytes();

        return view('chat.index', [
            'user' => $user,
            'conversations' => $conversations,
            'activeConversation' => $conversation,
            'counterpart' => $counterpart,
            'counterpartOnline' => $counterpart !== null && in_array((int) $counterpart->id_user, $onlineUserIds, true),
            'onlineUserIds' => $onlineUserIds,
            'serverMaxUploadBytes' => $serverMaxUploadBytes,
            'messages' => $messages,
            'kontakTersedia' => $this->loadAvailableContacts($user),
        ]);
    }

    /**
     * Mulai atau lanjutkan percakapan unik antara Petani dan Pengepul.
     */
    public function start(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'target_user_id' => 'required|integer|exists:users,id_user',
            'pesan_awal' => 'nullable|string|max:1000',
            'offer_kg' => 'nullable|numeric|min:0.1|max:50000',
            'offer_price' => 'nullable|numeric|min:1000|max:100000',
        ], [
            'target_user_id.required' => 'Pilih tujuan percakapan terlebih dahulu.',
            'target_user_id.exists' => 'Akun tujuan tidak ditemukan.',
        ]);

        $target = User::findOrFail((int) $data['target_user_id']);

        if ((int) $target->id_user === (int) $user->id_user) {
            return back()->withErrors(['chat' => 'Anda tidak dapat memulai percakapan dengan akun sendiri.']);
        }

        if ($user->isPengepul() && ! $target->isPengepul()) {
            $petaniId = (int) $target->id_user;
            $pengepulId = (int) $user->id_user;
        } elseif (! $user->isPengepul() && $target->isPengepul()) {
            $petaniId = (int) $user->id_user;
            $pengepulId = (int) $target->id_user;
        } else {
            return back()->withErrors(['chat' => 'Percakapan hanya dapat dilakukan antara Petani dan Pengepul.']);
        }

        $conversation = ChatConversation::firstOrCreate(
            [
                'petani_id' => $petaniId,
                'pengepul_id' => $pengepulId,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        $pesanAwal = trim((string) ($data['pesan_awal'] ?? ''));
        if ($pesanAwal !== '') {
            ChatMessage::create([
                'id_conversation' => $conversation->id_conversation,
                'sender_id' => $user->id_user,
                'body' => $pesanAwal,
                'offer_kg' => $data['offer_kg'] ?? null,
                'offer_price' => $data['offer_price'] ?? null,
            ]);

            $conversation->update(['last_message_at' => now()]);
        }

        return redirect()->route('chat.show', $conversation->id_conversation);
    }

    /**
     * Siapkan atau temukan percakapan dengan pengguna tujuan (JSON) untuk fitur Teruskan Pesan (E2EE).
     */
    public function ensureConversation(Request $request): JsonResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'target_user_id' => 'required|integer|exists:users,id_user',
        ], [
            'target_user_id.required' => 'Pilih penerima tujuan terlebih dahulu.',
            'target_user_id.exists' => 'Akun tujuan tidak ditemukan.',
        ]);

        $target = User::findOrFail((int) $data['target_user_id']);

        if ((int) $target->id_user === (int) $user->id_user) {
            return response()->json([
                'ok' => false,
                'message' => 'Anda tidak dapat meneruskan pesan ke akun sendiri.',
            ], 422);
        }

        if ($user->isPengepul() && ! $target->isPengepul()) {
            $petaniId = (int) $target->id_user;
            $pengepulId = (int) $user->id_user;
        } elseif (! $user->isPengepul() && $target->isPengepul()) {
            $petaniId = (int) $user->id_user;
            $pengepulId = (int) $target->id_user;
        } else {
            return response()->json([
                'ok' => false,
                'message' => 'Percakapan hanya dapat dilakukan antara Petani dan Pengepul.',
            ], 422);
        }

        $conversation = ChatConversation::firstOrCreate(
            [
                'petani_id' => $petaniId,
                'pengepul_id' => $pengepulId,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        return response()->json([
            'ok' => true,
            'conversation_id' => (int) $conversation->id_conversation,
            'send_url' => route('chat.send', $conversation->id_conversation),
            'show_url' => route('chat.show', $conversation->id_conversation),
            'counterpart_name' => $target->displayName(),
            'counterpart_public_key' => $target->e2ee_public_key,
        ]);
    }

    /**
     * Simpan kunci publik E2EE (ECDH P-256 JWK), sinkronisasi otomatis lintas perangkat terenkripsi,
     * atau cadangan kunci privat terenkripsi PIN (zero-knowledge).
     */
    public function saveE2eeKey(Request $request): JsonResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'public_key' => 'required|string|max:1500',
            'encrypted_private_key' => 'nullable|string|max:4000',
            'key_salt' => 'nullable|string|max:64',
            'key_iv' => 'nullable|string|max:64',
            'auto_private_key' => 'nullable|string|max:3000',
        ]);

        $decoded = json_decode($data['public_key'], true);
        if (! is_array($decoded)
            || ($decoded['kty'] ?? '') !== 'EC'
            || ($decoded['crv'] ?? '') !== 'P-256'
            || empty($decoded['x'])
            || empty($decoded['y'])
            || array_key_exists('d', $decoded)
        ) {
            return response()->json([
                'ok' => false,
                'message' => 'Format kunci publik E2EE tidak valid (wajib ECDH P-256 tanpa kunci privat).',
            ], 422);
        }

        $cleanPublicKey = json_encode([
            'kty' => 'EC',
            'crv' => 'P-256',
            'x' => (string) $decoded['x'],
            'y' => (string) $decoded['y'],
            'ext' => true,
        ], JSON_THROW_ON_ERROR);

        $user->e2ee_public_key = $cleanPublicKey;
        $user->e2ee_key_updated_at = now();

        if (! empty($data['encrypted_private_key']) && ! empty($data['key_salt']) && ! empty($data['key_iv'])) {
            $user->e2ee_encrypted_private_key = $data['encrypted_private_key'];
            $user->e2ee_key_salt = $data['key_salt'];
            $user->e2ee_key_iv = $data['key_iv'];
        } elseif ($request->boolean('reset_backup')) {
            $user->e2ee_encrypted_private_key = null;
            $user->e2ee_key_salt = null;
            $user->e2ee_key_iv = null;
        } elseif (! empty($data['auto_private_key']) && ! $user->hasPinE2eeBackup()) {
            $privDecoded = json_decode($data['auto_private_key'], true);
            if (is_array($privDecoded)
                && ($privDecoded['kty'] ?? '') === 'EC'
                && ($privDecoded['crv'] ?? '') === 'P-256'
                && ($privDecoded['x'] ?? '') === (string) $decoded['x']
                && ($privDecoded['y'] ?? '') === (string) $decoded['y']
                && ! empty($privDecoded['d'])
            ) {
                $cleanPrivateKey = json_encode([
                    'kty' => 'EC',
                    'crv' => 'P-256',
                    'x' => (string) $privDecoded['x'],
                    'y' => (string) $privDecoded['y'],
                    'd' => (string) $privDecoded['d'],
                    'ext' => true,
                ], JSON_THROW_ON_ERROR);

                $user->e2ee_encrypted_private_key = Crypt::encryptString($cleanPrivateKey);
                $user->e2ee_key_salt = 'auto-sync';
                $user->e2ee_key_iv = 'laravel-crypt';
            }
        }

        $user->save();

        return response()->json([
            'ok' => true,
            'has_key' => true,
            'has_backup' => $user->hasE2eeBackup(),
            'has_pin_backup' => $user->hasPinE2eeBackup(),
            'has_auto_sync' => $user->hasAutoSyncE2eeKey(),
            'public_key' => $user->e2ee_public_key,
        ]);
    }

    /**
     * Ambil cadangan kunci privat E2EE milik pengguna sendiri (sinkronisasi otomatis lintas perangkat atau via PIN).
     */
    public function getE2eeKeyBackup(): JsonResponse
    {
        $user = Auth::user();

        if ($user->hasAutoSyncE2eeKey()) {
            try {
                $decryptedPrivate = Crypt::decryptString((string) $user->e2ee_encrypted_private_key);

                return response()->json([
                    'ok' => true,
                    'has_key' => $user->hasE2eeKey(),
                    'has_backup' => true,
                    'is_auto_sync' => true,
                    'public_key' => $user->e2ee_public_key,
                    'auto_private_key' => $decryptedPrivate,
                    'encrypted_private_key' => null,
                    'key_salt' => null,
                    'key_iv' => null,
                ]);
            } catch (\Throwable) {
                return response()->json([
                    'ok' => true,
                    'has_key' => $user->hasE2eeKey(),
                    'has_backup' => false,
                    'is_auto_sync' => false,
                    'public_key' => $user->e2ee_public_key,
                    'auto_private_key' => null,
                    'encrypted_private_key' => null,
                    'key_salt' => null,
                    'key_iv' => null,
                ]);
            }
        }

        return response()->json([
            'ok' => true,
            'has_key' => $user->hasE2eeKey(),
            'has_backup' => $user->hasE2eeBackup(),
            'is_auto_sync' => false,
            'public_key' => $user->e2ee_public_key,
            'auto_private_key' => null,
            'encrypted_private_key' => $user->e2ee_encrypted_private_key,
            'key_salt' => $user->e2ee_key_salt,
            'key_iv' => $user->e2ee_key_iv,
        ]);
    }

    /**
     * Kirim pesan baru (teks/ciphertext E2EE, tawaran, foto, dan/atau file lampiran aman).
     */
    public function send(Request $request, ChatConversation $conversation): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        $userId = (int) $user->id_user;

        abort_unless($conversation->hasParticipant($userId), 404);

        $isE2ee = $request->boolean('is_e2ee');

        $rules = [
            'body' => $isE2ee ? 'nullable|string|max:4000' : 'nullable|string|max:1000',
            'offer_kg' => 'nullable|numeric|min:0.1|max:50000',
            'offer_price' => 'nullable|numeric|min:1000|max:100000',
            'is_view_once' => 'nullable|boolean',
            'attachment_meta_encrypted' => 'nullable|string|max:2000',
            'attachment' => $isE2ee
                ? 'nullable|file|max:5632'
                : 'nullable|file|max:5120|mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,txt,csv,zip,webm,ogg,oga,mp3,wav,m4a,mp4,aac',
        ];

        $maxServerLabel = $this->formatBytesLabel($this->resolveServerMaxUploadBytes());

        $data = $request->validate($rules, [
            'body.max' => $isE2ee ? 'Muatan pesan terenkripsi melebihi batas.' : 'Pesan maksimal 1.000 karakter.',
            'offer_kg.numeric' => 'Jumlah getah (kg) harus berupa angka.',
            'offer_price.numeric' => 'Harga tawaran harus berupa angka.',
            'attachment.uploaded' => 'Lampiran gagal diunggah karena ukuran file melebihi batas unggah server (maks. '.$maxServerLabel.'). Kecilkan ukuran file terlebih dahulu.',
            'attachment.file' => 'Lampiran tidak dapat dibaca oleh server. Coba pilih ulang file.',
            'attachment.max' => 'Ukuran foto, suara, atau file maksimal 5 MB.',
            'attachment.mimes' => 'Format lampiran yang diizinkan: JPG, PNG, WEBP, GIF, pesan suara (WEBM/OGG/MP3/M4A/WAV), PDF, Word, Excel, TXT, CSV, atau ZIP.',
        ]);

        $body = trim((string) ($data['body'] ?? ''));
        $uploadedFile = $request->file('attachment');

        if ($body === '' && $uploadedFile === null) {
            $emptyMsg = 'Tulis pesan atau pilih foto/file terlebih dahulu sebelum mengirim.';
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $emptyMsg,
                ], 422);
            }

            return back()->withErrors(['body' => $emptyMsg]);
        }

        if ($isE2ee && $body !== '' && ! str_starts_with($body, ChatMessage::E2EE_PREFIX)) {
            return response()->json([
                'ok' => false,
                'message' => 'Format ciphertext E2EE tidak valid.',
            ], 422);
        }

        $metaEncrypted = $isE2ee ? trim((string) ($data['attachment_meta_encrypted'] ?? '')) : null;
        if ($isE2ee && $metaEncrypted !== '' && ! str_starts_with($metaEncrypted, ChatMessage::E2EE_PREFIX)) {
            return response()->json([
                'ok' => false,
                'message' => 'Format metadata lampiran E2EE tidak valid.',
            ], 422);
        }

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentMime = null;
        $attachmentSize = null;

        if ($uploadedFile !== null) {
            $attachmentPath = $uploadedFile->store('chat-attachments/'.$conversation->id_conversation, 'local');
            if ($isE2ee) {
                $attachmentName = 'lampiran-terenkripsi.enc';
                $attachmentMime = 'application/octet-stream';
            } else {
                $originalName = basename((string) $uploadedFile->getClientOriginalName());
                $attachmentName = mb_substr($originalName !== '' ? $originalName : 'lampiran', 0, 180);
                $attachmentMime = (string) ($uploadedFile->getMimeType() ?: 'application/octet-stream');
            }
            $attachmentSize = (int) $uploadedFile->getSize();
        }

        $isViewOnce = $uploadedFile !== null && $request->boolean('is_view_once');

        $message = ChatMessage::create([
            'id_conversation' => $conversation->id_conversation,
            'sender_id' => $userId,
            'body' => $body,
            'is_e2ee' => $isE2ee,
            'offer_kg' => $data['offer_kg'] ?? null,
            'offer_price' => $data['offer_price'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_mime' => $attachmentMime,
            'attachment_size' => $attachmentSize,
            'attachment_meta_encrypted' => ($isE2ee && $metaEncrypted !== '') ? $metaEncrypted : null,
            'is_view_once' => $isViewOnce,
        ]);

        $conversation->update(['last_message_at' => now()]);
        $message->load('sender');

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message->toChatPayload(),
            ], 201);
        }

        return redirect()->route('chat.show', $conversation->id_conversation);
    }

    /**
     * Ubah isi teks pesan chat milik pengguna sendiri (mendukung teks biasa maupun ciphertext E2EE).
     */
    public function updateMessage(Request $request, ChatConversation $conversation, ChatMessage $message): JsonResponse|RedirectResponse
    {
        $this->authorizeOwnMessage($conversation, $message);

        if ($message->isDeletedForEveryone()) {
            return response()->json([
                'ok' => false,
                'message' => 'Pesan yang sudah dihapus tidak dapat diubah.',
            ], 422);
        }

        $isE2ee = $request->boolean('is_e2ee') || (bool) $message->is_e2ee;

        $data = $request->validate([
            'body' => $isE2ee ? 'nullable|string|max:4000' : 'nullable|string|max:1000',
        ], [
            'body.max' => $isE2ee ? 'Muatan pesan terenkripsi melebihi batas.' : 'Pesan maksimal 1.000 karakter.',
        ]);

        $body = trim((string) ($data['body'] ?? ''));

        if ($body === '' && ! $message->hasAttachment()) {
            $emptyMsg = 'Isi pesan tidak boleh kosong.';
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $emptyMsg,
                ], 422);
            }

            return back()->withErrors(['body' => $emptyMsg]);
        }

        if ($isE2ee && $body !== '' && ! str_starts_with($body, ChatMessage::E2EE_PREFIX)) {
            return response()->json([
                'ok' => false,
                'message' => 'Format ciphertext E2EE tidak valid.',
            ], 422);
        }

        $message->update([
            'body' => $body,
            'is_e2ee' => $isE2ee,
            'edited_at' => now(),
        ]);

        $message->load('sender');

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message->toChatPayload(),
            ]);
        }

        return redirect()->route('chat.show', $conversation->id_conversation);
    }

    /**
     * Tandai foto Sekali Lihat (View Once) telah dibuka oleh penerima dan hapus file aslinya secara permanen.
     */
    public function openViewOnce(ChatConversation $conversation, ChatMessage $message): JsonResponse
    {
        $userId = (int) Auth::id();

        abort_unless(
            $conversation->hasParticipant($userId)
            && (int) $message->id_conversation === (int) $conversation->id_conversation
            && $message->is_view_once
            && ! $message->isDeletedForEveryone(),
            404
        );

        if ((int) $message->sender_id === $userId) {
            return response()->json([
                'ok' => false,
                'message' => 'Foto sekali lihat hanya dapat dibuka oleh penerima.',
            ], 403);
        }

        if ($message->isViewOnceOpened()) {
            $message->load('sender');

            return response()->json([
                'ok' => false,
                'message' => 'Foto sekali lihat ini sudah pernah dibuka dan telah dihapus.',
                'data' => $message->toChatPayload(),
            ], 410);
        }

        if ($message->hasAttachment()) {
            $disk = Storage::disk('local');
            if ($disk->exists((string) $message->attachment_path)) {
                $disk->delete((string) $message->attachment_path);
            }
        }

        $message->update([
            'view_once_opened_at' => now(),
            'attachment_path' => null,
            'attachment_meta_encrypted' => null,
        ]);

        $message->load('sender');

        return response()->json([
            'ok' => true,
            'message' => $message->toChatPayload(),
        ]);
    }

    /**
     * Hapus pesan chat: mendukung mode 'me' (Hapus untuk Saya), 'everyone' (Hapus untuk Semua Orang dengan bekas ala WA),
     * serta penghapusan standar saat scope tidak disertakan.
     */
    public function destroyMessage(Request $request, ChatConversation $conversation, ChatMessage $message): JsonResponse|RedirectResponse
    {
        $userId = (int) Auth::id();
        $scope = strtolower(trim((string) $request->input('scope', '')));

        if ($scope === 'me') {
            abort_unless(
                $conversation->hasParticipant($userId)
                && (int) $message->id_conversation === (int) $conversation->id_conversation,
                404
            );

            $update = (int) $conversation->petani_id === $userId
                ? ['deleted_for_petani' => true]
                : ['deleted_for_pengepul' => true];

            $message->update($update);

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'scope' => 'me',
                    'deleted_id' => (int) $message->id_message,
                ]);
            }

            return redirect()->route('chat.show', $conversation->id_conversation);
        }

        $this->authorizeOwnMessage($conversation, $message);

        if ($message->hasAttachment()) {
            $disk = Storage::disk('local');
            if ($disk->exists((string) $message->attachment_path)) {
                $disk->delete((string) $message->attachment_path);
            }
        }

        if ($scope === 'everyone') {
            $message->update([
                'body' => '',
                'is_e2ee' => false,
                'offer_kg' => null,
                'offer_price' => null,
                'attachment_path' => null,
                'attachment_name' => null,
                'attachment_mime' => null,
                'attachment_size' => null,
                'attachment_meta_encrypted' => null,
                'is_view_once' => false,
                'view_once_opened_at' => null,
                'deleted_for_everyone_at' => now(),
            ]);

            $message->load('sender');

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'scope' => 'everyone',
                    'message' => $message->toChatPayload(),
                ]);
            }

            return redirect()->route('chat.show', $conversation->id_conversation);
        }

        $deletedId = (int) $message->id_message;
        $message->delete();

        $latestRemaining = $conversation->messages()->reorder('id_message', 'desc')->first();
        $conversation->update([
            'last_message_at' => $latestRemaining?->created_at ?? $conversation->created_at,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'deleted_id' => $deletedId,
            ]);
        }

        return redirect()->route('chat.show', $conversation->id_conversation);
    }

    /**
     * Bersihkan seluruh pesan pada percakapan ini hanya untuk tampilan pengguna saat ini (ala WhatsApp).
     */
    public function clearForMe(ChatConversation $conversation): JsonResponse
    {
        $userId = (int) Auth::id();
        abort_unless($conversation->hasParticipant($userId), 404);

        $column = (int) $conversation->petani_id === $userId
            ? 'deleted_for_petani'
            : 'deleted_for_pengepul';

        $affected = $conversation->messages()
            ->where($column, false)
            ->update([$column => true]);

        $this->markCounterpartMessagesAsRead($conversation, $userId);

        return response()->json([
            'ok' => true,
            'cleared_count' => $affected,
        ]);
    }

    /**
     * Unduh atau tampilkan foto/file lampiran chat khusus bagi peserta percakapan yang sah.
     */
    public function downloadAttachment(ChatConversation $conversation, ChatMessage $message): BinaryFileResponse|StreamedResponse
    {
        $userId = (int) Auth::id();

        abort_unless(
            $conversation->hasParticipant($userId)
            && (int) $message->id_conversation === (int) $conversation->id_conversation
            && ! $message->isDeletedForEveryone()
            && ! $message->isViewOnceOpened()
            && $message->hasAttachment(),
            404
        );

        if ($message->is_view_once && (int) $message->sender_id === $userId) {
            abort(403, 'Foto sekali lihat hanya dapat dibuka oleh penerima.');
        }

        $disk = Storage::disk('local');
        abort_unless($disk->exists((string) $message->attachment_path), 404);

        $cacheHeader = $message->is_view_once ? 'no-store, no-cache, must-revalidate' : 'private, max-age=86400';
        $headers = ['X-Content-Type-Options' => 'nosniff'];

        if ($message->is_e2ee) {
            return response()->file($disk->path((string) $message->attachment_path), array_merge($headers, [
                'Content-Type' => 'application/octet-stream',
                'Cache-Control' => $cacheHeader,
            ]));
        }

        if ($message->isImageAttachment() || $message->isAudioAttachment()) {
            return response()->file($disk->path((string) $message->attachment_path), array_merge($headers, [
                'Content-Type' => (string) $message->attachment_mime,
                'Accept-Ranges' => 'bytes',
                'Cache-Control' => $cacheHeader,
            ]));
        }

        return $disk->download(
            (string) $message->attachment_path,
            (string) ($message->attachment_name ?: 'lampiran'),
            $headers
        );
    }

    /**
     * Polling pesan baru secara ringan untuk sinkronisasi real-time antara Petani dan Pengepul.
     */
    public function poll(Request $request, ChatConversation $conversation): JsonResponse
    {
        $userId = (int) Auth::id();

        abort_unless($conversation->hasParticipant($userId), 404);

        $afterId = max(0, (int) $request->query('after_id', 0));

        $this->markCounterpartMessagesAsRead($conversation, $userId);

        $newMessages = $this->visibleMessagesQuery($conversation, $userId)
            ->with('sender')
            ->where('id_message', '>', $afterId)
            ->get()
            ->map(fn (ChatMessage $message): array => $message->toChatPayload())
            ->values();

        $editedMessages = $afterId > 0
            ? $this->visibleMessagesQuery($conversation, $userId)
                ->with('sender')
                ->where('id_message', '<=', $afterId)
                ->where(function ($query): void {
                    $query->whereNotNull('edited_at')
                        ->orWhereNotNull('deleted_for_everyone_at')
                        ->orWhereNotNull('view_once_opened_at');
                })
                ->get()
                ->map(fn (ChatMessage $message): array => $message->toChatPayload())
                ->values()
            : collect();

        $existingMessageIds = $this->visibleMessagesQuery($conversation, $userId)
            ->pluck('id_message')
            ->map(fn (mixed $id): int => (int) $id)
            ->values();

        $readMessageIds = ChatMessage::query()
            ->where('id_conversation', $conversation->id_conversation)
            ->where('sender_id', $userId)
            ->whereNotNull('read_at')
            ->orderByDesc('id_message')
            ->limit(50)
            ->pluck('id_message')
            ->map(fn (mixed $id): int => (int) $id)
            ->values();

        $conversation->load(['petani', 'pengepul']);
        $counterpart = $conversation->counterpartFor($userId);

        $conversations = $this->loadUserConversations($userId);
        $totalUnread = (int) $conversations->sum('unread_count');
        $onlineUserIds = $this->resolveOnlineCounterpartIds($conversations, $userId, $counterpart);

        $inboxMeta = $this->buildInboxMeta($conversations, $userId, $onlineUserIds);

        return response()->json([
            'ok' => true,
            'messages' => $newMessages,
            'edited_messages' => $editedMessages,
            'existing_message_ids' => $existingMessageIds,
            'read_message_ids' => $readMessageIds,
            'counterpart_public_key' => $counterpart?->e2ee_public_key,
            'counterpart_online' => $counterpart !== null && in_array((int) $counterpart->id_user, $onlineUserIds, true),
            'total_unread' => $totalUnread,
            'inbox_meta' => $inboxMeta,
        ]);
    }

    /**
     * Ringkasan daftar Kotak Pesan (urutan terbaru di atas) untuk polling cepat di halaman daftar chat.
     */
    public function inbox(): JsonResponse
    {
        $userId = (int) Auth::id();

        $conversations = $this->loadUserConversations($userId);
        $onlineUserIds = $this->resolveOnlineCounterpartIds($conversations, $userId, null);

        return response()->json([
            'ok' => true,
            'total_unread' => (int) $conversations->sum('unread_count'),
            'inbox_meta' => $this->buildInboxMeta($conversations, $userId, $onlineUserIds),
        ]);
    }

    /**
     * @param  Collection<int, ChatConversation>  $conversations
     * @param  list<int>  $onlineUserIds
     * @return Collection<int, array<string, mixed>>
     */
    private function buildInboxMeta(Collection $conversations, int $userId, array $onlineUserIds): \Illuminate\Support\Collection
    {
        return $conversations->map(function (ChatConversation $conv) use ($userId, $onlineUserIds): array {
            $other = $conv->counterpartFor($userId);
            $latest = $this->visibleMessagesQuery($conv, $userId)->reorder('id_message', 'desc')->first();
            $latestE2ee = $latest !== null
                && $latest->is_e2ee
                && ! $latest->isDeletedForEveryone()
                && ! $latest->is_view_once;

            return [
                'id' => (int) $conv->id_conversation,
                'counterpart_name' => (string) ($other?->displayName() ?? 'Pengguna'),
                'counterpart_public_key' => $other?->e2ee_public_key,
                'counterpart_online' => $other !== null && in_array((int) $other->id_user, $onlineUserIds, true),
                'unread_count' => (int) ($conv->unread_count ?? 0),
                'last_preview' => $latest ? $latest->previewText(56) : 'Belum ada pesan',
                'last_is_e2ee' => $latestE2ee,
                'last_body_cipher' => $latestE2ee ? (string) $latest->body : null,
                'last_has_attachment' => (bool) ($latest !== null && ! $latest->isDeletedForEveryone() && ! $latest->isViewOnceOpened() && $latest->hasAttachment()),
                'last_time' => $latest?->created_at?->timezone('Asia/Jakarta')->format('H:i') ?? '',
            ];
        })->values();
    }

    /**
     * Ambil jumlah total pesan belum dibaca beserta ringkasan pesan terbaru untuk badge navigasi & notifikasi HP.
     */
    public function unreadCount(): JsonResponse
    {
        $userId = (int) Auth::id();

        $baseQuery = ChatMessage::query()
            ->whereNull('read_at')
            ->where('sender_id', '!=', $userId)
            ->whereHas('conversation', function ($query) use ($userId): void {
                $query->where('petani_id', $userId)
                    ->orWhere('pengepul_id', $userId);
            });

        $count = (clone $baseQuery)->count();
        $latestUnread = null;

        if ($count > 0) {
            $latestMessage = (clone $baseQuery)
                ->with('sender')
                ->orderByDesc('id_message')
                ->first();

            if ($latestMessage !== null) {
                $latestUnread = [
                    'id' => (int) $latestMessage->id_message,
                    'conversation_id' => (int) $latestMessage->id_conversation,
                    'sender_name' => (string) ($latestMessage->sender?->displayName() ?? 'Pengguna SIPKaret'),
                    'preview' => $latestMessage->previewText(80),
                    'is_e2ee' => (bool) $latestMessage->is_e2ee,
                    'url' => route('chat.show', $latestMessage->id_conversation),
                    'sent_at' => $latestMessage->created_at?->timezone('Asia/Jakarta')->format('H:i') ?? '',
                ];
            }
        }

        return response()->json([
            'ok' => true,
            'unread_count' => $count,
            'latest_unread' => $latestUnread,
        ]);
    }

    /**
     * @return Collection<int, ChatConversation>
     */
    private function loadUserConversations(int $userId): Collection
    {
        $conversations = ChatConversation::query()
            ->forUser($userId)
            ->whereDoesntHave('petani', fn ($q) => $q->where('role', 'admin')->where('id_user', '!=', $userId))
            ->whereDoesntHave('pengepul', fn ($q) => $q->where('role', 'admin')->where('id_user', '!=', $userId))
            ->with(['petani', 'pengepul'])
            ->withCount([
                'messages as unread_count' => function ($query) use ($userId): void {
                    $query->whereNull('read_at')->where('sender_id', '!=', $userId);
                },
            ])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id_conversation')
            ->get();

        foreach ($conversations as $conv) {
            $latestVisible = $this->visibleMessagesQuery($conv, $userId)
                ->reorder('id_message', 'desc')
                ->first();
            $conv->setRelation('latestMessage', $latestVisible);
        }

        return $conversations;
    }

    /**
     * @return Collection<int, User>
     */
    private function loadAvailableContacts(User $user): Collection
    {
        if ($user->isPengepul()) {
            return User::query()
                ->whereIn('role', ['petani', 'user'])
                ->orderBy('nama_lengkap')
                ->limit(30)
                ->get();
        }

        return User::query()
            ->where('role', 'pengepul')
            ->orderByDesc('status_beli_aktif')
            ->orderByDesc('harga_beli_per_kg')
            ->orderBy('nama_usaha')
            ->limit(30)
            ->get();
    }

    private function markCounterpartMessagesAsRead(ChatConversation $conversation, int $userId): void
    {
        ChatMessage::query()
            ->where('id_conversation', $conversation->id_conversation)
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Kumpulkan ID lawan bicara yang sedang aktif (online) membuka web SIPKaret.
     *
     * @param  Collection<int, ChatConversation>  $conversations
     * @return list<int>
     */
    private function resolveOnlineCounterpartIds(Collection $conversations, int $userId, ?User $activeCounterpart = null): array
    {
        $ids = [];

        foreach ($conversations as $conv) {
            $other = $conv->counterpartFor($userId);
            if ($other !== null) {
                $ids[] = (int) $other->id_user;
            }
        }

        if ($activeCounterpart !== null) {
            $ids[] = (int) $activeCounterpart->id_user;
        }

        return User::onlineUserIds($ids);
    }

    /**
     * Hitung batas ukuran unggah maksimum efektif server (mempertimbangkan upload_max_filesize, post_max_size, dan batas aplikasi 5 MB).
     */
    private function resolveServerMaxUploadBytes(): int
    {
        $appLimit = 5 * 1024 * 1024;
        $uploadMax = $this->parseIniSizeToBytes((string) ini_get('upload_max_filesize'));
        $postMax = $this->parseIniSizeToBytes((string) ini_get('post_max_size'));

        $limits = array_filter([$appLimit, $uploadMax, $postMax], static fn (int $v): bool => $v > 0);

        return $limits !== [] ? min($limits) : $appLimit;
    }

    /**
     * Ubah nilai ukuran konfigurasi PHP INI (mis. "2M", "8M", "512K") menjadi byte.
     */
    private function parseIniSizeToBytes(string $raw): int
    {
        $trimmed = trim($raw);
        if ($trimmed === '') {
            return 0;
        }

        $unit = strtolower(substr($trimmed, -1));
        $value = (float) $trimmed;

        return match ($unit) {
            'g' => (int) round($value * 1024 * 1024 * 1024),
            'm' => (int) round($value * 1024 * 1024),
            'k' => (int) round($value * 1024),
            default => (int) round($value),
        };
    }

    private function formatBytesLabel(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return str_replace('.', ',', number_format($bytes / 1048576, 1)).' MB';
        }

        return max(1, (int) ceil($bytes / 1024)).' KB';
    }

    /**
     * Query pesan yang masih terlihat oleh pengguna tertentu (mengecualikan pesan yang dihapus untuk diri sendiri).
     */
    private function visibleMessagesQuery(ChatConversation $conversation, int $userId)
    {
        $query = $conversation->messages();

        if ((int) $conversation->petani_id === $userId) {
            return $query->where('deleted_for_petani', false);
        }

        if ((int) $conversation->pengepul_id === $userId) {
            return $query->where('deleted_for_pengepul', false);
        }

        return $query;
    }

    /**
     * Pastikan pengguna merupakan peserta percakapan dan pemilik asli pesan.
     */
    private function authorizeOwnMessage(ChatConversation $conversation, ChatMessage $message): void
    {
        $userId = (int) Auth::id();

        abort_unless(
            $conversation->hasParticipant($userId)
            && (int) $message->id_conversation === (int) $conversation->id_conversation,
            404
        );

        abort_unless((int) $message->sender_id === $userId, 403, 'Anda hanya dapat mengubah atau menghapus pesan Anda sendiri.');
    }
}
