@extends('layouts.public')

@section('title', 'Layanan Desa')

@php
    $villageName = $profile?->village_name ?: 'Desa Kilang';
    $phoneDigits = preg_replace('/\D+/', '', (string) $profile?->phone);
    $whatsapp = $profile?->whatsappNumber();
@endphp

@section('content')
    <x-public.hero eyebrow="Pelayanan" icon="fa-concierge-bell" title="Layanan {{ $villageName }}"
        subtitle="Informasi layanan yang tersedia di Kantor Desa, mulai dari surat keterangan, administrasi kependudukan, bantuan sosial, hingga perizinan.">
        <a href="#surat-desa" class="wp-btn wp-btn-yellow">
            <i class="fas fa-file-signature"></i> Persyaratan Surat
        </a>
        <a href="#jam"
            class="wp-btn border border-white/20 bg-white/5 text-white backdrop-blur hover:bg-white hover:text-[#043873]">
            <i class="fas fa-clock"></i> Jam Pelayanan
        </a>
    </x-public.hero>

    <div class="mx-auto max-w-6xl px-5 py-12 sm:px-6 lg:px-8">
        {{-- Navigasi cepat --}}
        <nav aria-label="Navigasi layanan" class="mb-10 flex flex-wrap gap-2">
            <a href="#surat-desa" class="wp-nav-pill"><i class="fas fa-file-signature text-[#4f9cf9]"></i> Persyaratan Surat</a>
            <a href="#administrasi" class="wp-nav-pill"><i class="fas fa-file-alt text-[#4f9cf9]"></i> Administrasi</a>
            <a href="#sosial" class="wp-nav-pill"><i class="fas fa-hand-holding-heart text-[#4f9cf9]"></i> Sosial</a>
            <a href="#perizinan" class="wp-nav-pill"><i class="fas fa-file-contract text-[#4f9cf9]"></i> Perizinan</a>
            <a href="#syarat" class="wp-nav-pill"><i class="fas fa-list-check text-[#4f9cf9]"></i> Syarat &amp; Prosedur</a>
            <a href="#jam" class="wp-nav-pill"><i class="fas fa-clock text-[#4f9cf9]"></i> Jam Pelayanan</a>
            <a href="#kontak" class="wp-nav-pill"><i class="fas fa-headset text-[#4f9cf9]"></i> Kontak</a>
        </nav>

        {{-- Persyaratan Surat --}}
        <section id="surat-desa" class="wp-scroll-mt">
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <span class="wp-eyebrow"><i class="fas fa-file-signature"></i> Jenis Surat</span>
                    <h2 class="wp-title-sm mt-3">Persyaratan Pembuatan Surat</h2>
                    <p class="mt-2 text-sm text-[#556987]">Lihat daftar syarat yang perlu disiapkan sebelum datang ke kantor desa.</p>
                </div>
            </div>

            @if ($letters->isNotEmpty())
                <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                    @foreach ($letters as $letter)
                        <div class="wp-card p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-[#043873]">{{ $letter->name }}</h3>
                                    @if ($letter->description)
                                        <p class="mt-1 text-xs text-[#556987]">{{ $letter->description }}</p>
                                    @endif
                                </div>
                                <span class="wp-chip shrink-0">{{ $letter->category_label }}</span>
                            </div>

                            @if ($letter->requirement_list)
                                <ul class="mt-4 space-y-2.5">
                                    @foreach ($letter->requirement_list as $requirement)
                                        <li class="flex items-start gap-2.5 text-sm text-[#475569]">
                                            <i class="fas fa-check-circle mt-0.5 shrink-0 text-[#4f9cf9]"></i>
                                            <span>{{ $requirement }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mt-4 text-sm text-[#8aa0b8]">Persyaratan belum dicantumkan. Silakan tanya di kantor desa.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="wp-card flex items-start gap-3 p-6 text-sm text-[#556987]">
                    <i class="fas fa-info-circle mt-0.5 text-[#4f9cf9]"></i>
                    <p>Belum ada daftar persyaratan surat yang dipublikasikan.</p>
                </div>
            @endif
        </section>

        {{-- Layanan Administrasi --}}
        <section id="administrasi" class="wp-scroll-mt mt-14">
            <span class="wp-eyebrow"><i class="fas fa-file-alt"></i> Administrasi</span>
            <h2 class="wp-title-sm mt-3">Layanan Administrasi</h2>
            <p class="mt-2 text-sm text-[#556987]">Pelayanan surat keterangan dan administrasi kependudukan.</p>

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                @foreach ([
            ['fa-file-signature', 'Surat Keterangan', ['Surat Keterangan Domisili', 'Surat Keterangan Tidak Mampu (SKTM)', 'Surat Keterangan Usaha', 'Surat Keterangan Kelakuan Baik', 'Surat Keterangan Kematian', 'Surat Keterangan Kelahiran']],
            ['fa-id-card', 'Administrasi Kependudukan', ['Pembuatan KTP', 'Perpanjangan KTP', 'Pembuatan Kartu Keluarga (KK)', 'Perubahan Data Kependudukan', 'Legalisasi Dokumen']],
        ] as [$icon, $title, $list])
                    <div class="wp-card p-6">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#eaf3fe] text-[#2f80ed]">
                                <i class="fas {{ $icon }}"></i>
                            </span>
                            <h3 class="text-sm font-bold text-[#043873]">{{ $title }}</h3>
                        </div>
                        <ul class="mt-4 space-y-2.5">
                            @foreach ($list as $item)
                                <li class="flex items-start gap-2.5 text-sm text-[#475569]">
                                    <i class="fas fa-check-circle mt-0.5 text-[#4f9cf9]"></i> {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Layanan Sosial --}}
        <section id="sosial" class="wp-scroll-mt mt-14">
            <span class="wp-eyebrow"><i class="fas fa-hand-holding-heart"></i> Sosial</span>
            <h2 class="wp-title-sm mt-3">Layanan Sosial</h2>
            <p class="mt-2 text-sm text-[#556987]">Program bantuan dan pemberdayaan masyarakat desa.</p>

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                @foreach ([
            ['fa-hands-helping', 'Bantuan Sosial', ['Bantuan untuk Keluarga Miskin', 'Bantuan untuk Lansia', 'Bantuan untuk Disabilitas', 'Bantuan untuk Anak Yatim', 'Bantuan Pendidikan', 'Bantuan Kesehatan']],
            ['fa-clipboard-list', 'Program Pemberdayaan', ['Program Pelatihan Keterampilan', 'Program Pemberdayaan Perempuan', 'Program Pemberdayaan Pemuda', 'Program Pemberdayaan Ekonomi', 'Program Kesehatan Masyarakat']],
        ] as [$icon, $title, $list])
                    <div class="wp-card p-6">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#eaf3fe] text-[#2f80ed]">
                                <i class="fas {{ $icon }}"></i>
                            </span>
                            <h3 class="text-sm font-bold text-[#043873]">{{ $title }}</h3>
                        </div>
                        <ul class="mt-4 space-y-2.5">
                            @foreach ($list as $item)
                                <li class="flex items-start gap-2.5 text-sm text-[#475569]">
                                    <i class="fas fa-check-circle mt-0.5 text-[#4f9cf9]"></i> {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Layanan Perizinan --}}
        <section id="perizinan" class="wp-scroll-mt mt-14">
            <span class="wp-eyebrow"><i class="fas fa-file-contract"></i> Perizinan</span>
            <h2 class="wp-title-sm mt-3">Layanan Perizinan</h2>
            <p class="mt-2 text-sm text-[#556987]">Rekomendasi dan surat izin yang diterbitkan pemerintah desa.</p>

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                @foreach ([
            ['fa-building', 'Izin Usaha', ['Izin Usaha Mikro Kecil (IUMK)', 'Surat Izin Tempat Usaha (SITU)', 'Rekomendasi Izin Usaha']],
            ['fa-home', 'Izin Bangunan', ['Izin Mendirikan Bangunan (IMB)', 'Rekomendasi IMB', 'Surat Keterangan Tanah']],
        ] as [$icon, $title, $list])
                    <div class="wp-card p-6">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#eaf3fe] text-[#2f80ed]">
                                <i class="fas {{ $icon }}"></i>
                            </span>
                            <h3 class="text-sm font-bold text-[#043873]">{{ $title }}</h3>
                        </div>
                        <ul class="mt-4 space-y-2.5">
                            @foreach ($list as $item)
                                <li class="flex items-start gap-2.5 text-sm text-[#475569]">
                                    <i class="fas fa-check-circle mt-0.5 text-[#4f9cf9]"></i> {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Syarat & Prosedur --}}
        <section id="syarat" class="wp-scroll-mt mt-14">
            <span class="wp-eyebrow"><i class="fas fa-list-check"></i> Panduan</span>
            <h2 class="wp-title-sm mt-3">Syarat dan Prosedur</h2>
            <p class="mt-2 text-sm text-[#556987]">Persiapan sebelum datang ke kantor desa.</p>

            <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-2">
                <div class="wp-card p-6">
                    <h3 class="text-sm font-bold text-[#043873]">Persyaratan Umum</h3>
                    <ol class="mt-4 space-y-3">
                        @foreach ([
            'Membawa KTP asli dan fotokopi',
            'Membawa Kartu Keluarga (KK) asli dan fotokopi',
            'Mengisi formulir yang disediakan',
            'Membawa dokumen pendukung sesuai jenis layanan',
        ] as $step)
                            <li class="flex items-start gap-3 text-sm text-[#475569]">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#eaf3fe] text-[11px] font-bold text-[#2f80ed]">{{ $loop->iteration }}</span>
                                {{ $step }}
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div class="wp-card p-6">
                    <h3 class="text-sm font-bold text-[#043873]">Prosedur Pelayanan</h3>
                    <ol class="mt-4 space-y-3">
                        @foreach ([
            'Datang ke Kantor Desa pada jam pelayanan',
            'Mengambil nomor antrian',
            'Mengisi formulir dan melengkapi dokumen',
            'Menyerahkan dokumen ke petugas',
            'Menunggu proses verifikasi',
            'Mengambil surat/dokumen yang sudah selesai',
        ] as $step)
                            <li class="flex items-start gap-3 text-sm text-[#475569]">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#eaf3fe] text-[11px] font-bold text-[#2f80ed]">{{ $loop->iteration }}</span>
                                {{ $step }}
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        {{-- Jam Pelayanan --}}
        <section id="jam" class="wp-scroll-mt mt-14">
            <span class="wp-eyebrow"><i class="fas fa-clock"></i> Waktu Layanan</span>
            <h2 class="wp-title-sm mt-3">Jam Pelayanan</h2>

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="wp-card p-6">
                    <h3 class="text-sm font-bold text-[#043873]">Hari Pelayanan</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-[#556987]">
                        <li class="flex items-center justify-between gap-3 border-b border-[#eef4fb] pb-2.5">
                            <span>Hari Kerja</span><span class="text-right font-semibold text-[#043873]">{{ $profile?->office_hours_weekday ?: '—' }}</span>
                        </li>
                        <li class="flex items-center justify-between gap-3 border-b border-[#eef4fb] pb-2.5">
                            <span>Akhir Pekan</span><span class="text-right font-semibold text-[#043873]">{{ $profile?->office_hours_weekend ?: '—' }}</span>
                        </li>
                        <li class="flex items-center justify-between gap-3">
                            <span>Minggu</span><span class="font-semibold text-[#ef4444]">Libur</span>
                        </li>
                    </ul>
                </div>

                <div class="rounded-2xl bg-[#043873] p-6 text-white">
                    <h3 class="text-sm font-bold">Informasi</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#c9dcf6]">
                        Untuk layanan yang memerlukan waktu lebih lama, akan diinformasikan waktu pengambilan.
                    </p>
                    <p class="mt-3 flex items-center gap-2 text-sm text-[#c9dcf6]">
                        Pelayanan dilakukan secara
                        <span class="rounded-full bg-[#ffe492] px-2.5 py-0.5 text-xs font-bold text-[#043873]">GRATIS</span>
                        tanpa dipungut biaya.
                    </p>
                </div>
            </div>
        </section>

        {{-- Kontak --}}
        <section id="kontak" class="wp-scroll-mt mt-14">
            <span class="wp-eyebrow"><i class="fas fa-headset"></i> Bantuan</span>
            <h2 class="wp-title-sm mt-3">Kontak Layanan</h2>

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="wp-card p-6">
                    <div class="space-y-4 text-sm text-[#556987]">
                        <p class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt mt-0.5 text-[#4f9cf9]"></i>
                            <span><strong class="block text-[#043873]">Lokasi</strong>
                                {{ $profile?->fullAddress() ?: '—' }}</span>
                        </p>
                        <p class="flex items-start gap-3">
                            <i class="fas fa-phone mt-0.5 text-[#4f9cf9]"></i>
                            <span><strong class="block text-[#043873]">Telepon</strong>
                                @if ($phoneDigits)
                                    <a href="tel:{{ $phoneDigits }}" class="font-semibold text-[#2f80ed] hover:text-[#043873]">{{ $profile->phone }}</a><br>
                                @endif
                                @if ($whatsapp)
                                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"
                                        class="inline-flex items-center gap-1.5 font-semibold text-[#2f80ed] hover:text-[#043873]">
                                        <i class="fab fa-whatsapp"></i> WhatsApp
                                    </a>
                                @endif
                                @unless ($phoneDigits || $whatsapp)
                                    <span class="font-semibold text-[#043873]">—</span>
                                @endunless
                            </span>
                        </p>
                    </div>
                </div>

                <div class="wp-card p-6">
                    <div class="space-y-4 text-sm text-[#556987]">
                        <p class="flex items-start gap-3">
                            <i class="fas fa-envelope mt-0.5 text-[#4f9cf9]"></i>
                            <span><strong class="block text-[#043873]">Email</strong>
                                @if (filled($profile?->email))
                                    <a href="mailto:{{ $profile->email }}" class="font-semibold text-[#2f80ed] hover:text-[#043873]">{{ $profile->email }}</a>
                                @else
                                    <span class="font-semibold text-[#043873]">—</span>
                                @endif
                            </span>
                        </p>
                        <p class="flex items-start gap-3">
                            <i class="fas fa-user-tie mt-0.5 text-[#4f9cf9]"></i>
                            <span><strong class="block text-[#043873]">Petugas Pelayanan</strong>
                                Sekretaris Desa dan Perangkat Desa</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex items-start gap-3 rounded-xl border border-[#bfdbfe] bg-[#eaf3fe] p-5 text-sm text-[#043873]">
                <i class="fas fa-info-circle mt-0.5 text-[#2f80ed]"></i>
                <p>
                    <strong>Catatan:</strong> Untuk informasi lebih detail mengenai syarat dan prosedur layanan tertentu,
                    silakan hubungi Kantor Desa atau datang langsung pada jam pelayanan.
                </p>
            </div>
        </section>
    </div>
@endsection
