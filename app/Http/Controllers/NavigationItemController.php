<?php

namespace App\Http\Controllers;

use App\Models\NavigationItem;
use App\Support\PublicLinks;
use Illuminate\Http\Request;

class NavigationItemController extends Controller
{
    public function index()
    {
        $items = NavigationItem::ordered()->get();

        return view('pages.admin.navigasi.index', compact('items'));
    }

    public function create()
    {
        $nextOrder = (int) NavigationItem::max('sort_order') + 1;

        return view('pages.admin.navigasi.create', [
            'nextOrder' => $nextOrder,
            'urlOptions' => PublicLinks::options(),
            'knownUrls' => PublicLinks::flat(),
        ]);
    }

    public function store(Request $request)
    {
        NavigationItem::create($this->validated($request));

        return redirect('/admin/navigasi')->with('success', 'Menu navigasi berhasil ditambahkan.');
    }

    public function edit(NavigationItem $navigation)
    {
        return view('pages.admin.navigasi.edit', [
            'item' => $navigation,
            'nextOrder' => (int) NavigationItem::max('sort_order') + 1,
            'urlOptions' => PublicLinks::options(),
            'knownUrls' => PublicLinks::flat(),
        ]);
    }

    public function update(Request $request, NavigationItem $navigation)
    {
        $navigation->update($this->validated($request));

        return redirect('/admin/navigasi')->with('success', 'Menu navigasi berhasil diperbarui.');
    }

    public function destroy(NavigationItem $navigation)
    {
        $navigation->delete();

        return redirect('/admin/navigasi')->with('success', 'Menu navigasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:60'],
            'url' => ['required', 'string', 'max:255', function (string $attribute, mixed $value, $fail) {
                $url = trim((string) $value);

                if (preg_match('#^https?://#i', $url) && ! filter_var($url, FILTER_VALIDATE_URL)) {
                    $fail('Alamat URL tidak valid.');
                }
            }],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
            'open_in_new_tab' => ['nullable', 'boolean'],
        ], [
            'label.required' => 'Label menu harus diisi.',
            'label.max' => 'Label menu maksimal 60 karakter.',
            'url.required' => 'URL tujuan harus diisi.',
            'url.max' => 'URL tujuan maksimal 255 karakter.',
            'sort_order.integer' => 'Urutan harus berupa angka.',
            'sort_order.min' => 'Urutan minimal 0.',
            'sort_order.max' => 'Urutan maksimal 999.',
        ]);

        $url = trim($data['url']);

        // Lengkapi garis miring di depan untuk tautan internal seperti "profil-desa".
        if (! preg_match('#^(/|\#|https?://|mailto:|tel:)#i', $url)) {
            $url = '/'.ltrim($url, '/');
        }

        return [
            'label' => $data['label'],
            'url' => $url,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
            'open_in_new_tab' => $request->boolean('open_in_new_tab'),
        ];
    }
}
