<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    protected $table = 'village_profiles';

    protected $guarded = [];

    /**
     * Profil desa aktif (aplikasi ini hanya memakai satu profil).
     */
    public static function current(): ?self
    {
        return static::query()->orderBy('id')->first();
    }

    /**
     * Misi desa sebagai daftar baris.
     *
     * @return array<int, string>
     */
    public function missionLines(): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $this->mission))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Luas wilayah dalam hektar (angka saja).
     */
    public function areaInHectares(): ?float
    {
        if (! preg_match('/[\d.,]+/', (string) $this->area, $matches)) {
            return null;
        }

        $value = (float) str_replace(',', '.', $matches[0]);

        return $value > 0 ? $value : null;
    }

    /**
     * Nomor telepon dalam format WhatsApp (62...).
     */
    public function whatsappNumber(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);

        if (! $digits) {
            return null;
        }

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }

    /**
     * URL logo desa untuk kop surat.
     */
    public function logoUrl(): ?string
    {
        if (blank($this->logo_path)) {
            return null;
        }

        return url($this->logo_path);
    }

    /**
     * Alamat lengkap satu baris.
     */
    public function fullAddress(): string
    {
        return $this->address
            ?: trim(implode(', ', array_filter([
                'Kantor Desa '.$this->village_name,
                $this->district ? 'Kecamatan '.$this->district : null,
                $this->regency ? 'Kabupaten '.$this->regency : null,
                $this->province,
            ])));
    }

    /**
     * URL peta yang bisa ditanam di iframe.
     */
    public function mapEmbedUrl(): string
    {
        if (filled($this->map_embed)) {
            return $this->map_embed;
        }

        $query = trim(implode(', ', array_filter([
            'Desa '.$this->village_name,
            $this->district,
            $this->regency,
            $this->province,
        ])));

        return 'https://www.google.com/maps?q='.urlencode($query ?: 'Desa Kilang').'&output=embed';
    }

    /**
     * Paragraf sejarah desa.
     *
     * @return array<int, string>
     */
    public function historyParagraphs(): array
    {
        return collect(preg_split('/\r\n\r\n|\n\n|\r\r/', (string) $this->history))
            ->map(fn ($paragraph) => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }
}
