<header class="sticky top-0 z-20 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
        <button type="button" id="admin-sidebar-toggle"
            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-600 transition-colors hover:bg-gray-50 lg:hidden"
            aria-label="Buka menu" aria-expanded="false" aria-controls="admin-sidebar">
            <i class="fas fa-bars"></i>
        </button>

        @auth
            <form action="/search" method="GET" class="relative hidden w-full max-w-md sm:block">
                <i class="fas fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <input type="search" name="q" value="{{ request('q') }}" required
                    placeholder="Cari penduduk, aduan, berita..."
                    class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-4 text-sm text-gray-700 placeholder-gray-400 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
            </form>
        @endauth

        <div class="ml-auto flex items-center gap-1.5">
            @auth
                <a href="/search" title="Pencarian"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-gray-500 transition-colors hover:bg-gray-50 hover:text-gray-900 sm:hidden">
                    <i class="fas fa-magnifying-glass"></i>
                </a>

                <a href="/dashboard" title="Notifikasi"
                    class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl text-gray-500 transition-colors hover:bg-gray-50 hover:text-gray-900">
                    <i class="fas fa-bell"></i>
                    <span class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full bg-emerald-500 ring-2 ring-white"></span>
                </a>

                <div class="mx-1 hidden h-6 w-px bg-gray-200 sm:block"></div>

                <div class="relative">
                    <button type="button" data-dropdown-toggle="admin-user-menu" aria-expanded="false"
                        aria-controls="admin-user-menu"
                        class="flex items-center gap-2 rounded-xl px-2 py-1.5 transition-colors hover:bg-gray-50">
                        <span
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold uppercase text-emerald-700">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="hidden text-left lg:block">
                            <span
                                class="block max-w-[10rem] truncate text-[13px] font-semibold text-gray-800">{{ auth()->user()->name }}</span>
                            <span
                                class="block text-[10px] font-medium uppercase tracking-wide text-gray-400">{{ auth()->user()->role_id === 1 ? 'Administrator' : 'Warga' }}</span>
                        </span>
                        <i class="fas fa-chevron-down hidden text-[10px] text-gray-400 lg:block"></i>
                    </button>

                    <div id="admin-user-menu"
                        class="absolute right-0 mt-2 hidden w-56 overflow-hidden rounded-2xl border border-gray-100 bg-white py-1.5 shadow-xl shadow-gray-900/10">
                        <div class="border-b border-gray-100 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-gray-500">{{ auth()->user()->email }}</p>
                        </div>

                        <a href="/profile"
                            class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 transition-colors hover:bg-gray-50 hover:text-gray-900">
                            <i class="fas fa-user w-4 text-center text-gray-400"></i> Profil Saya
                        </a>
                        <a href="/change-password"
                            class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 transition-colors hover:bg-gray-50 hover:text-gray-900">
                            <i class="fas fa-key w-4 text-center text-gray-400"></i> Ubah Password
                        </a>
                        <a href="/"
                            class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 transition-colors hover:bg-gray-50 hover:text-gray-900">
                            <i class="fas fa-globe w-4 text-center text-gray-400"></i> Lihat Situs Publik
                        </a>

                        <div class="my-1 border-t border-gray-100"></div>

                        <form action="/logout" method="POST">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-sm text-red-600 transition-colors hover:bg-red-50">
                                <i class="fas fa-right-from-bracket w-4 text-center"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</header>
