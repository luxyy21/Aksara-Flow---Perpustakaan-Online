<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('komentar_buku', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
            $table->unsignedBigInteger('siswa_id');
            $table->string('nama_siswa');
            $table->text('komentar');
            $table->timestamps();

            $table->foreign('siswa_id')->references('id')->on('login_siswas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('komentar_buku');
    }
};