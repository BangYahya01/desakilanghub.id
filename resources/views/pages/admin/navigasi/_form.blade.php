@php
    $item = $item ?? null;
    $currentUrl = old('url', $item->url ?? '/');
    $knownUrls = $knownUrls ?? [];
    $isKnown = array_key_exists($currentUrl, $knownUrls);
@endphp

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label for="label" class="ak-label">Label Menu <span class="text-red-500">*</span></label>
        <input type="text" id="label" name="label" value="{{ old('label', $item->label ?? '') }}"
            class="ak-input @error('label') ak-input-error @enderror" placeholder="Contoh: Profil Desa" required>
        @error('label')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="url_preset" class="ak-label">Pilih Halaman</label>
        <select id="url_preset" class="ak-input">
            <option value="__custom__" {{ $isKnown ? '' : 'selected' }}>— Lainnya / isi URL manual —</option>
            @foreach (($urlOptions ?? []) as $group => $links)
                <optgroup label="{{ $group }}">
                    @foreach ($links as $value => $label)
                        <option value="{{ $value }}" {{ $currentUrl === $value ? 'selected' : '' }}>
                            {{ $label }} ({{ $value }})
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        <p class="ak-help">Pilih dari halaman yang sudah tersedia, atau pilih "Lainnya" untuk mengetik URL sendiri.</p>
    </div>

    <div>
        <label for="url" class="ak-label">URL Tujuan <span class="text-red-500">*</span></label>
        <input type="text" id="url" name="url" value="{{ $currentUrl }}"
            class="ak-input @error('url') ak-input-error @enderror" placeholder="/profil-desa" required>
        <p class="ak-help">
            Bisa juga tautan eksternal <code class="rounded bg-gray-50 px-1">https://...</code> atau anchor
            <code class="rounded bg-gray-50 px-1">#layanan</code>.
        </p>
        @error('url')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sort_order" class="ak-label">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" min="0" max="999"
            value="{{ old('sort_order', $item->sort_order ?? ($nextOrder ?? 0)) }}"
            class="ak-input @error('sort_order') ak-input-error @enderror">
        <p class="ak-help">Angka lebih kecil tampil lebih dulu.</p>
        @error('sort_order')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col justify-end gap-2.5 md:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-gray-700">
            <input type="checkbox" name="is_active" value="1"
                class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
            Tampilkan pada navigasi publik
        </label>

        <input type="hidden" name="open_in_new_tab" value="0">
        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-gray-700">
            <input type="checkbox" name="open_in_new_tab" value="1"
                class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                {{ old('open_in_new_tab', $item->open_in_new_tab ?? false) ? 'checked' : '' }}>
            Buka di tab baru
        </label>
    </div>
</div>

@include('pages.admin.partials.url-picker-script', ['presetId' => 'url_preset', 'inputId' => 'url'])
