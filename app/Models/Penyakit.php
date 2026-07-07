<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyakit extends Model
{
    // Mengizinkan kolom ini untuk diisi massal
    protected $fillable = ['kode_penyakit', 'nama_penyakit', 'deskripsi', 'solusi'];

    // Relasi ke Basis Pengetahuan
    public function basisPengetahuan(): HasMany
    {
        return $this->hasMany(BasisPengetahuan::class);
    }
}