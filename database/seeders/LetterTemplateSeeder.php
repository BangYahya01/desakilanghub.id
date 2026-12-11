<?php

namespace Database\Seeders;

use App\Models\LetterTemplate;
use Illuminate\Database\Seeder;

/**
 * Mengisi daftar jenis surat beserta persyaratannya.
 *
 * Seksi Persyaratan Surat pada halaman publik /layanan-desa membaca
 * data ini, sehingga setelah instalasi baru halaman tersebut tidak kosong.
 * Admin dapat menambah, mengubah, atau menonaktifkan surat lewat
 * menu /admin/surat.
 *
 * Kolom isi surat (content) sengaja dikosongkan supaya operator bebas
 * menulis atau mengimpor template surat secara terpisah.
 */
class LetterTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $letters = [
            [
                'name' => 'Surat Keterangan Domisili',
                'category' => 'Kependudukan',
                'description' => 'Surat keterangan tempat tinggal warga desa.',
                'requirements' => [
                    'Membawa KTP asli dan fotokopi',
                    'Membawa Kartu Keluarga (KK) asli dan fotokopi',
                    'Membawa surat pengantar dari RT/RW setempat',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
            [
                'name' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'category' => 'Kependudukan',
                'description' => 'Surat keterangan bagi warga yang tidak mampu.',
                'requirements' => [
                    'Membawa KTP asli dan fotokopi',
                    'Membawa Kartu Keluarga (KK) asli dan fotokopi',
                    'Membawa fotokopi DTKS atau data DTKS dari RT/RW',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
            [
                'name' => 'Surat Keterangan Kelahiran',
                'category' => 'Kependudukan',
                'description' => 'Surat keterangan kelahiran anak yang lahir di Desa Kilang.',
                'requirements' => [
                    'Membawa KTP orang tua asli dan fotokopi',
                    'Membawa Kartu Keluarga (KK) asli dan fotokopi',
                    'Membawa Surat Keterangan Lahir dari Bidan atau rumah sakit',
                    'Membawa akta nikah asli dan fotokopi',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
            [
                'name' => 'Surat Keterangan Kematian',
                'category' => 'Kependudukan',
                'description' => 'Surat keterangan kematian warga desa.',
                'requirements' => [
                    'Membawa KTP ahli waris asli dan fotokopi',
                    'Membawa Kartu Keluarga (KK) asli dan fotokopi',
                    'Membawa Surat Keterangan Lahir dan Surat Keterangan Kematian dari rumah sakit atau Bidan',
                    'Membawa surat pengantar dari RT/RW setempat',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
            [
                'name' => 'Surat Keterangan Usaha',
                'category' => 'Administrasi',
                'description' => 'Surat keterangan bagi pemilik usaha di wilayah desa.',
                'requirements' => [
                    'Membawa KTP pemilik usaha asli dan fotokopi',
                    'Membawa Kartu Keluarga (KK) asli dan fotokopi',
                    'Membawa fotokopi izin usaha atau NIB',
                    'Membawa surat pengantar dari RT/RW setempat',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
            [
                'name' => 'Surat Pengantar KTP dan KK',
                'category' => 'Administrasi',
                'description' => 'Surat pengantar untuk pembuatan atau penggantian KTP dan KK.',
                'requirements' => [
                    'Membawa KTP asli dan fotokopi',
                    'Membawa Kartu Keluarga (KK) asli dan fotokopi',
                    'Membawa fotokopi ijazah terakhir',
                    'Membawa surat pengantar dari RT/RW setempat',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
            [
                'name' => 'Surat Pernyataan Ahli Waris',
                'category' => 'Umum',
                'description' => 'Surat pernyataan status ahli waris.',
                'requirements' => [
                    'Membawa KTP asli dan fotokopi',
                    'Membawa Kartu Keluarga (KK) asli dan fotokopi',
                    'Membawa fotokopi surat wasiat dan akta kematian',
                    'Membawa surat pengantar dari RT/RW setempat',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
            [
                'name' => 'Surat Izin Usaha Kecil',
                'category' => 'Perizinan',
                'description' => 'Surat rekomendasi atau izin usaha kecil di wilayah desa.',
                'requirements' => [
                    'Membawa KTP pemilik usaha asli dan fotokopi',
                    'Membawa Kartu Keluarga (KK) asli dan fotokopi',
                    'Membawa denah lokasi usaha',
                    'Membawa fotokopi NPWP bila tersedia',
                    'Membawa surat pengantar dari RT/RW setempat',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
            [
                'name' => 'Surat Rekomendasi Izin Bangunan (IMB)',
                'category' => 'Perizinan',
                'description' => 'Surat rekomendasi Izin Mendirikan Bangunan.',
                'requirements' => [
                    'Membawa KTP pemilik bangunan asli dan fotokopi',
                    'Membawa sertifikat tanah asli dan fotokopi',
                    'Membawa gambar denah dan rancangan bangunan',
                    'Membawa fotokopi NPWP bila tersedia',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
            [
                'name' => 'Surat Pengantar Beasiswa dan Bantuan Sosial',
                'category' => 'Sosial',
                'description' => 'Surat pengantar pengajuan beasiswa atau bantuan sosial.',
                'requirements' => [
                    'Membawa KTP asli dan fotokopi',
                    'Membawa Kartu Keluarga (KK) asli dan fotokopi',
                    'Membawa fotokopi rapor atau ijazah terakhir',
                    'Membawa fotokopi DTKS bila penerima bantuan sosial',
                    'Membawa surat pengantar dari RT/RW setempat',
                    'Mengisi formulir yang disediakan kantor desa',
                ],
            ],
        ];

        foreach ($letters as $letter) {
            LetterTemplate::query()->updateOrCreate(
                ['name' => $letter['name']],
                [
                    'category' => $letter['category'],
                    'description' => $letter['description'],
                    'requirements' => implode("\n", $letter['requirements']),
                    'is_active' => true,
                    'is_public' => true,
                ]
            );
        }
    }
}
