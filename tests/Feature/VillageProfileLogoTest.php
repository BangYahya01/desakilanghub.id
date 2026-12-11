<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\VillageProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class VillageProfileLogoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        Role::create(['id' => 1, 'name' => 'Admin']);
        Role::create(['id' => 2, 'name' => 'User']);
    }

    public function test_admin_can_upload_and_remove_village_logo(): void
    {
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'role_id' => 1,
            'status' => 'approved',
        ]);

        $profile = VillageProfile::current();

        $this->actingAs($admin)->put('/admin/profil-desa', [
            'village_name' => 'Desa Kilang',
            'logo' => UploadedFile::fake()->image('logo_desa.png', 240, 240),
        ])->assertRedirect('/admin/profil-desa');

        $profile->refresh();
        $this->assertNotNull($profile->logo_path);
        $this->assertStringStartsWith('kop-surat/logo_', $profile->logo_path);

        $logoPath = public_path((string) $profile->logo_path);

        try {
            $this->assertFileExists($logoPath);

            $this->actingAs($admin)->put('/admin/profil-desa', [
                'village_name' => 'Desa Kilang',
                'remove_logo' => '1',
            ])->assertRedirect('/admin/profil-desa');

            $this->assertNull($profile->fresh()->logo_path);
            $this->assertFileDoesNotExist($logoPath);
        } finally {
            if (is_file($logoPath)) {
                @unlink($logoPath);
            }
        }
    }
}
