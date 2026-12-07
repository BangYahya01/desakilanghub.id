@php
    $official = $official ?? null;
@endphp

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="ak-label">Nama <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $official->name ?? '') }}"
            class="ak-input @error('name') ak-input-error @enderror" placeholder="Nama lengkap" required>
        <p class="ak-help">Boleh dikosongkan bila nama pejabat belum diketahui.</p>
        @error('name')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="position" class="ak-label">Jabatan <span class="text-red-500">*</span></label>
        <input type="text" id="position" name="position"
            value="{{ old('position', $official->position ?? '') }}"
            class="ak-input @error('position') ak-input-error @enderror"
            placeholder="Contoh: Kaur Pemerintahan" required>
        @error('position')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="category" class="ak-label">Kategori <span class="text-red-500">*</span></label>
        <select id="category" name="category" class="ak-input @error('category') ak-input-error @enderror" required>
            @foreach ($categories as $key => $label)
                <option value="{{ $key }}"
                    {{ old('category', $official->category ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('category')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="period" class="ak-label">Periode</label>
            <input type="text" id="period" name="period"
                value="{{ old('period', $official->period ?? '') }}"
                class="ak-input @error('period') ak-input-error @enderror" placeholder="2021 – 2027">
            @error('period')
                <p class="ak-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="sort_order" class="ak-label">Urutan Tampil</label>
            <input type="number" id="sort_order" name="sort_order" min="0" max="999"
                value="{{ old('sort_order', $official->sort_order ?? 0) }}"
                class="ak-input @error('sort_order') ak-input-error @enderror">
            @error('sort_order')
                <p class="ak-error">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
