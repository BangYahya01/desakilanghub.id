<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageOfficial extends Model
{
    public const CATEGORIES = [
        'kepala_desa' => 'Kepala Desa',
        'sekretaris' => 'Sekretaris Desa',
        'kaur' => 'Kepala Urusan (Kaur)',
        'kadus' => 'Kepala Dusun (Kadus)',
        'bpd' => 'Badan Permusyawaratan Desa (BPD)',
        'lembaga' => 'Lembaga Kemasyarakatan',
    ];

    protected $table = 'village_officials';

    protected $guarded = [];

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Lainnya';
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return filled($this->photo_path) ? asset($this->photo_path) : null;
    }

    public function getInitialsAttribute(): string
    {
        $name = trim((string) $this->name);

        if ($name === '') {
            return '?';
        }

        $parts = preg_split('/\s+/', $name) ?: [];
        $first = mb_substr($parts[0], 0, 1);
        $last = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1) : '';

        return mb_strtoupper($first.$last);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
