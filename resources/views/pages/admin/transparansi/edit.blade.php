@extends('layouts.app')

@section('title', 'Edit Dokumen Publik')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Edit Dokumen Publik</h1>
            <p class="mt-1 text-sm text-gray-500">Perbarui informasi dan berkas dokumen publik.</p>
        </div>
        <a href="/admin/transparansi" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="ak-card max-w-2xl">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Form Edit Dokumen</h2>
        </div>
        <div class="ak-card-body">
            <form action="/admin/transparansi/{{ $document->id }}" method="POST" enctype="multipart/form-data"
                class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="category" class="ak-label">Kategori <span class="text-red-500">*</span></label>
                    <select id="category" name="category" class="ak-input @error('category') ak-input-error @enderror" required>
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}"
                                {{ old('category', $document->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="title" class="ak-label">Judul Dokumen <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $document->title) }}"
                        class="ak-input @error('title') ak-input-error @enderror" required>
                    @error('title')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="year" class="ak-label">Tahun</label>
                    <input type="number" id="year" name="year" value="{{ old('year', $document->year) }}"
                        min="2000" max="2100" class="ak-input @error('year') ak-input-error @enderror">
                    @error('year')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="ak-label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4"
                        class="ak-input @error('description') ak-input-error @enderror">{{ old('description', $document->description) }}</textarea>
                    @error('description')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="file" class="ak-label">Berkas Baru <span class="font-normal text-gray-400">(biarkan kosong bila tidak diganti)</span></label>
                    <input type="file" id="file" name="file"
                        class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-100">
                    <p class="ak-help">PDF, DOC/DOCX, XLS/XLSX, PPT/PPTX, ZIP/RAR, JPG, PNG. Maksimal 10MB.</p>
                    @error('file')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror

                    @if ($document->file_path)
                        <a href="{{ asset($document->file_path) }}" target="_blank" rel="noopener"
                            class="mt-3 inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-download text-emerald-600"></i> Unduh berkas saat ini
                        </a>
                    @endif
                </div>

                <label class="flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                    <input type="checkbox" id="published" name="published" value="1"
                        class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                        {{ old('published', $document->published) ? 'checked' : '' }}>
                    <span class="text-sm font-medium text-gray-700">Tampilkan di halaman publik</span>
                </label>

                <div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
                    <button type="submit" class="ak-btn ak-btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="/admin/transparansi" class="ak-btn ak-btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
