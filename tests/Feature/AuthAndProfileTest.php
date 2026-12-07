<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        Role::create(['id' => 1, 'name' => 'Admin']);
        Role::create(['id' => 2, 'name' => 'User']);
    }

    private function user(string $name = 'Warga'): User
    {
        return User::factory()->create([
            'name' => $name,
            'role_id' => 2,
            'status' => 'approved',
        ]);
    }

    public function test_homepage_stays_public_for_authenticated_users(): void
    {
        $this->actingAs($this->user())
            ->get('/')
            ->assertOk()
            ->assertSee('Desa Kilang');
    }

    public function test_profile_update_only_changes_the_authenticated_user(): void
    {
        $sender = $this->user('Pengirim');
        $other = $this->user('Orang Lain');

        $this->actingAs($sender)
            ->put('/profile', ['name' => 'Nama Baru'])
            ->assertRedirect();

        $this->assertSame('Nama Baru', $sender->fresh()->name);
        $this->assertSame('Orang Lain', $other->fresh()->name);
    }

    public function test_authenticated_user_can_change_own_password(): void
    {
        $user = $this->user();

        $this->actingAs($user)
            ->post('/change-password', [
                'old_password' => 'password',
                'new_password' => 'password-baru',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('password-baru', $user->fresh()->password));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/account-list')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_open_admin_pages(): void
    {
        $this->actingAs($this->user())
            ->get('/account-list')
            ->assertForbidden();
    }
}
