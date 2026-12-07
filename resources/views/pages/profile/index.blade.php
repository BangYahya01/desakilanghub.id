@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Detail Profil</h1>
        <p class="mt-1 text-sm text-gray-500">Perbarui nama tampilan akun Anda.</p>
    </div>

    <div class="ak-card max-w-xl">
        <div class="ak-card-body">
            <form action="/profile" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="ak-label">Nama Lengkap</label>
                    <input type="text" id="name" name="name"
                        value="{{ old('name', auth()->user()->name) }}"
                        class="ak-input @error('name') ak-input-error @enderror" required>
                    @error('name')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="ak-label">Email</label>
                    <input type="email" id="email" value="{{ auth()->user()->email }}"
                        class="ak-input cursor-not-allowed bg-gray-50 text-gray-500" readonly>
                    <p class="ak-help">Email tidak dapat diubah sendiri. Hubungi administrator bila perlu.</p>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-100 pt-5">
                    <a href="/dashboard" class="ak-btn ak-btn-secondary">Kembali</a>
                    <button type="submit" class="ak-btn ak-btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
