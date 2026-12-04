<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ChatConversation extends Model
{
    protected $table = 'chat_conversations';

    protected $primaryKey = 'id_conversation';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'petani_id',
        'pengepul_id',
        'last_message_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke akun Petani dalam percakapan.
     */
    public function petani(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petani_id', 'id_user');
    }

    /**
     * Relasi ke akun Pembeli / Pengepul dalam percakapan.
     */
    public function pengepul(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengepul_id', 'id_user');
    }

    /**
     * Seluruh pesan dalam percakapan ini.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'id_conversation', 'id_conversation')
            ->orderBy('id_message');
    }

    /**
     * Pesan terbaru dalam percakapan ini (untuk ringkasan inbox).
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(ChatMessage::class, 'id_conversation', 'id_conversation')
            ->latestOfMany('id_message');
    }

    /**
     * Scope percakapan yang melibatkan pengguna tertentu.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where(function (Builder $sub) use ($userId): void {
            $sub->where('petani_id', $userId)
                ->orWhere('pengepul_id', $userId);
        });
    }

    /**
     * Periksa apakah pengguna merupakan peserta sah dalam percakapan ini.
     */
    public function hasParticipant(int $userId): bool
    {
        return (int) $this->petani_id === $userId || (int) $this->pengepul_id === $userId;
    }

    /**
     * Ambil lawan bicara berdasarkan ID pengguna yang sedang login.
     */
    public function counterpartFor(int $userId): ?User
    {
        return (int) $this->petani_id === $userId
            ? $this->pengepul
            : $this->petani;
    }
}
