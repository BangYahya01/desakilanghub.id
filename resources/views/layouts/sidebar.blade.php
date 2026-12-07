@php
    $menus = [
        1 => [
            (object) [
                'title' => 'Dashboard',
                'path' => 'dashboard',
                'icon' => 'fas fa-fw fa-tachometer-alt',
            ],
            (object) [
                'title' => 'Statistik Penduduk',
                'path' => 'resident/statistik',
                'icon' => 'fas fa-fw fa-chart-bar',
            ],
            (object) [
                'title' => 'Aduan Warga',
                'path' => 'admin/complaint',
                'icon' => 'fas fa-fw fa-scroll',
            ],
            (object) [
                'title' => 'Daftar Akun',
                'path' => 'account-list',
                'icon' => 'fas fa-fw fa-user',
            ],
            (object) [
                'title' => 'Permintaan Akun',
                'path' => 'account-request',
                'icon' => 'fas fa-fw fa-user',
            ],
            (object) [
                'title' => 'Berita Terkini',
                'path' => 'admin/news',
                'icon' => 'fas fa-fw fa-newspaper',
            ],
            (object) [
                'title' => 'Galeri Desa',
                'path' => 'admin/gallery',
                'icon' => 'fas fa-fw fa-images',
            ],
            (object) [
                'title' => 'Profil Desa',
                'path' => 'admin/profil-desa',
                'icon' => 'fas fa-fw fa-home',
            ],
            (object) [
                'title' => 'Perangkat Desa',
                'path' => 'admin/perangkat-desa',
                'icon' => 'fas fa-fw fa-users',
            ],
            (object) [
                'title' => 'Transparansi Desa',
                'path' => 'admin/transparansi',
                'icon' => 'fas fa-fw fa-folder-open',
            ],
        ],
        2 => [
            (object) [
                'title' => 'Dashboard',
                'path' => 'dashboard',
                'icon' => 'fas fa-fw fa-tachometer-alt',
            ],
            (object) [
                'title' => 'Pengaduan',
                'path' => 'complaint',
                'icon' => 'fas fa-fw fa-scroll',
            ],
        ],
    ];
