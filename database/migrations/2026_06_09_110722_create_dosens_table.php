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
        Schema::create('tabel_dosen', function (Blueprint $table) {
            $table->string('username_dosen', 50)->primary(); 
            $table->string('nama_dosen', 100); 
            $table->string('email_dosen', 100)->unique(); 
            $table->string('password_hash', 255); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosens');
    }
};
