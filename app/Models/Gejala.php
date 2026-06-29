<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gejala extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_gejala',
        'nama_gejala',
        'bobot',
    ];

    // Relasi ke KonsultasiDetail dengan nama tabel yang benar
    public function konsultasiDetails()
    {
        return $this->hasMany(KonsultasiDetail::class, 'gejala_id');
    }
}