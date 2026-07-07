<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anak extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara massal (mass assignable).
     */
    protected $fillable = [
        'user_id', 
        'nama_anak', 
        'usia', 
        'jenis_kelamin'
    ];

    /**
     * Relasi ke User (Pemilik data anak).
     * Kita definisikan 'user_id' sebagai foreign key secara eksplisit.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relasi ke Konsultasi.
     * Kita definisikan 'anak_id' sebagai foreign key secara eksplisit.
     */
    public function konsultasis()
    {
        return $this->hasMany(Konsultasi::class, 'anak_id', 'id');
    }
}