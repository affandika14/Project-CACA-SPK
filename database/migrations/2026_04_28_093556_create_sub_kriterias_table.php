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
        Schema::create('sub_kriterias', function (Blueprint $table) {
    $table->id('id_subkriteria');
    $table->unsignedBigInteger('id_kriteria');
    $table->string('nama_subkriteria');
    $table->float('bobot_subkriteria'); // Atribut bobot_subkriteria di diagram
    $table->timestamps();

    $table->foreign('id_kriteria')->references('id_kriteria')->on('kriterias')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_kriterias');
    }
};
