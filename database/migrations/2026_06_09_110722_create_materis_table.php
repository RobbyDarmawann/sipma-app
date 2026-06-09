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
        Schema::create('materi', function (Blueprint $table) {
            $table->id('id_materi'); 
            $table->string('username_dosen', 50); 
            $table->string('kode_mk', 20); 
            $table->integer('semester'); 
            $table->string('file_materi', 255); 
            $table->dateTime('tanggal_upload'); 
            
            // Deklarasi Foreign Key
            $table->foreign('username_dosen')->references('username_dosen')->on('tabel_dosen')->onDelete('cascade');
            $table->foreign('kode_mk')->references('kode_mk')->on('mata_kuliah')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materis');
    }
};
