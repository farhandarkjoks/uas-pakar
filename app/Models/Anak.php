<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anak extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'umur',
        'kelas',
        'sekolah',
        'alamat',
        'nama_orangtua',
        'no_telepon',
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Konsultasi
    public function konsultasis()
    {
        return $this->hasMany(Konsultasi::class);
    }
}