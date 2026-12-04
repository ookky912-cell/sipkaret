<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penjualan extends Model
{
    use SoftDeletes;

    protected $table = 'penjualan';

    protected $primaryKey = 'id_penjualan';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_harga',
        'tanggal_jual',
        'jumlah_kg',
        'harga_per_kg',
        'nama_pembeli',
        'total',
    ];

    /**
     * Relasi ke petani penjual
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi ke acuan harga getah (opsional/nullable)
     */
    public function hargaGetah(): BelongsTo
    {
        return $this->belongsTo(HargaGetah::class, 'id_harga', 'id_harga');
    }
}
