<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navigation_items', function (Blueprint $table) {
            $table->id();
            $table->string('label', 60);
            $table->string('url')->default('/');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('open_in_new_tab')->default(false);
            $table->timestamps();
        });

        if (DB::table('navigation_items')->count() === 0) {
            $now = now();
            $defaults = [
                ['label' => 'Beranda', 'url' => '/', 'sort_order' => 1],
                ['label' => 'Profil', 'url' => '/profil-desa', 'sort_order' => 2],
                ['label' => 'Pemerintahan', 'url' => '/pemerintah-desa', 'sort_order' => 3],
                ['label' => 'Layanan', 'url' => '/layanan-desa', 'sort_order' => 4],
                ['label' => 'Transparansi', 'url' => '/transparansi', 'sort_order' => 5],
                ['label' => 'Berita', 'url' => '/berita', 'sort_order' => 6],
                ['label' => 'Galeri', 'url' => '/galeri-desa', 'sort_order' => 7],
                ['label' => 'Kontak', 'url' => '/kontak-operasional', 'sort_order' => 8],
            ];

            foreach ($defaults as $row) {
                DB::table('navigation_items')->insert($row + [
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
        Schema::dropIfExists('navigation_items');
    }
};
