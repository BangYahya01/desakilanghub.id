@php
    $stop = $stop ?? null;
    $currentHref = old('href', $stop->href ?? '/');
    $knownUrls = $knownUrls ?? [];
    $isKnown = array_key_exists($currentHref, $knownUrls);
@endphp

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label for="title" class="ak-label">Judul Kartu <span class="text-red-500">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $stop->title ?? '') }}"
            class="ak-input @error('title') ak-input-error @enderror" placeholder="Contoh: Profil Desa" required>
        @error('title')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tag" class="ak-label">Etape / Tag</label>
        <input type="text" id="tag" name="tag" value="{{ old('tag', $stop->tag ?? '') }}"
            class="ak-input @error('tag') ak-input-error @enderror" placeholder="Contoh: Informasi Umum">
        @error('tag')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="ak-label">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
            class="ak-input @error('description') ak-input-error @enderror"
            placeholder="Penjelasan singkat isi kartu...">{{ old('description', $stop->description ?? '') }}</textarea>
        @error('description')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="icon" class="ak-label">Ikon</label>
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500">
                <i id="icon-preview" class="fas {{ old('icon', $stop->icon_class ?? 'fa-route') }}"></i>
            </span>
            <input type="text" id="icon" name="icon" value="{{ old('icon', $stop->icon ?? 'fa-route') }}"
                class="ak-input @error('icon') ak-input-error @enderror" placeholder="fa-route">
        </div>
        <p class="ak-help">Kelas Font Awesome tanpa awalan "fas", contoh: <code class="rounded bg-gray-50 px-1">fa-home</code>,
            <code class="rounded bg-gray-50 px-1">fa-users</code>, <code class="rounded bg-gray-50 px-1">fa-newspaper</code>.</p>
        @error('icon')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sort_order" class="ak-label">Urutan Tampil</label>
        <input type="number" id="sort_order" name="sort_order" min="0" max="999"
            value="{{ old('sort_order', $stop->sort_order ?? ($nextOrder ?? 0)) }}"
            class="ak-input @error('sort_order') ak-input-error @enderror">
        <p class="ak-help">Angka lebih kecil tampil lebih dulu.</p>
        @error('sort_order')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="href_preset" class="ak-label">Pilih Halaman</label>
        <select id="href_preset" class="ak-input">
            <option value="__custom__" {{ $isKnown ? '' : 'selected' }}>— Lainnya / isi URL manual —</option>
            @foreach (($urlOptions ?? []) as $group => $links)
                <optgroup label="{{ $group }}">
                    @foreach ($links as $value => $label)
                        <option value="{{ $value }}" {{ $currentHref === $value ? 'selected' : '' }}>
                            {{ $label }} ({{ $value }})
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label for="href" class="ak-label">URL Tujuan <span class="text-red-500">*</span></label>
        <input type="text" id="href" name="href" value="{{ $currentHref }}"
            class="ak-input @error('href') ak-input-error @enderror" placeholder="/profil-desa" required>
        <p class="ak-help">Bisa tautan internal, anchor <code class="rounded bg-gray-50 px-1">#rute</code>, atau
            alamat lengkap <code class="rounded bg-gray-50 px-1">https://...</code>.</p>
        @error('href')
            <p class="ak-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col justify-end gap-2.5 md:col-span-2">
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-gray-700">
            <input type="checkbox" name="is_active" value="1"
                class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                {{ old('is_active', $stop->is_active ?? true) ? 'checked' : '' }}>
            Tampilkan kartu ini di beranda
        </label>

        <input type="hidden" name="open_in_new_tab" value="0">
        <label class="inline-flex cursor-pointer items-center gap-2 text-sm font-medium text-gray-700">
            <input type="checkbox" name="open_in_new_tab" value="1"
                class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                {{ old('open_in_new_tab', $stop->open_in_new_tab ?? false) ? 'checked' : '' }}>
            Buka di tab baru
        </label>
    </div>
</div>

@include('pages.admin.partials.url-picker-script', ['presetId' => 'href_preset', 'inputId' => 'href'])

<script>
    (function () {
        var iconInput = document.getElementById('icon');
        var preview = document.getElementById('icon-preview');
        if (!iconInput || !preview) return;

        iconInput.addEventListener('input', function () {
            var value = iconInput.value.trim() || 'fa-route';
            preview.className = 'fas ' + value;
        });
    })();
</script>
