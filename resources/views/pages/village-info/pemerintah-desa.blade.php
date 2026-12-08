@extends('layouts.public')

@section('title', 'Pemerintahan Desa')

@php
    $villageName = $profile?->village_name ?: 'Desa Kilang';
    $kepalaDesa = $grouped->get('kepala_desa')?->first();
    $sekretaris = $grouped->get('sekretaris')?->first();
    $kaur = $grouped->get('kaur') ?? collect();
    $kadus = $grouped->get('kadus') ?? collect();
    $bpd = $grouped->get('bpd') ?? collect();
    $lembaga = $grouped->get('lembaga') ?? collect();
@endphp

@section('content')
    <x-public.hero eyebrow="Kelembagaan" icon="fa-users" title="Pemerintahan {{ $villageName }}"
        subtitle="Struktur organisasi, perangkat desa, Badan Permusyawaratan Desa (BPD), dan lembaga kemasyarakatan {{ $villageName }}.">
        <a href="/profil-desa" class="wp-btn wp-btn-yellow">
            <i class="fas fa-home"></i> Profil Desa
        </a>
        <a href="/layanan-desa"
            class="wp-btn border border-white/20 bg-white/5 text-white backdrop-blur hover:bg-white hover:text-[#043873]">
            <i class="fas fa-concierge-bell"></i> Layanan Desa
        </a>
    </x-public.hero>

    {{-- Kepala Desa --}}
    <section class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="rounded-2xl bg-[#043873] p-8 text-white lg:col-span-1">
                @if ($kepalaDesa?->photo_url)
                    <img src="{{ $kepalaDesa->photo_url }}" alt="Foto {{ $kepalaDesa->name }}"
                        class="h-20 w-20 rounded-2xl object-cover ring-2 ring-white/20">
                @else
                    <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/10 text-2xl text-[#ffe492]">
                        <i class="fas fa-user-tie"></i>
                    </span>
                @endif
                <p class="mt-5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#9fc3ee]">Kepala Desa</p>
                <h2 class="mt-2 text-xl font-extrabold leading-snug">
                    {{ filled($kepalaDesa?->name) ? $kepalaDesa->name : 'Belum diisi' }}
                </h2>
                <p class="mt-2 text-xs text-[#9fc3ee]">
                    {{ filled($kepalaDesa?->period) ? 'Periode ' . $kepalaDesa->period : 'Periode belum diisi' }}
                </p>
                <p class="mt-5 text-sm leading-relaxed text-[#c9dcf6]">
                    Memimpin {{ $villageName }} menuju kemandirian dan kesejahteraan melalui pembangunan yang berkelanjutan
                    dan partisipasi aktif seluruh masyarakat.
                </p>
            </div>

            <div class="wp-card p-8 lg:col-span-2">
                <div class="flex items-start gap-4">
                    @if ($sekretaris?->photo_url)
                        <img src="{{ $sekretaris->photo_url }}" alt="Foto {{ $sekretaris->name }}"
                            class="h-12 w-12 shrink-0 rounded-xl object-cover ring-1 ring-[#dce9f8]">
                    @else
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#eaf3fe] text-[#2f80ed]">
                            <i class="fas fa-user-cog"></i>
                        </span>
                    @endif
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8aa0b8]">Sekretaris Desa</p>
                        <h2 class="mt-1 text-lg font-bold text-[#043873]">
                            {{ filled($sekretaris?->name) ? $sekretaris->name : 'Belum diisi' }}
                        </h2>
                        <p class="mt-1 text-xs text-[#7c93ad]">Tugas pokok dan fungsi</p>
                    </div>
                </div>

                <ul class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ([
        'Membantu Kepala Desa dalam menyelenggarakan administrasi pemerintahan',
        'Mengelola administrasi keuangan dan aset desa',
        'Menyusun laporan dan dokumentasi kegiatan desa',
        'Mengkoordinasikan kegiatan perangkat desa',
    ] as $tugas)
                        <li class="flex items-start gap-2.5 text-sm leading-relaxed text-[#475569]">
                            <i class="fas fa-check-circle mt-0.5 text-[#4f9cf9]"></i>
                            {{ $tugas }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Perangkat Desa --}}
    <section class="border-y border-[#e8eef7] bg-[#f7fafd] py-14">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="wp-eyebrow"><i class="fas fa-sitemap"></i> Perangkat Desa</span>
                <h2 class="wp-title-sm mt-3">Kepala Urusan &amp; Kepala Dusun</h2>
                <p class="mt-2 text-sm text-[#556987]">Perangkat desa yang membantu Kepala Desa pada bidang
                    pemerintahan, pembangunan, kesejahteraan, dan keuangan.</p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-2">
                <div class="wp-card p-7">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eaf3fe] text-[#2f80ed]">
                            <i class="fas fa-user-shield"></i>
                        </span>
                        <h3 class="text-sm font-bold text-[#043873]">Kepala Urusan (Kaur)</h3>
                    </div>
                    <ul class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        @forelse ($kaur as $official)
                            <li class="flex items-center gap-2.5 rounded-lg bg-[#f7fafd] px-3 py-2.5 text-sm text-[#475569]">
                                <x-public.official-avatar :official="$official" size="h-8 w-8" />
                                <span>
                                    {{ filled($official->name) ? $official->name : $official->position }}
                                    @if (filled($official->name) && filled($official->position))
                                        <span class="block text-[11px] text-[#8aa0b8]">{{ $official->position }}</span>
                                    @endif
                                </span>
                            </li>
                        @empty
                            <li class="text-sm text-[#8aa0b8]">Belum ada data Kaur.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="wp-card p-7">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eaf3fe] text-[#2f80ed]">
                            <i class="fas fa-user-friends"></i>
                        </span>
                        <h3 class="text-sm font-bold text-[#043873]">Kepala Dusun (Kadus)</h3>
                    </div>
                    <ul class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        @forelse ($kadus as $official)
                            <li class="flex items-center gap-2.5 rounded-lg bg-[#f7fafd] px-3 py-2.5 text-sm text-[#475569]">
                                <x-public.official-avatar :official="$official" size="h-8 w-8" />
                                <span>
                                    {{ filled($official->name) ? $official->name : $official->position }}
                                    @if (filled($official->name) && filled($official->position))
                                        <span class="block text-[11px] text-[#8aa0b8]">{{ $official->position }}</span>
                                    @endif
                                </span>
                            </li>
                        @empty
                            <li class="text-sm text-[#8aa0b8]">Belum ada data Kadus.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- BPD --}}
    <section class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
            <div class="lg:col-span-3">
                <span class="wp-eyebrow"><i class="fas fa-landmark"></i> BPD</span>
                <h2 class="wp-title-sm mt-3">Badan Permusyawaratan Desa</h2>
                <div class="wp-prose mt-3">
                    <p>
                        Badan Permusyawaratan Desa (BPD) merupakan lembaga perwakilan masyarakat desa yang berfungsi
                        menetapkan Peraturan Desa bersama Kepala Desa, menampung dan menyalurkan aspirasi masyarakat,
                        serta melakukan pengawasan terhadap pelaksanaan Peraturan Desa dan Keputusan Kepala Desa.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-2 lg:grid-cols-1">
                @forelse ($bpd as $official)
                    <div class="wp-card flex items-center gap-4 p-5">
                        <x-public.official-avatar :official="$official" size="h-11 w-11" rounded="rounded-xl"
                            text="text-xs" />
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8aa0b8]">{{ $official->position }}</p>
                            <p class="mt-0.5 text-sm font-bold text-[#043873]">
                                {{ filled($official->name) ? $official->name : 'Belum diisi' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="wp-card p-5 text-sm text-[#8aa0b8]">Belum ada data BPD.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Lembaga Kemasyarakatan --}}
    <section class="border-y border-[#e8eef7] bg-[#f7fafd] py-14">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="wp-eyebrow"><i class="fas fa-hands-helping"></i> Lembaga Desa</span>
                <h2 class="wp-title-sm mt-3">Lembaga Kemasyarakatan</h2>
                <p class="mt-2 text-sm text-[#556987]">Mitra pemerintah desa dalam pemberdayaan dan pelayanan masyarakat.</p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-3">
                @forelse ($lembaga as $official)
                    <div class="wp-card wp-card-hover p-7 text-center">
                        <x-public.official-avatar :official="$official" size="h-14 w-14" rounded="rounded-2xl"
                            text="text-base" class="mx-auto" />
                        <h3 class="mt-4 text-sm font-bold text-[#043873]">{{ $official->name }}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#556987]">{{ $official->position }}</p>
                    </div>
                @empty
                    <div class="wp-card p-7 text-sm text-[#8aa0b8] sm:col-span-3">
                        Belum ada data staf desa.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Kontak --}}
    <section class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        <div class="wp-card overflow-hidden">
            <div class="grid grid-cols-1 divide-y divide-[#eef4fb] md:grid-cols-2 md:divide-x md:divide-y-0">
                <div class="p-7">
                    <h3 class="text-sm font-bold text-[#043873]"><i class="fas fa-building mr-2 text-[#4f9cf9]"></i>Kantor Desa</h3>
                    <p class="mt-3 text-sm leading-relaxed text-[#556987]">
                        {{ $profile?->fullAddress() ?: '—' }}
                    </p>
                    @if (filled($profile?->phone))
                        <a href="tel:{{ preg_replace('/\D+/', '', $profile->phone) }}"
                            class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-[#2f80ed] hover:text-[#043873]">
                            <i class="fas fa-phone"></i> {{ $profile->phone }}
                        </a>
                    @endif
                </div>
                <div class="p-7">
                    <h3 class="text-sm font-bold text-[#043873]"><i class="fas fa-clock mr-2 text-[#4f9cf9]"></i>Jam Pelayanan</h3>
                    <ul class="mt-3 space-y-2 text-sm text-[#556987]">
                        <li class="flex items-center justify-between gap-3 border-b border-[#eef4fb] pb-2">
                            <span>Hari Kerja</span><span class="text-right font-semibold text-[#043873]">{{ $profile?->office_hours_weekday ?: '—' }}</span>
                        </li>
                        <li class="flex items-center justify-between gap-3 border-b border-[#eef4fb] pb-2">
                            <span>Akhir Pekan</span><span class="text-right font-semibold text-[#043873]">{{ $profile?->office_hours_weekend ?: '—' }}</span>
                        </li>
                        <li class="flex items-center justify-between gap-3">
                            <span>Minggu</span><span class="font-semibold text-[#ef4444]">Libur</span>
                        </li>
                    </ul>
                    @if (filled($profile?->email))
                        <a href="mailto:{{ $profile->email }}"
                            class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-[#2f80ed] hover:text-[#043873]">
                            <i class="fas fa-envelope"></i> {{ $profile->email }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
