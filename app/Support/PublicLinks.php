<?php

namespace App\Support;

/**
 * Daftar URL halaman publik yang bisa dipilih sebagai tujuan menu navigasi.
 */
class PublicLinks
{
    /**
     * Opsi URL dikelompokkan untuk ditampilkan pada dropdown admin.
     *
     * @return array<string, array<string, string>>
     */
    public static function options(): array
    {
        return [
            'Halaman Utama' => [
                '/' => 'Beranda',
            ],
            'Profil & Pemerintahan' => [
                '/profil-desa' => 'Profil Desa',
                '/profil-desa#peta' => 'Profil Desa — Peta Wilayah',
                '/pemerintah-desa' => 'Pemerintahan / Perangkat Desa',
            ],
            'Layanan' => [
                '/layanan-desa' => 'Layanan Desa',
                '/layanan-desa#surat-desa' => 'Layanan — Template Surat',
                '/layanan-desa#administrasi' => 'Layanan — Administrasi Kependudukan',
                '/layanan-desa#sosial' => 'Layanan — Bantuan Sosial',
                '/layanan-desa#perizinan' => 'Layanan — Perizinan Usaha',
                '/layanan-desa#jam' => 'Layanan — Jam Pelayanan',
            ],
            'Informasi Publik' => [
                '/transparansi' => 'Transparansi & PPID',
                '/transparansi#apbdes' => 'Transparansi — APBDes',
                '/transparansi#dokumen' => 'Transparansi — Dokumen Publik',
                '/transparansi#dip' => 'Transparansi — Daftar Informasi Publik',
                '/transparansi#permohonan' => 'Transparansi — Permohonan Informasi',
                '/berita' => 'Berita Desa',
                '/galeri-desa' => 'Galeri Desa',
            ],
            'Lainnya' => [
                '/kontak-operasional' => 'Kontak & Jam Pelayanan',
                '/login' => 'Halaman Login',
                '/register' => 'Pendaftaran Akun Warga',
            ],
        ];
    }

    /**
     * Rata (satu dimensi) untuk mengecek apakah sebuah URL sudah tersedia.
     *
     * @return array<string, string>
     */
    public static function flat(): array
    {
        $flat = [];

        foreach (self::options() as $links) {
            $flat += $links;
        }

        return $flat;
    }
}
