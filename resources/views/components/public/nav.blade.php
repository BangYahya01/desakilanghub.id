@php
    $path = trim(request()->path(), '/');

    $tabs = [
        ['label' => 'Beranda', 'href' => '/', 'match' => ''],
        ['label' => 'Profil', 'href' => '/profil-desa', 'match' => 'profil-desa'],
        ['label' => 'Pemerintahan', 'href' => '/pemerintah-desa', 'match' => 'pemerintah-desa'],
        ['label' => 'Layanan', 'href' => '/layanan-desa', 'match' => 'layanan-desa'],
        ['label' => 'Transparansi', 'href' => '/transparansi', 'match' => 'transparansi'],
        ['label' => 'Berita', 'href' => '/berita', 'match' => 'berita'],
        ['label' => 'Galeri', 'href' => '/galeri-desa', 'match' => 'galeri-desa'],
        ['label' => 'Kontak', 'href' => '/kontak-operasional', 'match' => 'kontak-operasional'],
    ];

    $isActive = function (string $match) use ($path): bool {
        if ($match === '') {
            return $path === '';
        }

        return $path === $match || str_starts_with($path, $match.'/');
    };
@endphp

<header class="sticky top-0 z-50 w-full border-b border-[#e8eef7] bg-white/95 backdrop-blur">
    <div class="h-0.5 w-full bg-[#4f9cf9]"></div>

    <div class="flex h-14 w-full items-stretch">
        <a href="/" class="flex shrink-0 items-center gap-3 px-4 no-underline sm:px-5">
            <img src="{{ asset('galeri/Kabkilang1.jpeg') }}" alt="Logo Kabupaten Lombok Timur"
                class="h-8 w-8 rounded-full object-contain sm:h-9 sm:w-9">
            <span class="leading-tight">
                <span class="block text-[12px] font-extrabold tracking-[0.08em] text-[#043873] sm:text-[13px]">
                    DESA KILANG
                </span>
                <span class="block text-[9px] font-semibold uppercase tracking-[0.14em] text-[#7c93ad] sm:text-[10px]">
                    Lombok Timur
                </span>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="hidden flex-1 items-stretch justify-end overflow-x-auto lg:flex">
            @foreach ($tabs as $tab)
                @php $active = $isActive($tab['match']); @endphp
                <a href="{{ $tab['href'] }}" @if ($active) aria-current="page" @endif
                    class="relative inline-flex h-full shrink-0 items-center border-l border-[#e8eef7] px-4 text-[11px] font-semibold uppercase tracking-[0.12em] whitespace-nowrap no-underline transition-colors duration-150 {{ $active ? 'bg-[#043873] text-white' : 'text-[#4a5d75] hover:bg-[#eaf3fe] hover:text-[#043873]' }}">
                    {{ $tab['label'] }}
                    @if ($active)
                        <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-0.5 bg-[#4f9cf9]"></span>
                    @endif
                </a>
            @endforeach

            @auth
                <a href="/dashboard"
                    class="inline-flex h-full shrink-0 items-center gap-2 border-l border-[#e8eef7] bg-[#4f9cf9] px-5 text-[11px] font-bold uppercase tracking-[0.14em] text-white no-underline transition-colors duration-150 hover:bg-[#2f80ed]">
                    <i class="fas fa-tachometer-alt text-[10px]" aria-hidden="true"></i>
                    Dashboard
                </a>
            @else
                <a href="/login"
                    class="inline-flex h-full shrink-0 items-center gap-2 border-l border-[#e8eef7] bg-[#4f9cf9] px-5 text-[11px] font-bold uppercase tracking-[0.14em] text-white no-underline transition-colors duration-150 hover:bg-[#2f80ed]">
                    <i class="fas fa-sign-in-alt text-[10px]" aria-hidden="true"></i>
                    Login
                </a>
            @endauth
        </nav>

        <button type="button" id="public-nav-toggle" aria-expanded="false" aria-controls="public-nav-mobile"
            class="ml-auto inline-flex h-full items-center gap-2 border-l border-[#e8eef7] px-5 text-[11px] font-bold uppercase tracking-[0.14em] text-[#043873] transition-colors hover:bg-[#eaf3fe] lg:hidden">
            <span id="public-nav-label">Menu</span>
            <i class="fas fa-bars text-sm" id="public-nav-icon" aria-hidden="true"></i>
        </button>
    </div>

    <nav id="public-nav-mobile" aria-label="Navigasi mobile"
        class="hidden w-full border-t border-[#e8eef7] bg-white lg:hidden">
        @foreach ($tabs as $tab)
            @php $active = $isActive($tab['match']); @endphp
            <a href="{{ $tab['href'] }}" @if ($active) aria-current="page" @endif
                class="block border-b border-[#eef4fb] px-5 py-3 text-xs font-semibold uppercase tracking-[0.12em] no-underline transition-colors {{ $active ? 'bg-[#043873] text-white' : 'text-[#4a5d75] hover:bg-[#eaf3fe] hover:text-[#043873]' }}">
                {{ $tab['label'] }}
            </a>
        @endforeach

        @auth
            <a href="/dashboard"
                class="block bg-[#4f9cf9] px-5 py-3 text-xs font-bold uppercase tracking-[0.14em] text-white no-underline hover:bg-[#2f80ed]">
                Dashboard
            </a>
        @else
            <a href="/login"
                class="block bg-[#4f9cf9] px-5 py-3 text-xs font-bold uppercase tracking-[0.14em] text-white no-underline hover:bg-[#2f80ed]">
                Login
            </a>
        @endauth
    </nav>
</header>

@push('scripts')
    <script>
        (function () {
            var toggle = document.getElementById('public-nav-toggle');
            var menu = document.getElementById('public-nav-mobile');
            var label = document.getElementById('public-nav-label');
            var icon = document.getElementById('public-nav-icon');

            if (!toggle || !menu) return;

            toggle.addEventListener('click', function () {
                var isOpen = !menu.classList.contains('hidden');

                menu.classList.toggle('hidden', isOpen);
                toggle.setAttribute('aria-expanded', String(!isOpen));

                if (label) label.textContent = isOpen ? 'Menu' : 'Tutup';
                if (icon) icon.className = isOpen ? 'fas fa-bars text-sm' : 'fas fa-times text-sm';
            });
        })();
    </script>
@endpush
