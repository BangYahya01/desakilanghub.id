@php
    $official = $official ?? null;
@endphp

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="photo" class="ak-label">Foto <span class="font-normal text-gray-400">(opsional)</span></label>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
            <div
                class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-gray-100 bg-gray-50">
                @if ($official?->photo_url)
                    <img src="{{ $official->photo_url }}" alt="Foto {{ $official->name }}"
                        class="h-full w-full object-cover">
                @else
                    <span class="text-2xl font-bold text-gray-300">{{ $official?->initials ?? '?' }}</span>
                @endif
            </div>
            <div class="flex-1">
                <input type="file" id="photo" name="photo" accept="image/*"
                    class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-white text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-gray-700 hover:file:bg-gray-100">
                <p class="ak-help">
                    Format JPG, PNG, atau WebP. Maksimal 2 MB.
                    @if ($official?->photo_url)
                        Biarkan kosong bila tidak diganti.
                    @endif
                </p>
                @error('photo')
                    <p class="ak-error">{{ $message }}</p>
                @enderror
                @if ($official?->photo_url)
                    <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-red-600">
                        <input type="checkbox" name="remove_photo" value="1"
                            class="h-3.5 w-3.5 rounded border-gray-300 text-red-600 focus:ring-red-500">
                        Hapus foto saat ini
                    </label>
                @endif
            </div>
        </div>
    </div>

    <div>
        <label for="name" class="ak-label">Nama <span class="text-red-500">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $official->name ?? '') }}"
            class="ak-input @error('name') ak-input-error @enderror" placeholder="Nama lengkap" required>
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
