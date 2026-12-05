<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class ChatMessage extends Model
{
    public const E2EE_PREFIX = 'e2ee:v1:';

    public const SERVER_ENC_PREFIX = 'srv:v1:';

    protected $table = 'chat_messages';

    protected $primaryKey = 'id_message';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_conversation',
        'sender_id',
        'body',
        'is_e2ee',
        'offer_kg',
        'offer_price',
        'attachment_path',
        'attachment_name',
        'attachment_mime',
        'attachment_size',
        'attachment_meta_encrypted',
        'is_view_once',
        'view_once_opened_at',
        'read_at',
        'edited_at',
        'deleted_for_everyone_at',
        'deleted_for_petani',
        'deleted_for_pengepul',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_e2ee' => 'boolean',
            'offer_kg' => 'float',
            'offer_price' => 'float',
            'attachment_size' => 'integer',
            'is_view_once' => 'boolean',
            'view_once_opened_at' => 'datetime',
            'read_at' => 'datetime',
            'edited_at' => 'datetime',
            'deleted_for_everyone_at' => 'datetime',
            'deleted_for_petani' => 'boolean',
            'deleted_for_pengepul' => 'boolean',
        ];
    }

    /**
     * Enkripsi transparan at-rest untuk pesan fallback (srv:v1:),
     * sementara ciphertext E2EE dari browser (e2ee:v1:) diteruskan utuh (zero-knowledge).
     */
    protected function body(): Attribute
    {
        return Attribute::make(
            get: function (?string $value): string {
                if ($value === null || $value === '') {
                    return '';
                }

                if (str_starts_with($value, self::E2EE_PREFIX)) {
                    return $value;
                }

                if (str_starts_with($value, self::SERVER_ENC_PREFIX)) {
                    try {
                        return Crypt::decryptString(substr($value, strlen(self::SERVER_ENC_PREFIX)));
                    } catch (\Throwable) {
                        return '[Pesan terenkripsi tidak dapat didekripsi]';
                    }
                }

                return $value;
            },
            set: function (?string $value): string {
                if ($value === null || $value === '') {
                    return '';
                }

                if (str_starts_with($value, self::E2EE_PREFIX) || str_starts_with($value, self::SERVER_ENC_PREFIX)) {
                    return $value;
                }

                return self::SERVER_ENC_PREFIX.Crypt::encryptString($value);
            },
        );
    }

    /**
     * Relasi ke percakapan induk.
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(ChatConversation::class, 'id_conversation', 'id_conversation');
    }

    /**
     * Relasi ke pengirim pesan.
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id', 'id_user');
    }

    /**
     * Cek apakah pesan memiliki lampiran foto atau file.
     */
    public function hasAttachment(): bool
    {
        return ! empty($this->attachment_path);
    }

    /**
     * Cek apakah lampiran berupa gambar yang aman ditampilkan langsung (bukan SVG).
     */
    public function isImageAttachment(): bool
    {
        $mime = strtolower((string) ($this->attachment_mime ?? ''));

        return in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true);
    }

    /**
     * Cek apakah lampiran berupa pesan suara (Voice Note / audio).
     */
    public function isAudioAttachment(): bool
    {
        $mime = strtolower((string) ($this->attachment_mime ?? ''));
        if (str_starts_with($mime, 'audio/')) {
            return true;
        }

        $name = strtolower((string) ($this->attachment_name ?? ''));
        $ext = pathinfo($name, PATHINFO_EXTENSION);

        return in_array($ext, ['webm', 'ogg', 'mp3', 'm4a', 'wav', 'aac'], true)
            && (str_starts_with($name, 'vn-') || str_starts_with($name, 'voice-') || str_starts_with($mime, 'video/webm'));
    }

    /**
     * Cek apakah pesan telah dihapus untuk semua orang (meninggalkan jejak ala WhatsApp).
     */
    public function isDeletedForEveryone(): bool
    {
        return $this->deleted_for_everyone_at !== null;
    }

    /**
     * Cek apakah pesan foto Sekali Lihat sudah pernah dibuka penerima.
     */
    public function isViewOnceOpened(): bool
    {
        return (bool) $this->is_view_once && $this->view_once_opened_at !== null;
    }

    /**
     * Ringkasan singkat pesan untuk daftar kotak masuk chat (tidak pernah membocorkan ciphertext mentah).
     */
    public function previewText(int $limit = 56): string
    {
        if ($this->isDeletedForEveryone()) {
            return 'Pesan ini telah dihapus';
        }

        if ($this->is_view_once) {
            return $this->isViewOnceOpened() ? 'Foto sekali lihat (Dibuka)' : 'Foto sekali lihat';
        }

        if ($this->is_e2ee || str_starts_with((string) ($this->body ?? ''), self::E2EE_PREFIX)) {
            if ($this->hasAttachment()) {
                return 'Lampiran terenkripsi';
            }

            return 'Pesan terenkripsi E2EE';
        }

        $body = trim((string) ($this->body ?? ''));
        if ($body !== '') {
            $body = trim((string) preg_replace('/^\[\[fwd\]\]\R?/', '', $body));
            $body = trim((string) preg_replace('/^\[\[reply:\d+\|[^\]|]*\|[^\]]*\]\]\R?/', '', $body));
        }
        if ($body !== '') {
            return mb_strimwidth($body, 0, $limit, '...');
        }

        if ($this->hasAttachment()) {
            if ($this->isAudioAttachment()) {
                return 'Pesan suara (VN)';
            }

            $prefix = $this->isImageAttachment() ? 'Foto: ' : 'File: ';

            return mb_strimwidth($prefix.(string) ($this->attachment_name ?: 'Lampiran'), 0, $limit, '...');
        }

        return 'Pesan baru';
    }

    /**
     * Format pesan untuk respons JSON polling chat.
     *
     * @return array{
     *     id: int,
     *     sender_id: int,
     *     sender_name: string,
     *     body: string,
     *     is_e2ee: bool,
     *     offer_kg: float|null,
     *     offer_price: float|null,
     *     offer_total: float|null,
     *     has_attachment: bool,
     *     is_image: bool,
     *     is_audio: bool,
     *     is_view_once: bool,
     *     is_view_once_opened: bool,
     *     view_once_open_url: string|null,
     *     is_deleted_for_everyone: bool,
     *     attachment_name: string|null,
     *     attachment_size_label: string|null,
     *     attachment_meta_encrypted: string|null,
     *     attachment_url: string|null,
     *     time_label: string,
     *     date_label: string,
     *     is_read: bool,
     *     read_at_iso: string|null,
     *     is_edited: bool,
     *     edit_url: string,
     *     delete_url: string
     * }
     */
    public function toChatPayload(): array
    {
        $createdWib = $this->created_at?->timezone('Asia/Jakarta');
        $isDeletedAll = $this->isDeletedForEveryone();
        $isViewOnce = ! $isDeletedAll && (bool) $this->is_view_once;
        $isViewOnceOpened = $isViewOnce && $this->view_once_opened_at !== null;
        $hasAttachment = ! $isDeletedAll && ! $isViewOnceOpened && $this->hasAttachment();
        $isE2ee = ! $isDeletedAll && ((bool) $this->is_e2ee || str_starts_with((string) ($this->body ?? ''), self::E2EE_PREFIX));
        $offerKg = $isDeletedAll ? null : $this->offer_kg;
        $offerPrice = $isDeletedAll ? null : $this->offer_price;
        $offerTotal = ($offerKg !== null && $offerPrice !== null)
            ? round($offerKg * $offerPrice, 2)
            : null;

        return [
            'id' => (int) $this->id_message,
            'sender_id' => (int) $this->sender_id,
            'sender_name' => (string) ($this->sender?->displayName() ?? 'Pengguna'),
            'body' => $isDeletedAll ? '' : (string) ($this->body ?? ''),
            'is_e2ee' => $isE2ee,
            'offer_kg' => $offerKg,
            'offer_price' => $offerPrice,
            'offer_total' => $offerTotal,
            'has_attachment' => $hasAttachment,
            'is_image' => $hasAttachment && ! $isE2ee && $this->isImageAttachment(),
            'is_audio' => $hasAttachment && ! $isE2ee && $this->isAudioAttachment(),
            'is_view_once' => $isViewOnce,
            'is_view_once_opened' => $isViewOnceOpened,
            'view_once_open_url' => $isViewOnce ? route('chat.message.view-once', [
                'conversation' => $this->id_conversation,
                'message' => $this->id_message,
            ]) : null,
            'is_deleted_for_everyone' => $isDeletedAll,
            'attachment_name' => $hasAttachment ? (string) ($this->attachment_name ?: 'Lampiran') : null,
            'attachment_size_label' => $hasAttachment ? $this->formatAttachmentSize((int) ($this->attachment_size ?? 0)) : null,
            'attachment_meta_encrypted' => $hasAttachment && $isE2ee ? $this->attachment_meta_encrypted : null,
            'attachment_url' => $hasAttachment ? route('chat.attachment', [
                'conversation' => $this->id_conversation,
                'message' => $this->id_message,
            ]) : null,
            'time_label' => $createdWib ? $createdWib->format('H:i') : now('Asia/Jakarta')->format('H:i'),
            'date_label' => $createdWib ? $createdWib->locale('id')->isoFormat('D MMM Y') : now('Asia/Jakarta')->locale('id')->isoFormat('D MMM Y'),
            'is_read' => $this->read_at !== null,
            'read_at_iso' => $this->read_at?->toIso8601String(),
            'is_edited' => ! $isDeletedAll && $this->edited_at !== null,
            'edit_url' => route('chat.message.update', [
                'conversation' => $this->id_conversation,
                'message' => $this->id_message,
            ]),
            'delete_url' => route('chat.message.destroy', [
                'conversation' => $this->id_conversation,
                'message' => $this->id_message,
            ]),
        ];
    }

    private function formatAttachmentSize(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1, ',', '.').' MB';
        }

        return max(1, (int) ceil($bytes / 1024)).' KB';
    }
}
