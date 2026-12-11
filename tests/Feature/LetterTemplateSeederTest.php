<?php

namespace Tests\Feature;

use App\Models\LetterTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LetterTemplateSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_fills_public_letter_requirements(): void
    {
        $this->seed(\Database\Seeders\LetterTemplateSeeder::class);

        $letters = LetterTemplate::query()->public()->get();

        $this->assertGreaterThanOrEqual(5, $letters->count());

        $letter = $letters->firstWhere('name', 'Surat Keterangan Domisili');

        $this->assertNotNull($letter);
        $this->assertContains('Membawa KTP asli dan fotokopi', $letter->requirement_list);
        $this->assertTrue($letter->is_public);
    }
}
