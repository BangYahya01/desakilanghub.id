@extends('layouts.public')

@section('title', 'Daftar Akun')
@section('no-cta')
@endsection

@section('content')
    <section class="relative overflow-hidden bg-[#043873] text-white">
        <div class="wp-hero-grid pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -right-24 -top-28 h-80 w-80 rounded-full bg-[#4f9cf9]/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-[#ffe492]/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-5 pb-16 pt-9 sm:px-6 sm:pb-20 sm:pt-11 lg:px-8">
            <nav aria-label="Breadcrumb"
                class="flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#9fc3ee]">
                <a href="/" class="transition-colors hover:text-white">Beranda</a>
                <i class="fas fa-chevron-right text-[7px] text-[#5c8cc4]"></i>
                <a href="/login" class="transition-colors hover:text-white">Masuk</a>
                <i class="fas fa-chevron-right text-[7px] text-[#5c8cc4]"></i>
                <span class="text-[#ffe492]">Daftar</span>
            </nav>

            <div class="mx-auto mt-10 max-w-2xl text-center">
                <div
                    class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-white p-1.5 shadow-2xl ring-4 ring-[#4f9cf9]/30">
                    <img src="{{ asset('galeri/Kabkilang1.jpeg') }}" alt="Logo Kabupaten Lombok Timur"
                        class="h-full w-full rounded-full object-contain">
                </div>

                <span
                    class="mt-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#cfe3fb] backdrop-blur">
                    <i class="fas fa-user-plus text-[#ffe492]"></i> Pendaftaran Warga
                </span>

                <h1 class="mt-5 text-3xl font-extrabold leading-[1.1] tracking-tight sm:text-4xl">
                    Buat akun layanan desa
                </h1>

                <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-[#c9dcf6] sm:text-base">
                    Daftarkan diri Anda untuk menyampaikan aduan dan memantau tindak lanjutnya. Akun baru akan
                    diaktifkan setelah disetujui administrator desa.
                </p>
            </div>
        </div>

        <svg class="relative block h-8 w-full text-white sm:h-10" viewBox="0 0 1440 60" preserveAspectRatio="none"
            fill="currentColor" aria-hidden="true">
            <path d="M0,30 C220,62 420,2 720,18 C1020,34 1220,60 1440,26 L1440,60 L0,60 Z" />
        </svg>
    </section>

    <section class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        <div class="mx-auto w-full max-w-md">
            <div class="wp-card p-6 sm:p-8">
                <div class="mb-6 flex items-center gap-3 border-b border-[#eef4fb] pb-5">
                    <img src="{{ asset('galeri/Kabkilang1.jpeg') }}" alt="Logo Kabupaten Lombok Timur"
                        class="h-11 w-11 rounded-full bg-[#f7fafd] object-contain p-0.5 ring-1 ring-[#e8eef7]">
                    <div>
                        <p class="text-sm font-bold text-[#043873]">Formulir Pendaftaran</p>
                        <p class="text-xs text-[#7c93ad]">Desa Kilang · Lombok Timur</p>
                    </div>
                </div>

                <form action="/register" method="POST" class="space-y-4">
                    @csrf
                    @method('POST')

                    <div>
                        <label for="inputName" class="mb-1.5 block text-xs font-semibold text-[#4a5d75]">Nama
                            Lengkap</label>
                        <div class="relative">
                            <i
                                class="fas fa-user pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-[#9fb3c8]"></i>
                            <input type="text" id="inputName" name="name" value="{{ old('name') }}"
                                placeholder="Nama sesuai KTP" required autofocus autocomplete="name"
                                class="w-full rounded-xl border border-[#dbe6f3] bg-[#f7fafd] py-2.5 pl-9 pr-3 text-sm text-[#043873] placeholder-[#9fb3c8] transition-all focus:border-[#4f9cf9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4f9cf9]/25">
                        </div>
                    </div>

                    <div>
                        <label for="inputEmail" class="mb-1.5 block text-xs font-semibold text-[#4a5d75]">Email</label>
                        <div class="relative">
                            <i
                                class="fas fa-envelope pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-[#9fb3c8]"></i>
                            <input type="email" id="inputEmail" name="email" value="{{ old('email') }}"
                                placeholder="nama@email.com" required autocomplete="email"
                                class="w-full rounded-xl border border-[#dbe6f3] bg-[#f7fafd] py-2.5 pl-9 pr-3 text-sm text-[#043873] placeholder-[#9fb3c8] transition-all focus:border-[#4f9cf9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4f9cf9]/25">
                        </div>
                    </div>

                    <div>
                        <label for="inputPassword"
                            class="mb-1.5 block text-xs font-semibold text-[#4a5d75]">Password</label>
                        <div class="relative">
                            <i
                                class="fas fa-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-[#9fb3c8]"></i>
                            <input type="password" id="inputPassword" name="password" placeholder="Minimal 6 karakter"
                                required autocomplete="new-password"
                                class="w-full rounded-xl border border-[#dbe6f3] bg-[#f7fafd] py-2.5 pl-9 pr-11 text-sm text-[#043873] placeholder-[#9fb3c8] transition-all focus:border-[#4f9cf9] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#4f9cf9]/25">
                            <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-1 text-xs text-[#9fb3c8] transition-colors hover:text-[#043873]">
                                <i class="fas fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        <p class="mt-1.5 text-xs text-[#8aa0b8]">Gunakan minimal 6 karakter yang mudah Anda ingat.</p>
                    </div>

                    <button type="submit" class="wp-btn wp-btn-primary w-full py-3">
                        <i class="fas fa-user-plus"></i> Daftar Akun
                    </button>
                </form>

                <div class="mt-5 border-t border-[#eef4fb] pt-4 text-center">
                    <p class="text-xs text-[#556987]">
                        Sudah punya akun?
                        <a href="/login" class="font-semibold text-[#2f80ed] hover:text-[#043873]">Masuk di sini</a>
                    </p>
                </div>
            </div>

            <p class="mt-5 text-center text-xs text-[#8aa0b8]">
                Akun baru perlu persetujuan administrator sebelum dapat digunakan.
            </p>

            <div class="mt-6 text-center">
                <a href="/"
                    class="inline-flex items-center gap-2 text-xs font-semibold text-[#2f80ed] hover:text-[#043873]">
                    <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke beranda
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @if ($errors->any())
        <script>
            Swal.fire({
                title: 'Terjadi Kesalahan',
                html: `{!! implode('<br>', array_map(fn($message) => e($message), $errors->all())) !!}`,
                icon: 'error',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#4f9cf9',
            });
        </script>
    @endif

    <script>
        (function() {
            var passwordToggle = document.getElementById('togglePassword');
            var passwordInput = document.getElementById('inputPassword');
            var passwordIcon = document.getElementById('togglePasswordIcon');

            if (passwordToggle && passwordInput && passwordIcon) {
                passwordToggle.addEventListener('click', function() {
                    var isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    passwordIcon.classList.toggle('fa-eye', !isPassword);
                    passwordIcon.classList.toggle('fa-eye-slash', isPassword);
                    passwordToggle.setAttribute('aria-label', isPassword ? 'Sembunyikan password' :
                        'Tampilkan password');
                });
            }
        })();
    </script>
@endpush
