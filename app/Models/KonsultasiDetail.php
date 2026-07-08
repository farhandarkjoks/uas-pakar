<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KonsultasiDetail extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     */
    protected $table = 'detail_konsultasis';

    /**
     * Properti yang dapat diisi secara massal.
     */
    protected $fillable = [
        'konsultasi_id',
        'gejala_id',
        'bobot',
    ];

    /**
     * Relasi ke model Konsultasi.
     */
    public function konsultasi()
    {
        return $this->belongsTo(Konsultasi::class, 'konsultasi_id');
    }

    /**
     * Relasi ke model Gejala.
     */
    public function gejala()
    {
        return $this->belongsTo(Gejala::class, 'gejala_id');
    }
}