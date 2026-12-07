@extends('layouts.app')

@section('title', 'Ubah Penduduk')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Ubah Penduduk</h1>
            <p class="mt-1 text-sm text-gray-500">Perbarui data kependudukan {{ $resident->name }}.</p>
        </div>
        <a href="/resident" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="ak-card max-w-3xl">
        <div class="ak-card-body">
            <form action="/resident/{{ $resident->id }}" method="POST">
                @csrf
                @method('PUT')
                @include('pages.resident._form', ['resident' => $resident])

                <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
                    <button type="submit" class="ak-btn ak-btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="/resident" class="ak-btn ak-btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
