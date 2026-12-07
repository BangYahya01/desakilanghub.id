@extends('layouts.app')

@section('content')
    @php
        use Illuminate\Support\Carbon;
        $total = $items->sum('amount');
        $count = $items->count();
        $lastDate = $items->max('date');
    @endphp

    <!-- Header -->
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-[28px] font-bold leading-9 text-gray-900">Pengeluaran Desa</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola pencatatan pengeluaran dana desa</p>
        </div>
        <form action="/finance/expense/print" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="date" name="start"
                class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
            <input type="date" name="end"
                class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/30">
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-gray-700 transition-colors duration-150 hover:border-emerald-500 hover:text-emerald-600">
                <i class="fas fa-file-pdf text-emerald-500"></i> Cetak PDF
            </button>
        </form>
    </div>

    {{-- ================= RINGKASAN (tinggi natural — tanpa h-[90px] agar angka tak meluber) ================= --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        {{-- Mini-card Total Pengeluaran (tema merah sesuai spek) --}}
        <div
            class="rounded-xl border border-red-100 bg-red-50 p-4 text-red-700 transition-shadow duration-200 hover:shadow-md">
            <div class="flex items-center justify-between gap-3">
                <p class="text-[13px] font-medium leading-5 text-red-600">Total Pengeluaran</p>
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                    <i class="fas fa-arrow-trend-down text-sm"></i>
                </span>
            </div>
            <p class="mt-2 text-[26px] font-bold leading-none tracking-tight">Rp {{ number_format($total, 0, ',', '.') }}</p>
        </div>

        <div
            class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 transition-all duration-200 hover:border-emerald-400 hover:shadow-md">
            <div class="flex items-center justify-between gap-3">
                <p class="text-[13px] font-medium leading-5 text-gray-500">Jumlah Transaksi</p>
                <i class="fas fa-receipt text-lg text-emerald-500"></i>
            </div>
            <p class="text-[26px] font-bold leading-none tracking-tight text-gray-900">{{ number_format($count, 0, ',', '.') }}</p>
        </div>

        <div
            class="flex flex-col gap-3 rounded-xl border border-gray-200 bg-white p-4 transition-all duration-200 hover:border-emerald-400 hover:shadow-md">
            <div class="flex items-center justify-between gap-3">
                <p class="text-[13px] font-medium leading-5 text-gray-500">Transaksi Terakhir</p>
                <i class="fas fa-calendar-check text-lg text-emerald-500"></i>
            </div>
            <p class="text-lg font-bold leading-none text-gray-900">{{ $lastDate ? Carbon::parse($lastDate)->format('d M Y') : '-' }}</p>
        </div>
    </div>

    {{-- ================= FORM TAMBAH PENGELUARAN ================= --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-base font-bold text-gray-900">Tambah Pengeluaran</h2>
            <p class="text-xs text-gray-400">Lengkapi data pengeluaran di bawah ini</p>
        </div>
        <form action="/finance/expense" method="POST" class="mt-5">
            @csrf
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-500">Tanggal</label>
                    <input type="date" name="date"
                        class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-900 transition-all duration-150 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 @error('date') border-red-300 @enderror"
                        value="{{ old('date') }}">
                    @error('date')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="mb-1 block text-xs font-medium text-gray-500">Keperluan</label>
                    <input type="text" name="purpose"
                        class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-900 transition-all duration-150 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 @error('purpose') border-red-300 @enderror"
                        value="{{ old('purpose') }}" placeholder="Contoh: Belanja ATK">
                    @error('purpose')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1 block text-xs font-medium text-gray-500">Jumlah</label>
                    <input type="number" step="0.01" min="0" name="amount"
                        class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-900 transition-all duration-150 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 @error('amount') border-red-300 @enderror"
                        value="{{ old('amount') }}" placeholder="Rp 0">
                    @error('amount')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-4">
                    <label class="mb-1 block text-xs font-medium text-gray-500">Deskripsi Pengeluaran</label>
                    <input type="text" name="description"
                        class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-900 transition-all duration-150 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 @error('description') border-red-300 @enderror"
                        value="{{ old('description') }}" placeholder="Deskripsi pengeluaran">
                    @error('description')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-5 py-2.5 text-xs font-semibold text-white transition-colors duration-150 hover:bg-emerald-600">
                    <i class="fas fa-plus"></i> Tambah Pengeluaran
                </button>
                <a href="/finance/expense"
                    class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-5 py-2.5 text-xs font-semibold text-gray-700 transition-colors duration-150 hover:border-emerald-500 hover:text-emerald-600">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- ================= RIWAYAT PENGELUARAN ================= --}}
    <div class="mt-6 overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
            <h2 class="text-sm font-bold text-gray-900">Riwayat Pengeluaran</h2>
            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-600 ring-1 ring-inset ring-emerald-100">{{ $count }}
                transaksi</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead>
                    <tr class="bg-gray-950">
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-white">No</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-white">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-white">Keperluan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-white">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-white">Deskripsi Pengeluaran</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-white">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @if ($items->count() > 0)
                        @foreach ($items as $idx => $item)
                            <tr class="transition-colors duration-150 hover:bg-gray-50">
                                <td class="whitespace-nowrap px-6 py-3 text-gray-600">{{ $idx + 1 }}</td>
                                <td class="whitespace-nowrap px-6 py-3 text-gray-600">{{ Carbon::parse($item->date)->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-6 py-3 font-medium text-gray-900">{{ $item->purpose }}</td>
                                <td class="whitespace-nowrap px-6 py-3 font-semibold text-red-500">
                                    Rp {{ number_format($item->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-3 text-gray-500">{{ $item->description }}</td>
                                <td class="whitespace-nowrap px-6 py-3 text-right">
                                    <form action="/finance/expense/{{ $item->id }}" method="POST"
                                        data-confirm="Hapus pengeluaran ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 transition-colors duration-150 hover:bg-red-100">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-receipt text-xl text-gray-300"></i>
                                </div>
                                <p class="mt-4 text-sm font-semibold text-gray-600">Belum ada pengeluaran tercatat</p>
                                <p class="mt-1 text-xs text-gray-400">Tambahkan pengeluaran melalui formulir di atas</p>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection