<?php

namespace Tests\Feature;

use App\Models\HomepageSetting;
use App\Models\HomepageStop;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class HomepageContentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        Role::create(['id' => 1, 'name' => 'Admin']);
        Role::create(['id' => 2, 'name' => 'User']);

        $this->admin = User::factory()->create([
            'name' => 'Administrator',
            'role_id' => 1,
            'status' => 'approved',
        ]);
    }

    public function test_migration_seeds_homepage_settings_and_stops(): void
    {
        $this->assertSame(1, HomepageSetting::count());
        $this->assertSame(7, HomepageStop::count());
    }

    public function test_admin_can_open_homepage_editor(): void
    {
        $stop = HomepageStop::firstOrFail();

        $this->actingAs($this->admin)
            ->get('/admin/beranda')
            ->assertOk()
            ->assertSee('Konten Beranda')
            ->assertSee('Kartu Rute Layanan')
            ->assertSee('Foto Latar Hero');

        $this->actingAs($this->admin)
            ->get('/admin/beranda/rute/create')
            ->assertOk()
            ->assertSee('Pilih Halaman');

        $this->actingAs($this->admin)
            ->get('/admin/beranda/rute/'.$stop->id.'/edit')
            ->assertOk()
            ->assertSee('URL Tujuan');
    }

    public function test_admin_can_upload_and_remove_hero_image(): void
    {
        $home = HomepageSetting::firstOrFail();

        $this->actingAs($this->admin)
            ->put('/admin/beranda', [
                'title' => 'Desa Kilang',
                'hero_image' => UploadedFile::fake()->image('hero.jpg', 1920, 1080),
            ])
            ->assertRedirect('/admin/beranda');

        $home->refresh();
        $path = public_path((string) $home->hero_image_path);

        try {
            $this->assertNotNull($home->hero_image_path);
            $this->assertFileExists($path);

            $this->actingAs($this->admin)
                ->put('/admin/beranda', [
                    'title' => 'Desa Kilang',
                    'remove_hero_image' => '1',
                ])
                ->assertRedirect('/admin/beranda');

            $this->assertNull($home->fresh()->hero_image_path);
            $this->assertFileDoesNotExist($path);
        } finally {
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    public function test_public_homepage_shows_hero_background_image(): void
    {
        HomepageSetting::firstOrFail()->update([
            'hero_image_path' => 'beranda/contoh-hero.jpg',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('beranda/contoh-hero.jpg');
    }

    public function test_admin_can_update_homepage_hero_and_stats(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/beranda', [
                'eyebrow' => 'Pemerintah Desa Uji',
                'title' => 'Desa Uji Khusus',
                'subtitle' => 'Deskripsi khusus untuk pengujian.',
                'primary_button_label' => 'Masuk',
                'primary_button_url' => '/login',
                'secondary_button_label' => 'Lihat Rute',
                'secondary_button_url' => '#rute',
                'stat_one_label' => 'Dusun Uji',
                'stat_one_value' => '12',
                'stat_two_label' => 'Luas Uji',
                'stat_two_value' => '200 Ha',
                'stat_three_label' => 'Rute Uji',
                'stat_three_value' => '07',
            ])
            ->assertRedirect('/admin/beranda');

        $settings = HomepageSetting::firstOrFail();

        $this->assertSame('Desa Uji Khusus', $settings->title);
        $this->assertSame('12', $settings->stat_one_value);
        $this->assertSame('Rute Uji', $settings->stat_three_label);
    }

    public function test_admin_can_create_update_and_delete_homepage_stop(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/beranda/rute', [
                'title' => 'Kartu Uji',
                'tag' => 'Uji Coba',
                'description' => 'Deskripsi kartu uji.',
                'icon' => 'fas fa-flask',
                'href' => 'uji-kartu',
                'sort_order' => 9,
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/beranda');

        $stop = HomepageStop::where('title', 'Kartu Uji')->firstOrFail();

        $this->assertSame('fa-flask', $stop->icon);
        $this->assertSame('/uji-kartu', $stop->href);

        $this->actingAs($this->admin)
            ->put('/admin/beranda/rute/'.$stop->id, [
                'title' => 'Kartu Uji Diubah',
                'href' => '/diubah',
                'sort_order' => 10,
            ])
            ->assertRedirect('/admin/beranda');

        $stop->refresh();
        $this->assertSame('Kartu Uji Diubah', $stop->title);
        $this->assertFalse($stop->is_active);

        $this->actingAs($this->admin)
            ->delete('/admin/beranda/rute/'.$stop->id)
            ->assertRedirect('/admin/beranda');

        $this->assertDatabaseMissing('homepage_stops', ['id' => $stop->id]);
    }

    public function test_public_homepage_uses_database_content(): void
    {
        HomepageSetting::firstOrFail()->update([
            'title' => 'Judul Hero Dari Database',
            'stat_one_label' => 'Dusun Kustom',
            'stat_one_value' => '77',
        ]);

        HomepageStop::where('title', 'Profil Desa')->update(['is_active' => false]);

        HomepageStop::create([
            'title' => 'Kartu Tampil Uji',
            'tag' => 'Uji',
            'description' => 'Kartu yang harus tampil.',
            'icon' => 'fa-route',
            'href' => '/kartu-tampil',
            'sort_order' => 99,
            'is_active' => true,
        ]);

        HomepageStop::create([
            'title' => 'Kartu Tersembunyi Uji',
            'tag' => 'Uji',
            'description' => 'Kartu nonaktif.',
            'icon' => 'fa-route',
            'href' => '/kartu-tersembunyi',
            'sort_order' => 100,
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Judul Hero Dari Database');
        $response->assertSee('Dusun Kustom');
        $response->assertSee('Kartu Tampil Uji');
        $response->assertDontSee('Kartu Tersembunyi Uji');
    }

    public function test_guest_is_redirected_and_user_is_forbidden_from_homepage_admin(): void
    {
        $this->get('/admin/beranda')->assertRedirect('/login');

        $user = User::factory()->create([
            'role_id' => 2,
            'status' => 'approved',
        ]);

        $this->actingAs($user)->get('/admin/beranda')->assertForbidden();
    }
}
