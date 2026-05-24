<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void {
    if (!Schema::hasColumn('login_siswas', 'nama')) {
        Schema::table('login_siswas', function (Blueprint $table) {
            $table->string('nama')->after('id');
        });
    }
}

public function down(): void {
    Schema::table('login_siswas', function (Blueprint $table) {
        $table->dropColumn('nama'); 
    });
}
};
