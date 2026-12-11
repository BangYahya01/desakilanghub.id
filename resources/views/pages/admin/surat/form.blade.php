@extends('layouts.app')

@section('title', $heading)

@push('head')
    <style>
        .letter-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            padding: 8px 10px;
            border-bottom: 1px solid #f3f4f6;
            background: #f9fafb;
        }

        .letter-toolbar button {
            display: inline-flex;
            width: 34px;
            height: 34px;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            border-radius: 7px;
            background: transparent;
            color: #4b5563;
            font-size: 13px;
            transition: all .15s ease;
        }

        .letter-toolbar button:hover {
            border-color: #d1d5db;
            background: #ffffff;
            color: #047857;
        }

        .letter-toolbar .toolbar-sep {
            width: 1px;
            height: 22px;
            margin: 0 3px;
            background: #e5e7eb;
        }

        .letter-toolbar select {
            height: 34px;
            border: 1px solid #e5e7eb;
            border-radius: 7px;
            background: #ffffff;
            padding: 0 8px;
            color: #4b5563;
            font-size: 12px;
            outline: none;
        }

        .letter-toolbar select:focus { border-color: #10b981; }

        .letter-editor {
            display: block;
            width: 100%;
            min-height: 480px;
            max-height: 720px;
            overflow-y: auto;
            padding: 24px 28px;
            border: 0;
            background: #ffffff;
            color: #111827;
            font-family: "Times New Roman", Times, serif;
            font-size: 16px;
            line-height: 1.7;
            outline: none;
        }

        .letter-editor:empty::before {
            content: attr(data-placeholder);
            color: #9ca3af;
            font-family: var(--font-sans);
            font-size: 14px;
            line-height: 1.6;
            pointer-events: none;
        }

        .letter-editor p { margin: 0 0 10px; }
        .letter-editor:focus { background: #fffefb; }
        .letter-editor table { width: 100%; border-collapse: collapse; margin: 8px 0; }
        .letter-editor td, .letter-editor th {
            border: 1px dashed #9ca3af;
            padding: 4px 6px;
            vertical-align: top;
        }
        .letter-editor ul, .letter-editor ol { margin: 8px 0 8px 24px; padding: 0; }
        .letter-editor ul { list-style: disc; }
        .letter-editor ol { list-style: decimal; }
        .letter-editor h1, .letter-editor h2, .letter-editor h3 {
            margin: 12px 0 8px;
            font-weight: 700;
            line-height: 1.3;
        }
        .letter-editor h1 { font-size: 22px; }
        .letter-editor h2 { font-size: 19px; }
        .letter-editor h3 { font-size: 17px; }
    </style>
@endpush

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $heading }}</h1>
            <p class="mt-1 max-w-2xl text-sm text-gray-500">{{ $subheading }}</p>
        </div>
        <a href="/admin/surat" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form id="letter-template-form" action="{{ $action }}" method="POST" enctype="multipart/form-data"
        class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div class="space-y-6 xl:col-span-3">
            <div class="ak-card">
                <div class="ak-card-head">
                    <h2 class="ak-card-title">Informasi Template</h2>
                    <span class="ak-badge ak-badge-neutral"><i class="fas fa-circle-info"></i> Metadata</span>
                </div>
                <div class="ak-card-body space-y-5">
                    <div>
                        <label for="name" class="ak-label">Nama Template <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $template->name) }}"
                            class="ak-input @error('name') ak-input-error @enderror"
                            placeholder="Contoh: Surat Keterangan Domisili" required>
                        @error('name')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="title" class="ak-label">Judul Surat</label>
                            <input type="text" id="title" name="title" value="{{ old('title', $template->title) }}"
                                class="ak-input @error('title') ak-input-error @enderror"
                                placeholder="Contoh: SURAT KETERANGAN DOMISILI">
                            <p class="ak-help">Tampil di tengah atas surat. Bila kosong, dipakai nama template.</p>
                            @error('title')
                                <p class="ak-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category" class="ak-label">Kategori</label>
                            <input type="text" id="category" name="category" list="letter-categories"
                                value="{{ old('category', $template->category) }}"
                                class="ak-input @error('category') ak-input-error @enderror"
                                placeholder="Kependudukan / Administrasi / Umum">
                            <datalist id="letter-categories">
                                <option value="Kependudukan"></option>
                                <option value="Administrasi"></option>
                                <option value="Umum"></option>
                                <option value="Perizinan"></option>
                                <option value="Sosial"></option>
                            </datalist>
                            @error('category')
                                <p class="ak-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="description" class="ak-label">Deskripsi Singkat</label>
                            <input type="text" id="description" name="description"
                                value="{{ old('description', $template->description) }}"
                                class="ak-input @error('description') ak-input-error @enderror"
                                placeholder="Penjelasan singkat template">
                            @error('description')
                                <p class="ak-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="requirements" class="ak-label">
                                <i class="fas fa-list-check mr-1 text-emerald-600"></i> Persyaratan Pembuatan Surat
                            </label>
                            <textarea id="requirements" name="requirements" rows="6"
                                class="ak-input @error('requirements') ak-input-error @enderror"
                                placeholder="Satu butir per baris, contoh:&#10;Membawa KTP asli dan fotokopi&#10;Membawa Kartu Keluarga (KK)&#10;Mengisi formulir yang disediakan">{{ old('requirements', $template->requirements) }}</textarea>
                            <p class="ak-help">
                                Tulis satu persyaratan per baris. Daftar ini tampil pada halaman publik
                                <code class="rounded bg-gray-50 px-1">/layanan-desa</code> di bagian Persyaratan Surat.
                            </p>
                            @error('requirements')
                                <p class="ak-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50/70 p-4">
                        <label for="template_file" class="ak-label">
                            <i class="fas fa-file-import mr-1 text-emerald-600"></i> Impor dari Word / Notepad
                        </label>
                        <input type="file" id="template_file" name="template_file" accept=".docx,.txt"
                            class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-100">
                        <p class="ak-help">
                            Format Word (tebal, miring, perataan, daftar, dan tabel) ikut dipertahankan.
                            Kop surat dan logo tetap disusun otomatis dari Profil Desa. Maks. 10 MB.
                        </p>
                        <p id="template-file-status" class="mt-1 text-xs font-medium"></p>
                        @error('template_file')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    @if (empty($villageLogo))
                        <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs leading-relaxed text-amber-800">
                            <i class="fas fa-circle-info mt-0.5"></i>
                            <p>
                                Kop surat belum memakai logo desa.
                                <a href="/admin/profil-desa" class="font-semibold underline hover:text-amber-900">Unggah logo di Profil Desa</a>
                                agar logo tampil otomatis di semua surat. Logo dari file Word tidak diimpor
                                karena bisa saja berupa tanda tangan atau stempel.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="ak-card overflow-hidden">
                <div class="ak-card-head">
                    <div>
                        <h2 class="ak-card-title">Isi Surat</h2>
                        <p class="mt-0.5 text-xs text-gray-400">
                            Ketik seperti di Word. Gunakan tombol format di atas untuk mengatur teks.
                        </p>
                    </div>
                    <span class="ak-badge ak-badge-success"><i class="fas fa-wand-magic-sparkles"></i> Editor Surat</span>
                </div>

                <div id="letter-toolbar" class="letter-toolbar" role="toolbar" aria-label="Alat format surat">
                    <button type="button" data-command="undo" title="Batalkan" aria-label="Batalkan">
                        <i class="fas fa-rotate-left"></i>
                    </button>
                    <button type="button" data-command="redo" title="Ulangi" aria-label="Ulangi">
                        <i class="fas fa-rotate-right"></i>
                    </button>
                    <span class="toolbar-sep"></span>
                    <button type="button" data-command="bold" title="Tebal" aria-label="Tebal">
                        <i class="fas fa-bold"></i>
                    </button>
                    <button type="button" data-command="italic" title="Miring" aria-label="Miring">
                        <i class="fas fa-italic"></i>
                    </button>
                    <button type="button" data-command="underline" title="Garis bawah" aria-label="Garis bawah">
                        <i class="fas fa-underline"></i>
                    </button>
                    <button type="button" data-command="strikeThrough" title="Coret" aria-label="Coret">
                        <i class="fas fa-strikethrough"></i>
                    </button>
                    <button type="button" data-command="superscript" title="Pangkat atas" aria-label="Pangkat atas">
                        <i class="fas fa-superscript"></i>
                    </button>
                    <button type="button" data-command="subscript" title="Pangkat bawah" aria-label="Pangkat bawah">
                        <i class="fas fa-subscript"></i>
                    </button>
                    <span class="toolbar-sep"></span>
                    <button type="button" data-command="justifyLeft" title="Rata kiri" aria-label="Rata kiri">
                        <i class="fas fa-align-left"></i>
                    </button>
                    <button type="button" data-command="justifyCenter" title="Rata tengah" aria-label="Rata tengah">
                        <i class="fas fa-align-center"></i>
                    </button>
                    <button type="button" data-command="justifyRight" title="Rata kanan" aria-label="Rata kanan">
                        <i class="fas fa-align-right"></i>
                    </button>
                    <button type="button" data-command="justifyFull" title="Rata kiri kanan" aria-label="Rata kiri kanan">
                        <i class="fas fa-align-justify"></i>
                    </button>
                    <span class="toolbar-sep"></span>
                    <button type="button" data-command="insertUnorderedList" title="Daftar poin" aria-label="Daftar poin">
                        <i class="fas fa-list-ul"></i>
                    </button>
                    <button type="button" data-command="insertOrderedList" title="Daftar nomor" aria-label="Daftar nomor">
                        <i class="fas fa-list-ol"></i>
                    </button>
                    <button type="button" data-command="outdent" title="Kurangi indentasi" aria-label="Kurangi indentasi">
                        <i class="fas fa-outdent"></i>
                    </button>
                    <button type="button" data-command="indent" title="Tambah indentasi" aria-label="Tambah indentasi">
                        <i class="fas fa-indent"></i>
                    </button>
                    <span class="toolbar-sep"></span>
                    <select id="font-size-select" title="Ukuran huruf" aria-label="Ukuran huruf">
                        <option value="">Ukuran</option>
                        <option value="1">10 pt</option>
                        <option value="2">12 pt</option>
                        <option value="3">14 pt</option>
                        <option value="4">16 pt</option>
                        <option value="5">18 pt</option>
                        <option value="6">24 pt</option>
                        <option value="7">36 pt</option>
                    </select>
                    <select id="block-select" title="Format paragraf" aria-label="Format paragraf">
                        <option value="">Paragraf</option>
                        <option value="p">Teks biasa</option>
                        <option value="h2">Judul</option>
                        <option value="h3">Subjudul</option>
                    </select>
                    <button type="button" data-command="removeFormat" title="Hapus format"
                        aria-label="Hapus format">
                        <i class="fas fa-eraser"></i>
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2 border-b border-gray-100 bg-gray-50 px-3 py-2.5">
                    <label for="token-select" class="text-xs font-semibold text-gray-600">Sisipkan data:</label>
                    <select id="token-select"
                        class="h-9 max-w-md rounded-lg border border-gray-200 bg-white px-2 text-xs text-gray-700 focus:border-emerald-500 focus:outline-none">
                        <option value="">— Pilih data yang ingin disisipkan —</option>
                        @foreach ($tokenGroups as $group => $items)
                            <optgroup label="{{ $group }}">
                                @foreach ($items as $token => $label)
                                    <option value="{{ $token }}">{{ trim($token, '[]') }} — {{ $label }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <button type="button" id="use-example"
                        class="ml-auto inline-flex h-9 items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 text-[11px] font-semibold text-gray-600 transition-colors hover:border-emerald-300 hover:text-emerald-700">
                        <i class="fas fa-file-circle-plus text-[10px]"></i> Isi contoh surat
                    </button>
                </div>

                <div id="letter-editor" class="letter-editor" contenteditable="true" spellcheck="true"
                    role="textbox" aria-multiline="true"
                    data-placeholder="Tulis isi surat di sini, seperti mengetik di Word.&#10;&#10;Gunakan tombol &quot;Sisipkan data&quot; di atas untuk memasukkan nama, NIK, alamat, dan data lainnya secara otomatis.">{!! $editorContent !!}</div>

                <textarea id="letter-content" name="content" class="hidden">{{ old('content', $template->content) }}</textarea>

                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 bg-gray-50/70 px-4 py-2.5">
                    <p class="text-[11px] text-gray-400">
                        Data penduduk otomatis diganti saat surat dibuat. Kop surat dan logo diambil dari Profil Desa.
                    </p>
                    @error('content')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="space-y-6 xl:col-span-2">
            <div class="ak-card overflow-hidden">
                <div class="ak-card-head">
                    <div>
                        <h2 class="ak-card-title">Pratinjau Surat</h2>
                        <p class="mt-0.5 text-xs text-gray-400">Tampilan A4 dengan data contoh.</p>
                    </div>
                    <span class="ak-badge ak-badge-neutral"><i class="fas fa-eye"></i> Langsung</span>
                </div>

                <div class="border-b border-gray-100 bg-gray-50/80 px-4 py-2">
                    <p class="text-[11px] text-gray-500">
                        Hasil cetak memakai data penduduk dan isian yang sebenarnya.
                    </p>
                </div>

                <div class="bg-slate-200 p-3">
                    <div id="preview-viewport"
                        class="relative mx-auto max-h-[560px] overflow-auto rounded-lg border border-gray-200 bg-white shadow-sm"
                        style="min-height: 320px;">
                        <div id="preview-stage" class="relative origin-top-left" style="width: 794px; height: 1123px;">
                            <iframe id="preview-frame" title="Pratinjau surat"
                                class="absolute left-0 top-0 origin-top-left"
                                style="width: 794px; height: 1123px; border: 0; background: #ffffff; transform: scale(.45);"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <div class="ak-card">
                <div class="ak-card-head">
                    <h2 class="ak-card-title">Publikasi</h2>
                </div>
                <div class="ak-card-body space-y-5">
                    <label class="flex cursor-pointer items-start gap-3">
                        <input type="checkbox" name="is_active" value="1"
                            class="mt-0.5 h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                            @checked(old('is_active', $template->is_active))>
                        <span>
                            <span class="block text-sm font-semibold text-gray-800">Aktifkan surat</span>
                            <span class="mt-0.5 block text-xs text-gray-500">Surat aktif bisa langsung digunakan pada daftar surat.</span>
                        </span>
                    </label>

                    <label class="flex cursor-pointer items-start gap-3">
                        <input type="checkbox" name="is_public" value="1"
                            class="mt-0.5 h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                            @checked(old('is_public', $template->is_public ?? true))>
                        <span>
                            <span class="block text-sm font-semibold text-gray-800">Tampilkan di halaman publik</span>
                            <span class="mt-0.5 block text-xs text-gray-500">Persyaratan surat ini tampil pada halaman Layanan Desa.</span>
                        </span>
                    </label>

                    <div class="space-y-2 border-t border-gray-100 pt-4">
                        <button type="submit" class="ak-btn ak-btn-primary w-full">
                            <i class="fas fa-save"></i> Simpan Surat
                        </button>
                        <a href="/admin/surat" class="ak-btn ak-btn-secondary w-full">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            var form = document.getElementById('letter-template-form');
            var editor = document.getElementById('letter-editor');
            var contentInput = document.getElementById('letter-content');
            var titleInput = document.getElementById('title');
            var nameInput = document.getElementById('name');
            var fileInput = document.getElementById('template_file');
            var tokenSelect = document.getElementById('token-select');
            var exampleButton = document.getElementById('use-example');
            var fileStatus = document.getElementById('template-file-status');
            var previewFrame = document.getElementById('preview-frame');
            var previewViewport = document.getElementById('preview-viewport');
            var previewStage = document.getElementById('preview-stage');
            var toolbar = document.getElementById('letter-toolbar');
            var fontSizeSelect = document.getElementById('font-size-select');
            var blockSelect = document.getElementById('block-select');

            if (!form || !editor || !contentInput || !previewFrame) return;

            var csrfMeta = document.querySelector('meta[name="csrf-token"]');
            var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
            var previewUrl = @json(url('/admin/surat/pratinjau'));
            var convertUrl = @json(url('/admin/surat/convert-docx'));

            var FRAME_WIDTH = 794;
            var FRAME_MIN_HEIGHT = 1123;
            var frameHeight = FRAME_MIN_HEIGHT;
            var previewTimer = null;
            var previewController = null;

            var EXAMPLE = [
                '<p>Yang bertanda tangan di bawah ini, Kepala [Nama Desa], menerangkan bahwa:</p>',
                '<p><br></p>',
                '<p><strong>[Nama Penduduk]</strong><br>[NIK]<br>[Tempat, Tanggal Lahir]<br>[Alamat]</p>',
                '<p><br></p>',
                '<p>Adalah benar warga [Nama Desa] yang berdomisili di alamat tersebut.</p>',
                '<p>Surat keterangan ini dibuat untuk keperluan [Keperluan].</p>',
                '<p>Demikian surat ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.</p>',
                '<p><br></p>',
                '<p>[Tanda Tangan Kepala Desa]</p>'
            ].join('');

            function setFileStatus(message, tone) {
                if (!fileStatus) return;

                fileStatus.textContent = message || '';
                fileStatus.className = 'mt-1 text-xs font-medium ' + ({
                    error: 'text-red-600',
                    success: 'text-emerald-600',
                    loading: 'text-gray-500'
                }[tone] || 'text-gray-500');
            }

            function suggestName(fileName) {
                if (!nameInput || nameInput.value.trim() !== '') return;

                nameInput.value = fileName
                    .replace(/\.[^.]+$/, '')
                    .replace(/[_-]+/g, ' ')
                    .replace(/\s+/g, ' ')
                    .trim();
            }

            function escapeHtml(value) {
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function textToHtml(text) {
                var normalized = String(text || '').replace(/\r\n?/g, '\n').trim();

                if (!normalized) return '';

                return normalized.split(/\n{2,}/).map(function (block) {
                    return '<p>' + escapeHtml(block).replace(/\n/g, '<br>') + '</p>';
                }).join('');
            }

            function editorHasText() {
                return editor.textContent.replace(/\u00a0/g, ' ').trim() !== ''
                    || !!editor.querySelector('table, hr');
            }

            function syncContent() {
                var html = editor.innerHTML.trim();
                contentInput.value = html === '<br>' ? '' : html;
            }

            function setEditorHtml(html) {
                editor.innerHTML = html || '';
                syncContent();
                schedulePreview();
            }

            function fitPreview() {
                if (!previewViewport || !previewStage) return;

                var available = previewViewport.clientWidth - 2;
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

            function buildPreviewPayload() {
                syncContent();

                var body = new URLSearchParams();
                body.append('_token', csrf);
                body.append('title', titleInput ? titleInput.value : '');
                body.append('content', contentInput.value);

                return body.toString();
            }

            function sendPreview() {
                if (previewController) previewController.abort();
                previewController = new AbortController();

                fetch(previewUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'text/html',
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: buildPreviewPayload(),
                    signal: previewController.signal
                })
                    .then(function (response) {
                        if (!response.ok) throw new Error('Gagal memuat pratinjau.');
                        return response.text();
                    })
                    .then(function (html) {
                        previewFrame.srcdoc = html;
                    })
                    .catch(function (error) {
                        if (error.name === 'AbortError') return;
                        setFileStatus('Pratinjau gagal dimuat. Coba lagi.', 'error');
                    });
            }

            function schedulePreview() {
                window.clearTimeout(previewTimer);
                previewTimer = window.setTimeout(sendPreview, 350);
            }

            function placeCaretAtEnd() {
                var range = document.createRange();
                range.selectNodeContents(editor);
                range.collapse(false);

                var selection = window.getSelection();
                selection.removeAllRanges();
                selection.addRange(range);
            }

            function insertToken(token) {
                editor.focus();

                var selection = window.getSelection();

                if (!selection || !selection.rangeCount || !editor.contains(selection.anchorNode)) {
                    placeCaretAtEnd();
                }

                var isBlock = /^\[(Kop Surat|Tabel Data Penduduk|Tanda Tangan .+)\]$/.test(token);

                if (isBlock) {
                    document.execCommand('insertHTML', false, '<p>' + token + '</p><p><br></p>');
                } else {
                    document.execCommand('insertText', false, token);
                }

                syncContent();
                schedulePreview();
            }

            function runCommand(command, value) {
                editor.focus();
                document.execCommand('styleWithCSS', false, true);
                document.execCommand(command, false, value || null);
                syncContent();
                schedulePreview();
            }

            if (toolbar) {
                toolbar.addEventListener('mousedown', function (event) {
                    if (event.target.closest('button')) event.preventDefault();
                });

                toolbar.querySelectorAll('button[data-command]').forEach(function (button) {
                    button.addEventListener('click', function () {
                        runCommand(button.getAttribute('data-command'));
                    });
                });
            }

            if (fontSizeSelect) {
                fontSizeSelect.addEventListener('change', function () {
                    if (!this.value) return;

                    editor.focus();
                    document.execCommand('styleWithCSS', false, false);
                    document.execCommand('fontSize', false, this.value);
                    this.value = '';
                    syncContent();
                    schedulePreview();
                });
            }

            if (blockSelect) {
                blockSelect.addEventListener('change', function () {
                    if (!this.value) return;

                    runCommand('formatBlock', '<' + this.value + '>');
                    this.value = '';
                });
            }

            if (tokenSelect) {
                tokenSelect.addEventListener('change', function () {
                    var token = tokenSelect.value;
                    tokenSelect.value = '';

                    if (token) insertToken(token);
                });
            }

            if (exampleButton) {
                exampleButton.addEventListener('click', function () {
                    if (editorHasText() && !window.confirm('Ganti isi surat dengan contoh?')) {
                        return;
                    }

                    setEditorHtml(EXAMPLE);
                    editor.focus();
                });
            }

            editor.addEventListener('input', function () {
                syncContent();
                schedulePreview();
            });

            editor.addEventListener('paste', function (event) {
                var clipboard = event.clipboardData;
                if (!clipboard) return;

                var html = clipboard.getData('text/html');
                if (!html) return;

                event.preventDefault();

                var temporary = document.createElement('div');
                temporary.innerHTML = html;
                temporary.querySelectorAll('script,style,img,meta,link,iframe,object,embed').forEach(function (element) {
                    element.remove();
                });
                temporary.querySelectorAll('*').forEach(function (element) {
                    Array.prototype.slice.call(element.attributes).forEach(function (attribute) {
                        var name = attribute.name.toLowerCase();

                        if (name.indexOf('on') === 0 || name === 'class' || name === 'id') {
                            element.removeAttribute(attribute.name);
                        }
                    });
                });

                document.execCommand('insertHTML', false, temporary.innerHTML);
                syncContent();
                schedulePreview();
            });

            if (titleInput) titleInput.addEventListener('input', schedulePreview);

            previewFrame.addEventListener('load', function () {
                updateFrameHeight();
                previewFrame.style.opacity = '1';
            });

            window.addEventListener('resize', fitPreview);

            if (fileInput) {
                fileInput.addEventListener('change', function () {
                    var file = fileInput.files && fileInput.files[0];
                    if (!file) return;

                    if (editorHasText() && !window.confirm('Ganti isi surat dengan hasil impor dari file ini?')) {
                        fileInput.value = '';
                        return;
                    }

                    var extension = (file.name.split('.').pop() || '').toLowerCase();

                    if (extension === 'docx') {
                        var data = new FormData();
                        data.append('file', file);
                        setFileStatus('Membaca file Word...', 'loading');

                        fetch(convertUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json'
                            },
                            body: data
                        })
                            .then(function (response) {
                                return response.json().then(function (body) {
                                    return { ok: response.ok, body: body };
                                });
                            })
                            .then(function (result) {
                                if (!result.ok) {
                                    throw new Error(result.body.message || 'Gagal membaca file DOCX.');
                                }

                                setEditorHtml(result.body.html || '');
                                suggestName(result.body.name || file.name);
                                setFileStatus('Format Word berhasil dipertahankan.', 'success');
                                fileInput.value = '';
                            })
                            .catch(function (error) {
                                setFileStatus(error.message || 'Gagal membaca file DOCX.', 'error');
                            });

                        return;
                    }

                    if (extension === 'txt') {
                        var reader = new FileReader();

                        reader.onload = function (event) {
                            setEditorHtml(textToHtml(event.target.result || ''));
                            suggestName(file.name);
                            setFileStatus('Teks berhasil dimuat dari file.', 'success');
                            fileInput.value = '';
                        };

                        reader.onerror = function () {
                            setFileStatus('File teks tidak dapat dibaca.', 'error');
                        };

                        reader.readAsText(file);

                        return;
                    }

                    setFileStatus('Pilih file Word (.docx) atau teks (.txt).', 'error');
                    fileInput.value = '';
                });
            }

            form.addEventListener('submit', function (event) {
                syncContent();

                if (!editorHasText()) {
                    event.preventDefault();
                    window.alert('Isi surat masih kosong.');
                }
            });

            syncContent();

            window.requestAnimationFrame(function () {
                fitPreview();
                sendPreview();
            });
        })();
    </script>
@endpush
