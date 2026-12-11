<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavigationItem extends Model
{
    /**
     * Menu bawaan yang dipakai saat tabel masih kosong atau belum tersedia.
     *
     * @var list<array{label: string, href: string, match: ?string, blank: bool}>
     */
    public const DEFAULTS = [
        ['label' => 'Beranda', 'href' => '/', 'match' => '', 'blank' => false],
        ['label' => 'Profil', 'href' => '/profil-desa', 'match' => 'profil-desa', 'blank' => false],
        ['label' => 'Pemerintahan', 'href' => '/pemerintah-desa', 'match' => 'pemerintah-desa', 'blank' => false],
        ['label' => 'Layanan', 'href' => '/layanan-desa', 'match' => 'layanan-desa', 'blank' => false],
        ['label' => 'Transparansi', 'href' => '/transparansi', 'match' => 'transparansi', 'blank' => false],
        ['label' => 'Berita', 'href' => '/berita', 'match' => 'berita', 'blank' => false],
        ['label' => 'Galeri', 'href' => '/galeri-desa', 'match' => 'galeri-desa', 'blank' => false],
        ['label' => 'Kontak', 'href' => '/kontak-operasional', 'match' => 'kontak-operasional', 'blank' => false],
    ];

    protected $table = 'navigation_items';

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

    public function getIsExternalAttribute(): bool
    {
        return (bool) preg_match('#^(https?://|mailto:|tel:)#i', (string) $this->url);
    }

    /**
     * Path yang dipakai untuk menandai menu aktif. Null bila tautan eksternal/anchor.
     */
    public function getMatchPathAttribute(): ?string
    {
        if ($this->is_external || str_starts_with((string) $this->url, '#')) {
            return null;
        }

        $path = parse_url((string) $this->url, PHP_URL_PATH);

        return trim((string) $path, '/');
    }

    /**
     * Susun menu publik siap pakai untuk komponen navigasi.
     *
     * @return list<array{label: string, href: string, match: ?string, blank: bool}>
     */
    public static function publicTabs(): array
    {
        try {
            $items = static::query()->visible()->ordered()->get();
        } catch (\Throwable) {
            $items = collect();
        }

        if ($items->isEmpty()) {
            return self::DEFAULTS;
        }

        return $items->map(fn (self $item): array => [
            'label' => $item->label,
            'href' => $item->url,
            'match' => $item->match_path,
            'blank' => $item->open_in_new_tab,
        ])->all();
    }
}
