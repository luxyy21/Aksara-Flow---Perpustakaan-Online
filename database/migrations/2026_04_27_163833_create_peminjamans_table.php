<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('peminjaman');

        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('siswa_id')->constrained('login_siswas')->onDelete('cascade');
            $table->string('nama_siswa'); 
            $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
            
            $table->date('tanggal_pinjam');
            $table->date('batas_kembali');
            $table->date('tanggal_kembali')->nullable(); 
        
            $table->integer('denda')->default(0); 
            
           $table->enum('status', ['dipinjam', 'dikembalikan', 'kembali', 'lunas'])->default('dipinjam');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};