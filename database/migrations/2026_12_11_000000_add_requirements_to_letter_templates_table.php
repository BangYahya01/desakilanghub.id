<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('letter_templates', function (Blueprint $table) {
            // Persyaratan pembuatan surat, satu butir per baris.
            $table->text('requirements')->nullable()->after('description');

            // Tampilkan di daftar surat pada halaman publik /layanan-desa.
            $table->boolean('is_public')->default(true)->after('requirements');
        });
    }

    public function down(): void
    {
        Schema::table('letter_templates', function (Blueprint $table) {
            $table->dropColumn(['requirements', 'is_public']);
        });
    }
};
