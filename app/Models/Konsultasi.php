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
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function anak()
    {
        return $this->belongsTo(Anak::class);
    }

    // Relasi ke KonsultasiDetail dengan nama tabel yang benar
    public function details()
    {
        return $this->hasMany(KonsultasiDetail::class, 'konsultasi_id');
    }
}