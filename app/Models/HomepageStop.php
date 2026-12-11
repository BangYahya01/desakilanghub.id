<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageStop extends Model
{
    /**
     * Kartu rute bawaan bila tabel masih kosong atau belum tersedia.
     *
     * @var list<array<string, mixed>>
     */
    public const DEFAULTS = [
        ['title' => 'Profil Desa', 'href' => '/profil-desa', 'icon' => 'fa-home', 'tag' => 'Informasi Umum', 'description' => 'Sejarah, visi & misi, kondisi geografis, demografi, dan peta wilayah desa.'],
        ['title' => 'Pemerintahan', 'href' => '/pemerintah-desa', 'icon' => 'fa-users', 'tag' => 'Kelembagaan', 'description' => 'Struktur organisasi, perangkat desa, BPD, dan lembaga kemasyarakatan.'],
        ['title' => 'Layanan Desa', 'href' => '/layanan-desa', 'icon' => 'fa-concierge-bell', 'tag' => 'Pelayanan', 'description' => 'Panduan persyaratan, alur pelayanan, dan unduh formulir surat desa.'],
        ['title' => 'Transparansi & PPID', 'href' => '/transparansi', 'icon' => 'fa-balance-scale', 'tag' => 'Informasi Publik', 'description' => 'Realisasi APBDes, dokumen RPJMDes/RKPDes, peraturan desa, dan DIP.'],
        ['title' => 'Berita & Informasi', 'href' => '/berita', 'icon' => 'fa-newspaper', 'tag' => 'Kabar Desa', 'description' => 'Kabar terbaru, pengumuman, dan agenda kegiatan Desa Kilang.'],
        ['title' => 'Galeri Desa', 'href' => '/galeri-desa', 'icon' => 'fa-images', 'tag' => 'Dokumentasi', 'description' => 'Dokumentasi foto kegiatan pemerintahan dan masyarakat desa.'],
        ['title' => 'Kontak & Jam Pelayanan', 'href' => '/kontak-operasional', 'icon' => 'fa-address-book', 'tag' => 'Bantuan', 'description' => 'Alamat kantor, nomor telepon, email, dan jam pelayanan desa.'],
    ];

    protected $table = 'homepage_stops';

    protected $guarded = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'open_in_new_tab' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeVisible($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getIconClassAttribute(): string
    {
        $icon = trim((string) $this->icon);

        return $icon !== '' ? $icon : 'fa-route';
    }

    /**
     * Kartu rute untuk beranda publik.
     *
     * @return \Illuminate\Support\Collection<int, static>
     */
    public static function publicStops()
    {
        try {
            $stops = static::query()->visible()->ordered()->get();
        } catch (\Throwable) {
            $stops = collect();
        }

        if ($stops->isEmpty()) {
            return collect(self::DEFAULTS)->map(fn (array $row) => new static($row));
        }

        return $stops;
    }
}
