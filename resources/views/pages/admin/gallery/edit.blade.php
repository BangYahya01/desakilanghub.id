@extends('layouts.app')

@section('title', 'Edit Foto Galeri')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Edit Foto Galeri</h1>
            <p class="mt-1 text-sm text-gray-500">Perbarui informasi foto galeri desa.</p>
        </div>
        <a href="/admin/gallery" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="ak-card max-w-2xl">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Form Edit Foto</h2>
        </div>
        <div class="ak-card-body">
            <form action="/admin/gallery/{{ $gallery->id }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="ak-label">Judul <span class="font-normal text-gray-400">(opsional)</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}"
                        class="ak-input @error('title') ak-input-error @enderror" placeholder="Masukkan judul foto">
                    @error('title')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="ak-label">Foto Baru <span class="font-normal text-gray-400">(biarkan kosong bila tidak diganti)</span></label>
                    <input type="file" id="image" name="image" accept="image/*"
                        class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-100">
                    <p class="ak-help">Format JPG, JPEG, atau PNG. Maksimal 2MB.</p>
                    @error('image')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror

                    @if ($gallery->image)
                        <div class="mt-3 inline-flex flex-col gap-1.5 rounded-xl border border-gray-100 bg-gray-50 p-2">
                            <img src="{{ asset($gallery->image) }}" alt="Foto saat ini"
                                class="h-28 w-44 rounded-lg object-cover">
                            <span class="px-1 text-[11px] font-medium text-gray-500">Foto saat ini</span>
                        </div>
                    @endif
                </div>

                <div>
                    <label for="description" class="ak-label">Deskripsi <span class="font-normal text-gray-400">(opsional)</span></label>
                    <textarea id="description" name="description" rows="4"
                        class="ak-input @error('description') ak-input-error @enderror"
                        placeholder="Masukkan deskripsi foto">{{ old('description', $gallery->description) }}</textarea>
                    @error('description')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
                    <button type="submit" class="ak-btn ak-btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="/admin/gallery" class="ak-btn ak-btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
