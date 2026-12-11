<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_stops', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100);
            $table->string('tag', 60)->nullable();
            $table->text('description')->nullable();
            $table->string('icon', 50)->default('fa-route');
            $table->string('href')->default('/');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('open_in_new_tab')->default(false);
            $table->timestamps();
        });

        if (DB::table('homepage_stops')->count() === 0) {
            $now = now();
            $defaults = [
                ['title' => 'Profil Desa', 'href' => '/profil-desa', 'icon' => 'fa-home', 'tag' => 'Informasi Umum', 'description' => 'Sejarah, visi & misi, kondisi geografis, demografi, dan peta wilayah desa.'],
                ['title' => 'Pemerintahan', 'href' => '/pemerintah-desa', 'icon' => 'fa-users', 'tag' => 'Kelembagaan', 'description' => 'Struktur organisasi, perangkat desa, BPD, dan lembaga kemasyarakatan.'],
                ['title' => 'Layanan Desa', 'href' => '/layanan-desa', 'icon' => 'fa-concierge-bell', 'tag' => 'Pelayanan', 'description' => 'Panduan persyaratan, alur pelayanan, dan unduh formulir surat desa.'],
                ['title' => 'Transparansi & PPID', 'href' => '/transparansi', 'icon' => 'fa-balance-scale', 'tag' => 'Informasi Publik', 'description' => 'Realisasi APBDes, dokumen RPJMDes/RKPDes, peraturan desa, dan DIP.'],
                ['title' => 'Berita & Informasi', 'href' => '/berita', 'icon' => 'fa-newspaper', 'tag' => 'Kabar Desa', 'description' => 'Kabar terbaru, pengumuman, dan agenda kegiatan Desa Kilang.'],
                ['title' => 'Galeri Desa', 'href' => '/galeri-desa', 'icon' => 'fa-images', 'tag' => 'Dokumentasi', 'description' => 'Dokumentasi foto kegiatan pemerintahan dan masyarakat desa.'],
                ['title' => 'Kontak & Jam Pelayanan', 'href' => '/kontak-operasional', 'icon' => 'fa-address-book', 'tag' => 'Bantuan', 'description' => 'Alamat kantor, nomor telepon, email, dan jam pelayanan desa.'],
            ];

            foreach ($defaults as $index => $row) {
                DB::table('homepage_stops')->insert($row + [
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'open_in_new_tab' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_stops');
    }
};
