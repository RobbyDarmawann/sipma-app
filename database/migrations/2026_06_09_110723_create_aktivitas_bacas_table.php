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
    Schema::create('aktivitas_baca', function (Blueprint $table) {
        $table->id('id_aktivitas'); 
        $table->string('NIM', 20); 
        $table->unsignedBigInteger('id_materi');
        $table->integer('semester'); 
        $table->integer('durasi_baca'); 
        $table->dateTime('tanggal_akses'); 
        
        // Deklarasi Foreign Key
        $table->foreign('NIM')->references('NIM')->on('tabel_mahasiswa')->onDelete('cascade');
        $table->foreign('id_materi')->references('id_materi')->on('materi')->onDelete('cascade');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aktivitas_bacas');
    }
};
