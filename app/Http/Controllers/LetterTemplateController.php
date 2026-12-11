<?php

namespace App\Http\Controllers;

use App\Models\LetterTemplate;
use App\Models\Resident;
use App\Models\VillageProfile;
use App\Support\DocxToHtml;
use App\Support\LetterRenderer;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LetterTemplateController extends Controller
{
    /**
     * Batas isi surat. HTML dari editor menyimpan format, jadi batasnya
     * sedikit lebih longgar daripada teks biasa.
     */
    private const MAX_CONTENT_BYTES = 1048576;

    public function index()
    {
        $templates = LetterTemplate::query()->orderBy('name')->get();

        $templatesData = $templates->mapWithKeys(fn (LetterTemplate $template) => [
            $template->id => [
                'id' => $template->id,
                'name' => $template->name,
                'renderUrl' => '/admin/surat/'.$template->id.'/render',
            ],
        ])->toArray();

        return view('pages.admin.surat.index', [
            'templates' => $templates,
            'templatesData' => $templatesData,
            'villageData' => LetterRenderer::defaults(),
        ]);
    }

    public function create()
    {
        return view('pages.admin.surat.form', [
            'template' => new LetterTemplate(['is_active' => true]),
            'tokenGroups' => LetterRenderer::tokenGroups(),
            'editorContent' => LetterRenderer::editorContent((string) old('content', '')),
            'villageLogo' => VillageProfile::current()?->logoUrl(),
            'action' => '/admin/surat',
            'method' => 'POST',
            'heading' => 'Tambah Surat',
            'subheading' => 'Tulis jenis surat, persyaratan untuk warga, lalu isi surat seperti di Word. Format teks dan tabel dari file Word tetap dipertahankan.',
        ]);
    }

    public function store(Request $request)
    {
        LetterTemplate::query()->create($this->validatedData($request));

        return redirect('/admin/surat')->with('success', 'Template surat berhasil disimpan.');
    }

    public function edit(LetterTemplate $template)
    {
        return view('pages.admin.surat.form', [
            'template' => $template,
            'tokenGroups' => LetterRenderer::tokenGroups(),
            'editorContent' => LetterRenderer::editorContent((string) old('content', $template->content)),
            'villageLogo' => VillageProfile::current()?->logoUrl(),
            'action' => '/admin/surat/'.$template->id,
            'method' => 'PUT',
            'heading' => 'Ubah Surat',
            'subheading' => 'Perbarui judul, persyaratan, dan isi surat. Pratinjau di samping memakai data contoh.',
        ]);
    }

    public function update(Request $request, LetterTemplate $template)
    {
        $template->update($this->validatedData($request));

        return redirect('/admin/surat')->with('success', 'Template surat berhasil diperbarui.');
    }

    public function destroy(LetterTemplate $template)
    {
        $template->delete();

        return redirect('/admin/surat')->with('success', 'Template surat berhasil dihapus.');
    }

    /**
     * Dokumen pratinjau untuk thumbnail di tabel daftar surat.
     */
    public function preview(LetterTemplate $template)
    {
        return response(
            LetterRenderer::document(
                $template->display_title,
                $template->content ?? '',
                LetterRenderer::sampleData(),
                'thumb'
            ),
            200,
            ['Content-Type' => 'text/html; charset=UTF-8']
        );
    }

    /**
     * Pratinjau isi formulir yang belum disimpan.
     */
    public function previewDraft(Request $request)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:150'],
            'content' => ['nullable', 'string', 'max:'.self::MAX_CONTENT_BYTES],
        ]);

        return response(
            LetterRenderer::document(
                trim((string) ($validated['title'] ?? '')),
                (string) ($validated['content'] ?? ''),
                LetterRenderer::sampleData()
            ),
            200,
            ['Content-Type' => 'text/html; charset=UTF-8']
        );
    }

    /**
     * Dokumen surat dengan data yang sedang diisi pada popup "Gunakan Surat".
     */
    public function render(Request $request, LetterTemplate $template)
    {
        return response(
            LetterRenderer::document(
                $template->display_title,
                $template->content ?? '',
                $this->renderData($request)
            ),
            200,
            ['Content-Type' => 'text/html; charset=UTF-8']
        );
    }

    /**
     * Ambil teks dari file DOCX yang diunggah ke formulir.
     */
    public function convertDocx(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'extensions:docx', 'max:10240'],
        ]);

        $file = $request->file('file');
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $name = trim((string) preg_replace('/\s+/', ' ', str_replace(['_', '-'], ' ', $name)));

        try {
            $html = DocxToHtml::convert($file->getRealPath());
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Gagal membaca file DOCX. Pastikan file tidak rusak.',
            ], 422);
        }

        if (! LetterRenderer::hasText($html)) {
            return response()->json([
                'message' => 'Isi dokumen DOCX kosong atau tidak dapat dibaca.',
            ], 422);
        }

        return response()->json([
            'html' => LetterRenderer::normalizeContent($html),
            'name' => $name,
        ]);
    }

    /**
     * Pencarian penduduk untuk combobox pada popup "Gunakan Surat".
     */
    public function residents(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $residents = Resident::query()
            ->where('status', 'active')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', '%'.$keyword.'%')
                        ->orWhere('nik', 'like', '%'.$keyword.'%');
                });
            })
            ->orderBy('name')
            ->limit(30)
            ->get();

        return response()->json($residents->map(function (Resident $resident) {
            $birthDate = null;
            if (filled($resident->birth_date)) {
                try {
                    $birthDate = Carbon::parse($resident->birth_date);
                } catch (\Throwable) {
                    $birthDate = null;
                }
            }

            $birthLabel = $birthDate?->locale('id')->translatedFormat('d F Y') ?: '';
            $birthPlace = trim((string) $resident->birth_place);

            return [
                'id' => $resident->id,
                'nik' => (string) $resident->nik,
                'name' => (string) $resident->name,
                'jenis_kelamin' => $resident->gender_label,
                'tempat_lahir' => $birthPlace,
                'tanggal_lahir' => $birthLabel,
                'ttl' => trim($birthPlace.($birthPlace !== '' && $birthLabel !== '' ? ', ' : '').$birthLabel),
                'alamat' => (string) $resident->address,
                'agama' => (string) ($resident->religion ?: ''),
                'status_perkawinan' => $resident->marital_status_label,
                'pekerjaan' => (string) ($resident->occupation ?: ''),
            ];
        })->values());
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        // Jangan biarkan isi raksasa diproses/di-flash ke session.
        $rawContent = $request->input('content');

        if (is_string($rawContent) && strlen($rawContent) > self::MAX_CONTENT_BYTES) {
            $request->request->remove('content');

            throw ValidationException::withMessages([
                'content' => 'Isi surat terlalu panjang (maksimal sekitar 1 MB).',
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'title' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'requirements' => ['nullable', 'string', 'max:5000'],
            'content' => ['nullable', 'string', 'max:'.self::MAX_CONTENT_BYTES],
            'is_active' => ['nullable', 'boolean'],
            'is_public' => ['nullable', 'boolean'],
            'template_file' => ['nullable', 'file', 'extensions:docx,txt', 'max:10240'],
        ], [
            'content.max' => 'Isi surat terlalu panjang (maksimal sekitar 1 MB).',
            'requirements.max' => 'Daftar persyaratan terlalu panjang (maksimal 5000 karakter).',
            'template_file.extensions' => 'File harus berupa dokumen Word (.docx) atau teks (.txt).',
        ]);

        $content = (string) ($validated['content'] ?? '');

        if (trim(strip_tags($content)) === '' && $request->hasFile('template_file')) {
            $file = $request->file('template_file');

            if (strtolower((string) $file->getClientOriginalExtension()) === 'docx') {
                try {
                    $content = DocxToHtml::convert($file->getRealPath());
                } catch (\Throwable $exception) {
                    report($exception);

                    throw ValidationException::withMessages([
                        'template_file' => 'Gagal membaca file DOCX. Pastikan file tidak rusak.',
                    ]);
                }
            } else {
                if ((int) $file->getSize() > self::MAX_CONTENT_BYTES) {
                    throw ValidationException::withMessages([
                        'template_file' => 'File teks terlalu besar (maksimal 1 MB).',
                    ]);
                }

                $content = LetterRenderer::textToHtml((string) file_get_contents($file->getRealPath()));
            }
        }

        $content = LetterRenderer::normalizeContent($content);

        $requirements = trim((string) ($validated['requirements'] ?? ''));

        // Isi surat boleh kosong selama persyaratan sudah diisi. Operator bisa
        // mendaftarkan jenis surat beserta syaratannya dulu, lalu melengkapi
        // isi suratnya nanti.
        if (! LetterRenderer::hasText($content) && $requirements === '') {
            throw ValidationException::withMessages([
                'content' => 'Isi surat atau daftar persyaratan harus diisi.',
            ]);
        }

        if (strlen($content) > self::MAX_CONTENT_BYTES) {
            throw ValidationException::withMessages([
                'content' => 'Isi surat terlalu panjang (maksimal sekitar 1 MB).',
            ]);
        }

        $validated['content'] = $content;
        $validated['requirements'] = $requirements !== '' ? $requirements : null;
        $validated['title'] = filled($validated['title'] ?? null) ? trim((string) $validated['title']) : null;
        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_public'] = $request->boolean('is_public');
        unset($validated['template_file']);

        return $validated;
    }

    /**
     * @return array<string, string>
     */
    private function renderData(Request $request): array
    {
        $data = LetterRenderer::defaults();

        foreach (LetterRenderer::dataKeys() as $key) {
            if ($request->has($key)) {
                $data[$key] = trim((string) $request->input($key));
            }
        }

        if (($data['ttl'] ?? '') === '') {
            $data['ttl'] = trim(implode(', ', array_filter([
                $data['tempat_lahir'] ?? '',
                $data['tanggal_lahir'] ?? '',
            ])));
        }

        if (($data['tanggal_surat'] ?? '') === '') {
            $data['tanggal_surat'] = now()->locale('id')->translatedFormat('d F Y');
        }

        return $data;
    }
}
