<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KonsultasiDetail extends Model
{
    use HasFactory;

    // Tentukan nama tabel yang benar
    protected $table = 'detail_konsultasis';

    protected $fillable = [
        'konsultasi_id',
        'gejala_id',
        'bobot',
    ];

    public function konsultasi()
    {
        return $this->belongsTo(Konsultasi::class);
    }

    public function gejala()
    {
        return $this->belongsTo(Gejala::class);
    }
}