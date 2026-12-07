@extends('layouts.app')

@section('title', 'Hasil Pencarian')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Hasil Pencarian</h1>
            <p class="mt-1 text-sm text-gray-500">
                Menampilkan hasil untuk <span class="font-semibold text-gray-800">"{{ $query }}"</span>.
            </p>
        </div>
        <a href="javascript:history.back()" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="/search" method="GET" class="mb-6">
        <div class="flex flex-col gap-2 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm sm:flex-row">
            <div class="relative flex-1">
                <i class="fas fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <input type="text" name="q" value="{{ $query }}" required
                    placeholder="Cari data, aduan, berita..."
                    class="w-full rounded-xl border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-4 text-sm text-gray-700 placeholder-gray-400 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
            </div>
            <button type="submit" class="ak-btn ak-btn-primary">
                <i class="fas fa-search"></i> Cari
            </button>
        </div>
    </form>

    @if ($isAdmin)
        <div class="ak-card mb-6 overflow-hidden">
            <div class="ak-card-head">
                <h2 class="ak-card-title inline-flex items-center gap-2">
                    <i class="fas fa-scroll text-emerald-600"></i> Aduan
                </h2>
                <span class="ak-badge ak-badge-neutral">{{ $complaints->count() }} hasil</span>
            </div>

            @if ($complaints->count() > 0)
                <div class="overflow-x-auto">
                    <table class="ak-table">
                        <thead class="ak-table-head">
                            <tr>
                                <th class="ak-th w-14 text-center">No</th>
                                <th class="ak-th">Nama Warga</th>
                                <th class="ak-th">Judul</th>
                                <th class="ak-th">Isi Aduan</th>
                                <th class="ak-th">Status</th>
                                <th class="ak-th">Tanggal</th>
                                <th class="ak-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($complaints as $item)
                                @php
                                    $tone = match ($item->status) {
                                        'new' => 'ak-badge-warning',
                                        'processing' => 'ak-badge-neutral',
                                        default => 'ak-badge-success',
                                    };
                                @endphp
                                <tr class="ak-row">
                                    <td class="ak-td text-center text-gray-500">{{ $loop->iteration }}</td>
                                    <td class="ak-td font-semibold text-gray-900">{{ $item->resident->name ?? 'Tidak Diketahui' }}</td>
                                    <td class="ak-td">{{ $item->title }}</td>
                                    <td class="ak-td max-w-xs">
                                        <span class="line-clamp-2 text-gray-500">{{ Str::limit($item->content, 100) }}</span>
                                    </td>
                                    <td class="ak-td"><span class="ak-badge {{ $tone }}">{{ $item->status_label }}</span></td>
                                    <td class="ak-td whitespace-nowrap text-gray-500">{{ $item->report_date_label }}</td>
                                    <td class="ak-td text-right">
                                        <a href="/admin/complaint/{{ $item->id }}" class="ak-btn ak-btn-secondary ak-btn-sm">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="ak-empty">
                    <i class="fas fa-inbox mb-3 text-3xl text-gray-200"></i>
                    <p>Tidak ada aduan yang ditemukan untuk "{{ $query }}".</p>
                </div>
            @endif
        </div>

        <div class="ak-card overflow-hidden">
            <div class="ak-card-head">
                <h2 class="ak-card-title inline-flex items-center gap-2">
                    <i class="fas fa-users text-emerald-600"></i> Penduduk
                </h2>
                <span class="ak-badge ak-badge-neutral">{{ $residents->count() }} hasil</span>
            </div>

            @if ($residents->count() > 0)
                <div class="overflow-x-auto">
                    <table class="ak-table">
                        <thead class="ak-table-head">
                            <tr>
                                <th class="ak-th w-14 text-center">No</th>
                                <th class="ak-th">NIK</th>
                                <th class="ak-th">Nama</th>
                                <th class="ak-th">Alamat</th>
                                <th class="ak-th">Jenis Kelamin</th>
                                <th class="ak-th">Status</th>
                                <th class="ak-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($residents as $item)
                                <tr class="ak-row">
                                    <td class="ak-td text-center text-gray-500">{{ $loop->iteration }}</td>
                                    <td class="ak-td font-mono text-[13px]">{{ $item->nik }}</td>
                                    <td class="ak-td font-semibold text-gray-900">{{ $item->name }}</td>
                                    <td class="ak-td max-w-xs">
                                        <span class="line-clamp-2 text-gray-500">{{ Str::limit($item->address, 100) }}</span>
                                    </td>
                                    <td class="ak-td">{{ $item->gender_label }}</td>
                                    <td class="ak-td">
                                        @php
                                            $tone = match ($item->status) {
                                                'active' => 'ak-badge-success',
                                                'moved' => 'ak-badge-warning',
                                                default => 'ak-badge-neutral',
                                            };
                                        @endphp
                                        <span class="ak-badge {{ $tone }}">{{ $item->status_label }}</span>
                                    </td>
                                    <td class="ak-td text-right">
                                        <a href="/resident/{{ $item->id }}/edit" class="ak-btn ak-btn-secondary ak-btn-sm">
                                            <i class="fas fa-pen"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="ak-empty">
                    <i class="fas fa-inbox mb-3 text-3xl text-gray-200"></i>
                    <p>Tidak ada penduduk yang ditemukan untuk "{{ $query }}".</p>
                </div>
            @endif
        </div>
    @else
        <div class="ak-card overflow-hidden">
            <div class="ak-card-head">
                <h2 class="ak-card-title inline-flex items-center gap-2">
                    <i class="fas fa-scroll text-emerald-600"></i> Aduan Saya
                </h2>
                <span class="ak-badge ak-badge-neutral">{{ $complaints->count() }} hasil</span>
            </div>

            @if ($complaints->count() > 0)
                <div class="overflow-x-auto">
                    <table class="ak-table">
                        <thead class="ak-table-head">
                            <tr>
                                <th class="ak-th w-14 text-center">No</th>
                                <th class="ak-th">Judul</th>
                                <th class="ak-th">Isi Aduan</th>
                                <th class="ak-th">Status</th>
                                <th class="ak-th">Tanggal</th>
                                <th class="ak-th text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($complaints as $item)
                                @php
                                    $tone = match ($item->status) {
                                        'new' => 'ak-badge-warning',
                                        'processing' => 'ak-badge-neutral',
                                        default => 'ak-badge-success',
                                    };
                                @endphp
                                <tr class="ak-row">
                                    <td class="ak-td text-center text-gray-500">{{ $loop->iteration }}</td>
                                    <td class="ak-td font-semibold text-gray-900">{{ $item->title }}</td>
                                    <td class="ak-td max-w-xs">
                                        <span class="line-clamp-2 text-gray-500">{{ Str::limit($item->content, 100) }}</span>
                                    </td>
                                    <td class="ak-td"><span class="ak-badge {{ $tone }}">{{ $item->status_label }}</span></td>
                                    <td class="ak-td whitespace-nowrap text-gray-500">{{ $item->report_date_label }}</td>
                                    <td class="ak-td">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if ($item->status != 'completed')
                                                <a href="/complaint/{{ $item->id }}/edit" title="Edit"
                                                    class="ak-icon-btn">
                                                    <i class="fas fa-pen text-xs"></i>
                                                </a>
                                            @endif
                                            <a href="/complaint/{{ $item->id }}" title="Lihat"
                                                class="ak-icon-btn">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="ak-empty">
                    <i class="fas fa-inbox mb-3 text-3xl text-gray-200"></i>
                    <p>Tidak ada aduan yang ditemukan untuk "{{ $query }}".</p>
                </div>
            @endif
        </div>
    @endif
@endsection
