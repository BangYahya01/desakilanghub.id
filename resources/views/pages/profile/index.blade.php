@extends('layouts.app')

@section('content')
    <!-- Page Title -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Profil</h1>
    </div>

    <form action="/profile" method="post">
        @csrf
        @method('PUT')

        <div class="p-4 bg-white shadow-sm rounded">

            <div class="mb-4">
                <label for="name" class="fw-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" id="name"
                    class="form-control form-control-lg @error('name') is-invalid @enderror"
                    value="{{ old('name', auth()->user()->name) }}">
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="fw-bold mb-2">Email</label>
                <input type="email" name="email" id="email" class="form-control form-control-lg"
                    value="{{ auth()->user()->email }}" readonly>
            </div>

            <div class="d-flex justify-content-end" style="gap: 10px;">
                <a href="/dashboard" class="btn btn-secondary px-4 py-2">Kembali</a>
                <button type="submit" class="btn btn-primary px-4 py-2">Simpan Perubahan</button>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif
@endsection
