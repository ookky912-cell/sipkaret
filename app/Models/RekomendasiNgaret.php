<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekomendasiNgaret extends Model
{
    protected $table = 'rekomendasi_ngaret';

    protected $primaryKey = 'id_rekomendasi';

    public $timestamps = false;

    protected $fillable = [
        'id_cuaca',
        'tanggal',
        'rekomendasi',
        'keterangan',
    ];

    /**
     * Relasi ke data cuaca
     */
    public function cuaca(): BelongsTo
    {
        return $this->belongsTo(Cuaca::class, 'id_cuaca', 'id_cuaca');
    }
}
