<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengetahuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'gejala_id',
        'penyakit_id',
        'bobot',
        'keterangan',
    ];

    // Relasi ke Gejala
    public function gejala()
    {
        return $this->belongsTo(Gejala::class);
    }

    // Relasi ke Penyakit (jika ada)

}