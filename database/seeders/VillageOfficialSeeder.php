<?php

namespace Database\Seeders;

use App\Models\VillageOfficial;
use Illuminate\Database\Seeder;

/**
 * Melengkapi struktur perangkat desa agar halaman publik
 * /pemerintah-desa sepenuhnya berasal dari database.
 *
 * Nama pejabat yang belum diketahui dibiarkan kosong; admin
 * dapat mengisinya melalui menu Perangkat Desa.
 */
class VillageOfficialSeeder extends Seeder
{
    public function run(): void
    {
        $officials = [
            ['name' => 'WIRIYADI, S.AP', 'position' => 'PJ Kepala Desa', 'category' => 'kepala_desa', 'sort_order' => 1],
            ['name' => 'LALU HERIANTO, S.Pd', 'position' => 'Sekretaris Desa', 'category' => 'sekretaris', 'sort_order' => 2],
            ['name' => 'L. ABDURRAHMAN, S.Ag', 'position' => 'Kaur Keuangan', 'category' => 'kaur', 'sort_order' => 10],
            ['name' => 'SUHERMAN, S.Pd', 'position' => 'Kaur Perencanaan', 'category' => 'kaur', 'sort_order' => 11],
            ['name' => 'ROBI WAHYU ALBAIHAKI', 'position' => 'Kasi Pelayanan', 'category' => 'kaur', 'sort_order' => 12],
            ['name' => 'BAIQ SUMINGGAH', 'position' => 'Kasi Pemerintahan', 'category' => 'kaur', 'sort_order' => 13],
            ['name' => 'LALU ZAKARIA, SP', 'position' => 'Kasi Kesejahteraan', 'category' => 'kaur', 'sort_order' => 14],
            ['name' => 'ARIFIN', 'position' => 'Kawil Kilang Utara', 'category' => 'kadus', 'sort_order' => 20],
            ['name' => 'MARZOAN', 'position' => 'Kawil Kilang Selatan', 'category' => 'kadus', 'sort_order' => 21],
            ['name' => 'SUDIRMAN', 'position' => 'Kawil Bendung Utara', 'category' => 'kadus', 'sort_order' => 22],
            ['name' => 'ALI ROSIDI, S.Pd', 'position' => 'Kawil Gunung Malang', 'category' => 'kadus', 'sort_order' => 23],
            ['name' => 'SAHARUDIN, S.TP', 'position' => 'Kawil Lengkok', 'category' => 'kadus', 'sort_order' => 24],
            ['name' => 'LALU HISBULLAH, S.Pd', 'position' => 'Kawil Pulesari', 'category' => 'kadus', 'sort_order' => 25],
            ['name' => 'DEDI RAMSIDI, S.HI', 'position' => 'Kawil Otak Desa', 'category' => 'kadus', 'sort_order' => 26],
            ['name' => 'MAHUSIN, S.Pd', 'position' => 'Kawil Mekar Jaya', 'category' => 'kadus', 'sort_order' => 27],
            ['name' => 'LALU HIDAYAT, S.HUT', 'position' => 'Operator Desa', 'category' => 'lembaga', 'sort_order' => 30],
            ['name' => 'ISNA DETRIANA', 'position' => 'Staf Keuangan', 'category' => 'lembaga', 'sort_order' => 31],
            ['name' => 'BAIQ LILI YULIANI', 'position' => 'Pendamping Posyandu', 'category' => 'lembaga', 'sort_order' => 32],
            ['name' => 'KENUR', 'position' => 'Pekemit', 'category' => 'lembaga', 'sort_order' => 33],
        ];

        VillageOfficial::query()->delete();

        foreach ($officials as $official) {
            VillageOfficial::updateOrCreate(
                [
                    'position' => $official['position'],
                    'category' => $official['category'],
                ],
                [
                    'name' => $official['name'],
                    'sort_order' => $official['sort_order'],
                ]
            );
        }
    }
}
