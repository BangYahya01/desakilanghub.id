@php
    $resident = $resident ?? null;
@endphp

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label for="nik" class="ak-label">NIK <span class="text-red-500">*</span></label>
        <input type="text" inputmode="numeric" id="nik" name="nik" maxlength="16"
            value="{{ old('nik', $resident->nik ?? '') }}"
            class="ak-input font-mono tracking-wide @error('nik') ak-input-error @enderror"
            placeholder="16 digit NIK" required>
        @error('nik')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="ak-label">Nama Lengkap <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $resident->name ?? '') }}"
            class="ak-input @error('name') ak-input-error @enderror" required>
        @error('name')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="gender" class="ak-label">Jenis Kelamin <span class="text-red-500">*</span></label>
        <select id="gender" name="gender" class="ak-input @error('gender') ak-input-error @enderror" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="male" {{ old('gender', $resident->gender ?? '') === 'male' ? 'selected' : '' }}>Laki-laki</option>
            <option value="female" {{ old('gender', $resident->gender ?? '') === 'female' ? 'selected' : '' }}>Perempuan</option>
        </select>
        @error('gender')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="birth_date" class="ak-label">Tanggal Lahir</label>
        <input type="date" id="birth_date" name="birth_date"
            value="{{ old('birth_date', $resident->birth_date ?? '') }}"
            class="ak-input @error('birth_date') ak-input-error @enderror">
        @error('birth_date')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="birth_place" class="ak-label">Tempat Lahir</label>
        <input type="text" id="birth_place" name="birth_place"
            value="{{ old('birth_place', $resident->birth_place ?? '') }}"
            class="ak-input @error('birth_place') ak-input-error @enderror">
        @error('birth_place')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="phone" class="ak-label">Telepon</label>
        <input type="text" inputmode="numeric" id="phone" name="phone"
            value="{{ old('phone', $resident->phone ?? '') }}"
            class="ak-input @error('phone') ak-input-error @enderror" placeholder="08xxxxxxxxxx">
        @error('phone')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="address" class="ak-label">Alamat</label>
        <textarea id="address" name="address" rows="3"
            class="ak-input @error('address') ak-input-error @enderror">{{ old('address', $resident->address ?? '') }}</textarea>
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
                    {{ old('religion', $resident->religion ?? '') === $religion ? 'selected' : '' }}>{{ $religion }}</option>
            @endforeach
        </select>
        @error('religion')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="marital_status" class="ak-label">Status Perkawinan</label>
        <select id="marital_status" name="marital_status"
            class="ak-input @error('marital_status') ak-input-error @enderror">
            <option value="">-- Pilih Status --</option>
            @foreach (['single' => 'Belum Menikah', 'married' => 'Menikah', 'divorced' => 'Cerai', 'widowed' => 'Janda/Duda'] as $value => $label)
                <option value="{{ $value }}"
                    {{ old('marital_status', $resident->marital_status ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('marital_status')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="occupation" class="ak-label">Pekerjaan</label>
        <input type="text" id="occupation" name="occupation"
            value="{{ old('occupation', $resident->occupation ?? '') }}"
            class="ak-input @error('occupation') ak-input-error @enderror">
        @error('occupation')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status" class="ak-label">Status Penduduk <span class="text-red-500">*</span></label>
        <select id="status" name="status" class="ak-input @error('status') ak-input-error @enderror" required>
            <option value="">-- Pilih Status --</option>
            @foreach (['active' => 'Aktif', 'moved' => 'Pindah', 'deceased' => 'Almarhum'] as $value => $label)
                <option value="{{ $value }}"
                    {{ old('status', $resident->status ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>
</div>
