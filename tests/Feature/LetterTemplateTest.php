<?php

namespace Tests\Feature;

use App\Models\LetterTemplate;
use App\Models\Resident;
use App\Models\Role;
use App\Models\User;
use App\Models\VillageProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use ZipArchive;

class LetterTemplateTest extends TestCase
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

    private function docxFile(string $filename, string $text): UploadedFile
    {
        return $this->docxFromXml(
            $filename,
            '<w:p><w:r><w:t>'.htmlspecialchars($text, ENT_XML1).'</w:t></w:r></w:p>'
        );
    }

    private function docxFromXml(string $filename, string $bodyXml): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'docx').'.docx';

        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('word/document.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>'
            .$bodyXml
            .'</w:body></w:document>');
        $zip->close();

        return new UploadedFile(
            $path,
            $filename,
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            null,
            true
        );
    }

    public function test_admin_letter_pages_render_with_rich_text_editor(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/admin/surat')
            ->assertOk()
            ->assertSee('Layanan Surat')
            ->assertSee('Tulis isi surat');

        $this->actingAs($admin)
            ->get('/admin/surat/create')
            ->assertOk()
            ->assertSee('Tambah Surat')
            ->assertSee('Judul Surat')
            ->assertSee('Isi Surat')
            ->assertSee('Persyaratan Pembuatan Surat')
            ->assertSee('letter-editor', false)
            ->assertSee('contenteditable="true"', false)
            ->assertSee('Rata tengah')
            ->assertDontSee('WYSIWYG');
    }

    public function test_template_can_be_stored_and_previewed(): void
    {
        $admin = $this->admin();

        $content = '<p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>'
            .'<p><strong>[Nama Penduduk]</strong><br>[NIK]</p>'
            .'<p style="text-align: justify;">Keperluan: [Keperluan]</p>';

        $response = $this->actingAs($admin)->post('/admin/surat', [
            'name' => 'Surat Keterangan Uji',
            'title' => 'SURAT KETERANGAN UJI',
            'category' => 'Kependudukan',
            'description' => 'Template untuk pengujian.',
            'content' => $content,
            'is_active' => '1',
        ]);

        $response->assertRedirect('/admin/surat');

        $template = LetterTemplate::query()->firstOrFail();

        $this->assertSame('Surat Keterangan Uji', $template->name);
        $this->assertSame('SURAT KETERANGAN UJI', $template->title);
        $this->assertStringContainsString('<strong>[Nama Penduduk]</strong>', $template->content);
        $this->assertStringContainsString('text-align: justify', $template->content);
        $this->assertTrue($template->is_active);

        $this->actingAs($admin)
            ->get('/admin/surat/'.$template->id.'/preview')
            ->assertOk()
            ->assertSee('SURAT KETERANGAN UJI')
            ->assertSee('<strong>Ahmad Fauzan</strong>', false)
            ->assertSee('5203010101010001');

        $this->actingAs($admin)
            ->post('/admin/surat/'.$template->id.'/render', [
                'nama' => 'Budi Santoso',
                'nik' => '5203010101019999',
                'keperluan' => 'Pendaftaran sekolah',
            ])
            ->assertOk()
            ->assertSee('<strong>Budi Santoso</strong>', false)
            ->assertSee('5203010101019999')
            ->assertSee('Pendaftaran sekolah');
    }

    public function test_html_from_old_template_is_preserved_and_sanitized(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/surat', [
            'name' => 'Template Lama',
            'content' => '<h2 onclick="alert(1)">SURAT LAMA</h2><script>alert(2)</script>'
                .'<p>Nama: <strong>{{nama}}</strong></p><p>NIK: {{nik}}</p>',
            'is_active' => '1',
        ])->assertRedirect('/admin/surat');

        $template = LetterTemplate::query()->firstOrFail();

        $this->assertStringContainsString('<h2>SURAT LAMA</h2>', $template->content);
        $this->assertStringContainsString('<strong>{{nama}}</strong>', $template->content);
        $this->assertStringNotContainsString('onclick', $template->content);
        $this->assertStringNotContainsString('<script', $template->content);

        $this->actingAs($admin)
            ->get('/admin/surat/'.$template->id.'/preview')
            ->assertOk()
            ->assertSee('SURAT LAMA')
            ->assertSee('<strong>Ahmad Fauzan</strong>', false);
    }

    public function test_legacy_html_rows_keep_their_formatting_without_resaving(): void
    {
        $admin = $this->admin();

        $template = LetterTemplate::query()->create([
            'name' => 'Template HTML Lama',
            'content' => '<p>Nama: <strong>{{nama}}</strong></p><p>NIK: {{nik}}</p>',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin/surat/'.$template->id.'/preview')
            ->assertOk()
            ->assertSee('Nama: <strong>Ahmad Fauzan</strong>', false)
            ->assertSee('NIK: 5203010101010001')
            ->assertDontSee('&lt;strong&gt;');
    }

    public function test_docx_file_is_converted_to_html_with_formatting(): void
    {
        $admin = $this->admin();

        $file = $this->docxFromXml('surat-uji.docx',
            '<w:p><w:pPr><w:jc w:val="center"/></w:pPr>'
            .'<w:r><w:rPr><w:b/><w:sz w:val="28"/></w:rPr><w:t>Surat untuk {{nama}}</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>NIK: </w:t></w:r><w:r><w:rPr><w:i/></w:rPr><w:t>{{nik}}</w:t></w:r></w:p>'
        );

        $response = $this->actingAs($admin)
            ->postJson('/admin/surat/convert-docx', ['file' => $file])
            ->assertOk()
            ->assertJsonPath('name', 'surat uji');

        $html = (string) $response->json('html');

        $this->assertStringContainsString('<strong>Surat untuk {{nama}}</strong>', $html);
        $this->assertStringContainsString('text-align: center', $html);
        $this->assertStringContainsString('font-size: 14pt', $html);
        $this->assertStringContainsString('<em>{{nik}}</em>', $html);
    }

    public function test_docx_letterhead_is_replaced_by_automatic_letterhead(): void
    {
        $admin = $this->admin();

        $file = $this->docxFromXml('surat-kop.docx',
            '<w:p><w:r><w:t>PEMERINTAH KABUPATEN LOMBOK TIMUR</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>KECAMATAN MONTONG GADING</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>DESA KILANG</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>Kantor Desa Kilang, Kecamatan Montong Gading</w:t></w:r></w:p>'
            .'<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>SURAT KETERANGAN</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>Yang bertanda tangan di bawah ini menerangkan bahwa Ahmad.</w:t></w:r></w:p>'
        );

        $response = $this->actingAs($admin)
            ->postJson('/admin/surat/convert-docx', ['file' => $file])
            ->assertOk();

        $html = (string) $response->json('html');

        $this->assertStringNotContainsString('PEMERINTAH KABUPATEN LOMBOK TIMUR', $html);
        $this->assertStringNotContainsString('KECAMATAN MONTONG GADING', $html);
        $this->assertStringContainsString('<strong>SURAT KETERANGAN</strong>', $html);
        $this->assertStringContainsString('menerangkan bahwa Ahmad', $html);
    }

    public function test_docx_tables_are_converted_to_readable_text(): void
    {
        $admin = $this->admin();

        $file = $this->docxFromXml('surat-tabel.docx',
            '<w:p><w:pPr><w:tabs><w:tab w:val="left" w:pos="720"/></w:tabs></w:pPr>'
            .'<w:r><w:t>Data Penduduk</w:t></w:r></w:p>'
            .'<w:tbl><w:tr>'
            .'<w:tc><w:p><w:r><w:t>Nama</w:t></w:r></w:p></w:tc>'
            .'<w:tc><w:p><w:r><w:t>Ahmad</w:t></w:r></w:p></w:tc>'
            .'</w:tr><w:tr>'
            .'<w:tc><w:p><w:r><w:t>NIK</w:t></w:r></w:p></w:tc>'
            .'<w:tc><w:p><w:r><w:t>5203010101010001</w:t></w:r></w:p></w:tc>'
            .'</w:tr></w:tbl>'
        );

        $response = $this->actingAs($admin)
            ->postJson('/admin/surat/convert-docx', ['file' => $file])
            ->assertOk();

        $html = (string) $response->json('html');

        $this->assertStringContainsString('<table', $html);
        $this->assertStringContainsString('<td', $html);
        $this->assertStringContainsString('Nama', $html);
        $this->assertStringContainsString('Ahmad', $html);
        $this->assertStringContainsString('NIK', $html);
        $this->assertStringContainsString('5203010101010001', $html);
    }

    public function test_docx_file_can_be_uploaded_when_content_is_empty(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/surat', [
            'name' => 'Template DOCX Uji',
            'template_file' => $this->docxFile('surat-docx.docx', 'Keperluan: {{keperluan}}'),
        ])->assertRedirect('/admin/surat');

        $template = LetterTemplate::query()->firstOrFail();

        $this->assertSame('Template DOCX Uji', $template->name);
        $this->assertStringContainsString('{{keperluan}}', $template->content);
        $this->assertStringContainsString('<p>', $template->content);
    }

    public function test_txt_file_can_be_uploaded_when_content_is_empty(): void
    {
        $admin = $this->admin();

        $file = UploadedFile::fake()->createWithContent(
            'template-surat.txt',
            "Surat untuk [Nama Penduduk]\nNIK: [NIK]"
        );

        $this->actingAs($admin)->post('/admin/surat', [
            'name' => 'Template TXT Uji',
            'template_file' => $file,
        ])->assertRedirect('/admin/surat');

        $template = LetterTemplate::query()->firstOrFail();

        $this->assertStringContainsString('[Nama Penduduk]', $template->content);
        $this->assertStringContainsString('[NIK]', $template->content);
    }

    public function test_special_tokens_render_letter_parts(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/surat', [
            'name' => 'Surat Lengkap',
            'title' => 'SURAT KETERANGAN LENGKAP',
            'content' => '<p>[Kop Surat]</p><p><strong>[Nama Penduduk]</strong></p>'
                .'<p>[Tempat, Tanggal Lahir]</p><p>[Tabel Data Penduduk]</p>'
                .'<p>[Tanda Tangan Kepala Desa]</p>',
            'is_active' => '1',
        ])->assertRedirect('/admin/surat');

        $template = LetterTemplate::query()->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin/surat/'.$template->id.'/preview');

        $response
            ->assertOk()
            ->assertSee('letterhead', false)
            ->assertSee('data-penduduk', false)
            ->assertSee('letter-signature', false)
            ->assertSee('<strong>Ahmad Fauzan</strong>', false)
            ->assertSee('Kilang, 01 Januari 1990');

        // Kop hanya boleh muncul sekali walau template lama masih memakai [Kop Surat].
        $this->assertSame(1, substr_count($response->getContent(), 'class="letterhead"'));
    }

    public function test_letterhead_uses_logo_from_village_profile(): void
    {
        $admin = $this->admin();

        VillageProfile::query()->update(['logo_path' => 'kop-surat/logo-uji.png']);

        $template = LetterTemplate::query()->create([
            'name' => 'Surat Logo',
            'content' => '<p>Isi surat.</p>',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin/surat/'.$template->id.'/preview')
            ->assertOk()
            ->assertSee('lh-logo', false)
            ->assertSee('/kop-surat/logo-uji.png', false);
    }

    public function test_docx_with_oversized_document_is_rejected(): void
    {
        $admin = $this->admin();

        $path = tempnam(sys_get_temp_dir(), 'docx').'.docx';
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('word/document.xml', str_repeat('a', 6291457));
        $zip->close();

        $file = new UploadedFile(
            $path,
            'surat-kebesaran.docx',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            null,
            true
        );

        $this->actingAs($admin)
            ->postJson('/admin/surat/convert-docx', ['file' => $file])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Gagal membaca file DOCX. Pastikan file tidak rusak.');

        @unlink($path);
    }

    public function test_oversized_content_is_rejected_without_saving(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/surat', [
            'name' => 'Template Terlalu Besar',
            'content' => str_repeat('a', 1048577),
        ])->assertSessionHasErrors('content');

        $this->assertSame(0, LetterTemplate::query()->count());
    }

    public function test_resident_search_returns_active_residents_only(): void
    {
        $admin = $this->admin();

        Resident::create([
            'nik' => '5203010101010001',
            'name' => 'Warga Aktif',
            'gender' => 'male',
            'birth_date' => '1990-01-01',
            'birth_place' => 'Kilang',
            'address' => 'Dusun Kilang',
            'marital_status' => 'married',
            'status' => 'active',
        ]);

        Resident::create([
            'nik' => '5203010101010002',
            'name' => 'Warga Pindah',
            'gender' => 'female',
            'birth_date' => '1992-01-01',
            'birth_place' => 'Kilang',
            'address' => 'Dusun Kilang',
            'marital_status' => 'single',
            'status' => 'moved',
        ]);

        $this->actingAs($admin)
            ->getJson('/admin/surat/penduduk?q=Warga')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Warga Aktif'])
            ->assertJsonMissing(['name' => 'Warga Pindah']);
    }

    public function test_non_admin_cannot_access_letter_manager(): void
    {
        $user = User::factory()->create([
            'name' => 'Warga Uji',
            'role_id' => 2,
            'status' => 'approved',
        ]);

        $this->actingAs($user)->get('/admin/surat')->assertForbidden();
    }

    public function test_requirements_can_be_saved_without_letter_content(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/surat', [
            'name' => 'Surat Keterangan Domisili',
            'category' => 'Kependudukan',
            'description' => 'Surat keterangan domisili warga desa.',
            'requirements' => "Membawa KTP asli dan fotokopi\nMembawa Kartu Keluarga (KK)\nMengisi formulir yang disediakan",
            'is_active' => '1',
            'is_public' => '1',
        ])->assertRedirect('/admin/surat');

        $template = LetterTemplate::query()->firstOrFail();

        $this->assertSame('Surat Keterangan Domisili', $template->name);
        $this->assertSame(
            ['Membawa KTP asli dan fotokopi', 'Membawa Kartu Keluarga (KK)', 'Mengisi formulir yang disediakan'],
            $template->requirement_list
        );
        $this->assertTrue($template->is_public);
    }

    public function test_letter_neither_content_nor_requirements_is_rejected(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/surat', [
            'name' => 'Surat Kosong',
            'is_active' => '1',
        ])->assertSessionHasErrors('content');

        $this->assertSame(0, LetterTemplate::query()->count());
    }

    public function test_public_layanan_desa_shows_requirements_from_database(): void
    {
        $admin = $this->admin();

        LetterTemplate::query()->create([
            'name' => 'Surat Keterangan Domisili',
            'category' => 'Kependudukan',
            'description' => 'Untuk warga yang baru pindah.',
            'requirements' => "Membawa KTP asli\nMembawa Kartu Keluarga",
            'is_active' => true,
            'is_public' => true,
        ]);

        LetterTemplate::query()->create([
            'name' => 'Surat Privat',
            'requirements' => 'Rahasia',
            'is_active' => true,
            'is_public' => false,
        ]);

        $this->get('/layanan-desa')
            ->assertOk()
            ->assertSee('Persyaratan Pembuatan Surat')
            ->assertSee('Surat Keterangan Domisili')
            ->assertSee('Membawa KTP asli')
            ->assertSee('Membawa Kartu Keluarga')
            ->assertDontSee('Surat Privat')
            ->assertDontSee('Rahasia');
    }

    public function test_inactive_letter_is_hidden_from_public_page(): void
    {
        LetterTemplate::query()->create([
            'name' => 'Surat Nonaktif',
            'requirements' => 'Tidak tampil',
            'is_active' => false,
            'is_public' => true,
        ]);

        $this->get('/layanan-desa')
            ->assertOk()
            ->assertDontSee('Surat Nonaktif');
    }

    public function test_public_page_still_renders_when_letter_table_is_missing(): void
    {
        // Mensimulasikan kondisi server sebelum impor SQL upgrade:
        // tabel letter_templates belum ada.
        Schema::drop('letter_templates');

        $this->get('/layanan-desa')
            ->assertOk()
            ->assertSee('Persyaratan Pembuatan Surat');
    }
}
