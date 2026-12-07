@extends('layouts.app')

@section('title', 'Berita Terkini')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Berita Terkini</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola berita dan pengumuman desa yang tampil di portal publik.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="/admin/news/create" class="ak-btn ak-btn-primary">
                <i class="fas fa-plus"></i> Buat Berita
            </a>
            <a href="/berita" target="_blank" rel="noopener" class="ak-btn ak-btn-secondary">
                <i class="fas fa-arrow-up-right-from-square"></i> Halaman Publik
            </a>
        </div>
    </div>

    <div class="ak-card overflow-hidden">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Daftar Berita</h2>
            <span class="ak-badge ak-badge-neutral">{{ $items->total() }} berita</span>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th">Judul</th>
                        <th class="ak-th">Ringkasan</th>
                        <th class="ak-th">Status</th>
                        <th class="ak-th">Dibuat</th>
                        <th class="ak-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="ak-row">
                            <td class="ak-td">
                                <a href="/berita/{{ $item->id }}" target="_blank" rel="noopener"
                                    class="font-semibold text-gray-900 hover:text-emerald-700">
                                    {{ $item->title }}
                                </a>
                            </td>
                            <td class="ak-td max-w-sm">
                                <span class="line-clamp-2 text-gray-500">{{ $item->summary ?: '-' }}</span>
                            </td>
                            <td class="ak-td">
                                @if ($item->published)
                                    <span class="ak-badge ak-badge-success">Dipublikasikan</span>
                                @else
                                    <span class="ak-badge ak-badge-neutral">Draft</span>
                                @endif
                            </td>
                            <td class="ak-td whitespace-nowrap text-xs text-gray-500">
                                {{ $item->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="ak-td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="/admin/news/{{ $item->id }}/edit" class="ak-btn ak-btn-secondary ak-btn-sm">
                                        <i class="fas fa-pen"></i> Edit
                                    </a>
                                    <form action="/admin/news/{{ $item->id }}" method="POST"
                                        data-confirm="Yakin ingin menghapus berita ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="ak-btn ak-btn-sm bg-red-50 text-red-600 hover:bg-red-100">
                                            <i class="fas fa-trash"></i> Hapus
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
                                    <i class="fas fa-newspaper text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada berita</p>
                                <p class="mt-1 text-xs text-gray-400">Klik <strong>Buat Berita</strong> untuk menulis berita baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="border-t border-gray-100 px-5 py-4 sm:px-6">
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
