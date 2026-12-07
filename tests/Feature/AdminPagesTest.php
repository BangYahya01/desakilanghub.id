<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        Role::create(['id' => 1, 'name' => 'Admin']);
        Role::create(['id' => 2, 'name' => 'User']);
    }

    private function admin(): User
    {
        return User::factory()->create([
            'name' => 'Administrator',
            'role_id' => 1,
            'status' => 'approved',
        ]);
    }

    public function test_registration_page_is_public(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Formulir Pendaftaran');
    }

    public function test_admin_pages_render_successfully(): void
    {
        $admin = $this->admin();

        $pages = [
            '/dashboard',
            '/resident',
            '/resident/print',
            '/resident/statistik',
            '/resident/create',
            '/account-list',
            '/account-request',
            '/admin/complaint',
            '/search?q=test',
            '/finance/income',
            '/finance/income/print',
            '/finance/expense',
            '/finance/expense/print',
            '/admin/profil-desa',
            '/admin/perangkat-desa',
            '/admin/perangkat-desa/create',
            '/admin/transparansi',
            '/admin/transparansi/create',
            '/admin/gallery',
            '/admin/gallery/create',
            '/admin/news',
            '/admin/news/create',
            '/profile',
            '/change-password',
        ];

        foreach ($pages as $uri) {
            $this->actingAs($admin)
                ->get($uri)
                ->assertOk();
        }
    }

    public function test_user_dashboard_and_complaint_pages_render(): void
    {
        $user = User::factory()->create([
            'name' => 'Warga Uji',
            'role_id' => 2,
            'status' => 'approved',
        ]);

        foreach (['/dashboard', '/complaint', '/complaint/create', '/profile', '/change-password'] as $uri) {
            $this->actingAs($user)
                ->get($uri)
                ->assertOk();
        }
    }
}
