@extends('layouts.app')

@section('title', 'Setujui Akun & Tambah Penduduk')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Setujui Akun &amp; Tambah Penduduk</h1>
            <p class="mt-1 text-sm text-gray-500">Lengkapi data penduduk agar akun warga dapat digunakan untuk aduan.</p>
        </div>
        <a href="/account-request" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if ($existingResident)
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-800">
            <i class="fas fa-triangle-exclamation mt-0.5 text-amber-500"></i>
            <p class="text-sm">
                <strong>Peringatan:</strong> sudah ada data penduduk dengan nama
                "{{ $existingResident->name }}". Pastikan data yang akan ditambahkan berbeda atau gunakan data yang sudah ada.
            </p>
        </div>
    @endif

    <div class="ak-card mb-6">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Informasi Akun</h2>
            <span class="ak-badge ak-badge-warning">{{ ucfirst($user->status) }}</span>
        </div>
        <div class="ak-card-body grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Nama</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $user->name }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Email</p>
                <p class="mt-1 text-gray-700">{{ $user->email }}</p>
            </div>
        </div>
    </div>

    <form action="/user/{{ $user->id }}/approve" method="POST">
        @csrf

        <div class="ak-card">
            <div class="ak-card-head">
                <h2 class="ak-card-title">Data Penduduk</h2>
            </div>
            <div class="ak-card-body">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="nik" class="ak-label">NIK <span class="text-red-500">*</span></label>
                        <input type="text" id="nik" name="nik" maxlength="16" inputmode="numeric"
                            value="{{ old('nik') }}"
                            class="ak-input font-mono tracking-wide @error('nik') ak-input-error @enderror"
                            placeholder="Masukkan 16 digit NIK" required>
                        @error('nik')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="ak-label">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" id="name" name="name" maxlength="100"
                            value="{{ old('name', $user->name) }}"
                            class="ak-input @error('name') ak-input-error @enderror" required>
                        @error('name')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="gender" class="ak-label">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select id="gender" name="gender" class="ak-input @error('gender') ak-input-error @enderror" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="birth_date" class="ak-label">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                            class="ak-input @error('birth_date') ak-input-error @enderror" required>
                        @error('birth_date')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="birth_place" class="ak-label">Tempat Lahir <span class="text-red-500">*</span></label>
                        <input type="text" id="birth_place" name="birth_place" maxlength="100"
                            value="{{ old('birth_place') }}"
                            class="ak-input @error('birth_place') ak-input-error @enderror" required>
                        @error('birth_place')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="address" class="ak-label">Alamat <span class="text-red-500">*</span></label>
                        <textarea id="address" name="address" rows="3" maxlength="700"
                            class="ak-input @error('address') ak-input-error @enderror" required>{{ old('address') }}</textarea>
                        @error('address')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="religion" class="ak-label">Agama</label>
                        <select id="religion" name="religion" class="ak-input @error('religion') ak-input-error @enderror">
                            <option value="">-- Pilih Agama --</option>
                            @foreach (['Islam', 'Kristen', 'Katholik', 'Hindu', 'Budha', 'Konghucu', 'Lainnya'] as $religion)
                                <option value="{{ $religion }}"
                                    {{ old('religion') == $religion ? 'selected' : '' }}>{{ $religion }}</option>
                            @endforeach
                        </select>
                        @error('religion')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="marital_status" class="ak-label">Status Perkawinan <span class="text-red-500">*</span></label>
                        <select id="marital_status" name="marital_status"
                            class="ak-input @error('marital_status') ak-input-error @enderror" required>
                            <option value="">-- Pilih Status --</option>
                            @foreach (['single' => 'Belum Menikah', 'married' => 'Menikah', 'divorced' => 'Cerai', 'widowed' => 'Janda/Duda'] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('marital_status') == $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('marital_status')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="occupation" class="ak-label">Pekerjaan</label>
                        <input type="text" id="occupation" name="occupation" maxlength="100"
                            value="{{ old('occupation') }}"
                            class="ak-input @error('occupation') ak-input-error @enderror">
                        @error('occupation')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="ak-label">Telepon</label>
                        <input type="text" id="phone" name="phone" maxlength="15" inputmode="numeric"
                            value="{{ old('phone') }}" class="ak-input @error('phone') ak-input-error @enderror"
                            placeholder="08xxxxxxxxxx">
                        @error('phone')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <button type="submit" class="ak-btn ak-btn-primary">
                <i class="fas fa-check"></i> Setujui Akun &amp; Simpan Penduduk
            </button>
            <a href="/account-request" class="ak-btn ak-btn-secondary">Batal</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            var nik = document.getElementById('nik');
            var phone = document.getElementById('phone');

            if (nik) {
                nik.addEventListener('input', function () {
                    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16);
                });
            }

            if (phone) {
                phone.addEventListener('input', function () {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });
            }
        })();
    </script>
@endpush
