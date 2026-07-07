<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KonsultasiDetail extends Model
{
    use HasFactory;

    /**
     * Nama tabel di database.
     * Pastikan tabel di database Anda memang bernama 'detail_konsultasis'.
     */
    protected $table = 'detail_konsultasis';

    /**
     * Properti yang dapat diisi secara massal (mass assignment).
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