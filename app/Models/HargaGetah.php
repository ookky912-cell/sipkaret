<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HargaGetah extends Model
{
    protected $table = 'harga_getah';

    protected $primaryKey = 'id_harga';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'tanggal',
        'wilayah',
        'harga_per_kg',
        'sumber_harga',
    ];

    /**
     * Relasi ke pengepul atau admin yang mencatat harga.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    /**
     * Relasi ke transaksi penjualan
     */
    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'id_harga', 'id_harga');
    }
}
