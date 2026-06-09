<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Wajib untuk fitur login
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Trait untuk token API Sanctum

class Dosen extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Menentukan nama tabel yang digunakan di database
    protected $table = 'tabel_dosen';
    
    // Menentukan primary key
    protected $primaryKey = 'username_dosen';
    public $incrementing = false;
    protected $keyType = 'string';

    // Kolom yang diizinkan untuk diisi data
    protected $fillable = [
        'username_dosen', 
        'nama_dosen', 
        'email_dosen', 
        'password_hash'
    ];

    // Beritahu Laravel bahwa kolom password kita bernama 'password_hash'
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
