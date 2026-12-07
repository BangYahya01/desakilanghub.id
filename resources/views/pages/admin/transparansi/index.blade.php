@extends('layouts.app')

@section('title', 'Transparansi Desa')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Transparansi Desa / PPID</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola dokumen publik yang tampil di halaman <span class="font-medium text-gray-700">/transparansi</span>.</p>
        </div>
        <a href="/admin/transparansi/create" class="ak-btn ak-btn-primary">
            <i class="fas fa-plus"></i> Tambah Dokumen
        </a>
    </div>

    <div class="ak-card overflow-hidden">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Daftar Dokumen Publik</h2>
            <a href="/transparansi" target="_blank" rel="noopener" class="ak-btn ak-btn-secondary ak-btn-sm">
                <i class="fas fa-arrow-up-right-from-square"></i> Halaman Publik
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-16 text-center">No</th>
                        <th class="ak-th">Judul</th>
                        <th class="ak-th">Kategori</th>
                        <th class="ak-th">Tahun</th>
                        <th class="ak-th">Berkas</th>
                        <th class="ak-th">Status</th>
                        <th class="ak-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documents as $index => $document)
                        <tr class="ak-row">
                            <td class="ak-td text-center">{{ $index + 1 }}</td>
                            <td class="ak-td">
                                <p class="font-semibold text-gray-900">{{ $document->title }}</p>
                                @if ($document->description)
                                    <p class="mt-0.5 max-w-sm text-xs text-gray-400">{{ Str::limit($document->description, 80) }}</p>
                                @endif
                            </td>
                            <td class="ak-td">
                                <span class="ak-badge ak-badge-neutral">{{ $document->category_label }}</span>
                            </td>
                            <td class="ak-td">{{ $document->year ?: '-' }}</td>
                            <td class="ak-td">
                                @if ($document->file_path)
                                    <a href="{{ asset($document->file_path) }}" target="_blank" rel="noopener"
                                        class="ak-btn ak-btn-secondary ak-btn-sm">
                                        <i class="fas fa-download"></i> Unduh
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">Belum ada</span>
                                @endif
                            </td>
                            <td class="ak-td">
                                @if ($document->published)
                                    <span class="ak-badge ak-badge-success">Tampil</span>
                                @else
                                    <span class="ak-badge ak-badge-neutral">Draft</span>
                                @endif
                            </td>
                            <td class="ak-td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="/admin/transparansi/{{ $document->id }}/edit" title="Ubah"
                                        class="ak-icon-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                    <form action="/admin/transparansi/{{ $document->id }}" method="POST"
                                        data-confirm="Yakin ingin menghapus dokumen ini?">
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
                            <td colspan="7" class="ak-empty">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-folder-open text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada dokumen publik</p>
                                <p class="mt-1 text-xs text-gray-400">Klik <strong>Tambah Dokumen</strong> untuk mengunggah dokumen.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
