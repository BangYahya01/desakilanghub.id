@extends('layouts.public')

@section('title', 'Portal Desa')
@section('description', 'Portal resmi Desa Kilang, Kecamatan Montong Gading, Kabupaten Lombok Timur. Informasi profil, layanan, transparansi, berita, dan galeri desa.')
@section('no-cta')
@endsection

@php
    $stops = [
        [
            'title' => 'Profil Desa',
            'href' => '/profil-desa',
            'icon' => 'fa-home',
            'tag' => 'Informasi Umum',
            'desc' => 'Sejarah, visi & misi, kondisi geografis, demografi, dan peta wilayah desa.',
        ],
        [
            'title' => 'Pemerintahan',
            'href' => '/pemerintah-desa',
            'icon' => 'fa-users',
            'tag' => 'Kelembagaan',
            'desc' => 'Struktur organisasi, perangkat desa, BPD, dan lembaga kemasyarakatan.',
        ],
        [
            'title' => 'Layanan Desa',
            'href' => '/layanan-desa',
            'icon' => 'fa-concierge-bell',
            'tag' => 'Pelayanan',
            'desc' => 'Panduan persyaratan, alur pelayanan, dan unduh formulir surat desa.',
        ],
        [
            'title' => 'Transparansi & PPID',
            'href' => '/transparansi',
            'icon' => 'fa-balance-scale',
            'tag' => 'Informasi Publik',
            'desc' => 'Realisasi APBDes, dokumen RPJMDes/RKPDes, peraturan desa, dan DIP.',
        ],
        [
            'title' => 'Berita & Informasi',
            'href' => '/berita',
            'icon' => 'fa-newspaper',
            'tag' => 'Kabar Desa',
            'desc' => 'Kabar terbaru, pengumuman, dan agenda kegiatan Desa Kilang.',
        ],
        [
            'title' => 'Galeri Desa',
            'href' => '/galeri-desa',
            'icon' => 'fa-images',
            'tag' => 'Dokumentasi',
            'desc' => 'Dokumentasi foto kegiatan pemerintahan dan masyarakat desa.',
        ],
        [
            'title' => 'Kontak & Jam Pelayanan',
            'href' => '/kontak-operasional',
            'icon' => 'fa-address-book',
            'tag' => 'Bantuan',
            'desc' => 'Alamat kantor, nomor telepon, email, dan jam pelayanan desa.',
        ],
    ];
@endphp

