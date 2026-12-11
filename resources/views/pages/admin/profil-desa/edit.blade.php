@extends('layouts.app')

@section('title', 'Profil Desa')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Profil Desa</h1>
            <p class="mt-1 text-sm text-gray-500">
                Data ini dipakai halaman <span class="font-medium text-gray-700">/profil-desa</span>,
                <span class="font-medium text-gray-700">/kontak-operasional</span>, dan footer portal.
            </p>
        </div>
        <a href="/profil-desa" target="_blank" rel="noopener" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-up-right-from-square"></i> Lihat Halaman Publik
        </a>
    </div>

    <form action="/admin/profil-desa" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="ak-card">
            <div class="ak-card-head">
                <h2 class="ak-card-title">Identitas &amp; Wilayah</h2>
            </div>
            <div class="ak-card-body grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label for="village_name" class="ak-label">Nama Desa <span class="text-red-500">*</span></label>
                    <input type="text" id="village_name" name="village_name"
                        value="{{ old('village_name', $profile->village_name) }}"
                        class="ak-input @error('village_name') ak-input-error @enderror" required>
                    @error('village_name')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="district" class="ak-label">Kecamatan</label>
                    <input type="text" id="district" name="district"
                        value="{{ old('district', $profile->district) }}"
                        class="ak-input @error('district') ak-input-error @enderror">
                    @error('district')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="regency" class="ak-label">Kabupaten</label>
                    <input type="text" id="regency" name="regency" value="{{ old('regency', $profile->regency) }}"
                        class="ak-input @error('regency') ak-input-error @enderror">
                    @error('regency')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="province" class="ak-label">Provinsi</label>
                    <input type="text" id="province" name="province" value="{{ old('province', $profile->province) }}"
                        class="ak-input @error('province') ak-input-error @enderror">
                    @error('province')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4 md:col-span-2 md:grid-cols-4">
                    <div>
                        <label for="area" class="ak-label">Luas Wilayah</label>
                        <input type="text" id="area" name="area" value="{{ old('area', $profile->area) }}"
                            class="ak-input @error('area') ak-input-error @enderror" placeholder="190 Ha">
                        @error('area')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="hamlets_count" class="ak-label">Jumlah Dusun</label>
                        <input type="number" id="hamlets_count" name="hamlets_count" min="0" max="999"
                            value="{{ old('hamlets_count', $profile->hamlets_count) }}"
                            class="ak-input @error('hamlets_count') ak-input-error @enderror">
                        @error('hamlets_count')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="families_count" class="ak-label">Jumlah KK</label>
                        <input type="number" id="families_count" name="families_count" min="0" max="999999"
                            value="{{ old('families_count', $profile->families_count) }}"
                            class="ak-input @error('families_count') ak-input-error @enderror">
                        <p class="ak-help">Kosongkan bila belum diketahui.</p>
                        @error('families_count')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <span class="ak-label">Jumlah Penduduk</span>
                        <div
                            class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                            <p class="text-2xl font-bold text-gray-900">
                                {{ number_format($populationCount ?? 0, 0, ',', '.') }}
                                <span class="text-sm font-medium text-gray-500">jiwa</span>
                            </p>
                            <a href="/resident" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                                Kelola Data Penduduk
                            </a>
                        </div>
                        <p class="ak-help">Dihitung otomatis dari data penduduk berstatus aktif.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="ak-card">
            <div class="ak-card-head">
                <h2 class="ak-card-title">Logo Kop Surat</h2>
            </div>
            <div class="ak-card-body grid grid-cols-1 gap-5 md:grid-cols-[160px_1fr] md:items-start">
                <div>
                    <span class="ak-label">Logo Saat Ini</span>
                    <div
                        class="flex h-32 w-32 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50 p-3">
                        @if ($profile->logoUrl())
                            <img src="{{ $profile->logoUrl() }}" alt="Logo {{ $profile->village_name }}"
                                class="max-h-full max-w-full object-contain">
                        @else
                            <span class="text-center text-[11px] text-gray-400">
                                <i class="fas fa-image mb-1 block text-lg"></i>
                                Belum ada logo
                            </span>
                        @endif
                    </div>
                </div>

                <div class="space-y-3">
                    <div>
                        <label for="logo" class="ak-label">Unggah Logo Baru</label>
                        <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp"
                            class="block w-full cursor-pointer rounded-lg border border-gray-200 bg-white text-sm text-gray-600 file:mr-3 file:cursor-pointer file:border-0 file:bg-emerald-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100 @error('logo') border-red-400 @enderror">
                        <p class="ak-help">
                            Logo ini otomatis tampil di kop surat Layanan Surat. Format JPG, PNG, atau WebP,
                            maksimal 2 MB. Logo dari file Word tidak ikut terimpor, jadi cukup unggah sekali di sini.
                        </p>
                        @error('logo')
                            <p class="ak-error">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($profile->logoUrl())
                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                            <input type="checkbox" name="remove_logo" value="1"
                                class="mt-0.5 h-4 w-4 rounded border-gray-300 text-red-600 focus:ring-red-500">
                            <span>
                                <span class="block text-sm font-semibold text-gray-800">Hapus logo</span>
                                <span class="mt-0.5 block text-xs text-gray-500">
                                    Centang bila kop surat ingin ditampilkan tanpa logo.
                                </span>
                            </span>
                        </label>
                    @endif
                </div>
            </div>
        </div>

        <div class="ak-card">
            <div class="ak-card-head">
                <h2 class="ak-card-title">Sejarah, Visi &amp; Misi</h2>
            </div>
            <div class="ak-card-body space-y-5">
                <div>
                    <label for="history" class="ak-label">Sejarah Desa</label>
                    <textarea id="history" name="history" rows="6"
                        class="ak-input @error('history') ak-input-error @enderror"
                        placeholder="Pisahkan antar paragraf dengan satu baris kosong">{{ old('history', $profile->history) }}</textarea>
                    @error('history')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="vision" class="ak-label">Visi</label>
                    <textarea id="vision" name="vision" rows="2"
                        class="ak-input @error('vision') ak-input-error @enderror">{{ old('vision', $profile->vision) }}</textarea>
                    @error('vision')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="mission" class="ak-label">Misi</label>
                    <textarea id="mission" name="mission" rows="5"
                        class="ak-input @error('mission') ak-input-error @enderror"
                        placeholder="Satu misi per baris">{{ old('mission', $profile->mission) }}</textarea>
                    <p class="ak-help">Tulis satu poin misi pada setiap baris.</p>
                    @error('mission')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="ak-card">
            <div class="ak-card-head">
                <h2 class="ak-card-title">Kontak, Jam Pelayanan &amp; Peta</h2>
            </div>
            <div class="ak-card-body grid grid-cols-1 gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="address" class="ak-label">Alamat Kantor Desa</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $profile->address) }}"
                        class="ak-input @error('address') ak-input-error @enderror">
                    @error('address')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="ak-label">Telepon / WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $profile->phone) }}"
                        class="ak-input @error('phone') ak-input-error @enderror" placeholder="0838-3167-1252">
                    @error('phone')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="ak-label">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}"
                        class="ak-input @error('email') ak-input-error @enderror">
                    @error('email')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="office_hours_weekday" class="ak-label">Jam Pelayanan Hari Kerja</label>
                    <input type="text" id="office_hours_weekday" name="office_hours_weekday"
                        value="{{ old('office_hours_weekday', $profile->office_hours_weekday) }}"
                        class="ak-input @error('office_hours_weekday') ak-input-error @enderror"
                        placeholder="Senin – Kamis 08.00 – 16.00 WITA">
                    @error('office_hours_weekday')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="office_hours_weekend" class="ak-label">Jam Pelayanan Akhir Pekan</label>
                    <input type="text" id="office_hours_weekend" name="office_hours_weekend"
                        value="{{ old('office_hours_weekend', $profile->office_hours_weekend) }}"
                        class="ak-input @error('office_hours_weekend') ak-input-error @enderror"
                        placeholder="Jumat – Sabtu 08.00 – 11.00 WITA">
                    @error('office_hours_weekend')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="map_embed" class="ak-label">URL Embed Peta (Google Maps)</label>
                    <textarea id="map_embed" name="map_embed" rows="3"
                        class="ak-input @error('map_embed') ak-input-error @enderror"
                        placeholder="Tempel URL embed dari Google Maps. Kosongkan untuk peta otomatis berdasarkan alamat.">{{ old('map_embed', $profile->map_embed) }}</textarea>
                    @error('map_embed')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <button type="submit" class="ak-btn ak-btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="/dashboard" class="ak-btn ak-btn-secondary">Kembali</a>
        </div>
    </form>
@endsection
