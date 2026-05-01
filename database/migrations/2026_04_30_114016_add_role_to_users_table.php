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
        Schema::table('users', function (Blueprint $blueprint) {
            // Menambahkan kolom role setelah kolom password
            // Default diset sebagai 'user' agar pendaftar baru otomatis menjadi user biasa
            $blueprint->string('role', 20)->default('user')->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $blueprint) {
            // Menghapus kolom role jika migrasi di-rollback
            $blueprint->dropColumn('role');
        });
    }
};