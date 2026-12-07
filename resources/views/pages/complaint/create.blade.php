@extends('layouts.app')

@section('title', isset($complaint) ? 'Edit Aduan' : 'Buat Aduan')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                {{ isset($complaint) ? 'Edit Aduan' : 'Buat Aduan' }}
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                {{ isset($complaint) ? 'Perbarui isi aduan sebelum diproses petugas.' : 'Sampaikan keluhan, saran, atau aspirasi Anda kepada pemerintah desa.' }}
            </p>
        </div>
        <a href="/complaint" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="ak-card max-w-3xl">
        <div class="ak-card-body">
            <form action="{{ isset($complaint) ? '/complaint/' . $complaint->id : '/complaint' }}" method="POST"
                enctype="multipart/form-data" class="space-y-5">
                @csrf
                @if (isset($complaint))
                    @method('PUT')
                @endif

                <div>
                    <label for="title" class="ak-label">Judul <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title"
                        value="{{ old('title', $complaint->title ?? '') }}"
                        class="ak-input @error('title') ak-input-error @enderror" required>
                    @error('title')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="ak-label">Isi Aduan <span class="text-red-500">*</span></label>
                    <textarea id="content" name="content" rows="8"
                        class="ak-input @error('content') ak-input-error @enderror" required>{{ old('content', $complaint->content ?? '') }}</textarea>
                    @error('content')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="photo_prof" class="ak-label">Bukti Foto</label>
                    <input type="file" id="photo_prof" name="photo_prof" accept="image/*"
                        class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-100">
                    <p class="ak-help">Opsional. Format gambar, maksimal 2MB.</p>
                    @error('photo_prof')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror

                    @if (isset($complaint) && $complaint->photo_prof)
                        <div class="mt-3 inline-flex flex-col gap-1.5 rounded-xl border border-gray-100 bg-gray-50 p-2">
                            <img src="{{ asset('storage/' . $complaint->photo_prof) }}" alt="Foto bukti"
                                class="h-28 w-44 rounded-lg object-cover">
                            <span class="px-1 text-[11px] font-medium text-gray-500">Foto saat ini</span>
                        </div>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
                    <button type="submit" class="ak-btn ak-btn-primary">
                        <i class="fas fa-paper-plane"></i> {{ isset($complaint) ? 'Perbarui Aduan' : 'Kirim Aduan' }}
                    </button>
                    <a href="/complaint" class="ak-btn ak-btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
