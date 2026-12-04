<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilSadapan extends Model
{
    protected $table = 'hasil_sadapan';

    protected $primaryKey = 'id_hasil';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'tanggal',
        'jumlah_kg',
        'catatan',
    ];

    /**
     * Relasi ke pemilik/petani
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
