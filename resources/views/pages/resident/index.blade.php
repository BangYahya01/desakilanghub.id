@extends('layouts.app')

@section('title', 'Data Penduduk')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Data Penduduk</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola data kependudukan desa secara terpusat dan rapi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="/resident/print?q={{ $filters['q'] ?? '' }}&gender={{ $filters['gender'] ?? '' }}&status={{ $filters['status'] ?? '' }}"
                target="_blank" class="ak-btn ak-btn-secondary">
                <i class="fas fa-file-pdf text-red-500"></i> Cetak PDF
            </a>
            <button type="button" data-modal-open="importModal" class="ak-btn ak-btn-secondary">
                <i class="fas fa-file-import text-emerald-600"></i> Import Excel
            </button>
            <a href="/resident/create" class="ak-btn ak-btn-primary">
                <i class="fas fa-plus"></i> Tambah Penduduk
            </a>
        </div>
    </div>

    <form action="/resident" method="GET" class="mb-6">
        <div class="grid grid-cols-1 gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm md:grid-cols-12 lg:items-center">
            <div class="relative md:col-span-5">
                <i class="fas fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <input type="text" id="q" name="q" value="{{ $filters['q'] ?? '' }}"
                    placeholder="Cari nama, NIK, alamat, telepon..."
                    class="w-full rounded-xl border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-4 text-sm text-gray-700 placeholder-gray-400 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
            </div>
            <div class="relative md:col-span-2">
                <i class="fas fa-venus-mars absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <select id="gender" name="gender"
                    class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-8 text-sm text-gray-700 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    <option value="">Semua Gender</option>
                    <option value="male" {{ ($filters['gender'] ?? '') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="female" {{ ($filters['gender'] ?? '') == 'female' ? 'selected' : '' }}>Perempuan</option>
                </select>
                <i class="fas fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
            </div>
            <div class="relative md:col-span-2">
                <i class="fas fa-user-check absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <select id="status" name="status"
                    class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-8 text-sm text-gray-700 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    <option value="">Semua Status</option>
                    <option value="active" {{ ($filters['status'] ?? '') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="moved" {{ ($filters['status'] ?? '') == 'moved' ? 'selected' : '' }}>Pindah</option>
                    <option value="deceased" {{ ($filters['status'] ?? '') == 'deceased' ? 'selected' : '' }}>Almarhum</option>
                </select>
                <i class="fas fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
            </div>
            <div class="flex flex-wrap gap-2 md:col-span-3 md:justify-end">
                <button type="submit" class="ak-btn ak-btn-warning">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="/resident" class="ak-btn ak-btn-secondary">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            </div>
        </div>
    </form>

    <div class="ak-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="ak-table min-w-[1100px]">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-14 text-center">No</th>
                        <th class="ak-th">NIK</th>
                        <th class="ak-th">Nama</th>
                        <th class="ak-th">Jenis Kelamin</th>
                        <th class="ak-th">Tempat &amp; Tanggal Lahir</th>
                        <th class="ak-th">Alamat</th>
                        <th class="ak-th">Agama</th>
                        <th class="ak-th">Status Kawin</th>
                        <th class="ak-th">Pekerjaan</th>
                        <th class="ak-th">Telepon</th>
                        <th class="ak-th">Status</th>
                        <th class="ak-th text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($resident as $item)
                        <tr class="ak-row whitespace-nowrap">
                            <td class="ak-td text-center text-gray-500">{{ $loop->iteration }}</td>
                            <td class="ak-td font-mono text-[13px] tracking-wide">{{ $item->nik }}</td>
                            <td class="ak-td font-semibold text-gray-900">{{ $item->name }}</td>
                            <td class="ak-td">
                                @if ($item->gender === 'male')
                                    <span class="ak-badge ak-badge-success">
                                        <i class="fas fa-mars text-[10px]"></i>{{ $item->gender_label }}
                                    </span>
                                @else
                                    <span class="ak-badge ak-badge-neutral">
                                        <i class="fas fa-venus text-[10px]"></i>{{ $item->gender_label }}
                                    </span>
                                @endif
                            </td>
                            <td class="ak-td">{{ $item->birth_place }}, {{ $item->birth_date }}</td>
                            <td class="ak-td max-w-[220px] truncate" title="{{ $item->address }}">{{ $item->address }}</td>
                            <td class="ak-td">{{ $item->religion ?? '-' }}</td>
                            <td class="ak-td">{{ $item->marital_status_label }}</td>
                            <td class="ak-td">{{ $item->occupation ?? '-' }}</td>
                            <td class="ak-td">{{ $item->phone ?? '-' }}</td>
                            <td class="ak-td">
                                @php
                                    $statusTone = match ($item->status) {
                                        'active' => 'ak-badge-success',
                                        'moved' => 'ak-badge-warning',
                                        default => 'ak-badge-neutral',
                                    };
                                @endphp
                                <span class="ak-badge {{ $statusTone }}">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>
                                    {{ $item->status_label }}
                                </span>
                            </td>
                            <td class="ak-td">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="/resident/{{ $item->id }}/edit" title="Ubah" class="ak-icon-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                    <form action="/resident/{{ $item->id }}" method="POST"
                                        data-confirm="Hapus data penduduk ini? Tindakan ini tidak dapat dibatalkan.">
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
                            <td colspan="12" class="ak-empty">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-users text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada data penduduk</p>
                                <p class="mt-1 text-xs text-gray-400">Tambahkan penduduk baru atau gunakan import Excel.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="importModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog"
        aria-modal="true" aria-labelledby="importModalLabel">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" data-modal-close></div>

        <div class="relative w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 bg-gray-50 px-6 py-4">
                <h2 id="importModalLabel" class="text-base font-bold text-gray-900">Import Data Excel</h2>
                <button type="button" class="ak-icon-btn" data-modal-close aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="/resident/import" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <input type="file" name="file" id="fileInput"
                    accept=".xlsx,.xls,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                    class="hidden" required>
                <label for="fileInput"
                    class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50/50 px-6 py-10 text-center transition-colors hover:border-emerald-400 hover:bg-emerald-50/50">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <i class="fas fa-file-upload text-lg"></i>
                    </span>
                    <span class="text-sm font-semibold text-gray-700" id="fileLabel">Klik untuk memilih file</span>
                    <span class="text-xs text-gray-400">Format: .xlsx, .xls, atau .csv</span>
                </label>

                <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <a href="/resident/import/sample"
                        class="inline-flex items-center gap-2 text-sm font-medium text-emerald-600 hover:text-emerald-700">
                        <i class="fas fa-download text-xs"></i> Unduh template contoh
                    </a>
                    <div class="flex items-center gap-3">
                        <button type="button" data-modal-close class="ak-btn ak-btn-secondary">Batal</button>
                        <button type="submit" class="ak-btn ak-btn-primary">
                            <i class="fas fa-upload"></i> Impor Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var modal = document.getElementById('importModal');
            var input = document.getElementById('fileInput');
            var label = document.getElementById('fileLabel');

            function openModal() {
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }

            function closeModal() {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }

            document.querySelectorAll('[data-modal-open="importModal"]').forEach(function (button) {
                button.addEventListener('click', openModal);
            });

            if (modal) {
                modal.querySelectorAll('[data-modal-close]').forEach(function (button) {
                    button.addEventListener('click', closeModal);
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeModal();
            });

            if (input && label) {
                input.addEventListener('change', function () {
                    label.textContent = this.files && this.files[0] ? this.files[0].name : 'Klik untuk memilih file';
                });
            }
        })();
    </script>
@endpush
