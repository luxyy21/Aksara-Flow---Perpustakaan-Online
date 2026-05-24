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
    Schema::create('rating_buku', function (Blueprint $table) {
        $table->id();
        $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
        $table->unsignedBigInteger('siswa_id'); 
        $table->decimal('rating', 3, 1)->default(0);
        $table->timestamps();

        $table->unique(['buku_id', 'siswa_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rating_buku');
    }
};
