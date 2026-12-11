<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    /**
     * Nilai bawaan bila baris pengaturan belum ada.
     *
     * @var array<string, mixed>
     */
    public const DEFAULTS = [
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
    ];

    protected $table = 'homepage_settings';

    protected $guarded = [];

    /**
     * Pengaturan beranda aktif (aplikasi ini hanya memakai satu baris).
     */
    public static function currentOrDefault(): self
    {
        return static::query()->orderBy('id')->first() ?? new static(self::DEFAULTS);
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return filled($this->hero_image_path) ? asset($this->hero_image_path) : null;
    }

    /**
     * Tiga kartu statistik pada hero. Nilai kosong dihitung otomatis dari data desa.
     *
     * @param  array{hamlets: ?int, area: ?string}  $stats
     * @return list<array{label: string, value: string}>
     */
    public function statCards(array $stats, int $stopCount): array
    {
        $hamlets = $stats['hamlets'] ?? null;
        $area = $stats['area'] ?? null;

        return [
            [
                'label' => $this->stat_one_label ?: 'Dusun',
                'value' => filled($this->stat_one_value)
                    ? $this->stat_one_value
                    : ($hamlets !== null ? str_pad((string) $hamlets, 2, '0', STR_PAD_LEFT) : '—'),
            ],
            [
                'label' => $this->stat_two_label ?: 'Luas Wilayah',
                'value' => filled($this->stat_two_value)
                    ? $this->stat_two_value
                    : ($area ?: '—'),
            ],
            [
                'label' => $this->stat_three_label ?: 'Rute Layanan',
                'value' => filled($this->stat_three_value)
                    ? $this->stat_three_value
                    : str_pad((string) $stopCount, 2, '0', STR_PAD_LEFT),
            ],
        ];
    }
}
