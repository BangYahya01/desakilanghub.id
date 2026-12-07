<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Ruang Kerja') — Desa Kilang</title>

    <!-- Font Awesome -->
    <link href="{{ asset('fontawesome/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    @stack('head')
</head>

<body class="min-h-screen bg-[#f6f7f9] text-gray-800 antialiased">
    <div class="min-h-screen lg:flex">
        @include('layouts.sidebar')

        <div class="flex min-h-screen min-w-0 flex-1 flex-col lg:pl-64">
            @include('layouts.navbar')

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto w-full max-w-7xl">
                    @include('layouts.flash')

                    @yield('content')
                </div>
            </main>

            @include('layouts.footer')
        </div>
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('admin-sidebar');
            var backdrop = document.getElementById('admin-backdrop');
            var toggle = document.getElementById('admin-sidebar-toggle');
            var close = document.getElementById('admin-sidebar-close');

            if (!sidebar) return;

            function setOpen(open) {
                sidebar.classList.toggle('-translate-x-full', !open);
                if (backdrop) backdrop.classList.toggle('hidden', !open);
                document.body.classList.toggle('overflow-hidden', open);
                if (toggle) toggle.setAttribute('aria-expanded', String(open));
            }

            if (toggle) toggle.addEventListener('click', function () { setOpen(true); });
            if (close) close.addEventListener('click', function () { setOpen(false); });
            if (backdrop) backdrop.addEventListener('click', function () { setOpen(false); });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') setOpen(false);
            });

            window.addEventListener('resize', function () {
                if (window.matchMedia('(min-width: 1024px)').matches) setOpen(false);
            });
        })();

        (function () {
            var toggles = document.querySelectorAll('[data-dropdown-toggle]');

            toggles.forEach(function (toggle) {
                toggle.addEventListener('click', function (event) {
                    event.preventDefault();

                    var menu = document.getElementById(toggle.getAttribute('data-dropdown-toggle'));
                    if (!menu) return;

                    var isOpen = !menu.classList.contains('hidden');

                    toggles.forEach(function (other) {
                        if (other === toggle) return;
                        var otherMenu = document.getElementById(other.getAttribute('data-dropdown-toggle'));
                        if (otherMenu) otherMenu.classList.add('hidden');
                        other.setAttribute('aria-expanded', 'false');
                    });

                    menu.classList.toggle('hidden', isOpen);
                    toggle.setAttribute('aria-expanded', String(!isOpen));
                });
            });

            document.addEventListener('click', function (event) {
                toggles.forEach(function (toggle) {
                    var menu = document.getElementById(toggle.getAttribute('data-dropdown-toggle'));
                    if (!menu) return;
                    if (toggle.contains(event.target) || menu.contains(event.target)) return;

                    menu.classList.add('hidden');
                    toggle.setAttribute('aria-expanded', 'false');
                });
            });
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @yield('scripts')
    @stack('scripts')

    @vite(['resources/js/app.js'])
</body>

</html>
