<?php

namespace Tests\Feature;

use App\Models\Finance;
use App\Models\Gallery;
use App\Models\News;
use App\Models\VillageDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        $this->withoutVite();

        $routes = [
            '/',
            '/login',
            '/profil-desa',
            '/pemerintah-desa',
            '/layanan-desa',
            '/galeri-desa',
            '/transparansi',
            '/berita',
            '/kontak-operasional',
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertOk();
        }
    }

    public function test_login_form_is_on_its_own_page(): void
    {
        $this->withoutVite();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Login Administrator');

        $this->get('/login')
            ->assertOk()
            ->assertSee('Login Administrator')
            ->assertSee('name="password"', false);
    }

    public function test_news_detail_page_renders_published_article(): void
    {
        $this->withoutVite();

        $news = News::create([
            'title' => 'Musyawarah Desa Kilang',
            'summary' => 'Ringkasan musyawarah desa.',
            'content' => 'Isi lengkap berita musyawarah desa.',
            'published' => true,
        ]);

        $this->get('/berita/'.$news->id)
            ->assertOk()
            ->assertSee('Musyawarah Desa Kilang');
    }

    public function test_draft_news_detail_is_not_public(): void
    {
        $this->withoutVite();

        $news = News::create([
            'title' => 'Draf Berita',
            'content' => 'Belum dipublikasikan.',
            'published' => false,
        ]);

        $this->get('/berita/'.$news->id)->assertNotFound();
    }

    public function test_public_pages_render_with_content(): void
    {
        $this->withoutVite();

        Finance::create([
            'date' => '2026-01-15',
            'type' => 'income',
            'amount' => 15000000,
            'source' => 'Dana Desa',
        ]);
        Finance::create([
            'date' => '2026-02-10',
            'type' => 'expense',
            'amount' => 5000000,
            'purpose' => 'Pembangunan Jalan',
        ]);

        VillageDocument::create([
            'title' => 'Laporan Realisasi APBDes 2026',
            'category' => 'apbdes',
            'year' => 2026,
            'file_path' => 'dokumen/apbdes-2026.pdf',
            'published' => true,
        ]);
        VillageDocument::create([
            'title' => 'Daftar Informasi Publik 2026',
            'category' => 'dip',
            'year' => 2026,
            'published' => true,
        ]);

        Gallery::create([
            'title' => 'Kerja Bakti Desa',
            'image' => 'galeri/desa1.jpg',
        ]);

        News::create([
            'title' => 'Pengumuman Pelayanan Desa',
            'summary' => 'Pelayanan tetap dibuka seperti biasa.',
            'content' => 'Pelayanan kantor desa berjalan normal.',
            'published' => true,
        ]);

        $this->get('/transparansi')
            ->assertOk()
            ->assertSee('Rp 15.000.000')
            ->assertSee('APBDes & LPJ')
            ->assertSee('Daftar Informasi Publik 2026');

        $this->get('/galeri-desa')->assertOk()->assertSee('Kerja Bakti Desa');

        $this->get('/berita')->assertOk()->assertSee('Pengumuman Pelayanan Desa');

        $this->get('/')->assertOk()->assertSee('Pengumuman Pelayanan Desa');
    }
}
