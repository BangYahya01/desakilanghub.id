<?php

namespace App\Http\Controllers;

use App\Models\HomepageSetting;
use App\Models\HomepageStop;
use App\Support\PublicLinks;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomepageController extends Controller
{
    public function index()
    {
        $home = HomepageSetting::currentOrDefault();
        $stops = HomepageStop::query()->ordered()->get();

        return view('pages.admin.beranda.index', compact('home', 'stops'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'eyebrow' => ['nullable', 'string', 'max:120'],
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'primary_button_label' => ['nullable', 'string', 'max:60'],
            'primary_button_url' => ['nullable', 'string', 'max:255'],
            'secondary_button_label' => ['nullable', 'string', 'max:60'],
            'secondary_button_url' => ['nullable', 'string', 'max:255'],
            'stat_one_label' => ['nullable', 'string', 'max:40'],
            'stat_one_value' => ['nullable', 'string', 'max:40'],
            'stat_two_label' => ['nullable', 'string', 'max:40'],
            'stat_two_value' => ['nullable', 'string', 'max:40'],
            'stat_three_label' => ['nullable', 'string', 'max:40'],
            'stat_three_value' => ['nullable', 'string', 'max:40'],
            'hero_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ], [
            'title.required' => 'Judul hero harus diisi.',
            'title.max' => 'Judul hero maksimal 120 karakter.',
            'subtitle.max' => 'Deskripsi hero maksimal 500 karakter.',
            'hero_image.image' => 'Foto latar harus berupa gambar.',
            'hero_image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'hero_image.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        unset($data['hero_image']);

        $home = HomepageSetting::query()->orderBy('id')->first();

        if ($request->hasFile('hero_image')) {
            if ($home) {
                $this->deleteHeroImage($home);
            }

            $data['hero_image_path'] = $this->storeHeroImage($request);
        } elseif ($request->boolean('remove_hero_image')) {
            if ($home) {
                $this->deleteHeroImage($home);
            }

            $data['hero_image_path'] = null;
        }

        if ($home) {
            $home->update($data);
        } else {
            HomepageSetting::create($data);
        }

        return redirect('/admin/beranda')->with('success', 'Konten beranda berhasil diperbarui.');
    }

    public function createStop()
    {
        return view('pages.admin.beranda.rute.create', [
            'nextOrder' => (int) HomepageStop::max('sort_order') + 1,
            'urlOptions' => PublicLinks::options(),
            'knownUrls' => PublicLinks::flat(),
        ]);
    }

    public function storeStop(Request $request)
    {
        HomepageStop::create($this->validatedStop($request, null));

        return redirect('/admin/beranda')->with('success', 'Kartu rute berhasil ditambahkan.');
    }

    public function editStop(HomepageStop $stop)
    {
        return view('pages.admin.beranda.rute.edit', [
            'stop' => $stop,
            'nextOrder' => (int) HomepageStop::max('sort_order') + 1,
            'urlOptions' => PublicLinks::options(),
            'knownUrls' => PublicLinks::flat(),
        ]);
    }

    public function updateStop(Request $request, HomepageStop $stop)
    {
        $stop->update($this->validatedStop($request, $stop));

        return redirect('/admin/beranda')->with('success', 'Kartu rute berhasil diperbarui.');
    }

    public function destroyStop(HomepageStop $stop)
    {
        $stop->delete();

        return redirect('/admin/beranda')->with('success', 'Kartu rute berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedStop(Request $request, ?HomepageStop $stop): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'tag' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:300'],
            'icon' => ['nullable', 'string', 'max:50'],
            'href' => ['required', 'string', 'max:255', function (string $attribute, mixed $value, $fail) {
                $url = trim((string) $value);

                if (preg_match('#^https?://#i', $url) && ! filter_var($url, FILTER_VALIDATE_URL)) {
                    $fail('Alamat URL tidak valid.');
                }
            }],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
            'open_in_new_tab' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul kartu harus diisi.',
            'title.max' => 'Judul kartu maksimal 100 karakter.',
            'tag.max' => 'Label etape maksimal 60 karakter.',
            'description.max' => 'Deskripsi maksimal 300 karakter.',
            'href.required' => 'URL tujuan harus diisi.',
            'href.max' => 'URL tujuan maksimal 255 karakter.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
        ]);

        if (preg_match('/fa-[a-z0-9-]+/i', (string) ($data['icon'] ?? ''), $match)) {
            $data['icon'] = strtolower($match[0]);
        } else {
            $data['icon'] = $stop?->icon ?: 'fa-route';
        }

        $url = trim($data['href']);
        if (! preg_match('#^(/|\#|https?://|mailto:|tel:)#i', $url)) {
            $url = '/'.ltrim($url, '/');
        }

        return [
            'title' => $data['title'],
            'tag' => $data['tag'] ?? null,
            'description' => $data['description'] ?? null,
            'icon' => $data['icon'],
            'href' => $url,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
        ];
    }

    private function storeHeroImage(Request $request): ?string
    {
        if (! $request->hasFile('hero_image')) {
            return null;
        }

        $file = $request->file('hero_image');
        $directory = public_path('beranda');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'hero_'.now()->format('YmdHis').'_'.Str::random(6).'.'.strtolower($file->getClientOriginalExtension());
        $file->move($directory, $filename);

        return 'beranda/'.$filename;
    }

    private function deleteHeroImage(HomepageSetting $home): void
    {
        if (blank($home->hero_image_path)) {
            return;
        }

        $path = public_path($home->hero_image_path);

        if (is_file($path)) {
            @unlink($path);
        }
    }
}
