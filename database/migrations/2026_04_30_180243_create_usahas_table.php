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
    Schema::create('usahas', function (Blueprint $table) {
        $table->id(); // Ini akan menjadi Primary Key (id_usaha)
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('nama_usaha');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usahas');
    }
};
