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
        Schema::create('perhitungan_admins', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained('users'); // Admin yang melakukan
    $table->string('keterangan')->nullable(); // Opsional
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perhitungan_admins');
    }
};
