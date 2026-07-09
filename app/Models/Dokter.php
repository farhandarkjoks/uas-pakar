<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Dokter extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'spesialisasi',
        'no_telp',
        'alamat',
        'foto',
        'sejarah_sekolah',
        'riwayat_kerja',
        'tempat_kerja_sekarang',
        'tentang',
        'status',
    ];

    /**
     * Cast attributes ke tipe data yang sesuai
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Accessor untuk URL foto
     */
    public function getFotoUrlAttribute(): string
    {
        // Cek apakah ada data foto
        if ($this->foto) {
            // Cek apakah file benar-benar ada di storage
            if (Storage::disk('public')->exists($this->foto)) {
                return Storage::url($this->foto);
            }
        }

        // Jika tidak ada atau file tidak ditemukan, kembalikan gambar default
        return asset('images/default-doctor.jpg');
    }

    /**
     * Mutator untuk menyimpan foto
     * Otomatis handle upload file jika yang diterima adalah instance UploadedFile
     */
    public function setFotoAttribute($value)
    {
        // Jika value adalah instance UploadedFile (dari request file upload)
        if ($value instanceof \Illuminate\Http\UploadedFile) {
            // Hapus foto lama jika ada
            if ($this->foto && Storage::disk('public')->exists($this->foto)) {
                Storage::disk('public')->delete($this->foto);
            }

            // Generate nama file unik untuk menghindari konflik
            $filename = 'dokter/' . uniqid() . '_' . time() . '.' . $value->getClientOriginalExtension();
            
            // Simpan file ke storage/public/dokter/
            $value->storeAs('dokter', basename($filename), 'public');
            
            // Set attribute dengan path relatif
            $this->attributes['foto'] = $filename;
        } 
        // Jika value adalah string (path dari database atau manual)
        elseif (is_string($value)) {
            // Hapus foto lama jika sedang update dan path berbeda
            if ($this->exists && $this->foto && $this->foto !== $value) {
                if (Storage::disk('public')->exists($this->foto)) {
                    Storage::disk('public')->delete($this->foto);
                }
            }
            $this->attributes['foto'] = $value;
        }
        // Jika null atau kosong
        else {
            // Hapus foto lama jika ada
            if ($this->foto && Storage::disk('public')->exists($this->foto)) {
                Storage::disk('public')->delete($this->foto);
            }
            $this->attributes['foto'] = null;
        }
    }

    /**
     * Scope untuk filter dokter aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Scope untuk search dokter berdasarkan nama atau spesialisasi
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function($q) use ($keyword) {
            $q->where('nama', 'like', "%{$keyword}%")
              ->orWhere('spesialisasi', 'like', "%{$keyword}%");
        });
    }
}