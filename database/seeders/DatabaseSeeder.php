<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Data Dosen Dummy
        Dosen::create([
            'username_dosen' => '198001012005011001', // Contoh NIP Dosen
            'nama_dosen'     => 'Prof. Dr. Dosen Penguji, M.Kom',
            'email_dosen'    => 'dosen@ung.ac.id',
            'password_hash'  => Hash::make('password123'), // Password di-hash sesuai NFR-03
        ]);

        // 2. Buat Data Mahasiswa Dummy
        Mahasiswa::create([
            'NIM'            => '531424112',
            'nama_mahasiswa' => 'Muhammad Robby Darmawan',
            'kelas'          => 'Kelas A',
            'email'          => 'robby@mhs.ung.ac.id',
            'password_hash'  => Hash::make('password123'),
        ]);
    }
}