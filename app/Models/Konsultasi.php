<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Konsultasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'anak_id',
        'hasil_bayes',
        'kesimpulan',
        'keterangan',
        'status',
    ];

    /**
     * Relasi ke User (Orang Tua).
     * Menambahkan 'user_id' dan 'id' memastikan Laravel tahu kolom mana yang dihubungkan.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relasi ke Anak.
     */
    public function anak()
    {
        return $this->belongsTo(Anak::class, 'anak_id', 'id');
    }

    /**
     * Relasi ke KonsultasiDetail.
     */
    public function details()
    {
        return $this->hasMany(KonsultasiDetail::class, 'konsultasi_id', 'id');
    }
}