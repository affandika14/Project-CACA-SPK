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
       Schema::create('penilaian_ahps', function (Blueprint $table) {
    $table->id('id_penilaian');
    $table->unsignedBigInteger('id_user')->nullable(); // Sesuai atribut id_user di diagram
    $table->unsignedBigInteger('id_kriteria1');
    $table->unsignedBigInteger('id_kriteria2');
    $table->float('nilai_perbandingan'); // Atribut nilai_perbandingan di diagram
    $table->timestamps();

    $table->foreign('id_kriteria1')->references('id_kriteria')->on('kriterias')->onDelete('cascade');
    $table->foreign('id_kriteria2')->references('id_kriteria')->on('kriterias')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_ahps');
    }
};
