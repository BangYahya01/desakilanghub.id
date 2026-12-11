<?php

namespace App\Http\Controllers;

use App\Models\VillageProfile;
use App\Support\VillageData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VillageProfileController extends Controller
{
    /**
     * Form edit profil desa (hanya satu profil).
     */
    public function edit()
    {
        $profile = VillageProfile::current() ?? new VillageProfile;
        $populationCount = VillageData::stats()['total'];

        return view('pages.admin.profil-desa.edit', compact('profile', 'populationCount'));
    }

    /**
     * Simpan perubahan profil desa.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'village_name' => ['required', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'regency' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'history' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'area' => ['nullable', 'string', 'max:50'],
            'hamlets_count' => ['nullable', 'integer', 'min:0', 'max:999'],
            'families_count' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:100'],
            'office_hours_weekday' => ['nullable', 'string', 'max:100'],
            'office_hours_weekend' => ['nullable', 'string', 'max:100'],
            'map_embed' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'village_name.required' => 'Nama desa harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'hamlets_count.integer' => 'Jumlah dusun harus berupa angka.',
            'families_count.integer' => 'Jumlah KK harus berupa angka.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        unset($validated['logo']);

        $profile = VillageProfile::current();

        if ($request->hasFile('logo')) {
            if ($profile) {
                $this->deleteLogo($profile);
            }

            $validated['logo_path'] = $this->storeLogo($request);
        } elseif ($request->boolean('remove_logo') && $profile) {
            $this->deleteLogo($profile);
            $validated['logo_path'] = null;
        }

        if ($profile) {
            $profile->update($validated);
        } else {
            VillageProfile::create($validated);
        }

        return redirect('/admin/profil-desa')->with('success', 'Profil desa berhasil diperbarui.');
    }

    private function storeLogo(Request $request): ?string
    {
        if (! $request->hasFile('logo')) {
            return null;
        }

        $file = $request->file('logo');
        $directory = public_path('kop-surat');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'logo_'.now()->format('YmdHis').'_'.Str::random(6).'.'.strtolower($file->getClientOriginalExtension());
        $file->move($directory, $filename);

        return 'kop-surat/'.$filename;
    }

    private function deleteLogo(VillageProfile $profile): void
    {
        if (blank($profile->logo_path)) {
            return;
        }

        $path = public_path($profile->logo_path);

        if (is_file($path)) {
            @unlink($path);
        }
    }
}
