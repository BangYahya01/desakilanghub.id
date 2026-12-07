@extends('layouts.app')

@section('title', 'Ubah Password')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">Ubah Password</h1>
        <p class="mt-1 text-sm text-gray-500">Gunakan kombinasi password yang kuat dan mudah Anda ingat.</p>
    </div>

    <div class="ak-card max-w-xl">
        <div class="ak-card-body">
            <form action="/change-password" method="POST" class="space-y-5">
                @csrf
                @method('POST')

                <div>
                    <label for="old_password" class="ak-label">Password Lama</label>
                    <input type="password" id="old_password" name="old_password"
                        class="ak-input @error('old_password') ak-input-error @enderror"
                        autocomplete="current-password" required>
                    @error('old_password')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="ak-label">Password Baru</label>
                    <input type="password" id="new_password" name="new_password"
                        class="ak-input @error('new_password') ak-input-error @enderror"
                        autocomplete="new-password" required>
                    <p class="ak-help">Minimal 8 karakter.</p>
                    @error('new_password')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-100 pt-5">
                    <a href="/dashboard" class="ak-btn ak-btn-secondary">Kembali</a>
                    <button type="submit" class="ak-btn ak-btn-primary">
                        <i class="fas fa-key"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
