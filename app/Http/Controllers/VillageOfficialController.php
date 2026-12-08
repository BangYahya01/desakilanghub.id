<?php

namespace App\Http\Controllers;

use App\Models\VillageOfficial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VillageOfficialController extends Controller
{
    public function index()
    {
        $officials = VillageOfficial::ordered()->get();
        $categories = VillageOfficial::CATEGORIES;

        return view('pages.admin.perangkat-desa.index', compact('officials', 'categories'));
    }

    public function create()
    {
        $categories = VillageOfficial::CATEGORIES;

        return view('pages.admin.perangkat-desa.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['photo_path'] = $this->storePhoto($request);

        VillageOfficial::create($data);

        return redirect('/admin/perangkat-desa')->with('success', 'Perangkat desa berhasil ditambahkan.');
    }

    public function edit(VillageOfficial $official)
    {
        $categories = VillageOfficial::CATEGORIES;

        return view('pages.admin.perangkat-desa.edit', compact('official', 'categories'));
    }

    public function update(Request $request, VillageOfficial $official)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $newPhoto = $this->storePhoto($request);
            $this->deletePhoto($official);
            $data['photo_path'] = $newPhoto;
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($official);
            $data['photo_path'] = null;
        }

        $official->update($data);

        return redirect('/admin/perangkat-desa')->with('success', 'Data perangkat desa berhasil diperbarui.');
    }

    public function destroy(VillageOfficial $official)
    {
        $this->deletePhoto($official);
        $official->delete();

        return redirect('/admin/perangkat-desa')->with('success', 'Perangkat desa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'position' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(array_keys(VillageOfficial::CATEGORIES))],
            'period' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama harus diisi.',
            'position.required' => 'Jabatan harus diisi.',
            'category.required' => 'Kategori harus dipilih.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        unset($data['photo']);

        return $data;
    }

    private function storePhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $file = $request->file('photo');
        $directory = public_path('perangkat-desa');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'perangkat_'.now()->format('YmdHis').'_'.Str::random(6).'.'.strtolower($file->getClientOriginalExtension());
        $file->move($directory, $filename);

        return 'perangkat-desa/'.$filename;
    }

    private function deletePhoto(VillageOfficial $official): void
    {
        if (blank($official->photo_path)) {
            return;
        }

        $path = public_path($official->photo_path);

        if (is_file($path)) {
            @unlink($path);
        }
    }
}
