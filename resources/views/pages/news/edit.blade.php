@extends('layouts.app')

@section('title', 'Edit Berita')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Edit Berita</h1>
            <p class="mt-1 text-sm text-gray-500">Perbarui isi dan status publikasi berita.</p>
        </div>
        <a href="/admin/news" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="ak-card max-w-3xl">
        <div class="ak-card-body">
            <form action="/admin/news/{{ $news->id }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="ak-label">Judul <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $news->title) }}"
                        class="ak-input @error('title') ak-input-error @enderror" required>
                    @error('title')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="summary" class="ak-label">Ringkasan</label>
                    <textarea id="summary" name="summary" rows="3"
                        class="ak-input @error('summary') ak-input-error @enderror">{{ old('summary', $news->summary) }}</textarea>
                    @error('summary')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="ak-label">Isi Berita</label>
                    <textarea id="content" name="content" rows="8"
                        class="ak-input @error('content') ak-input-error @enderror">{{ old('content', $news->content) }}</textarea>
                    @error('content')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="ak-label">Gambar Baru <span class="font-normal text-gray-400">(biarkan kosong bila tidak diganti)</span></label>
                    <input type="file" id="image" name="image" accept="image/*"
                        class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-100">
                    @error('image')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror

                    @if ($news->image_path)
                        <div class="mt-3 inline-flex flex-col gap-1.5 rounded-xl border border-gray-100 bg-gray-50 p-2">
                            <img src="{{ asset($news->image_path) }}" alt="Gambar berita"
                                class="h-32 w-52 rounded-lg object-cover">
                            <span class="px-1 text-[11px] font-medium text-gray-500">Gambar saat ini</span>
                        </div>
                    @endif
                </div>

                <label class="flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                    <input type="checkbox" id="published" name="published" value="1"
                        class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                        {{ old('published', $news->published) ? 'checked' : '' }}>
                    <span class="text-sm font-medium text-gray-700">Publikasikan berita ini</span>
                </label>

                <div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
                    <button type="submit" class="ak-btn ak-btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="/admin/news" class="ak-btn ak-btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
