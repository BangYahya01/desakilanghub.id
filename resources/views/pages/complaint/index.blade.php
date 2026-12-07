@extends('layouts.app')

@section('title', 'Aduan Saya')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Aduan Saya</h1>
            <p class="mt-1 text-sm text-gray-500">Pantau status dan percakapan aduan yang Anda kirimkan.</p>
        </div>
        <a href="/complaint/create" class="ak-btn ak-btn-primary">
            <i class="fas fa-plus"></i> Buat Aduan
        </a>
    </div>

    <div class="ak-card overflow-hidden">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Daftar Aduan</h2>
            <span class="ak-badge ak-badge-neutral">{{ $complaints->count() }} aduan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table min-w-[1000px]">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-14 text-center">No</th>
                        <th class="ak-th">Judul</th>
                        <th class="ak-th">Isi Aduan</th>
                        <th class="ak-th">Status</th>
                        <th class="ak-th">Foto Bukti</th>
                        <th class="ak-th">Tanggal Laporan</th>
                        <th class="ak-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($complaints as $item)
                        <tr class="ak-row">
                            <td class="ak-td text-center text-gray-500">{{ $loop->iteration }}</td>
                            <td class="ak-td font-semibold text-gray-900">{{ $item->title }}</td>
                            <td class="ak-td max-w-sm">
                                <span class="line-clamp-2 text-gray-500">{{ $item->content }}</span>
                            </td>
                            <td class="ak-td">
                                @php
                                    $tone = match ($item->status) {
                                        'new' => 'ak-badge-warning',
                                        'processing' => 'ak-badge-neutral',
                                        default => 'ak-badge-success',
                                    };
                                @endphp
                                <span class="ak-badge {{ $tone }}">{{ $item->status_label }}</span>
                            </td>
                            <td class="ak-td">
                                @if ($item->photo_prof)
                                    <img src="{{ asset('storage/' . $item->photo_prof) }}" alt="Foto bukti"
                                        class="h-14 w-20 rounded-lg border border-gray-100 object-cover">
                                @else
                                    <span class="text-xs text-gray-400">Tidak ada</span>
                                @endif
                            </td>
                            <td class="ak-td whitespace-nowrap text-gray-500">{{ $item->report_date_label }}</td>
                            <td class="ak-td">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="/complaint/{{ $item->id }}" title="Detail & pesan"
                                        class="ak-icon-btn">
                                        <i class="fas fa-comments text-xs"></i>
                                    </a>

                                    @if ($item->status != 'completed')
                                        <a href="/complaint/{{ $item->id }}/edit" title="Edit aduan"
                                            class="ak-icon-btn">
                                            <i class="fas fa-pen text-xs"></i>
                                        </a>
                                    @endif

                                    @if ($item->status == 'completed')
                                        <form action="/complaint/{{ $item->id }}" method="POST"
                                            data-confirm="Aduan yang sudah diselesaikan akan dihapus permanen.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus aduan"
                                                class="ak-icon-btn hover:bg-red-50 hover:text-red-600">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="max-w-[7rem] text-right text-[10px] leading-tight text-gray-400">
                                            Hapus hanya untuk aduan selesai
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ak-empty">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-scroll text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada aduan</p>
                                <p class="mt-1 text-xs text-gray-400">Klik <strong>Buat Aduan</strong> untuk menyampaikan keluhan atau aspirasi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
