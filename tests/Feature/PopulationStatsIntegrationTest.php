<?php

namespace Tests\Feature;

use App\Models\Resident;
use App\Models\Role;
use App\Models\User;
use App\Models\VillageProfile;
use App\Support\VillageData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PopulationStatsIntegrationTest extends TestCase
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

    private function resident(string $nik, string $gender, string $status): Resident
    {
        return Resident::create([
            'nik' => $nik,
            'name' => 'Warga '.$nik,
            'gender' => $gender,
            'birth_date' => '1990-01-01',
            'birth_place' => 'Kilang',
            'address' => 'Dusun Kilang',
            'marital_status' => 'married',
            'status' => $status,
        ]);
    }

    public function test_population_total_always_follows_active_resident_statistics(): void
    {
        VillageProfile::create([
            'village_name' => 'Desa Kilang',
            'population_count' => 9999,
        ]);

        $this->resident('5203010101010001', 'male', 'active');
        $this->resident('5203010101010002', 'male', 'active');
        $this->resident('5203010101010003', 'female', 'active');
        $this->resident('5203010101010004', 'male', 'moved');
        $this->resident('5203010101010005', 'female', 'deceased');

        $stats = VillageData::stats();

        $this->assertSame(3, $stats['total']);
        $this->assertSame(2, $stats['male']);
        $this->assertSame(1, $stats['female']);
    }

    public function test_profile_edit_shows_computed_count_instead_of_manual_input(): void
    {
        VillageProfile::create([
            'village_name' => 'Desa Kilang',
            'population_count' => 9999,
        ]);

        $this->resident('5203010101010001', 'male', 'active');
        $this->resident('5203010101010002', 'female', 'active');

        $this->actingAs($this->admin())
            ->get('/admin/profil-desa')
            ->assertOk()
            ->assertSee('Dihitung otomatis dari data penduduk berstatus aktif.')
            ->assertSee('2')
            ->assertDontSee('name="population_count"', false);
    }

    public function test_manual_population_count_submission_is_ignored(): void
    {
        $profile = VillageProfile::create([
            'village_name' => 'Desa Kilang',
            'population_count' => 9999,
        ]);

        $this->actingAs($this->admin())
            ->put('/admin/profil-desa', [
                'village_name' => 'Desa Kilang',
                'population_count' => 500,
            ])
            ->assertRedirect('/admin/profil-desa');

        $this->assertSame(9999, (int) $profile->fresh()->population_count);
    }
}
