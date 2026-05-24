<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->text('deskripsi');
            $table->string('sampul'); 
            $table->enum('tipe_sampul', ['url', 'file']); 
            
            // Kolom Rating & Review
            $table->decimal('rating', 3, 1)->default(0); 
            $table->integer('total_review')->default(0);
            
            // Kolom Meta Data
            $table->string('kategori')->nullable();
            $table->integer('tahun_terbit')->nullable();
            $table->integer('halaman')->nullable();
            
            // --- TAMBAHAN BARU: STOK ---
            $table->integer('stok')->default(0); // Jumlah buku yang tersedia
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};