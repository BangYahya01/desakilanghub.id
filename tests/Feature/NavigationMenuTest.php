<?php

namespace Tests\Feature;

use App\Models\NavigationItem;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationMenuTest extends TestCase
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

    public function test_migration_seeds_default_navigation_items(): void
    {
        $this->assertSame(8, NavigationItem::count());
        $this->assertDatabaseHas('navigation_items', ['label' => 'Beranda', 'url' => '/']);
    }

    public function test_admin_can_open_navigation_index(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/navigasi')
            ->assertOk()
            ->assertSee('Navigasi Publik')
            ->assertSee('Beranda');
    }

    public function test_admin_can_open_create_and_edit_forms(): void
    {
        $item = NavigationItem::firstOrFail();

        $this->actingAs($this->admin)
            ->get('/admin/navigasi/create')
            ->assertOk()
            ->assertSee('Pilih Halaman')
            ->assertSee('/profil-desa');

        $this->actingAs($this->admin)
            ->get('/admin/navigasi/'.$item->id.'/edit')
            ->assertOk()
            ->assertSee('URL Tujuan')
            ->assertSee('Navigasi Publik');
    }

    public function test_admin_can_create_navigation_item(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/navigasi', [
                'label' => 'PPID Khusus',
                'url' => 'ppid-khusus',
                'sort_order' => 9,
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/navigasi');

        $this->assertDatabaseHas('navigation_items', [
            'label' => 'PPID Khusus',
            'url' => '/ppid-khusus',
            'sort_order' => 9,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_update_navigation_item(): void
    {
        $item = NavigationItem::create([
            'label' => 'Lama',
            'url' => '/lama',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->put('/admin/navigasi/'.$item->id, [
                'label' => 'Baru',
                'url' => '/baru',
                'sort_order' => 2,
            ])
            ->assertRedirect('/admin/navigasi');

        $item->refresh();

        $this->assertSame('Baru', $item->label);
        $this->assertSame('/baru', $item->url);
        $this->assertSame(2, $item->sort_order);
        $this->assertFalse($item->is_active);
    }

    public function test_admin_can_delete_navigation_item(): void
    {
        $item = NavigationItem::create([
            'label' => 'Sementara',
            'url' => '/sementara',
            'sort_order' => 99,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)
            ->delete('/admin/navigasi/'.$item->id)
            ->assertRedirect('/admin/navigasi');

        $this->assertDatabaseMissing('navigation_items', ['id' => $item->id]);
    }

    public function test_public_header_uses_active_items_from_database(): void
    {
        NavigationItem::query()->delete();

        NavigationItem::create([
            'label' => 'Menu Khusus',
            'url' => '/menu-khusus',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        NavigationItem::create([
            'label' => 'Menu Tersembunyi',
            'url' => '/rahasia',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Menu Khusus');
        $response->assertDontSee('Menu Tersembunyi');
    }

    public function test_guest_is_redirected_from_navigation_admin(): void
    {
        $this->get('/admin/navigasi')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_manage_navigation(): void
    {
        $user = User::factory()->create([
            'role_id' => 2,
            'status' => 'approved',
        ]);

        $this->actingAs($user)->get('/admin/navigasi')->assertForbidden();
    }
}
