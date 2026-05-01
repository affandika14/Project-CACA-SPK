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
        Schema::create('hasil_rekomendasis', function (Blueprint $table) {
    $table->id('id_hasil');
    $table->unsignedBigInteger('id_alternatif');
    $table->float('nilai_preferensi'); // Sesuai atribut di diagram
    $table->integer('peringkat'); // Sesuai atribut di diagram
    $table->date('tanggal_hasil'); // Sesuai atribut di diagram
    $table->timestamps();

    $table->foreign('id_alternatif')->references('id_alternatif')->on('alternatifs')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_rekomendasis');
    }
};
