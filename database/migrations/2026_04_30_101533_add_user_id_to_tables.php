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
    Schema::table('hasil_rekomendasis', function (Blueprint $table) {
        // Memberikan relasi ke tabel users
        $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
    });

    // Tambahkan juga ke tabel penilaian_ahp jika user memiliki kriteria kustom sendiri
    Schema::table('penilaian_ahps', function (Blueprint $table) {
        $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
