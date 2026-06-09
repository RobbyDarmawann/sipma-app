<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('tabel_mahasiswa', function (Blueprint $table) {
            $table->string('NIM', 20)->primary(); 
            $table->string('nama_mahasiswa', 100); 
            $table->string('kelas', 20); 
            $table->string('email', 100)->unique(); 
            $table->string('password_hash', 255); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mahasiswas');
    }
};
