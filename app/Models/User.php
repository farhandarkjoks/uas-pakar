<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Pastikan 'role' ada di sini agar bisa diisi (Mass Assignment)
    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'role'
    ];

    public function anaks()
    {
        return $this->hasMany(Anak::class);
    }

    public function konsultasis()
    {
        return $this->hasManyThrough(Konsultasi::class, Anak::class, 'user_id', 'anak_id', 'id', 'id');
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
}