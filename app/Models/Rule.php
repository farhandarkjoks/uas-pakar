<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rule extends Model
{
    // Tambahkan ini jika nama tabel di database BUKAN 'rules'
    // protected $table = 'nama_tabel_anda_di_database';

    protected $fillable = ['penyakit_id', 'gejala_id', 'bobot'];

    public function penyakit(): BelongsTo
    {
        return $this->belongsTo(Penyakit::class);
    }

    public function gejala(): BelongsTo
    {
        return $this->belongsTo(Gejala::class);
    }
}