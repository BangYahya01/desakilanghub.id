@extends('layouts.app')

@section('title', 'Aduan Warga')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Aduan Warga</h1>
            <p class="mt-1 text-sm text-gray-500">Pantau, tanggapi, dan perbarui status aduan yang masuk.</p>
        </div>
        <span class="ak-badge ak-badge-neutral w-fit">{{ $complaints->total() }} aduan</span>
    </div>

    <div class="ak-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="ak-table min-w-[1200px]">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-14 text-center">No</th>
                        <th class="ak-th">Nama Warga</th>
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
                        @php
                            $tone = match ($item->status) {
                                'new' => 'ak-badge-warning',
                                'processing' => 'ak-badge-neutral',
                                default => 'ak-badge-success',
                            };
                            $photoUrl = $item->photo_prof ? asset('storage/' . $item->photo_prof) : null;
                        @endphp
                        <tr class="ak-row">
                            <td class="ak-td text-center text-gray-500">
                                {{ $loop->iteration + ($complaints->currentPage() - 1) * $complaints->perPage() }}
                            </td>
                            <td class="ak-td font-semibold text-gray-900">{{ $item->resident->name ?? 'Tidak Diketahui' }}</td>
                            <td class="ak-td">{{ $item->title }}</td>
                            <td class="ak-td max-w-xs">
                                <span class="line-clamp-2 text-gray-500">{{ Str::limit($item->content, 100) }}</span>
                            </td>
                            <td class="ak-td">
                                <span class="ak-badge {{ $tone }}">{{ $item->status_label }}</span>
                            </td>
                            <td class="ak-td">
                                @if ($photoUrl)
                                    <button type="button" data-modal-open="imageModal" data-image-src="{{ $photoUrl }}"
                                        class="block overflow-hidden rounded-lg border border-gray-100">
                                        <img src="{{ $photoUrl }}" alt="Foto bukti"
                                            class="h-14 w-20 object-cover transition-transform hover:scale-105">
                                    </button>
                                @else
                                    <span class="text-xs text-gray-400">Tidak ada</span>
                                @endif
                            </td>
                            <td class="ak-td whitespace-nowrap text-gray-500">{{ $item->report_date_label }}</td>
                            <td class="ak-td">
                                <div class="flex flex-col items-stretch gap-2">
                                    <a href="/admin/complaint/{{ $item->id }}" class="ak-btn ak-btn-secondary ak-btn-sm">
                                        <i class="fas fa-comments"></i> Detail &amp; Pesan
                                    </a>

                                    <form action="/admin/complaint/{{ $item->id }}/status" method="POST">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()"
                                            class="ak-input px-2.5! py-1.5! text-xs">
                                            <option value="new" {{ $item->status == 'new' ? 'selected' : '' }}>Baru</option>
                                            <option value="processing" {{ $item->status == 'processing' ? 'selected' : '' }}>Sedang Diproses</option>
                                            <option value="completed" {{ $item->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                    </form>

                                    @if ($item->status == 'completed')
                                        <form action="/admin/complaint/{{ $item->id }}" method="POST"
                                            data-confirm="Aduan yang sudah diselesaikan akan dihapus permanen.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="ak-btn ak-btn-sm w-full bg-red-50 text-red-600 hover:bg-red-100">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="ak-empty">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-scroll text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada aduan masuk</p>
                                <p class="mt-1 text-xs text-gray-400">Aduan dari warga akan tampil di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($complaints->hasPages())
            <div class="border-t border-gray-100 px-5 py-4 sm:px-6">
                {{ $complaints->links() }}
            </div>
        @endif
    </div>

    <div id="imageModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4" role="dialog"
        aria-modal="true" aria-labelledby="imageModalLabel">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" data-modal-close></div>

        <div class="relative w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 id="imageModalLabel" class="text-base font-bold text-gray-900">Foto Bukti</h2>
                <button type="button" class="ak-icon-btn" data-modal-close aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="bg-gray-50 p-4 text-center">
                <img id="modalImage" src="" alt="Foto bukti" class="mx-auto max-h-[70vh] rounded-xl object-contain">
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var modal = document.getElementById('imageModal');
            var image = document.getElementById('modalImage');

            function openModal(src) {
                if (!modal || !image) return;
                image.src = src || '';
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

            document.querySelectorAll('[data-modal-open="imageModal"]').forEach(function (button) {
                button.addEventListener('click', function () {
                    openModal(button.getAttribute('data-image-src'));
                });
            });

            if (modal) {
                modal.querySelectorAll('[data-modal-close]').forEach(function (button) {
                    button.addEventListener('click', closeModal);
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeModal();
            });
        })();
    </script>
@endpush
