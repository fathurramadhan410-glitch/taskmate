<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * LANGKAH 42.4 — lebarkan kolom deskripsi pada tabel siakad_apps.
 * Sebelumnya varchar(255) sedangkan form admin mengizinkan 1.000 karakter;
 * tanpa perubahan ini, deskripsi panjang bisa gagal tersimpan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siakad_apps', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('siakad_apps', function (Blueprint $table) {
            $table->string('deskripsi', 255)->nullable()->change();
        });
    }
};