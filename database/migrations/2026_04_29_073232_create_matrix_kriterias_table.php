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
    Schema::create('matrix_kriterias', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_kriteria_1');
        $table->unsignedBigInteger('id_kriteria_2');
        $table->double('nilai'); // Menyimpan skala 1, 3, 5, dst
        $table->timestamps();

        $table->foreign('id_kriteria_1')->references('id_kriteria')->on('kriterias')->onDelete('cascade');
        $table->foreign('id_kriteria_2')->references('id_kriteria')->on('kriterias')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matrix_kriterias');
    }
};
