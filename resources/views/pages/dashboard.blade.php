@extends('layouts.app')

@section('content')
    @php
        $user = auth()->user();
        $isAdmin = $user->role_id == 1;
        $rupiah = fn ($n) => number_format($n, 0, ',', '.');

        // Status badge ringkas (dipakai di Aktivitas & Aduan Masuk)
        $badge = function ($status) {
            return match ($status) {
                'new' => 'bg-slate-100 text-slate-700 ring-slate-200',
                'processing' => 'bg-gray-100 text-gray-600 ring-gray-200',
                default => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
            };
        };

        // Ringkasan keuangan (admin) — dihitung riil dari tabel finance
        if ($isAdmin) {
            $totalIncome = \App\Models\Finance::where('type', 'income')->sum('amount');
            $totalExpense = \App\Models\Finance::where('type', 'expense')->sum('amount');
            $financeSaldo = $totalIncome - $totalExpense;
            $financePct = $totalIncome > 0 ? (int) min(100, round($totalExpense / $totalIncome * 100)) : 0;
        }
    @endphp

    {{-- ================= HEADER ================= --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[28px] font-bold leading-9 text-gray-900">Dashboard</h1>
            <p class="mt-1 text-sm text-gray-500">Selamat datang kembali, {{ $user->name }}</p>
        </div>
        <a href="{{ $isAdmin ? '/resident' : '/complaint/create' }}"
            class="inline-flex w-fit items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
            <i class="fas {{ $isAdmin ? 'fa-user-plus' : 'fa-plus' }}"></i>
            {{ $isAdmin ? 'Kelola Penduduk' : 'Buat Aduan' }}
        </a>
    </div>

    @if ($isAdmin)
        @php
            $aktifComplaints = $newComplaints + $processingComplaints;
            $totalComplaints = $newComplaints + $processingComplaints + $completedComplaints;

            $malePct = $totalResidents > 0 ? (int) round($genderMale / $totalResidents * 100) : 0;
            $femalePct = $totalResidents > 0 ? (int) round($genderFemale / $totalResidents * 100) : 0;
            $maleDeg = (int) round($malePct / 100 * 360);
            $ageMax = max(array_values($ageGroups) ?: [1]) ?: 1;
        @endphp

        {{-- ================= TOP METRICS ROW (4 kartu) ================= --}}
        <div class="mb-6 grid grid-cols-2 gap-4 xl:grid-cols-4">
            {{-- Kartu #1: Total Penduduk — charcoal gradient penuh --}}
            <div
                class="group relative flex min-h-[128px] flex-col justify-between gap-3 overflow-hidden rounded-2xl bg-gradient-to-br from-gray-900 via-gray-900 to-slate-800 p-6 text-white shadow-lg shadow-gray-900/10 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-gray-900/20">
                <div class="flex items-start justify-between gap-3">
                    <p class="truncate text-[13px] font-medium leading-5 text-slate-300">Total Penduduk</p>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-inset ring-white/15 transition-transform duration-300 group-hover:scale-110">
                        <i class="fas fa-users text-base"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold leading-none tracking-tight lg:text-[32px]">{{ $rupiah($totalResidents) }}</p>
                <p class="text-xs font-medium text-slate-400">Data kependudukan desa</p>
            </div>

            <div
                class="group flex min-h-[128px] flex-col justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <p class="truncate text-[13px] font-medium leading-5 text-gray-500">Aduan Aktif</p>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-100 transition-colors duration-300 group-hover:bg-gray-900 group-hover:text-white group-hover:ring-gray-900">
                        <i class="fas fa-scroll text-base"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold leading-none tracking-tight text-gray-900 lg:text-[32px]">{{ $rupiah($aktifComplaints) }}</p>
                <p class="text-xs font-medium text-gray-500">Aduan yang belum selesai</p>
            </div>

            <div
                class="group flex min-h-[128px] flex-col justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <p class="truncate text-[13px] font-medium leading-5 text-gray-500">Sedang Diproses</p>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-100 transition-colors duration-300 group-hover:bg-gray-900 group-hover:text-white group-hover:ring-gray-900">
                        <i class="fas fa-spinner text-base"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold leading-none tracking-tight text-gray-900 lg:text-[32px]">{{ $rupiah($processingComplaints) }}</p>
                <p class="text-xs font-medium text-gray-500">Sedang dikerjakan</p>
            </div>

            <div
                class="group flex min-h-[128px] flex-col justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <p class="truncate text-[13px] font-medium leading-5 text-gray-500">Permintaan Akun</p>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-100 transition-colors duration-300 group-hover:bg-gray-900 group-hover:text-white group-hover:ring-gray-900">
                        <i class="fas fa-user-plus text-base"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold leading-none tracking-tight text-gray-900 lg:text-[32px]">{{ $rupiah($pendingUsers) }}</p>
                <p class="text-xs font-medium text-gray-500">Menunggu persetujuan</p>
            </div>
        </div>

        {{-- ================= PROFIL & PERANGKAT DESA ================= --}}
        <div class="mb-6">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-base font-bold text-gray-900">Profil &amp; Perangkat Desa</h2>
                <div class="flex items-center gap-2">
                    <a href="/admin/perangkat-desa"
                        class="text-xs font-semibold text-gray-500 text-decoration-none transition-colors hover:text-gray-900">Kelola
                        Staf</a>
                    <a href="/admin/profil-desa"
                        class="text-xs font-semibold text-emerald-600 text-decoration-none transition-colors hover:text-emerald-700">Edit
                        Profil</a>
                </div>
            </div>

            <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Luas Wilayah</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ $profile?->area ?: 'Belum diisi' }}</p>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Nomor WhatsApp</p>
                    @if (filled($profile?->phone))
                        <a href="https://wa.me/{{ $profile->whatsappNumber() }}" target="_blank" rel="noopener"
                            class="mt-2 block text-lg font-bold text-emerald-600 text-decoration-none hover:text-emerald-700">
                            {{ $profile->phone }}
                        </a>
                    @else
                        <p class="mt-2 text-lg font-bold text-gray-900">Belum diisi</p>
                    @endif
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium text-gray-500">Jumlah Penduduk</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ $rupiah($totalResidents) }} jiwa</p>
                </div>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
                    <h3 class="text-sm font-bold text-gray-900">Data Staf Desa</h3>
                    <span class="text-xs font-medium text-gray-500">{{ $officials->count() }} perangkat</span>
                </div>
                <div class="grid grid-cols-1 gap-px bg-gray-100 md:grid-cols-2 xl:grid-cols-3">
                    @forelse ($officials as $official)
                        <div class="flex items-center gap-3 bg-white px-5 py-4">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-100 text-xs font-bold text-gray-500">
                                @if ($official->photo_url)
                                    <img src="{{ $official->photo_url }}" alt="Foto {{ $official->name }}"
                                        class="h-full w-full object-cover">
                                @else
                                    {{ $official->initials }}
                                @endif
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-gray-900">{{ $official->name ?: 'Belum diisi' }}</p>
                                <p class="mt-1 truncate text-xs text-gray-500">{{ $official->position }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white px-6 py-10 text-center text-sm text-gray-500">
                            Belum ada data perangkat desa.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ================= DATA PENDUDUK TERBARU (table) ================= --}}
        <div class="mb-6">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-base font-bold text-gray-900">Data Penduduk Terbaru</h2>
                <a href="/resident"
                    class="text-xs font-semibold text-gray-500 text-decoration-none transition-colors hover:text-gray-900">Lihat
                    Semua</a>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-gray-950">
                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-white">Nama</th>
                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-white">NIK</th>
                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-white">Jenis
                                    Kelamin</th>
                                <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-white">Status</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-white">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($recentResidents as $row)
                                <tr class="transition-colors hover:bg-gray-50/60">
                                    <td class="px-6 py-4 font-semibold text-gray-900">{{ $row->name }}</td>
                                    <td class="px-6 py-4 font-mono text-[13px] text-gray-500">{{ $row->nik }}</td>
                                    <td class="px-6 py-4">
                                        @php $isMale = $row->gender === 'male'; @endphp
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $isMale ? 'border border-emerald-100 bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-800' }}">
                                            <i
                                                class="fas {{ $isMale ? 'fa-mars' : 'fa-venus' }} text-[10px] {{ $isMale ? 'text-emerald-600' : 'text-slate-500' }}"></i>
                                            {{ $row->gender_label }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-500">{{ $row->status_label }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="/resident/{{ $row->id }}/edit" title="Ubah"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-900">
                                                <i class="fas fa-pen text-xs"></i>
                                            </a>
                                            <form action="/resident/{{ $row->id }}" method="POST"
                                                class="dk-crud-delete"
                                                data-message="Data penduduk {{ $row->name }} akan dihapus permanen.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-900">
                                                    <i class="fas fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-14 text-center">
                                        <div
                                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                            <i class="fas fa-users text-gray-400"></i>
                                        </div>
                                        <p class="mt-3 text-sm font-semibold text-gray-600">Belum ada data penduduk</p>
                                        <p class="mt-1 text-xs text-gray-400">Data tampil setelah penduduk ditambahkan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ================= ANALISIS DEMOGRAFI (bar + donut) ================= --}}
        <div class="mb-6">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="text-base font-bold text-gray-900">Analisis Demografi</h2>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                    <i class="fas fa-arrow-trend-up text-[11px]"></i>{{ $femalePct }}% perempuan
                </span>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                {{-- Card: Bar chart kelompok umur --}}
                <div
                    class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Distribusi Kelompok Umur
                            </p>
                            <p class="mt-1 text-2xl font-bold leading-none tracking-tight text-gray-900">
                                {{ $rupiah($totalResidents) }}</p>
                        </div>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            <i class="fas fa-chart-column text-[11px]"></i> Umur
                        </span>
                    </div>

                    @if ($totalResidents > 0)
                        <div class="mt-6 flex h-52 items-end gap-2 sm:gap-4">
                            @foreach ($ageGroups as $label => $count)
                                @php $barH = max(6, (int) round($count / $ageMax * 160)); @endphp
                                <div class="flex flex-1 flex-col items-center justify-end gap-2">
                                    <span class="text-xs font-bold text-gray-900">{{ $count }}</span>
                                    <div class="w-full max-w-[34px] rounded-t-lg bg-gradient-to-t from-gray-900 via-gray-800 to-emerald-500 transition-all duration-300"
                                        style="height: {{ $barH }}px" title="{{ $label }}: {{ $count }} jiwa"></div>
                                    <span class="text-[11px] font-medium text-gray-500">{{ $label }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-16 text-center">
                            <i class="fas fa-chart-bar mb-3 text-3xl text-gray-200"></i>
                            <p class="text-sm text-gray-500">Belum ada data untuk dianalisis</p>
                        </div>
                    @endif
                </div>

                {{-- Card: Donut komposisi jenis kelamin --}}
                <div
                    class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Komposisi Jenis Kelamin
                            </p>
                            <p class="mt-1 text-2xl font-bold leading-none tracking-tight text-gray-900">
                                {{ $rupiah($totalResidents) }}</p>
                        </div>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            <i class="fas fa-venus-mars text-[11px]"></i> Gender
                        </span>
                    </div>

                    @if ($totalResidents > 0)
                        <div class="mt-6 flex flex-col items-center gap-6 sm:flex-row sm:justify-center">
                            <div class="relative h-40 w-40 shrink-0 rounded-full"
                                style="background: conic-gradient(#0f172a 0 {{ $maleDeg }}deg, #10b981 {{ $maleDeg }}deg 360deg);">
                                <div
                                    class="absolute inset-[18%] flex flex-col items-center justify-center rounded-full bg-white shadow-inner">
                                    <span class="text-xl font-bold leading-none text-gray-900">{{ $femalePct }}%</span>
                                    <span
                                        class="mt-1 text-[10px] font-medium uppercase tracking-wider text-gray-400">Perempuan</span>
                                </div>
                            </div>
                            <ul class="w-full space-y-3 sm:w-auto">
                                <li class="flex items-center justify-between gap-6 rounded-xl bg-gray-50 px-4 py-2.5">
                                    <span class="inline-flex items-center gap-2 text-sm font-medium text-gray-600">
                                        <span class="h-2.5 w-2.5 rounded-full bg-gray-900"></span> Laki-laki
                                    </span>
                                    <span class="text-sm font-bold text-gray-900">{{ $rupiah($genderMale) }} <span
                                            class="text-xs font-medium text-gray-400">({{ $malePct }}%)</span></span>
                                </li>
                                <li class="flex items-center justify-between gap-6 rounded-xl bg-emerald-50/60 px-4 py-2.5">
                                    <span class="inline-flex items-center gap-2 text-sm font-medium text-gray-600">
                                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Perempuan
                                    </span>
                                    <span class="text-sm font-bold text-gray-900">{{ $rupiah($genderFemale) }} <span
                                            class="text-xs font-medium text-gray-400">({{ $femalePct }}%)</span></span>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="py-16 text-center">
                            <i class="fas fa-chart-pie mb-3 text-3xl text-gray-200"></i>
                            <p class="text-sm text-gray-500">Belum ada data untuk dianalisis</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ================= AKTIVITAS & KEUANGAN ================= --}}
        <div class="mb-6">
            <h2 class="mb-4 text-base font-bold text-gray-900">Aktivitas &amp; Keuangan</h2>
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                {{-- KOLOM KIRI: Aktivitas Aduan Warga --}}
                <div class="xl:col-span-2">
                    <div class="flex h-full flex-col rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Aktivitas Aduan Warga</h3>
                                <p class="mt-0.5 text-xs text-gray-500">5 aduan terbaru</p>
                            </div>
                            <a href="/admin/complaint" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 text-decoration-none">Lihat Semua</a>
                        </div>

                        @if ($recentComplaints->count() > 0)
                            <ol class="mt-4 flex-1">
                                @foreach ($recentComplaints as $item)
                                    <li>
                                        <a href="/admin/complaint/{{ $item->id }}"
                                            class="flex items-center gap-3 rounded-xl px-2 py-2.5 text-decoration-none transition-colors duration-150 hover:bg-gray-50">
                                            <span
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold uppercase text-emerald-700">
                                                {{ strtoupper(substr($item->resident?->name ?? 'W', 0, 1)) }}
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-sm font-semibold text-gray-900">{{ Str::limit($item->title, 42) }}</span>
                                                <span class="block truncate text-xs text-gray-500">
                                                    {{ $item->resident?->name ?? 'Warga' }} · {{ $item->created_at?->diffForHumans() ?? '-' }}
                                                </span>
                                            </span>
                                            <span
                                                class="{{ $badge($item->status) }} inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset">
                                                {{ $item->status_label }}
                                            </span>
                                            <i class="fas fa-chevron-right shrink-0 text-xs text-gray-300"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <div class="flex flex-1 flex-col items-center justify-center py-10 text-center">
                                <i class="fas fa-bell-slash mb-3 text-3xl text-gray-200"></i>
                                <p class="text-sm text-gray-500">Belum ada aktivitas aduan</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- KOLOM KANAN: Ringkasan Kas Desa --}}
                <div>
                    <div class="flex h-full flex-col rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Ringkasan Kas Desa</h3>
                                <p class="mt-0.5 text-xs text-gray-500">Pemasukan &amp; pengeluaran</p>
                            </div>
                            <a href="/finance/income" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 text-decoration-none">Kelola</a>
                        </div>

                        <div class="mt-4 rounded-xl bg-emerald-50 p-4 ring-1 ring-inset ring-emerald-200/60">
                            <p class="text-xs font-medium text-emerald-700">Saldo Kas Desa</p>
                            <p class="mt-1 text-xl font-bold leading-none tracking-tight text-emerald-700 lg:text-2xl">Rp {{ $rupiah($financeSaldo) }}</p>
                        </div>

                        <ul class="mt-4 space-y-3">
                            <li class="flex items-center justify-between gap-3">
                                <span class="inline-flex items-center gap-2.5 text-sm text-gray-600">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"><i class="fas fa-arrow-up text-xs"></i></span>
                                    Pemasukan
                                </span>
                                <span class="text-sm font-bold text-emerald-600">Rp {{ $rupiah($totalIncome) }}</span>
                            </li>
                            <li class="flex items-center justify-between gap-3">
                                <span class="inline-flex items-center gap-2.5 text-sm text-gray-600">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-600"><i class="fas fa-arrow-down text-xs"></i></span>
                                    Pengeluaran
                                </span>
                                <span class="text-sm font-bold text-rose-600">Rp {{ $rupiah($totalExpense) }}</span>
                            </li>
                        </ul>

                        <div class="mt-auto border-t border-gray-100 pt-4">
                            <div class="mb-1.5 flex items-center justify-between text-xs">
                                <span class="font-medium text-gray-500">Pengeluaran vs Pemasukan</span>
                                <span class="font-semibold text-gray-900">{{ $financePct }}%</span>
                            </div>
                            <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                <div class="h-full rounded-full bg-rose-400 transition-all duration-500" style="width: {{ $financePct }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ================= AKSES CEPAT (3 kolom x 2 baris) ================= --}}
        <div class="mb-6">
            <h2 class="mb-4 text-base font-bold text-gray-900">Akses Cepat</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                <a href="/resident"
                    class="group flex items-center justify-between gap-4 rounded-2xl border border-gray-100 bg-white p-6 text-decoration-none shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-md">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">Data Penduduk</h3>
                        <p class="mt-1 truncate text-xs text-gray-500">Kelola data kependudukan</p>
                    </div>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500 ring-1 ring-inset ring-gray-200 transition-all duration-300 group-hover:scale-105 group-hover:bg-emerald-500 group-hover:text-white group-hover:ring-emerald-500">
                        <i class="fas fa-users text-lg"></i>
                    </div>
                </a>

                <a href="/resident/statistik"
                    class="group flex items-center justify-between gap-4 rounded-2xl border border-gray-100 bg-white p-6 text-decoration-none shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-md">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">Statistik Penduduk</h3>
                        <p class="mt-1 truncate text-xs text-gray-500">Analisis data kependudukan</p>
                    </div>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500 ring-1 ring-inset ring-gray-200 transition-all duration-300 group-hover:scale-105 group-hover:bg-emerald-500 group-hover:text-white group-hover:ring-emerald-500">
                        <i class="fas fa-chart-bar text-lg"></i>
                    </div>
                </a>

                <a href="/account-list"
                    class="group flex items-center justify-between gap-4 rounded-2xl border border-gray-100 bg-white p-6 text-decoration-none shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-md">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">Daftar Akun</h3>
                        <p class="mt-1 truncate text-xs text-gray-500">Kelola akun aktif</p>
                    </div>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500 ring-1 ring-inset ring-gray-200 transition-all duration-300 group-hover:scale-105 group-hover:bg-emerald-500 group-hover:text-white group-hover:ring-emerald-500">
                        <i class="fas fa-user text-lg"></i>
                    </div>
                </a>

                <a href="/account-request"
                    class="group flex items-center justify-between gap-4 rounded-2xl border border-gray-100 bg-white p-6 text-decoration-none shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-md">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">Permintaan Akun</h3>
                        <p class="mt-1 truncate text-xs text-gray-500">Setujui atau tolak</p>
                    </div>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500 ring-1 ring-inset ring-gray-200 transition-all duration-300 group-hover:scale-105 group-hover:bg-emerald-500 group-hover:text-white group-hover:ring-emerald-500">
                        <i class="fas fa-user-plus text-lg"></i>
                    </div>
                </a>

                <a href="/admin/news"
                    class="group flex items-center justify-between gap-4 rounded-2xl border border-gray-100 bg-white p-6 text-decoration-none shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-md">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">Berita Terkini</h3>
                        <p class="mt-1 truncate text-xs text-gray-500">Kelola berita desa</p>
                    </div>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500 ring-1 ring-inset ring-gray-200 transition-all duration-300 group-hover:scale-105 group-hover:bg-emerald-500 group-hover:text-white group-hover:ring-emerald-500">
                        <i class="fas fa-newspaper text-lg"></i>
                    </div>
                </a>

                <a href="/finance/expense"
                    class="group flex items-center justify-between gap-4 rounded-2xl border border-gray-100 bg-white p-6 text-decoration-none shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-md">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">Keuangan</h3>
                        <p class="mt-1 truncate text-xs text-gray-500">Kelola pemasukan &amp; pengeluaran</p>
                    </div>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500 ring-1 ring-inset ring-gray-200 transition-all duration-300 group-hover:scale-105 group-hover:bg-emerald-500 group-hover:text-white group-hover:ring-emerald-500">
                        <i class="fas fa-coins text-lg"></i>
                    </div>
                </a>
            </div>
        </div>

        {{-- ================= LAYANAN DESA (3 kolom) ================= --}}
        <div>
            <h2 class="mb-4 text-base font-bold text-gray-900">Layanan Desa</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <a href="/layanan-desa?jenis=kependudukan"
                    class="group flex items-center gap-4 rounded-2xl border border-gray-100 bg-white p-6 text-decoration-none shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-md">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500 ring-1 ring-inset ring-gray-200 transition-all duration-300 group-hover:scale-105 group-hover:bg-emerald-500 group-hover:text-white group-hover:ring-emerald-500">
                        <i class="fas fa-id-card text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">Kependudukan</h3>
                        <p class="mt-0.5 truncate text-xs text-gray-500">Layanan data kependudukan</p>
                    </div>
                </a>

                <a href="/layanan-desa?jenis=pertanahan"
                    class="group flex items-center gap-4 rounded-2xl border border-gray-100 bg-white p-6 text-decoration-none shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-md">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500 ring-1 ring-inset ring-gray-200 transition-all duration-300 group-hover:scale-105 group-hover:bg-emerald-500 group-hover:text-white group-hover:ring-emerald-500">
                        <i class="fas fa-map-marked-alt text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">Pertanahan</h3>
                        <p class="mt-0.5 truncate text-xs text-gray-500">Layanan administrasi pertanahan</p>
                    </div>
                </a>

                <a href="/layanan-desa?jenis=surat-desa"
                    class="group flex items-center gap-4 rounded-2xl border border-gray-100 bg-white p-6 text-decoration-none shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-emerald-500 hover:shadow-md">
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-50 text-gray-500 ring-1 ring-inset ring-gray-200 transition-all duration-300 group-hover:scale-105 group-hover:bg-emerald-500 group-hover:text-white group-hover:ring-emerald-500">
                        <i class="fas fa-file-alt text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-gray-900">Surat Desa</h3>
                        <p class="mt-0.5 truncate text-xs text-gray-500">Layanan pembuatan surat</p>
                    </div>
                </a>
            </div>
        </div>
    @else
        {{-- ================= DASHBOARD WARGA ================= --}}
        @php
            $totalComplaints = $newComplaints + $processingComplaints + $completedComplaints;
            $chartMax = max($newComplaints, $processingComplaints, $completedComplaints, 1);
            $chartBars = [
                ['label' => 'Baru', 'count' => $newComplaints, 'color' => '#111827', 'bar' => 'bg-gradient-to-t from-gray-900 to-slate-500'],
                ['label' => 'Diproses', 'count' => $processingComplaints, 'color' => '#6b7280', 'bar' => 'bg-gradient-to-t from-gray-400 to-gray-300'],
                ['label' => 'Selesai', 'count' => $completedComplaints, 'color' => '#059669', 'bar' => 'bg-gradient-to-t from-emerald-500 to-emerald-300'],
            ];
        @endphp

        {{-- KPI Row - Statistik Aduan Warga (4 kolom) --}}
        <div class="mb-6 grid grid-cols-2 gap-4 xl:grid-cols-4">
            <div
                class="group relative flex min-h-[128px] flex-col justify-between gap-3 overflow-hidden rounded-2xl bg-gradient-to-br from-gray-900 via-gray-900 to-slate-800 p-6 text-white shadow-lg shadow-gray-900/10 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-gray-900/20">
                <div class="flex items-start justify-between gap-3">
                    <p class="truncate text-[13px] font-medium leading-5 text-slate-300">Total Aduan Saya</p>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-inset ring-white/15 transition-transform duration-300 group-hover:scale-110">
                        <i class="fas fa-scroll text-base"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold leading-none tracking-tight lg:text-[32px]">{{ $rupiah($totalComplaints) }}</p>
                <p class="text-xs font-medium text-slate-400">Semua aduan yang pernah Anda kirim</p>
            </div>

            <div
                class="group flex min-h-[128px] flex-col justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <p class="truncate text-[13px] font-medium leading-5 text-gray-500">Aduan Baru</p>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-100 transition-colors duration-300 group-hover:bg-gray-900 group-hover:text-white group-hover:ring-gray-900">
                        <i class="fas fa-exclamation-circle text-base"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold leading-none tracking-tight text-gray-900 lg:text-[32px]">{{ $rupiah($newComplaints) }}</p>
                <p class="text-xs font-medium text-gray-500">Belum diproses</p>
            </div>

            <div
                class="group flex min-h-[128px] flex-col justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <p class="truncate text-[13px] font-medium leading-5 text-gray-500">Sedang Diproses</p>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-100 transition-colors duration-300 group-hover:bg-gray-900 group-hover:text-white group-hover:ring-gray-900">
                        <i class="fas fa-spinner text-base"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold leading-none tracking-tight text-gray-900 lg:text-[32px]">{{ $rupiah($processingComplaints) }}</p>
                <p class="text-xs font-medium text-gray-500">Sedang dikerjakan</p>
            </div>

            <div
                class="group flex min-h-[128px] flex-col justify-between gap-3 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <p class="truncate text-[13px] font-medium leading-5 text-gray-500">Aduan Selesai</p>
                    <div
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-1 ring-inset ring-emerald-100 transition-colors duration-300 group-hover:bg-gray-900 group-hover:text-white group-hover:ring-gray-900">
                        <i class="fas fa-check-circle text-base"></i>
                    </div>
                </div>
                <p class="text-3xl font-bold leading-none tracking-tight text-gray-900 lg:text-[32px]">{{ $rupiah($completedComplaints) }}</p>
                <p class="text-xs font-medium text-gray-500">Sudah tuntas</p>
            </div>
        </div>

        {{-- Main Grid warga (2 kolom asimetris) --}}
        <div class="mb-6">
            <h2 class="mb-4 text-base font-bold text-gray-900">Aktivitas Aduan</h2>
            <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                <div class="space-y-6 xl:col-span-2">
                    {{-- Kartu: Grafik Status Aduan Saya --}}
                    <div class="flex h-full flex-col rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Status Aduan Anda</h3>
                                <p class="mt-0.5 text-xs text-gray-500">Perbandingan aduan per status</p>
                            </div>
                            <span
                                class="inline-flex w-fit items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                <i class="fas fa-scroll text-[11px]"></i>
                                {{ $rupiah($totalComplaints) }} aduan
                            </span>
                        </div>

                        @if ($totalComplaints > 0)
                            <div class="mt-6 flex h-44 items-end justify-center gap-3 border-b border-gray-100 sm:gap-8">
                                @foreach ($chartBars as $d)
                                    @php $px = max(8, (int) round($d['count'] / $chartMax * 120)); @endphp
                                    <div class="flex h-full w-full max-w-[96px] flex-col items-center justify-end gap-2">
                                        <span class="text-sm font-bold text-gray-900">{{ $rupiah($d['count']) }}</span>
                                        <div class="w-full rounded-t-xl {{ $d['bar'] }}" style="height: {{ $px }}px"
                                            title="{{ $d['label'] }}: {{ $d['count'] }}"></div>
                                        <span class="text-xs font-medium text-gray-500">{{ $d['label'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="py-12 text-center">
                                <i class="fas fa-chart-bar mb-3 text-3xl text-gray-200"></i>
                                <p class="text-sm text-gray-500">Belum ada data aduan untuk dianalisis</p>
                            </div>
                        @endif
                    </div>

                    {{-- Kartu: Riwayat Aduan Anda --}}
                    <div class="flex h-full flex-col rounded-2xl border border-gray-100 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Riwayat Aduan Anda</h3>
                                <p class="mt-0.5 text-xs text-gray-500">5 kejadian terakhir</p>
                            </div>
                            <a href="/complaint" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 text-decoration-none">Lihat Semua</a>
                        </div>

                        @if ($recentComplaints->count() > 0)
                            <ol class="mt-4 flex-1">
                                @foreach ($recentComplaints as $item)
                                    <li>
                                        <a href="/complaint/{{ $item->id }}"
                                            class="flex items-center gap-3 rounded-xl px-2 py-2.5 text-decoration-none transition-colors duration-150 hover:bg-gray-50">
                                            <span
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold uppercase text-emerald-700">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-sm font-semibold text-gray-900">{{ Str::limit($item->title, 42) }}</span>
                                                <span class="block truncate text-xs text-gray-500">Anda · {{ $item->created_at?->diffForHumans() ?? '-' }}</span>
                                            </span>
                                            <span
                                                class="{{ $badge($item->status) }} inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset">
                                                {{ $item->status_label }}
                                            </span>
                                            <i class="fas fa-chevron-right shrink-0 text-xs text-gray-300"></i>
                                        </a>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <div class="flex flex-1 flex-col items-center justify-center py-10 text-center">
                                <i class="fas fa-bell-slash mb-3 text-3xl text-gray-200"></i>
                                <p class="text-sm text-gray-500">Belum ada aktivitas aduan</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    {{-- Kartu CTA --}}
                    <a href="/complaint/create"
                        class="group relative flex h-full flex-col justify-between gap-3 overflow-hidden rounded-2xl bg-gradient-to-br from-gray-900 via-gray-900 to-slate-800 p-6 text-white text-decoration-none shadow-lg shadow-gray-900/10 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-gray-900/20">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white transition-transform duration-300 group-hover:scale-110">
                            <i class="fas fa-plus text-base"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold">Buat Aduan Baru</h3>
                            <p class="mt-1 text-xs text-slate-300">Sampaikan keluhan atau aspirasi Anda</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        @if (!$resident)
            <div class="flex items-start gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-slate-700">
                <i class="fas fa-exclamation-triangle mt-0.5 text-slate-500"></i>
                <p class="m-0 text-sm">
                    <strong>Peringatan:</strong> Data penduduk Anda belum terdaftar. Silakan hubungi admin untuk
                    menambahkan data penduduk Anda.
                </p>
            </div>
        @endif

    @endif

    {{-- ================= SWEETALERT2 — CRUD STYLING ================= --}}
    <script>
        (function () {
            const swalTheme = Swal.mixin({
                buttonsStyling: false,
                customClass: {
                    popup: 'rounded-3xl border border-gray-100 shadow-xl',
                    title: 'text-lg font-bold text-gray-900',
                    htmlContainer: 'text-sm text-gray-500',
                    confirmButton: 'inline-flex items-center gap-2 rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-gray-800 focus:outline-none',
                    cancelButton: 'inline-flex items-center gap-2 rounded-xl bg-gray-100 px-5 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-200 focus:outline-none',
                    actions: 'gap-2',
                },
            });

            // Helper siap pakai untuk interaksi CRUD (Create, Update, Delete)
            window.swalCRUD = swalTheme;

            // Delete: form dengan class .dk-crud-delete
            document.querySelectorAll('.dk-crud-delete').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    swalTheme.fire({
                        title: 'Hapus Data?',
                        text: form.getAttribute('data-message') || 'Data akan dihapus permanen!',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        })();
    </script>
@endsection