<?php

namespace App\Support;

use App\Models\Resident;
use App\Models\VillageProfile;

/**
 * Data desa yang dipakai bersama oleh halaman publik.
 *
 * Statistik penduduk dihitung langsung dari tabel residents
 * (hanya warga dengan status aktif) dan dilengkapi data profil desa.
 */
class VillageData
{
    public static function profile(): ?VillageProfile
    {
        return VillageProfile::current();
    }

    /**
     * Ringkasan kependudukan desa.
     *
     * Semua angka penduduk dihitung dari tabel residents (status aktif) agar
     * dashboard, halaman publik, dan statistik penduduk selalu sama.
     *
     * @return array{total:int, male:int, female:int, families:?int, hamlets:?int, area:?string, density:?int}
     */
    public static function stats(): array
    {
        $row = Resident::query()
            ->where('status', 'active')
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN gender = 'male' THEN 1 ELSE 0 END) as male")
            ->selectRaw("SUM(CASE WHEN gender = 'female' THEN 1 ELSE 0 END) as female")
            ->first();

        $profile = self::profile();
        $total = (int) ($row->total ?? 0);
        $areaHa = $profile?->areaInHectares();

        return [
            'total' => $total,
            'male' => (int) ($row->male ?? 0),
            'female' => (int) ($row->female ?? 0),
            'families' => $profile?->families_count,
            'hamlets' => $profile?->hamlets_count,
            'area' => $profile?->area,
            'density' => $areaHa ? (int) round($total / $areaHa) : null,
        ];
    }
}
