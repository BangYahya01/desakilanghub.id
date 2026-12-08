<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use App\Models\VillageOfficial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class VillageOfficialPhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        Role::create(['id' => 1, 'name' => 'Admin']);
        Role::create(['id' => 2, 'name' => 'User']);
    }

    public function test_admin_can_upload_and_remove_official_photo(): void
    {
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'role_id' => 1,
            'status' => 'approved',
        ]);

        $this->actingAs($admin)->post('/admin/perangkat-desa', [
            'name' => 'Budi Santoso',
            'position' => 'Kaur Umum',
            'category' => 'kaur',
            'period' => '2021-2027',
            'sort_order' => 3,
            'photo' => UploadedFile::fake()->image('test_foto.jpg', 240, 240),
        ])->assertRedirect('/admin/perangkat-desa');

        $official = VillageOfficial::where('name', 'Budi Santoso')->firstOrFail();
        $photoPath = public_path((string) $official->photo_path);

        try {
            $this->assertNotNull($official->photo_path);
            $this->assertFileExists($photoPath);

            $this->actingAs($admin)
                ->put('/admin/perangkat-desa/'.$official->id, [
                    'name' => 'Budi Santoso',
                    'position' => 'Kaur Umum',
                    'category' => 'kaur',
                    'period' => '2021-2027',
                    'sort_order' => 3,
                    'remove_photo' => '1',
                ])
                ->assertRedirect('/admin/perangkat-desa');

            $this->assertNull($official->fresh()->photo_path);
            $this->assertFileDoesNotExist($photoPath);
        } finally {
            if (is_file($photoPath)) {
                @unlink($photoPath);
            }
        }
    }
}
