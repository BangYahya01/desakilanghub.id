@extends('layouts.public')

@section('title', 'Berita Desa')

@section('content')
    <x-public.hero eyebrow="Kabar Desa" icon="fa-newspaper" title="Berita Desa Kilang"
        subtitle="Kabar terbaru, pengumuman, dan agenda kegiatan pemerintahan serta masyarakat Desa Kilang.">
        <a href="/galeri-desa" class="wp-btn wp-btn-yellow">
            <i class="fas fa-images"></i> Galeri Desa
        </a>
        <a href="/transparansi"
            class="wp-btn border border-white/20 bg-white/5 text-white backdrop-blur hover:bg-white hover:text-[#043873]">
            <i class="fas fa-balance-scale"></i> Transparansi
        </a>
    </x-public.hero>

    <section class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        @if ($items->count())
            <div class="mb-8 flex items-end justify-between gap-4">
                <div>
                    <span class="wp-eyebrow"><i class="fas fa-bullhorn"></i> Terkini</span>
                    <h2 class="wp-title-sm mt-3">Semua Berita</h2>
                </div>
                <span class="wp-chip w-fit">{{ $items->total() }} berita</span>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    <a href="/berita/{{ $item->id }}"
                        class="wp-card wp-card-hover group flex flex-col overflow-hidden text-decoration-none">
                        <div class="h-48 overflow-hidden bg-[#eaf3fe]">
                            @if ($item->image_path)
                                <img src="{{ asset($item->image_path) }}" alt="{{ $item->title }}" loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <img src="{{ asset('img/undraw_posting_photo.svg') }}" alt="Berita Desa Kilang"
                                    class="h-full w-full object-cover p-8 transition-transform duration-500 group-hover:scale-105">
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
                                {{ Str::limit($item->summary ?? '', 120) }}
                            </p>
                            <span class="mt-4 inline-flex items-center gap-1.5 text-xs font-semibold text-[#2f80ed]">
                                Baca selengkapnya <i class="fas fa-arrow-right text-[10px]"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $items->links() }}
            </div>
        @else
            <div class="wp-card p-12 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf3fe] text-xl text-[#2f80ed]">
                    <i class="fas fa-newspaper"></i>
                </span>
                <p class="mt-4 text-sm font-semibold text-[#043873]">Belum ada berita</p>
                <p class="mt-1 text-sm text-[#556987]">Berita dan pengumuman desa akan tampil di sini.</p>
            </div>
        @endif
    </section>
@endsection
