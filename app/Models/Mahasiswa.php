<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Wajib untuk fitur login
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Trait untuk token API Sanctum

class Mahasiswa extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Menentukan nama tabel yang digunakan di database
    protected $table = 'tabel_mahasiswa';
    
    // Menentukan primary key karena kita tidak menggunakan id (integer auto-increment)
    protected $primaryKey = 'NIM';
    public $incrementing = false;
    protected $keyType = 'string';

    // Kolom yang diizinkan untuk diisi data
    protected $fillable = [
        'NIM', 
        'nama_mahasiswa', 
        'kelas', 
        'email', 
        'password_hash'
    ];

    // Beritahu Laravel bahwa kolom password kita bernama 'password_hash'
    public function getAuthPassword()
    {
        return $this->password_hash;
    }
}
