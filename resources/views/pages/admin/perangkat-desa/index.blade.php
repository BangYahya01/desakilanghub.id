@extends('layouts.app')

@section('title', 'Perangkat Desa')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Perangkat Desa</h1>
            <p class="mt-1 text-sm text-gray-500">Data ini tampil pada halaman publik <span class="font-medium text-gray-700">/pemerintah-desa</span>.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="/pemerintah-desa" target="_blank" rel="noopener" class="ak-btn ak-btn-secondary">
                <i class="fas fa-arrow-up-right-from-square"></i> Halaman Publik
            </a>
            <a href="/admin/perangkat-desa/create" class="ak-btn ak-btn-primary">
                <i class="fas fa-plus"></i> Tambah Perangkat
            </a>
        </div>
    </div>

    <div class="ak-card overflow-hidden">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Daftar Perangkat Desa</h2>
            <span class="ak-badge ak-badge-neutral">{{ $officials->count() }} orang</span>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-20 text-center">Urutan</th>
                        <th class="ak-th">Nama</th>
                        <th class="ak-th">Jabatan</th>
                        <th class="ak-th">Kategori</th>
                        <th class="ak-th">Periode</th>
                        <th class="ak-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($officials as $official)
                        <tr class="ak-row">
                            <td class="ak-td text-center">{{ $official->sort_order }}</td>
                            <td class="ak-td font-semibold text-gray-900">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-100 text-xs font-bold text-gray-500">
                                        @if ($official->photo_url)
                                            <img src="{{ $official->photo_url }}" alt="Foto {{ $official->name }}"
                                                class="h-full w-full object-cover">
                                        @else
                                            {{ $official->initials }}
                                        @endif
                                    </span>
                                    <span>{{ filled($official->name) ? $official->name : '—' }}</span>
                                </div>
                            </td>
                            <td class="ak-td">{{ $official->position }}</td>
                            <td class="ak-td">
                                <span class="ak-badge ak-badge-neutral">{{ $official->category_label }}</span>
                            </td>
                            <td class="ak-td">{{ $official->period ?: '-' }}</td>
                            <td class="ak-td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="/admin/perangkat-desa/{{ $official->id }}/edit" title="Ubah"
                                        class="ak-icon-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                    <form action="/admin/perangkat-desa/{{ $official->id }}" method="POST"
                                        data-confirm="Yakin ingin menghapus data perangkat ini?">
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
                                    <i class="fas fa-user-tie text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada data perangkat desa</p>
                                <p class="mt-1 text-xs text-gray-400">Klik <strong>Tambah Perangkat</strong> untuk menambahkan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
