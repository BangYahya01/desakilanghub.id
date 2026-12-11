<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LetterTemplate extends Model
{
    protected $table = 'letter_templates';

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'is_public' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Surat yang tampil pada daftar publik /layanan-desa.
     */
    public function scopePublic($query)
    {
        return $query->where('is_active', true)->where('is_public', true);
    }

    /**
     * Surat untuk halaman publik. Aman dipanggil sebelum tabel
     * `letter_templates` ada di server (mis. sebelum impor SQL upgrade):
     * dalam hal itu daftar kosong, bukan error 500.
     *
     * @return \Illuminate\Support\Collection<int, static>
     */
    public static function publicLetters()
    {
        try {
            $letters = static::query()->public()->orderBy('name')->get();
        } catch (\Throwable) {
            $letters = collect();
        }

        return $letters;
    }

    public function getCategoryLabelAttribute(): string
    {
        return $this->category ?: 'Umum';
    }

    /**
     * Persyaratan pembuatan surat, satu butir per baris.
     *
     * @return list<string>
     */
    public function getRequirementListAttribute(): array
    {
        $raw = (string) $this->requirements;

        if (trim($raw) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(
            array_map(fn (string $line): string => trim($line), $lines),
            fn (string $line): bool => $line !== ''
        ));
    }

    /**
     * Judul yang dicetak di atas surat. Bila kosong, pakai nama template.
     */
    public function getDisplayTitleAttribute(): string
    {
        $title = trim((string) $this->title);

        if ($title !== '') {
            return $title;
        }

        return Str::upper(trim((string) $this->name));
    }
}
