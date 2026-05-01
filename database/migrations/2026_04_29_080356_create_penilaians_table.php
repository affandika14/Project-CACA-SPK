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
    Schema::create('penilaians', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_alternatif');
        $table->unsignedBigInteger('id_kriteria');
        $table->unsignedBigInteger('id_sub_kriteria'); // Nama kolom lokal di tabel penilaians
        $table->timestamps();

        // Foreign keys - Perhatikan referensi ke id_subkriteria (sesuai DB Anda)
        $table->foreign('id_alternatif')->references('id_alternatif')->on('alternatifs')->onDelete('cascade');
        $table->foreign('id_kriteria')->references('id_kriteria')->on('kriterias')->onDelete('cascade');
        $table->foreign('id_sub_kriteria')->references('id_subkriteria')->on('sub_kriterias')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
