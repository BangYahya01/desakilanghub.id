@extends('layouts.app')

@section('title', 'Edit Menu Navigasi')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Edit Menu Navigasi</h1>
            <p class="mt-1 text-sm text-gray-500">Perbarui label, tujuan, atau status tampil menu ini.</p>
        </div>
        <a href="/admin/navigasi" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="ak-card max-w-3xl">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Form Edit Menu</h2>
        </div>
        <div class="ak-card-body">
            <form action="/admin/navigasi/{{ $item->id }}" method="POST">
                @csrf
                @method('PUT')
                @include('pages.admin.navigasi._form', ['item' => $item, 'nextOrder' => $nextOrder])

                <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-5">
                    <button type="submit" class="ak-btn ak-btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="/admin/navigasi" class="ak-btn ak-btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
