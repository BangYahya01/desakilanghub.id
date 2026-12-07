@extends('layouts.app')

@section('title', 'Tambah Penduduk')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Tambah Penduduk</h1>
            <p class="mt-1 text-sm text-gray-500">Masukkan data kependudukan baru ke dalam sistem desa.</p>
        </div>
        <a href="/resident" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="ak-card max-w-3xl">
        <div class="ak-card-body">
            <form action="/resident" method="POST">
                @csrf
                @include('pages.resident._form', ['resident' => null])

                <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
                    <button type="submit" class="ak-btn ak-btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="/resident" class="ak-btn ak-btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
