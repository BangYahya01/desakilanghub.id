<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="@yield('description', 'Portal resmi Desa Kilang, Kecamatan Montong Gading, Kabupaten Lombok Timur.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Desa') — Desa Kilang</title>

    <!-- Fontawesome -->
    <link href="{{ asset('fontawesome/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite (Tailwind public theme) -->
    @vite(['resources/css/public.css'])

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        [id] {
            scroll-margin-top: 5.5rem;
        }
    </style>
</head>

<body class="wp min-h-screen bg-white text-[#556987] antialiased">

    <x-public.nav />

    <main>
        @if (session('success') || session('error'))
            <div class="mx-auto max-w-6xl px-5 pt-6 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="flex items-start gap-3 rounded-xl border border-[#bfdbfe] bg-[#eef6ff] px-4 py-3 text-[#043873]"
                        role="status">
                        <i class="fas fa-circle-check mt-0.5 text-[#2f80ed]"></i>
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800"
                        role="alert">
                        <i class="fas fa-circle-exclamation mt-0.5 text-red-500"></i>
                        <p class="text-sm">{{ session('error') }}</p>
                    </div>
                @endif
            </div>
        @endif

        @yield('content')
    </main>

    @unless (View::hasSection('no-cta'))
        <section class="border-t border-[#e8eef7] bg-[#eaf3fe]">
            <div
                class="mx-auto flex max-w-6xl flex-col items-start gap-6 px-5 py-12 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <div class="max-w-2xl">
                    <span class="wp-eyebrow"><i class="fas fa-headset"></i> Layanan Warga</span>
                    <h2 class="wp-title-sm mt-3">Butuh layanan atau informasi desa?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-[#556987]">
                        Sampaikan kebutuhan Anda melalui WhatsApp resmi atau kunjungi kantor desa pada hari kerja.
                        Pelayanan desa tidak dipungut biaya.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    @php $wa = $villageProfile?->whatsappNumber(); @endphp
                    @if ($wa)
                        <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="wp-btn wp-btn-primary">
                            <i class="fab fa-whatsapp"></i> Hubungi via WhatsApp
                        </a>
                    @endif
                    <a href="/kontak-operasional" class="wp-btn wp-btn-outline">
                        <i class="fas fa-address-book"></i> Kontak &amp; Jam Pelayanan
                    </a>
                </div>
            </div>
        </section>
    @endunless

    <footer class="bg-[#043873] text-[#c9dcf6]">
        <div class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-white p-1">
                            <img src="{{ asset('galeri/Kabkilang1.jpeg') }}" alt="Logo Kabupaten Lombok Timur"
                                class="h-full w-full rounded-full object-contain">
                        </span>
                        <div>
                            <p class="text-sm font-bold tracking-[0.08em] text-white">{{ strtoupper($villageProfile?->village_name ?: 'DESA KILANG') }}</p>
                            <p class="text-[11px] text-[#9fc3ee]">
                                {{ collect([$villageProfile?->district ? 'Kec. ' . $villageProfile->district : null, $villageProfile?->regency])->filter()->implode(' · ') ?: 'Kec. Montong Gading · Lombok Timur' }}
                            </p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-[#b9d3f2]">
                        Portal resmi Pemerintah Desa Kilang untuk informasi profil, layanan, transparansi anggaran,
                        berita, dan dokumentasi kegiatan desa.
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#7fb2ea]">Tautan Cepat</p>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="/profil-desa" class="transition-colors hover:text-white">Profil Desa</a></li>
                        <li><a href="/pemerintah-desa" class="transition-colors hover:text-white">Pemerintahan</a></li>
                        <li><a href="/layanan-desa" class="transition-colors hover:text-white">Layanan Desa</a></li>
                        <li><a href="/transparansi" class="transition-colors hover:text-white">Transparansi &amp; PPID</a></li>
                        <li><a href="/berita" class="transition-colors hover:text-white">Berita Desa</a></li>
                        <li><a href="/galeri-desa" class="transition-colors hover:text-white">Galeri Desa</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#7fb2ea]">Layanan Populer</p>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="/layanan-desa#surat-desa" class="transition-colors hover:text-white">Persyaratan Surat Desa</a></li>
                        <li><a href="/layanan-desa#administrasi" class="transition-colors hover:text-white">Administrasi Kependudukan</a></li>
                        <li><a href="/layanan-desa#sosial" class="transition-colors hover:text-white">Bantuan Sosial</a></li>
                        <li><a href="/layanan-desa#perizinan" class="transition-colors hover:text-white">Perizinan Usaha</a></li>
                        <li><a href="/transparansi#dokumen" class="transition-colors hover:text-white">Dokumen Publik</a></li>
                        <li><a href="/kontak-operasional" class="transition-colors hover:text-white">Jam Pelayanan</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#7fb2ea]">Kontak</p>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-map-marker-alt mt-1 text-[#ffe492]"></i>
                            <span>{{ $villageProfile?->fullAddress() ?: '—' }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-phone mt-1 text-[#ffe492]"></i>
                            @if (filled($villageProfile?->phone))
                                <a href="tel:{{ preg_replace('/\D+/', '', $villageProfile->phone) }}" class="transition-colors hover:text-white">{{ $villageProfile->phone }}</a>
                            @else
                                <span>—</span>
                            @endif
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-envelope mt-1 text-[#ffe492]"></i>
                            @if (filled($villageProfile?->email))
                                <a href="mailto:{{ $villageProfile->email }}" class="transition-colors hover:text-white">{{ $villageProfile->email }}</a>
                            @else
                                <span>—</span>
                            @endif
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-clock mt-1 text-[#ffe492]"></i>
                            <span>
                                {{ $villageProfile?->office_hours_weekday ?: '—' }}<br>
                                {{ $villageProfile?->office_hours_weekend ?: '—' }}
                            </span>
                        </li>
                    </ul>
                </div>
            </div>

            <div
                class="mt-12 flex flex-col gap-2 border-t border-white/10 pt-6 text-xs text-[#9fc3ee] sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} Pemerintah Desa Kilang. Hak cipta dilindungi.</p>
                <p>Dibangun untuk pelayanan desa yang transparan dan mudah diakses.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')

</body>

</html>
