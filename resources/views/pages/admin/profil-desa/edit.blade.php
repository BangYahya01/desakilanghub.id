@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Profil Desa</h1>
            <p class="mb-0 text-sm text-gray-500">Data ini dipakai oleh halaman publik /profil-desa, /kontak-operasional,
                dan footer portal desa.</p>
        </div>
        <a href="/profil-desa" target="_blank" class="d-none d-sm-inline-block btn btn-sm btn-outline-primary shadow-sm">
            <i class="fas fa-external-link-alt fa-sm"></i> Lihat Halaman Publik
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/admin/profil-desa" method="POST">
        @csrf
        @method('PUT')

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Identitas &amp; Wilayah</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label for="village_name">Nama Desa <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="village_name" name="village_name"
                            value="{{ old('village_name', $profile->village_name) }}" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="district">Kecamatan</label>
                        <input type="text" class="form-control" id="district" name="district"
                            value="{{ old('district', $profile->district) }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="regency">Kabupaten</label>
                        <input type="text" class="form-control" id="regency" name="regency"
                            value="{{ old('regency', $profile->regency) }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="province">Provinsi</label>
                        <input type="text" class="form-control" id="province" name="province"
                            value="{{ old('province', $profile->province) }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="area">Luas Wilayah</label>
                        <input type="text" class="form-control" id="area" name="area"
                            value="{{ old('area', $profile->area) }}" placeholder="Contoh: 190 Ha">
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="hamlets_count">Jumlah Dusun</label>
                        <input type="number" class="form-control" id="hamlets_count" name="hamlets_count" min="0"
                            max="999" value="{{ old('hamlets_count', $profile->hamlets_count) }}">
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="families_count">Jumlah KK</label>
                        <input type="number" class="form-control" id="families_count" name="families_count" min="0"
                            max="999999" value="{{ old('families_count', $profile->families_count) }}">
                        <small class="form-text text-muted">Kosongkan jika belum diketahui.</small>
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="population_count">Jumlah Penduduk</label>
                        <input type="number" class="form-control" id="population_count" name="population_count" min="0"
                            max="9999999" value="{{ old('population_count', $profile->population_count) }}"
                            placeholder="Contoh: 6599">
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Sejarah, Visi &amp; Misi</h6>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label for="history">Sejarah Desa</label>
                    <textarea class="form-control" id="history" name="history" rows="6"
                        placeholder="Pisahkan antar paragraf dengan satu baris kosong">{{ old('history', $profile->history) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="vision">Visi</label>
                    <textarea class="form-control" id="vision" name="vision" rows="2">{{ old('vision', $profile->vision) }}</textarea>
                </div>
                <div class="form-group">
                    <label for="mission">Misi</label>
                    <textarea class="form-control" id="mission" name="mission" rows="5"
                        placeholder="Satu misi per baris">{{ old('mission', $profile->mission) }}</textarea>
                    <small class="form-text text-muted">Tulis satu poin misi pada setiap baris.</small>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Kontak, Jam Pelayanan &amp; Peta</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 form-group">
                        <label for="address">Alamat Kantor Desa</label>
                        <input type="text" class="form-control" id="address" name="address"
                            value="{{ old('address', $profile->address) }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="phone">Telepon / WhatsApp</label>
                        <input type="text" class="form-control" id="phone" name="phone"
                            value="{{ old('phone', $profile->phone) }}" placeholder="Contoh: 0838-3167-1252">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="{{ old('email', $profile->email) }}">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="office_hours_weekday">Jam Pelayanan Hari Kerja</label>
                        <input type="text" class="form-control" id="office_hours_weekday" name="office_hours_weekday"
                            value="{{ old('office_hours_weekday', $profile->office_hours_weekday) }}"
                            placeholder="Contoh: Senin – Kamis 08.00 – 16.00 WITA">
                    </div>
                    <div class="col-md-6 form-group">
                        <label for="office_hours_weekend">Jam Pelayanan Akhir Pekan</label>
                        <input type="text" class="form-control" id="office_hours_weekend" name="office_hours_weekend"
                            value="{{ old('office_hours_weekend', $profile->office_hours_weekend) }}"
                            placeholder="Contoh: Jumat – Sabtu 08.00 – 11.00 WITA">
                    </div>
                    <div class="col-md-12 form-group">
                        <label for="map_embed">URL Embed Peta (Google Maps)</label>
                        <textarea class="form-control" id="map_embed" name="map_embed" rows="3"
                            placeholder="Tempel URL embed dari Google Maps. Kosongkan untuk peta otomatis berdasarkan alamat.">{{ old('map_embed', $profile->map_embed) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary mb-4">
            <i class="fas fa-save"></i> Simpan Perubahan
        </button>
    </form>
@endsection
