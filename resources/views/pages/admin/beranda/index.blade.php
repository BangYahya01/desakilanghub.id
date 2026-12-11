@extends('layouts.app')

@section('title', 'Konten Beranda')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Konten Beranda</h1>
            <p class="mt-1 text-sm text-gray-500">Edit bagian hero, kartu statistik, dan kartu Rute Layanan pada beranda publik.</p>
        </div>
        <a href="/" target="_blank" rel="noopener" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-up-right-from-square"></i> Lihat Beranda
        </a>
    </div>

    <form action="/admin/beranda" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ak-card">
            <div class="ak-card-head">
                <h2 class="ak-card-title">Bagian Hero</h2>
                <span class="ak-badge ak-badge-neutral">Atas halaman</span>
            </div>
            <div class="ak-card-body">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="hero_image" class="ak-label">Foto Latar Hero
                            <span class="font-normal text-gray-400">(opsional)</span></label>
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                            <div
                                class="flex h-28 w-full max-w-xs shrink-0 items-center justify-center overflow-hidden rounded-xl border border-gray-100 bg-[#043873]">
                                @if ($home->hero_image_url)
                                    <img src="{{ $home->hero_image_url }}" alt="Foto latar hero"
                                        class="h-full w-full object-cover">
                                @else
                                    <span
                                        class="flex flex-col items-center gap-1 text-[10px] font-semibold uppercase tracking-wider text-[#9fc3ee]">
                                        <i class="fas fa-image text-lg"></i> Tanpa foto
                                    </span>
                                @endif
                            </div>
                            <div class="flex-1">
                                <input type="file" id="hero_image" name="hero_image" accept="image/*"
                                    class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-100">
                                <p class="ak-help">
                                    Format JPG, PNG, atau WebP. Maksimal 4 MB. Disarankan gambar lanskap lebar
                                    (mis. 1920×1080) agar tampil baik di ponsel dan desktop.
                                    @if ($home->hero_image_url)
                                        Biarkan kosong bila tidak diganti.
                                    @endif
                                </p>
                                @error('hero_image')
                                    <p class="ak-error">{{ $message }}</p>
                                @enderror
                                @if ($home->hero_image_url)
                                    <label
                                        class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-red-600">
                                        <input type="checkbox" name="remove_hero_image" value="1"
                                            class="h-3.5 w-3.5 rounded border-gray-300 text-red-600 focus:ring-red-500">
                                        Hapus foto latar saat ini
                                    </label>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="eyebrow" class="ak-label">Teks Atas (Eyebrow)</label>
                        <input type="text" id="eyebrow" name="eyebrow"
                            value="{{ old('eyebrow', $home->eyebrow) }}"
                            class="ak-input @error('eyebrow') ak-input-error @enderror"
                            placeholder="Pemerintah Kabupaten Lombok Timur">
                        @error('eyebrow')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="title" class="ak-label">Judul Utama <span class="text-red-500">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $home->title) }}"
                            class="ak-input @error('title') ak-input-error @enderror" placeholder="Desa Kilang" required>
                        @error('title')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="subtitle" class="ak-label">Deskripsi / Subjudul</label>
                        <textarea id="subtitle" name="subtitle" rows="3"
                            class="ak-input @error('subtitle') ak-input-error @enderror"
                            placeholder="Ringkasan singkat desa...">{{ old('subtitle', $home->subtitle) }}</textarea>
                        @error('subtitle')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="primary_button_label" class="ak-label">Tombol 1 — Label</label>
                        <input type="text" id="primary_button_label" name="primary_button_label"
                            value="{{ old('primary_button_label', $home->primary_button_label) }}" class="ak-input"
                            placeholder="Masuk ke Dashboard">
                        @error('primary_button_label')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="primary_button_url" class="ak-label">Tombol 1 — URL</label>
                        <input type="text" id="primary_button_url" name="primary_button_url"
                            value="{{ old('primary_button_url', $home->primary_button_url) }}" class="ak-input"
                            placeholder="/login">
                        @error('primary_button_url')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="secondary_button_label" class="ak-label">Tombol 2 — Label</label>
                        <input type="text" id="secondary_button_label" name="secondary_button_label"
                            value="{{ old('secondary_button_label', $home->secondary_button_label) }}" class="ak-input"
                            placeholder="Jelajahi Rute Desa">
                        @error('secondary_button_label')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="secondary_button_url" class="ak-label">Tombol 2 — URL</label>
                        <input type="text" id="secondary_button_url" name="secondary_button_url"
                            value="{{ old('secondary_button_url', $home->secondary_button_url) }}" class="ak-input"
                            placeholder="#rute">
                        @error('secondary_button_url')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="ak-card mt-5">
            <div class="ak-card-head">
                <h2 class="ak-card-title">Kartu Statistik</h2>
                <span class="ak-badge ak-badge-neutral">3 kartu</span>
            </div>
            <div class="ak-card-body">
                <p class="mb-4 text-xs text-gray-500">
                    Kosongkan kolom <strong>Nilai</strong> agar dihitung otomatis: kartu 1 = jumlah dusun,
                    kartu 2 = luas wilayah, kartu 3 = jumlah kartu rute.
                </p>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    @foreach (['one' => 'Kartu 1', 'two' => 'Kartu 2', 'three' => 'Kartu 3'] as $key => $heading)
                        @php $labelField = "stat_{$key}_label"; $valueField = "stat_{$key}_value"; @endphp
                        <div class="rounded-xl border border-gray-100 p-4">
                            <p class="mb-3 text-xs font-bold uppercase tracking-wider text-gray-400">{{ $heading }}</p>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div>
                                    <label for="{{ $labelField }}" class="ak-label">Label</label>
                                    <input type="text" id="{{ $labelField }}" name="{{ $labelField }}"
                                        value="{{ old($labelField, $home->{$labelField}) }}" class="ak-input"
                                        placeholder="Dusun">
                                </div>
                                <div>
                                    <label for="{{ $valueField }}" class="ak-label">Nilai
                                        <span class="font-normal text-gray-400">(opsional)</span></label>
                                    <input type="text" id="{{ $valueField }}" name="{{ $valueField }}"
                                        value="{{ old($valueField, $home->{$valueField}) }}" class="ak-input"
                                        placeholder="Otomatis">
                                </div>
                            </div>
                            @error($labelField)
                                <p class="ak-error">{{ $message }}</p>
                            @enderror
                            @error($valueField)
                                <p class="ak-error">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-3">
            <button type="submit" class="ak-btn ak-btn-primary">
                <i class="fas fa-save"></i> Simpan Konten Beranda
            </button>
            <a href="/" target="_blank" rel="noopener" class="ak-btn ak-btn-secondary">Pratinjau Beranda</a>
        </div>
    </form>

    <div class="ak-card mt-8 overflow-hidden">
        <div class="ak-card-head">
            <div>
                <h2 class="ak-card-title">Kartu Rute Layanan</h2>
                <p class="mt-1 text-xs text-gray-500">Kartu bernomor pada bagian "Rute Layanan Desa" di beranda.</p>
            </div>
            <a href="/admin/beranda/rute/create" class="ak-btn ak-btn-primary">
                <i class="fas fa-plus"></i> Tambah Kartu
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-20 text-center">Urutan</th>
                        <th class="ak-th">Judul</th>
                        <th class="ak-th">Etape / Tag</th>
                        <th class="ak-th">URL Tujuan</th>
                        <th class="ak-th text-center">Status</th>
                        <th class="ak-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stops as $stop)
                        <tr class="ak-row">
                            <td class="ak-td text-center">{{ $stop->sort_order }}</td>
                            <td class="ak-td font-semibold text-gray-900">
                                <span class="inline-flex items-center gap-2">
                                    <i class="fas {{ $stop->icon_class }} text-xs text-gray-400"></i>
                                    {{ $stop->title }}
                                </span>
                            </td>
                            <td class="ak-td">{{ $stop->tag ?: '-' }}</td>
                            <td class="ak-td">
                                <span class="font-mono text-xs text-gray-600">{{ $stop->href }}</span>
                            </td>
                            <td class="ak-td text-center">
                                @if ($stop->is_active)
                                    <span class="ak-badge ak-badge-success">Aktif</span>
                                @else
                                    <span class="ak-badge ak-badge-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td class="ak-td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="/admin/beranda/rute/{{ $stop->id }}/edit" title="Ubah"
                                        class="ak-icon-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                    <form action="/admin/beranda/rute/{{ $stop->id }}" method="POST"
                                        data-confirm="Yakin ingin menghapus kartu rute ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                            class="ak-icon-btn hover:bg-red-50 hover:text-red-600">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="ak-empty">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-route text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada kartu rute</p>
                                <p class="mt-1 text-xs text-gray-400">Klik <strong>Tambah Kartu</strong> untuk membuat kartu pertama.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
