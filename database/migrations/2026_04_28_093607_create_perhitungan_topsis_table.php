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
        Schema::create('perhitungan_topsis', function (Blueprint $table) {
    $table->id('id_perhitungan');
    $table->unsignedBigInteger('id_kriteria');
    $table->unsignedBigInteger('id_alternatif');
    $table->float('nilai'); // Nilai rating awal
    $table->float('jarak_positif')->nullable(); // Atribut jarak_positif di diagram
    $table->float('jarak_negatif')->nullable(); // Atribut jarak_negatif di diagram
    $table->float('nilai_preferensi')->nullable(); // Atribut nilai_preferensi di diagram
    $table->timestamps();

    $table->foreign('id_kriteria')->references('id_kriteria')->on('kriterias')->onDelete('cascade');
    $table->foreign('id_alternatif')->references('id_alternatif')->on('alternatifs')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perhitungan_topsis');
    }
};
