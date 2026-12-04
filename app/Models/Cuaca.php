<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cuaca extends Model
{
    protected $table = 'cuaca';

    protected $primaryKey = 'id_cuaca';

    public $timestamps = false;

    protected $fillable = [
        'tanggal',
        'lokasi',
        'kondisi_cuaca',
        'suhu',
        'kelembapan',
        'kecepatan_angin',
        'prakiraan_hujan',
    ];

    /**
     * Relasi 1-1 ke Rekomendasi Waktu Ngaret
     */
    public function rekomendasiNgaret(): HasOne
    {
        return $this->hasOne(RekomendasiNgaret::class, 'id_cuaca', 'id_cuaca');
    }
}
