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
        'penyakit_id',
        'hasil_bayes',
        'kesimpulan',
        'keterangan',
        'status',
    ];

    /**
     * Relasi ke User (Orang Tua).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Anak.
     */
    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }

    /**
     * Relasi ke KonsultasiDetail.
     * Cukup gunakan satu nama fungsi saja agar konsisten.
     * Saya sarankan gunakan 'details' agar lebih singkat.
     */
    public function details()
    {
        return $this->hasMany(KonsultasiDetail::class, 'konsultasi_id');
    }

    /**
     * Relasi ke Penyakit.
     */
    public function penyakit()
    {
        return $this->belongsTo(Penyakit::class, 'penyakit_id');
    }
}