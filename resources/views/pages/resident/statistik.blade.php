@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Statistik Kependudukan</h1>
            <p class="mt-1 text-sm text-gray-500">Distribusi penduduk berdasarkan status dan jenis kelamin, terkelompok per wilayah (dusun/dukuh) bila tersedia.</p>
        </div>
    </div>

    @php
        $activeRow = collect($rows)->firstWhere('code', 'active') ?? ['male' => 0, 'female' => 0, 'total' => 0];
    @endphp

    {{-- Ringkasan: angka yang sama dipakai dashboard & profil desa --}}
    <div class="mb-6 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium text-gray-500">Jumlah Penduduk</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($totals['active'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-gray-400">Berstatus aktif</p>
        </div>
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium text-gray-500">Laki-laki</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($activeRow['male'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-gray-400">Penduduk aktif</p>
        </div>
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium text-gray-500">Perempuan</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($activeRow['female'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-gray-400">Penduduk aktif</p>
        </div>
        <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium text-gray-500">Total Data</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($totals['total'], 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-gray-400">Aktif, pindah, almarhum</p>
        </div>
    </div>

    {{-- Toolbar & Filter --}}
    <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap items-center gap-2">
            <a href="/resident/statistik/export?dusun={{ $dusun }}"
                class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
                <i class="fas fa-file-csv text-emerald-600"></i> Unduh CSV
            </a>
            <a href="/resident/statistik"
                class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
                <i class="fas fa-rotate-left"></i> Bersihkan
            </a>
        </div>

        <form action="/resident/statistik" method="GET" class="flex flex-col gap-2 sm:flex-row sm:items-center">
            <label class="text-sm font-medium text-gray-600 sm:hidden">Pilih Dusun</label>
            <div class="relative">
                <i class="fas fa-map-marker-alt absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <select name="dusun"
                    class="w-full appearance-none rounded-xl border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-10 text-sm text-gray-700 transition-all hover:bg-white focus:border-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400/20 sm:min-w-[240px]">
                    <option value="">Semua Dusun</option>
                    @foreach ($dusuns as $d)
                        <option value="{{ $d }}" {{ $dusun === $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
                <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-[10px] text-gray-400"></i>
            </div>
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-gray-800">
                <i class="fas fa-filter"></i> Tampilkan
            </button>
        </form>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-800 bg-gray-950">
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-white">Status Penduduk
                        </th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-white">
                            Laki-laki</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-white">
                            Perempuan</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-white">
                            Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($rows as $row)
                        <tr class="transition-colors hover:bg-gray-50/75">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $row['label'] }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-emerald-600 hover:underline cursor-pointer">
                                {{ $row['male'] }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-emerald-600 hover:underline cursor-pointer">
                                {{ $row['female'] }}</td>
                            <td class="px-6 py-4 text-right font-semibold text-emerald-600 hover:underline cursor-pointer">
                                {{ $row['total'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-sm text-gray-500">Tidak ada data.</td>
                        </tr>
                    @endforelse

                    <tr class="border-t-2 border-gray-100 bg-gray-50">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">Total</td>
                        <td class="px-6 py-4 text-right text-sm font-semibold text-gray-700">{{ $totals['male'] }}</td>
                        <td class="px-6 py-4 text-right text-sm font-semibold text-gray-700">{{ $totals['female'] }}</td>
                        <td class="px-6 py-4 text-right text-sm font-semibold text-gray-700">{{ $totals['total'] }}</td>
                    </tr>
                    <tr class="bg-white">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900">Aktif</td>
                        <td colspan="3" class="px-6 py-4 text-right text-sm font-semibold text-gray-700">
                            {{ $totals['active'] }} Orang</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection