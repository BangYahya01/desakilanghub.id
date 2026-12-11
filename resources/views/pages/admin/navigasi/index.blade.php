@extends('layouts.app')

@section('title', 'Navigasi Publik')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Navigasi Publik</h1>
            <p class="mt-1 text-sm text-gray-500">Atur menu yang tampil pada header halaman publik. Perubahan langsung terlihat di situs.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="/" target="_blank" rel="noopener" class="ak-btn ak-btn-secondary">
                <i class="fas fa-arrow-up-right-from-square"></i> Halaman Publik
            </a>
            <a href="/admin/navigasi/create" class="ak-btn ak-btn-primary">
                <i class="fas fa-plus"></i> Tambah Menu
            </a>
        </div>
    </div>

    <div class="ak-card overflow-hidden">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Daftar Menu Navigasi</h2>
            <span class="ak-badge ak-badge-neutral">{{ $items->count() }} menu</span>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-20 text-center">Urutan</th>
                        <th class="ak-th">Label</th>
                        <th class="ak-th">URL Tujuan</th>
                        <th class="ak-th text-center">Status</th>
                        <th class="ak-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="ak-row">
                            <td class="ak-td text-center">{{ $item->sort_order }}</td>
                            <td class="ak-td font-semibold text-gray-900">{{ $item->label }}</td>
                            <td class="ak-td">
                                <span class="font-mono text-xs text-gray-600">{{ $item->url }}</span>
                                @if ($item->open_in_new_tab)
                                    <span class="ak-badge ak-badge-neutral ml-2">tab baru</span>
                                @endif
                            </td>
                            <td class="ak-td text-center">
                                @if ($item->is_active)
                                    <span class="ak-badge ak-badge-success">Aktif</span>
                                @else
                                    <span class="ak-badge ak-badge-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td class="ak-td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="/admin/navigasi/{{ $item->id }}/edit" title="Ubah"
                                        class="ak-icon-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                    <form action="/admin/navigasi/{{ $item->id }}" method="POST"
                                        data-confirm="Yakin ingin menghapus menu ini dari navigasi publik?">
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
                                    <i class="fas fa-bars-staggered text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada menu navigasi</p>
                                <p class="mt-1 text-xs text-gray-400">Klik <strong>Tambah Menu</strong> untuk membuat menu pertama.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-gray-100 px-5 py-4 text-xs text-gray-500 sm:px-6">
            <i class="fas fa-circle-info mr-1 text-gray-400"></i>
            Menu berstatus <strong>Aktif</strong> ditampilkan sesuai urutan pada header publik. Gunakan tautan
            internal seperti <code class="rounded bg-gray-50 px-1 py-0.5">/profil-desa</code>, anchor
            <code class="rounded bg-gray-50 px-1 py-0.5">#layanan</code>, atau alamat lengkap
            <code class="rounded bg-gray-50 px-1 py-0.5">https://...</code>.
        </div>
    </div>
@endsection
