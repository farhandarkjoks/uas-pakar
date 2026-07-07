<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pasien extends Model
{
    use HasFactory;

    // Memberitahu Laravel untuk menggunakan tabel 'anaks'
    protected $table = 'anaks'; 

    // Menentukan kolom yang bisa diisi secara massal
    protected $fillable = [
        'user_id', 
        'nama_anak', 
        'usia', 
        'jenis_kelamin'
    ];

    /**
     * Secara default, Laravel sudah mengaktifkan $timestamps = true.
     * Jadi Anda tidak perlu menambahkannya kecuali Anda ingin menonaktifkannya.
     */
}