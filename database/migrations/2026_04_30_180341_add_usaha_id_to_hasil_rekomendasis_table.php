<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_rekomendasis', function (Blueprint $table) {
            /** 
             * Menambah usaha_id dengan sifat nullable.
             * Ini memungkinkan User menyimpan ID Usaha, 
             * sementara Admin mengosongkannya (NULL).
             */
            $table->foreignId('usaha_id')
                  ->after('user_id')
                  ->nullable() // Kunci utama untuk Admin
                  ->constrained('usahas')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('hasil_rekomendasis', function (Blueprint $table) {
            $table->dropForeign(['usaha_id']);
            $table->dropColumn('usaha_id');
        });
    }
};