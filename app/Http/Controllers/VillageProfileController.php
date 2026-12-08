<?php

namespace App\Http\Controllers;

use App\Models\VillageProfile;
use App\Support\VillageData;
use Illuminate\Http\Request;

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
        ], [
            'village_name.required' => 'Nama desa harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'hamlets_count.integer' => 'Jumlah dusun harus berupa angka.',
            'families_count.integer' => 'Jumlah KK harus berupa angka.',
        ]);

        $profile = VillageProfile::current();

        if ($profile) {
            $profile->update($validated);
        } else {
            VillageProfile::create($validated);
        }

        return redirect('/admin/profil-desa')->with('success', 'Profil desa berhasil diperbarui.');
    }
}
