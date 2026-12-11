<?php

namespace App\Http\Controllers;

use App\Models\LetterTemplate;
use App\Models\VillageOfficial;
use App\Support\VillageData;

class VillageInfoController extends Controller
{
    // Halaman Profil Desa
    public function profilDesa()
    {
        return view('pages.village-info.profil-desa', [
            'profile' => VillageData::profile(),
            'stats' => VillageData::stats(),
        ]);
    }

    // Halaman Pemerintahan Desa
    public function pemerintahDesa()
    {
        $officials = VillageOfficial::ordered()->get();

        return view('pages.village-info.pemerintah-desa', [
            'profile' => VillageData::profile(),
            'officials' => $officials,
            'grouped' => $officials->groupBy('category'),
        ]);
    }

    // Halaman Layanan Desa
    public function layananDesa()
    {
        return view('pages.village-info.layanan-desa', [
            'profile' => VillageData::profile(),
            'letters' => LetterTemplate::publicLetters(),
        ]);
    }

    // Halaman Kontak & Jam Pelayanan
    public function kontak()
    {
        return view('pages.contact.index', [
            'profile' => VillageData::profile(),
            'stats' => VillageData::stats(),
        ]);
    }
}