@section('content')
    {{-- ================= HERO ================= --}}
    <section class="relative overflow-hidden bg-[#043873] text-white">
        <div class="wp-hero-grid pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -right-24 -top-28 h-96 w-96 rounded-full bg-[#4f9cf9]/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-28 bottom-0 h-80 w-80 rounded-full bg-[#ffe492]/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-5 pb-16 pt-14 text-center sm:px-6 sm:pb-20 sm:pt-16 lg:px-8">
            <div
                class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-white p-2 shadow-2xl ring-4 ring-[#4f9cf9]/30 sm:h-28 sm:w-28">
                <img src="{{ asset('galeri/Kabkilang1.jpeg') }}" alt="Logo Pemerintah Kabupaten Lombok Timur"
                    class="h-full w-full rounded-full object-contain">
            </div>

            <p class="mt-6 text-[10px] font-bold uppercase tracking-[0.34em] text-[#ffe492]">
                Pemerintah Kabupaten Lombok Timur
            </p>
            <h1 class="mx-auto mt-3 max-w-3xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                Desa Kilang
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-[#c9dcf6] sm:text-base">
                Kecamatan Montong Gading — satu pintu untuk profil desa, layanan warga, transparansi anggaran,
                berita, dan dokumentasi kegiatan dalam satu rute.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="/login" class="wp-btn wp-btn-primary px-6 py-3 text-sm">
                    <i class="fas fa-sign-in-alt"></i> Masuk ke Dashboard
                </a>
                <a href="#rute"
                    class="wp-btn border border-white/20 bg-white/5 px-6 py-3 text-sm text-white backdrop-blur hover:bg-white hover:text-[#043873]">
                    <i class="fas fa-route"></i> Jelajahi Rute Desa
                </a>
            </div>

            <dl class="mx-auto mt-12 grid max-w-2xl grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-5 backdrop-blur">
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#9fc3ee]">Dusun</dt>
                    <dd class="mt-1 text-2xl font-extrabold text-white">
                        {{ $stats['hamlets'] !== null ? str_pad((string) $stats['hamlets'], 2, '0', STR_PAD_LEFT) : '—' }}
                    </dd>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-5 backdrop-blur">
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#9fc3ee]">Luas Wilayah</dt>
                    <dd class="mt-1 text-2xl font-extrabold text-white">{{ $stats['area'] ?: '—' }}</dd>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-5 backdrop-blur">
                    <dt class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#9fc3ee]">Rute Layanan</dt>
                    <dd class="mt-1 text-2xl font-extrabold text-white">{{ str_pad((string) count($stops), 2, '0', STR_PAD_LEFT) }}</dd>
                </div>
            </dl>
        </div>

        <svg class="relative block h-8 w-full text-white sm:h-10" viewBox="0 0 1440 60" preserveAspectRatio="none"
            fill="currentColor" aria-hidden="true">
            <path d="M0,30 C220,62 420,2 720,18 C1020,34 1220,60 1440,26 L1440,60 L0,60 Z" />
        </svg>
    </section>

    {{-- ================= ITINERARY ================= --}}
    <section id="rute" class="mx-auto max-w-5xl px-5 py-16 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="wp-eyebrow"><i class="fas fa-route"></i> Itinerary Desa</span>
            <h2 class="wp-title mt-4">Rute Layanan Desa Kilang</h2>
            <p class="mt-3 text-sm leading-relaxed text-[#556987]">
                Tujuh etape dari profil desa sampai kontak. Ikuti alurnya, atau langsung pilih tujuan yang Anda
                butuhkan.
            </p>
        </div>

        <ol class="relative mt-10 space-y-4">
            <span aria-hidden="true"
                class="pointer-events-none absolute bottom-8 left-6 top-8 w-px bg-gradient-to-b from-[#4f9cf9] via-[#bfdbfe] to-[#eaf3fe] sm:left-8"></span>

            @foreach ($stops as $stop)
                <li class="relative flex items-start gap-4 sm:gap-5">
                    <div
                        class="relative z-10 flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#043873] text-xs font-extrabold tracking-wide text-white shadow-lg shadow-[#043873]/25 ring-4 ring-white sm:h-16 sm:w-16 sm:text-sm">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </div>

                    <a href="{{ $stop['href'] }}"
                        class="wp-card wp-card-hover group flex flex-1 flex-col gap-3 p-5 text-decoration-none sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.18em] text-[#2f80ed]">
                                <i class="fas {{ $stop['icon'] }}"></i> Etape
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $stop['tag'] }}
                            </p>
                            <h3 class="mt-1 text-base font-bold text-[#043873]">{{ $stop['title'] }}</h3>
                            <p class="mt-1 text-sm text-[#556987]">{{ $stop['desc'] }}</p>
                        </div>
                        <span
                            class="inline-flex w-fit shrink-0 items-center gap-2 rounded-lg bg-[#eaf3fe] px-4 py-2 text-xs font-semibold text-[#043873] transition-colors group-hover:bg-[#4f9cf9] group-hover:text-white">
                            Buka <i class="fas fa-arrow-right text-[10px]"></i>
                        </span>
                    </a>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- ================= BERITA ================= --}}
    <section class="mx-auto max-w-6xl px-5 py-16 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="wp-eyebrow"><i class="fas fa-newspaper"></i> Kabar Desa</span>
                <h2 class="wp-title mt-3">Berita Terkini</h2>
                <p class="mt-2 text-sm text-[#556987]">Informasi terbaru terkait Desa Kilang</p>
            </div>
            <a href="/berita" class="wp-btn wp-btn-outline w-fit">
                Lihat Semua Berita <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>

        @if (isset($news) && $news->count())
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($news->take(3) as $item)
                    <a href="/berita/{{ $item->id }}"
                        class="wp-card wp-card-hover group flex flex-col overflow-hidden text-decoration-none">
                        <div class="h-44 overflow-hidden bg-[#eaf3fe]">
                            @if ($item->image_path)
                                <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                            @else
                                <img src="{{ asset('template/img/undraw_posting_photo.svg') }}" alt="Berita Desa Kilang"
                                    class="h-full w-full object-cover p-6 transition-transform duration-300 group-hover:scale-105">
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#8aa0b8]">
                                {{ $item->created_at ? $item->created_at->format('d M Y') : '' }}
                            </span>
                            <h3 class="mt-2 text-sm font-bold leading-snug text-[#043873] group-hover:text-[#2f80ed]">
                                {{ Str::limit($item->title, 80) }}
                            </h3>
                            <p class="mt-2 flex-1 text-xs leading-relaxed text-[#556987]">
                                {{ Str::limit($item->summary ?? '', 110) }}
                            </p>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-[#2f80ed]">
                                Baca selengkapnya <i class="fas fa-arrow-right text-[10px]"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="wp-card p-10 text-center">
                <i class="fas fa-newspaper mb-3 text-3xl text-[#c7d8ea]"></i>
                <p class="text-sm text-[#556987]">Belum ada berita yang dipublikasikan.</p>
            </div>
        @endif
    </section>
@endsection
