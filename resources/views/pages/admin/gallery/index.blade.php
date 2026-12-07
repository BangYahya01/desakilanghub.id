@extends('layouts.app')

@section('title', 'Galeri Desa')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Galeri Desa</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola foto kegiatan yang tampil pada halaman publik.</p>
        </div>
        <a href="/admin/gallery/create" class="ak-btn ak-btn-primary">
            <i class="fas fa-plus"></i> Tambah Foto
        </a>
    </div>

    <div class="ak-card overflow-hidden">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Daftar Foto</h2>
            <span class="ak-badge ak-badge-neutral">{{ $galleries->count() }} foto</span>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-16 text-center">No</th>
                        <th class="ak-th">Foto</th>
                        <th class="ak-th">Judul</th>
                        <th class="ak-th">Deskripsi</th>
                        <th class="ak-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galleries as $index => $gallery)
                        <tr class="ak-row">
                            <td class="ak-td text-center">{{ $index + 1 }}</td>
                            <td class="ak-td">
                                <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title ?? 'Foto galeri' }}"
                                    class="h-14 w-20 rounded-lg border border-gray-100 object-cover">
                            </td>
                            <td class="ak-td font-semibold text-gray-900">{{ $gallery->title ?: '-' }}</td>
                            <td class="ak-td max-w-xs">
                                <span class="line-clamp-2">{{ Str::limit($gallery->description, 80) ?: '-' }}</span>
                            </td>
                            <td class="ak-td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="/admin/gallery/{{ $gallery->id }}/edit" title="Ubah"
                                        class="ak-icon-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                    <form action="/admin/gallery/{{ $gallery->id }}" method="POST"
                                        data-confirm="Yakin ingin menghapus foto ini?">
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
                            <td colspan="5" class="ak-empty">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-images text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada foto galeri</p>
                                <p class="mt-1 text-xs text-gray-400">Klik <strong>Tambah Foto</strong> untuk mengunggah foto.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
