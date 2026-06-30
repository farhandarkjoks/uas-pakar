<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KonsultasiDetail extends Model
{
    use HasFactory;

    // Bagus, nama tabel di-override karena tidak menggunakan default jamak bahasa inggris
    protected $table = 'detail_konsultasis';

    protected $fillable = [
        'konsultasi_id',
        'gejala_id',
        'bobot', // Menggunakan kolom bobot
    ];

    public function konsultasi()
    {
        // Jika foreign key di tabel detail_konsultasis adalah 'konsultasi_id', ini sudah aman
        return $this->belongsTo(Konsultasi::class, 'konsultasi_id');
    }

    public function gejala()
    {
        // Jika foreign key di tabel detail_konsultasis adalah 'gejala_id', ini sudah aman
        return $this->belongsTo(Gejala::class, 'gejala_id');
    }
}