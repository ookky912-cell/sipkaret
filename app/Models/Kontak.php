<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'kontak';

    protected $primaryKey = 'id_kontak';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'kontak',
        'subjek',
        'pesan',
        'created_at',
    ];
}
