<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_settings', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 120)->nullable();
            $table->string('title', 120)->default('Desa Kilang');
            $table->text('subtitle')->nullable();

            $table->string('primary_button_label', 60)->nullable();
            $table->string('primary_button_url')->nullable();
            $table->string('secondary_button_label', 60)->nullable();
            $table->string('secondary_button_url')->nullable();

            $table->string('stat_one_label', 40)->nullable();
            $table->string('stat_one_value', 40)->nullable();
            $table->string('stat_two_label', 40)->nullable();
            $table->string('stat_two_value', 40)->nullable();
            $table->string('stat_three_label', 40)->nullable();
            $table->string('stat_three_value', 40)->nullable();

            $table->timestamps();
        });

        if (DB::table('homepage_settings')->count() === 0) {
            DB::table('homepage_settings')->insert([
                'eyebrow' => 'Pemerintah Kabupaten Lombok Timur',
                'title' => 'Desa Kilang',
                'subtitle' => 'Kecamatan Montong Gading — satu pintu untuk profil desa, layanan warga, transparansi anggaran, berita, dan dokumentasi kegiatan dalam satu rute.',
                'primary_button_label' => 'Masuk ke Dashboard',
                'primary_button_url' => '/login',
                'secondary_button_label' => 'Jelajahi Rute Desa',
                'secondary_button_url' => '#rute',
                'stat_one_label' => 'Dusun',
                'stat_one_value' => null,
                'stat_two_label' => 'Luas Wilayah',
                'stat_two_value' => null,
                'stat_three_label' => 'Rute Layanan',
                'stat_three_value' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_settings');
    }
};
