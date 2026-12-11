@extends('layouts.app')

@section('title', 'Layanan Surat')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Layanan Surat</h1>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                Kelola jenis surat, persyaratan untuk warga, dan isi surat yang dibuat otomatis dari data penduduk.
            </p>
        </div>
        <a href="/admin/surat/create" class="ak-btn ak-btn-primary">
            <i class="fas fa-plus"></i> Tambah Surat
        </a>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="ak-card flex items-start gap-3 p-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <i class="fas fa-keyboard text-sm"></i>
            </span>
            <div>
                <p class="text-sm font-semibold text-gray-900">1. Tulis isi surat</p>
                <p class="mt-0.5 text-xs text-gray-500">Ketik seperti di Word. Data penduduk disisipkan lewat tombol.</p>
            </div>
        </div>
        <div class="ak-card flex items-start gap-3 p-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                <i class="fas fa-eye text-sm"></i>
            </span>
            <div>
                <p class="text-sm font-semibold text-gray-900">2. Lihat pratinjau</p>
                <p class="mt-0.5 text-xs text-gray-500">Bentuk akhir surat langsung terlihat sebelum disimpan.</p>
            </div>
        </div>
        <div class="ak-card flex items-start gap-3 p-4">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <i class="fas fa-print text-sm"></i>
            </span>
            <div>
                <p class="text-sm font-semibold text-gray-900">3. Gunakan surat</p>
                <p class="mt-0.5 text-xs text-gray-500">Pilih penduduk, isi nomor dan keperluan, lalu cetak.</p>
            </div>
        </div>
    </div>

    <div class="ak-card overflow-hidden">
        <div class="ak-card-head">
            <div>
                <h2 class="ak-card-title">Daftar Jenis Surat</h2>
                <p class="mt-0.5 text-xs text-gray-400">Persyaratan, pratinjau, gunakan, ubah, atau hapus surat.</p>
            </div>
            <span class="ak-badge ak-badge-neutral">{{ $templates->count() }} surat</span>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-14 text-center">No</th>
                        <th class="ak-th w-32">Pratinjau</th>
                        <th class="ak-th">Nama Template</th>
                        <th class="ak-th">Kategori</th>
                        <th class="ak-th">Persyaratan</th>
                        <th class="ak-th">Status</th>
                        <th class="ak-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr class="ak-row">
                            <td class="ak-td text-center">{{ $loop->iteration }}</td>
                            <td class="ak-td">
                                <div class="relative h-[150px] w-[106px] overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                                    <iframe src="/admin/surat/{{ $template->id }}/preview"
                                        title="Pratinjau {{ $template->name }}" scrolling="no" loading="lazy"
                                        class="pointer-events-none absolute left-0 top-0 origin-top-left"
                                        style="width:794px;height:1123px;border:0;transform:scale(0.133);"></iframe>
                                </div>
                            </td>
                            <td class="ak-td">
                                <p class="font-semibold text-gray-900">{{ $template->name }}</p>
                                <p class="mt-0.5 text-[11px] text-gray-400">
                                    {{ $template->updated_at?->locale('id')->translatedFormat('d M Y H:i') }}
                                </p>
                            </td>
                            <td class="ak-td">
                                <span class="ak-badge ak-badge-neutral">{{ $template->category_label }}</span>
                            </td>
                            <td class="ak-td max-w-sm">
                                @if ($template->requirement_list)
                                    <span class="line-clamp-2">{{ implode(', ', $template->requirement_list) }}</span>
                                    <p class="mt-0.5 text-[11px] text-gray-400">
                                        {{ count($template->requirement_list) }} butir
                                    </p>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="ak-td">
                                @if ($template->is_active)
                                    <span class="ak-badge ak-badge-success"><i class="fas fa-circle-check"></i> Aktif</span>
                                @else
                                    <span class="ak-badge ak-badge-neutral"><i class="fas fa-circle-pause"></i> Nonaktif</span>
                                @endif
                                @if ($template->is_public)
                                    <span class="ak-badge ak-badge-success mt-1"><i class="fas fa-globe"></i> Publik</span>
                                @else
                                    <span class="ak-badge ak-badge-neutral mt-1"><i class="fas fa-eye-slash"></i> Privat</span>
                                @endif
                            </td>
                            <td class="ak-td">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <button type="button" data-use-letter="{{ $template->id }}"
                                        class="ak-btn ak-btn-primary ak-btn-sm">
                                        <i class="fas fa-pen-to-square"></i> Gunakan Surat
                                    </button>
                                    <a href="/admin/surat/{{ $template->id }}/edit" title="Ubah template"
                                        class="ak-icon-btn">
                                        <i class="fas fa-pen text-xs"></i>
                                    </a>
                                    <form action="/admin/surat/{{ $template->id }}" method="POST"
                                        data-confirm="Yakin ingin menghapus template {{ $template->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus template"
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

                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-file-signature text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Belum ada template surat</p>
                                <p class="mt-1 text-xs text-gray-400">
                                    Klik <strong>Tambah Template</strong> untuk membuat template pertama.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal split layar: pratinjau kiri, isian kanan --}}
    <div id="letter-modal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true"
        aria-labelledby="letter-modal-title">
        <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-sm" data-letter-close></div>

        <div class="relative flex h-full w-full items-stretch justify-center p-0 sm:p-4 lg:p-6">
            <div class="flex h-full w-full max-w-[1500px] flex-col overflow-hidden bg-white shadow-2xl sm:rounded-2xl">
                <div class="flex shrink-0 items-center justify-between gap-3 border-b border-gray-100 px-4 py-3 sm:px-6">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-emerald-600">Gunakan Surat</p>
                        <h2 id="letter-modal-title" class="truncate text-sm font-bold text-gray-900">Template Surat</h2>
                    </div>
                    <button type="button" data-letter-close
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700"
                        aria-label="Tutup">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="grid min-h-0 flex-1 grid-cols-1 lg:grid-cols-2">
                    {{-- Kiri: pratinjau --}}
                    <div class="flex min-h-0 flex-col border-b border-gray-100 lg:border-b-0 lg:border-r">
                        <div class="flex shrink-0 flex-wrap items-center justify-between gap-2 border-b border-gray-100 bg-gray-50/80 px-4 py-2.5">
                            <span class="inline-flex items-center gap-2 text-xs font-semibold text-gray-600">
                                <i class="fas fa-eye text-emerald-600"></i> Pratinjau Langsung
                            </span>
                            <span id="letter-print-hint" class="text-[11px] font-medium text-amber-600">
                                Pilih penduduk terlebih dahulu
                            </span>
                        </div>
                        <div id="letter-preview-scroll" class="min-h-0 flex-1 overflow-auto bg-slate-200 p-4">
                            <div id="letter-preview-stage" class="relative mx-auto overflow-hidden shadow-xl" style="width: 794px; height: 1123px;">
                                <iframe id="letter-preview-frame" title="Pratinjau surat"
                                    class="absolute left-0 top-0 origin-top-left"
                                    style="width:794px;height:1123px;border:0;background:#fff;transform:scale(1);"></iframe>
                            </div>
                        </div>
                    </div>

                    {{-- Kanan: isian surat --}}
                    <div class="flex min-h-0 flex-col">
                        <div class="min-h-0 flex-1 space-y-6 overflow-y-auto p-4 sm:p-6">
                            <div>
                                <div class="flex items-center gap-2 border-b border-gray-100 pb-2">
                                    <h3 class="text-sm font-bold text-gray-900">Data Penduduk</h3>
                                    <span class="ak-badge ak-badge-neutral">Otomatis</span>
                                </div>

                                <div class="relative mt-3">
                                    <label for="resident-search" class="ak-label">Cari Nama / NIK Penduduk</label>
                                    <div class="relative">
                                        <i class="fas fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                                        <input type="text" id="resident-search" autocomplete="off"
                                            class="ak-input pl-9"
                                            placeholder="Ketik nama atau NIK untuk mencari...">
                                    </div>
                                    <div id="resident-results"
                                        class="absolute z-20 mt-1 hidden max-h-64 w-full overflow-y-auto rounded-xl border border-gray-200 bg-white py-1 shadow-xl"></div>
                                    <p id="resident-selected" class="mt-2 text-[11px] text-gray-400">
                                        Belum ada penduduk dipilih.
                                    </p>
                                </div>

                                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <label for="field-nama" class="ak-label">Nama Lengkap</label>
                                        <input type="text" id="field-nama" data-field="nama" class="ak-input">
                                    </div>
                                    <div>
                                        <label for="field-nik" class="ak-label">NIK</label>
                                        <input type="text" id="field-nik" data-field="nik" class="ak-input">
                                    </div>
                                    <div>
                                        <label for="field-jenis-kelamin" class="ak-label">Jenis Kelamin</label>
                                        <select id="field-jenis-kelamin" data-field="jenis_kelamin" class="ak-input">
                                            <option value="">— Pilih —</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="field-tempat-lahir" class="ak-label">Tempat Lahir</label>
                                        <input type="text" id="field-tempat-lahir" data-field="tempat_lahir" class="ak-input">
                                    </div>
                                    <div>
                                        <label for="field-tanggal-lahir" class="ak-label">Tanggal Lahir</label>
                                        <input type="text" id="field-tanggal-lahir" data-field="tanggal_lahir" class="ak-input"
                                            placeholder="01 Januari 1990">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="field-alamat" class="ak-label">Alamat</label>
                                        <textarea id="field-alamat" data-field="alamat" rows="2" class="ak-input"></textarea>
                                    </div>
                                    <div>
                                        <label for="field-agama" class="ak-label">Agama</label>
                                        <input type="text" id="field-agama" data-field="agama" class="ak-input">
                                    </div>
                                    <div>
                                        <label for="field-status-perkawinan" class="ak-label">Status Perkawinan</label>
                                        <input type="text" id="field-status-perkawinan" data-field="status_perkawinan" class="ak-input">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="field-pekerjaan" class="ak-label">Pekerjaan</label>
                                        <input type="text" id="field-pekerjaan" data-field="pekerjaan" class="ak-input">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center gap-2 border-b border-gray-100 pb-2">
                                    <h3 class="text-sm font-bold text-gray-900">Data Surat</h3>
                                    <span class="ak-badge ak-badge-neutral">Isi manual</span>
                                </div>

                                <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="field-nomor-surat" class="ak-label">Nomor Surat</label>
                                        <input type="text" id="field-nomor-surat" data-field="nomor_surat" class="ak-input"
                                            placeholder="470/001/DS/2026">
                                    </div>
                                    <div>
                                        <label for="field-tanggal-surat" class="ak-label">Tanggal Surat</label>
                                        <input type="text" id="field-tanggal-surat" data-field="tanggal_surat" class="ak-input"
                                            placeholder="10 Desember 2026">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="field-keperluan" class="ak-label">Keperluan / Keterangan</label>
                                        <textarea id="field-keperluan" data-field="keperluan" rows="3" class="ak-input"
                                            placeholder="Contoh: Keperluan pengajuan bantuan sosial"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-wrap items-center justify-end gap-2 border-t border-gray-100 bg-white px-4 py-3 sm:px-6">
                            <button type="button" data-letter-close class="ak-btn ak-btn-secondary">
                                Tutup
                            </button>
                            <button type="button" id="letter-print-btn" class="ak-btn ak-btn-primary" disabled>
                                <i class="fas fa-print"></i> Cetak Surat
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var templates = @json($templatesData);
            var villageData = @json($villageData);
            var residentsUrl = @json(url('/admin/surat/penduduk'));

            var modal = document.getElementById('letter-modal');
            var modalTitle = document.getElementById('letter-modal-title');
            var previewScroll = document.getElementById('letter-preview-scroll');
            var previewStage = document.getElementById('letter-preview-stage');
            var previewFrame = document.getElementById('letter-preview-frame');
            var printButton = document.getElementById('letter-print-btn');
            var printHint = document.getElementById('letter-print-hint');
            var searchInput = document.getElementById('resident-search');
            var searchResults = document.getElementById('resident-results');
            var selectedLabel = document.getElementById('resident-selected');

            if (!modal || !previewFrame) return;

            var csrfMeta = document.querySelector('meta[name="csrf-token"]');
            var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
            var activeTemplate = null;
            var selectedResidentId = null;
            var searchTimer = null;
            var searchController = null;
            var previewTimer = null;
            var previewController = null;

            var FRAME_WIDTH = 794;
            var FRAME_MIN_HEIGHT = 1123;
            var frameHeight = FRAME_MIN_HEIGHT;

            function escapeHtml(value) {
                return String(value).replace(/[&<>"']/g, function (character) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    }[character];
                });
            }

            function fieldElements() {
                return modal.querySelectorAll('[data-field]');
            }

            function collectData() {
                var data = Object.assign({}, villageData);

                fieldElements().forEach(function (input) {
                    data[input.getAttribute('data-field')] = (input.value || '').trim();
                });

                data.ttl = [data.tempat_lahir, data.tanggal_lahir].filter(Boolean).join(', ');
                data.kewarganegaraan = 'Indonesia';

                return data;
            }

            function fitPreview() {
                if (!previewScroll || !previewStage) return;

                var available = previewScroll.clientWidth - 32;
                if (available <= 0) return;

                var scale = Math.min(1, Math.max(0.2, available / FRAME_WIDTH));

                previewStage.style.width = (FRAME_WIDTH * scale) + 'px';
                previewStage.style.height = (frameHeight * scale) + 'px';
                previewFrame.style.transform = 'scale(' + scale + ')';
            }

            function updateFrameHeight() {
                var previewDocument = previewFrame.contentDocument;
                if (!previewDocument) return;

                frameHeight = Math.max(
                    FRAME_MIN_HEIGHT,
                    previewDocument.documentElement ? previewDocument.documentElement.scrollHeight : 0,
                    previewDocument.body ? previewDocument.body.scrollHeight : 0
                );

                previewFrame.style.height = frameHeight + 'px';
                fitPreview();
            }

            function sendPreview() {
                if (!activeTemplate) return;

                if (previewController) previewController.abort();
                previewController = new AbortController();

                fetch(activeTemplate.renderUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'text/html',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify(collectData()),
                    signal: previewController.signal
                })
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat pratinjau.');
                        return response.text();
                    })
                    .then(function (html) {
                        previewFrame.srcdoc = html;
                        previewFrame.style.opacity = '1';
                    })
                    .catch(function (error) {
                        if (error.name === 'AbortError') return;
                        printHint.textContent = 'Pratinjau gagal dimuat';
                        printHint.className = 'text-[11px] font-medium text-red-600';
                    });
            }

            function schedulePreview(immediate) {
                window.clearTimeout(previewTimer);
                previewTimer = window.setTimeout(sendPreview, immediate ? 0 : 180);
            }

            function resetForm() {
                fieldElements().forEach(function (input) {
                    input.value = '';
                });

                var dateField = modal.querySelector('[data-field="tanggal_surat"]');
                if (dateField) dateField.value = villageData.tanggal_surat || '';

                selectedResidentId = null;
                searchInput.value = '';
                searchResults.classList.add('hidden');
                selectedLabel.textContent = 'Belum ada penduduk dipilih.';
                selectedLabel.className = 'mt-2 text-[11px] text-gray-400';
                printButton.disabled = true;
                printHint.textContent = 'Pilih penduduk terlebih dahulu';
                printHint.className = 'text-[11px] font-medium text-amber-600';
            }

            function applyResident(resident) {
                if (!resident) return;

                var values = {
                    nama: resident.name,
                    nik: resident.nik,
                    jenis_kelamin: resident.jenis_kelamin,
                    tempat_lahir: resident.tempat_lahir,
                    tanggal_lahir: resident.tanggal_lahir,
                    alamat: resident.alamat,
                    agama: resident.agama,
                    status_perkawinan: resident.status_perkawinan,
                    pekerjaan: resident.pekerjaan
                };

                Object.keys(values).forEach(function (key) {
                    var input = modal.querySelector('[data-field="' + key + '"]');
                    if (input) input.value = values[key] || '';
                });

                selectedResidentId = resident.id;
                searchInput.value = resident.name + ' — ' + resident.nik;
                selectedLabel.textContent = 'Penduduk dipilih: ' + resident.name + ' (' + resident.nik + ')';
                selectedLabel.className = 'mt-2 text-[11px] font-medium text-emerald-600';
                searchResults.classList.add('hidden');
                printButton.disabled = false;
                printHint.textContent = 'Siap dicetak';
                printHint.className = 'text-[11px] font-medium text-emerald-600';

                schedulePreview(true);
            }

            function renderResidentResults(list) {
                searchResults.innerHTML = '';

                if (!list || !list.length) {
                    searchResults.innerHTML = '<div class="px-3 py-2 text-xs text-gray-400">Tidak ada penduduk ditemukan.</div>';
                    searchResults.classList.remove('hidden');
                    return;
                }

                list.forEach(function (resident) {
                    var button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'flex w-full items-start gap-2 px-3 py-2 text-left transition-colors hover:bg-emerald-50';
                    button.innerHTML = '<span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gray-100 text-[10px] font-bold uppercase text-gray-500">'
                        + escapeHtml((resident.name || '?').charAt(0))
                        + '</span><span class="min-w-0"><span class="block truncate text-xs font-semibold text-gray-800">'
                        + escapeHtml(resident.name)
                        + '</span><span class="block text-[10px] text-gray-400">NIK '
                        + escapeHtml(resident.nik)
                        + '</span></span>';

                    button.addEventListener('click', function () {
                        applyResident(resident);
                    });

                    searchResults.appendChild(button);
                });

                searchResults.classList.remove('hidden');
            }

            function fetchResidents(keyword) {
                if (searchController) searchController.abort();
                searchController = new AbortController();

                searchResults.innerHTML = '<div class="px-3 py-2 text-xs text-gray-400">Mencari penduduk...</div>';
                searchResults.classList.remove('hidden');

                fetch(residentsUrl + '?q=' + encodeURIComponent(keyword || ''), {
                    headers: { 'Accept': 'application/json' },
                    signal: searchController.signal
                })
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat');
                        return response.json();
                    })
                    .then(function (list) {
                        renderResidentResults(list);
                    })
                    .catch(function (error) {
                        if (error.name === 'AbortError') return;
                        searchResults.innerHTML = '<div class="px-3 py-2 text-xs text-red-500">Gagal memuat data penduduk.</div>';
                    });
            }

            function openModal(templateId) {
                var template = templates[templateId] || null;
                if (!template) return;

                activeTemplate = template;
                modalTitle.textContent = template.name || 'Template Surat';
                resetForm();
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');

                previewFrame.srcdoc = '';
                previewFrame.style.opacity = '0.4';
                frameHeight = FRAME_MIN_HEIGHT;
                previewFrame.style.height = FRAME_MIN_HEIGHT + 'px';

                window.requestAnimationFrame(function () {
                    fitPreview();
                    schedulePreview(true);
                });
            }

            function closeModal() {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                activeTemplate = null;
                selectedResidentId = null;
                if (searchController) searchController.abort();
                if (previewController) previewController.abort();
            }

            document.querySelectorAll('[data-use-letter]').forEach(function (button) {
                button.addEventListener('click', function () {
                    openModal(button.getAttribute('data-use-letter'));
                });
            });

            document.querySelectorAll('[data-letter-close]').forEach(function (button) {
                button.addEventListener('click', closeModal);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });

            modal.querySelectorAll('[data-field]').forEach(function (input) {
                input.addEventListener('input', function () {
                    schedulePreview(false);
                });
                input.addEventListener('change', function () {
                    schedulePreview(false);
                });
            });

            searchInput.addEventListener('input', function () {
                window.clearTimeout(searchTimer);
                var keyword = searchInput.value.trim();
                searchTimer = window.setTimeout(function () {
                    fetchResidents(keyword);
                }, 250);
            });

            searchInput.addEventListener('focus', function () {
                fetchResidents(searchInput.value.trim());
            });

            document.addEventListener('click', function (event) {
                if (!searchResults.contains(event.target) && event.target !== searchInput) {
                    searchResults.classList.add('hidden');
                }
            });

            previewFrame.addEventListener('load', function () {
                updateFrameHeight();
            });

            window.addEventListener('resize', fitPreview);

            printButton.addEventListener('click', function () {
                if (!selectedResidentId) return;
                var printWindow = previewFrame.contentWindow;
                if (!printWindow) return;
                printWindow.focus();
                printWindow.print();
            });
        })();
    </script>
@endpush