@endphp

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="\dashboard">
        <div class="sidebar-brand-icon">
            <i class="fas fa-university"></i>
        </div>
        <div class="sidebar-brand-text mx-3">DESA KILANG <sup></sup></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    {{-- <li class="nav-item {{ request()-> is ('dashboard') ? 'active' : ''}}">
    <a class="nav-link" href="/dashboard">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span></a>
    </li> --}}

    <!-- Divider -->
    {{-- <hr class="sidebar-divider"> --}}

    <!-- Heading -->
    {{-- <div class="sidebar-heading">
                Manajemen Data
            </div> --}}

    <!-- Nav Item - Tables -->
    @auth
        @foreach ($menus[auth()->user()->role_id] as $menu)
            @php
                $groupHeadings = [
                    'dashboard' => 'Menu Utama',
                    'admin/complaint' => 'Layanan Warga',
                    'complaint' => 'Layanan Warga',
                    'account-list' => 'Pengaturan',
                    'admin/profil-desa' => 'Profil & Pemerintahan',
                    'admin/transparansi' => 'Informasi Publik',
                ];
                $heading = $groupHeadings[$menu->path] ?? null;
            @endphp
            @if ($heading)
                <div class="sidebar-heading">{{ $heading }}</div>
            @endif
            <li class="nav-item {{ request()->is($menu->path . '*') ? 'active' : '' }}">
                <a class="nav-link" href="/{{ $menu->path }}">
                    <i class="{{ $menu->icon }}"></i>
                    <span>{{ $menu->title }}</span></a>
            </li>

            @if (auth()->user()->role_id == 1 && $menu->path === 'admin/complaint')
                @php
                    $currentPath = request()->path();
                    $pelayananActive = str_starts_with($currentPath, 'layanan-desa');
                    $keuanganActive = str_starts_with($currentPath, 'finance');
                @endphp
                <li class="nav-item {{ $pelayananActive ? 'active' : '' }}">
                    <button type="button" data-dropdown-toggle="pelayanan-menu"
                        class="sidebar-toggle nav-link w-full {{ $pelayananActive ? '' : 'collapsed' }}"
                        aria-controls="pelayanan-menu" aria-expanded="{{ $pelayananActive ? 'true' : 'false' }}">
                        <i class="fas fa-fw fa-tools"></i>
                        <span>Pelayanan</span>
                        <i
                            class="sidebar-arrow fas fa-chevron-down ml-auto text-[10px] transition-transform duration-200 {{ $pelayananActive ? 'rotate-180' : '' }}"></i>
                    </button>
                    <div id="pelayanan-menu" class="{{ $pelayananActive ? '' : 'hidden' }} mt-1 space-y-1 pl-6">
                        <a href="/layanan-desa?jenis=kependudukan"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50 hover:text-gray-900 {{ request('jenis') === 'kependudukan' ? 'bg-emerald-50 font-semibold text-emerald-700' : '' }}">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gray-300"></span>
                            Layanan Kependudukan
                        </a>
                        {{-- <a href="/layanan-desa?jenis=pertanahan" class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50 hover:text-gray-900 {{ request('jenis') === 'pertanahan' ? 'bg-emerald-50 font-semibold text-emerald-700' : '' }}"><span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gray-300"></span>Layanan Pertanahan</a> --}}
                        <a href="/layanan-desa?jenis=surat-desa"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50 hover:text-gray-900 {{ request('jenis') === 'surat-desa' ? 'bg-emerald-50 font-semibold text-emerald-700' : '' }}">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gray-300"></span>
                            Layanan Surat Desa
                        </a>
                    </div>
                </li>

                <li class="nav-item {{ $keuanganActive ? 'active' : '' }}">
                    <button type="button" data-dropdown-toggle="keuangan-menu"
                        class="sidebar-toggle nav-link w-full {{ $keuanganActive ? '' : 'collapsed' }}"
                        aria-controls="keuangan-menu" aria-expanded="{{ $keuanganActive ? 'true' : 'false' }}">
                        <i class="fas fa-fw fa-coins"></i>
                        <span>Keuangan</span>
                        <i
                            class="sidebar-arrow fas fa-chevron-down ml-auto text-[10px] transition-transform duration-200 {{ $keuanganActive ? 'rotate-180' : '' }}"></i>
                    </button>
                    <div id="keuangan-menu" class="{{ $keuanganActive ? '' : 'hidden' }} mt-1 space-y-1 pl-6">
                        <a href="/finance/income"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50 hover:text-gray-900 {{ request()->is('finance/income*') ? 'bg-emerald-50 font-semibold text-emerald-700' : '' }}">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gray-300"></span>
                            Pemasukan Desa
                        </a>
                        <a href="/finance/expense"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-medium text-gray-600 transition-colors duration-150 hover:bg-gray-50 hover:text-gray-900 {{ request()->is('finance/expense*') ? 'bg-emerald-50 font-semibold text-emerald-700' : '' }}">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gray-300"></span>
                            Pengeluaran Desa
                        </a>
                    </div>
                </li>
            @endif
        @endforeach
    @endauth

    <!-- End of Nav Items -->

    <!-- Sidebar Profile (bottom) -->
    @auth
        <li class="nav-item dk-sidebar-profile">
            <div class="dk-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="min-w-0 flex-1">
                <p class="dk-name" title="{{ auth()->user()->name }}">{{ auth()->user()->name }}</p>
                <p class="dk-role">Administrator</p>
            </div>
            <a href="#" data-toggle="modal" data-target="#logoutModal" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </li>
    @endauth

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>

<!-- Dropdown sub-menu sidebar (Pelayanan & Keuangan) — Vanilla JS -->
<script>
    (function () {
        var toggles = document.querySelectorAll('[data-dropdown-toggle]');

        toggles.forEach(function (toggle) {
            toggle.addEventListener('click', function (event) {
                event.preventDefault();

                var menu = document.getElementById(toggle.getAttribute('data-dropdown-toggle'));
                if (!menu) return;

                var isOpen = !menu.classList.contains('hidden');

                // Tutup sub-menu lain (perilaku accordion)
                toggles.forEach(function (other) {
                    if (other === toggle) return;
                    var otherMenu = document.getElementById(other.getAttribute('data-dropdown-toggle'));
                    if (!otherMenu) return;
                    otherMenu.classList.add('hidden');
                    other.setAttribute('aria-expanded', 'false');
                    var otherArrow = other.querySelector('.sidebar-arrow');
                    if (otherArrow) otherArrow.classList.remove('rotate-180');
                });

                // Toggle sub-menu aktif
                menu.classList.toggle('hidden', isOpen);
                toggle.setAttribute('aria-expanded', String(!isOpen));
                var arrow = toggle.querySelector('.sidebar-arrow');
                if (arrow) arrow.classList.toggle('rotate-180', !isOpen);
            });
        });
    })();
</script>
