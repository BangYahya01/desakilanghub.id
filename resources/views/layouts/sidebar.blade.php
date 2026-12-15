@php
    $menus = [
        1 => [
            ['title' => 'Dashboard', 'path' => 'dashboard', 'icon' => 'fas fa-tachometer-alt', 'group' => 'Menu Utama'],
            ['title' => 'Statistik Penduduk', 'path' => 'resident/statistik', 'icon' => 'fas fa-chart-bar', 'group' => null],
            ['title' => 'Data Penduduk', 'path' => 'resident', 'icon' => 'fas fa-users', 'group' => null],
            ['title' => 'Aduan Warga', 'path' => 'admin/complaint', 'icon' => 'fas fa-scroll', 'group' => 'Layanan Warga'],
            ['title' => 'Layanan Surat', 'path' => 'admin/surat', 'icon' => 'fas fa-file-signature', 'group' => null],
            ['title' => 'Daftar Akun', 'path' => 'account-list', 'icon' => 'fas fa-user-check', 'group' => 'Pengaturan'],
            ['title' => 'Permintaan Akun', 'path' => 'account-request', 'icon' => 'fas fa-user-clock', 'group' => null],
            ['title' => 'Konten Beranda', 'path' => 'admin/beranda', 'icon' => 'fas fa-paint-brush', 'group' => 'Tampilan Publik'],
            ['title' => 'Navigasi Publik', 'path' => 'admin/navigasi', 'icon' => 'fas fa-stream', 'group' => null],
            ['title' => 'Berita Terkini', 'path' => 'admin/news', 'icon' => 'fas fa-newspaper', 'group' => 'Informasi Publik'],
            ['title' => 'Galeri Desa', 'path' => 'admin/gallery', 'icon' => 'fas fa-images', 'group' => null],
            ['title' => 'Profil Desa', 'path' => 'admin/profil-desa', 'icon' => 'fas fa-home', 'group' => 'Profil & Pemerintahan'],
            ['title' => 'Perangkat Desa', 'path' => 'admin/perangkat-desa', 'icon' => 'fas fa-user-tie', 'group' => null],
            ['title' => 'Transparansi Desa', 'path' => 'admin/transparansi', 'icon' => 'fas fa-folder-open', 'group' => 'Informasi Publik'],
        ],
        2 => [
            ['title' => 'Dashboard', 'path' => 'dashboard', 'icon' => 'fas fa-tachometer-alt', 'group' => 'Menu Utama'],
            ['title' => 'Aduan Saya', 'path' => 'complaint', 'icon' => 'fas fa-scroll', 'group' => 'Layanan Warga'],
        ],
    ];

    $active = function (string $path): bool {
        if ($path === 'dashboard') {
            return request()->is('dashboard');
        }

        if ($path === 'resident') {
            return request()->is('resident', 'resident/create', 'resident/*/edit');
        }

        return request()->is($path, $path . '/*');
    };

    $authUser = auth()->user();
    $roleLabel = $authUser && $authUser->role_id === 1 ? 'Administrator' : 'Warga';
@endphp

<div id="admin-backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

<aside id="admin-sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-gray-200 bg-white transition-transform duration-200 ease-out lg:translate-x-0"
    aria-label="Navigasi admin">
    <div class="flex h-16 shrink-0 items-center gap-3 border-b border-gray-200 px-5">
        <a href="/dashboard" class="flex min-w-0 items-center gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white">
                <i class="fas fa-landmark text-sm"></i>
            </span>
            <span class="min-w-0 leading-tight">
                <span class="block truncate text-sm font-extrabold tracking-wide text-gray-900">DESA KILANG</span>
                <span class="block truncate text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-400">
                    Ruang Kerja
                </span>
            </span>
        </a>

        <button type="button" id="admin-sidebar-close"
            class="ml-auto inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700 lg:hidden"
            aria-label="Tutup menu">
            <i class="fas fa-times text-sm"></i>
        </button>
    </div>

    <nav class="flex-1 overflow-y-auto px-3 py-4">
        @auth
            @foreach ($menus[$authUser->role_id] ?? [] as $menu)
                @if ($menu['group'])
                    <p class="mb-1 mt-4 px-3 text-[10px] font-bold uppercase tracking-[0.14em] text-gray-400 first:mt-0">
                        {{ $menu['group'] }}
                    </p>
                @endif

                @php $isActive = $active($menu['path']); @endphp

                <a href="/{{ $menu['path'] }}"
                    class="mb-0.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $isActive ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    @if ($isActive) aria-current="page" @endif>
                    <i class="{{ $menu['icon'] }} w-4 text-center text-[13px] {{ $isActive ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                    <span class="truncate">{{ $menu['title'] }}</span>
                    @if ($isActive)
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    @endif
                </a>

                @if ($authUser->role_id === 1 && $menu['path'] === 'admin/complaint')
                    @php
                        $pelayananActive = request()->is('layanan-desa*');
                        $keuanganActive = request()->is('finance*');
                    @endphp

                    <a href="/layanan-desa"
                        class="mb-0.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $pelayananActive ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-tools w-4 text-center text-[13px] {{ $pelayananActive ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                        <span class="truncate">Layanan Desa</span>
                    </a>

                    <button type="button" data-dropdown-toggle="keuangan-menu" aria-expanded="false"
                        aria-controls="keuangan-menu"
                        class="mb-0.5 flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $keuanganActive ? 'bg-emerald-50 text-emerald-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-coins w-4 text-center text-[13px] {{ $keuanganActive ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                        <span class="truncate">Keuangan</span>
                        <i class="fas fa-chevron-down ml-auto text-[10px] transition-transform {{ $keuanganActive ? 'rotate-180' : '' }}"></i>
                    </button>
                    <div id="keuangan-menu" class="{{ $keuanganActive ? '' : 'hidden' }} mb-1 ml-7 space-y-0.5 border-l border-gray-100 pl-3">
                        <a href="/finance/income"
                            class="flex items-center gap-2 rounded-lg px-3 py-2 text-[13px] font-medium transition-colors {{ request()->is('finance/income*') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i class="fas fa-arrow-down w-3.5 text-center text-[11px] {{ request()->is('finance/income*') ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                            <span>Pemasukan Desa</span>
                        </a>
                        <a href="/finance/expense"
                            class="flex items-center gap-2 rounded-lg px-3 py-2 text-[13px] font-medium transition-colors {{ request()->is('finance/expense*') ? 'bg-emerald-50 text-emerald-700' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i class="fas fa-arrow-up w-3.5 text-center text-[11px] {{ request()->is('finance/expense*') ? 'text-emerald-600' : 'text-gray-400' }}"></i>
                            <span>Pengeluaran Desa</span>
                        </a>
                    </div>
                @endif
            @endforeach
        @endauth
    </nav>

    @auth
        <div class="shrink-0 border-t border-gray-100 p-3">
            <div class="flex items-center gap-3 rounded-xl bg-gray-50 p-2.5">
                <span
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white text-sm font-bold uppercase text-emerald-700 ring-1 ring-gray-200">
                    {{ strtoupper(substr($authUser->name, 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[13px] font-semibold text-gray-900" title="{{ $authUser->name }}">
                        {{ $authUser->name }}
                    </p>
                    <p class="truncate text-[11px] text-gray-500">{{ $roleLabel }}</p>
                </div>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-white hover:text-red-600">
                        <i class="fas fa-right-from-bracket text-sm"></i>
                    </button>
                </form>
            </div>
        </div>
    @endauth
</aside>
