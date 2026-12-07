@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Daftar Akun Penduduk</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola akun warga yang sudah terdaftar dan aktif.</p>
        </div>
        <a href="/account-request" class="ak-btn ak-btn-secondary">
            <i class="fas fa-user-clock"></i> Permintaan Akun
        </a>
    </div>

    <form action="/account-list" method="GET" class="mb-6">
        <div class="grid grid-cols-1 gap-3 rounded-2xl border border-gray-100 bg-white p-4 shadow-sm sm:grid-cols-12">
            <div class="relative sm:col-span-5">
                <i class="fas fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-gray-400"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-4 text-sm text-gray-700 placeholder-gray-400 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
            </div>
            <div class="sm:col-span-4">
                <select name="status"
                    class="w-full rounded-xl border border-gray-200 bg-gray-50/50 px-3.5 py-2.5 text-sm text-gray-700 transition-all focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                    <option value="">Semua Status</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Aktif</option>
                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Menunggu</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            <div class="flex gap-2 sm:col-span-3">
                <button type="submit" class="ak-btn ak-btn-primary flex-1">
                    <i class="fas fa-search"></i> Cari
                </button>
                <a href="/account-list" class="ak-btn ak-btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="ak-card overflow-hidden">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Akun Terdaftar</h2>
            <span class="ak-badge ak-badge-neutral">{{ $users->count() }} akun</span>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-14 text-center">No</th>
                        <th class="ak-th">Nama</th>
                        <th class="ak-th">Email</th>
                        <th class="ak-th">Status</th>
                        <th class="ak-th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="ak-row">
                            <td class="ak-td text-center text-gray-500">{{ $loop->iteration }}</td>
                            <td class="ak-td font-semibold text-gray-900">{{ $user->name }}</td>
                            <td class="ak-td text-gray-500">{{ $user->email }}</td>
                            <td class="ak-td">
                                @if ($user->status === 'approved')
                                    <span class="ak-badge ak-badge-success">Aktif</span>
                                @elseif ($user->status === 'submitted')
                                    <span class="ak-badge ak-badge-warning">Menunggu</span>
                                @else
                                    <span class="ak-badge ak-badge-danger">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="ak-td text-right">
                                @if ($user->status === 'approved')
                                    <form action="/user/{{ $user->id }}/reject" method="POST"
                                        data-confirm="Akun ini akan dinonaktifkan dan tidak bisa login.">
                                        @csrf
                                        <button type="submit" class="ak-btn ak-btn-sm bg-red-50 text-red-600 hover:bg-red-100">
                                            <i class="fas fa-user-slash"></i> Non-Aktifkan
                                        </button>
                                    </form>
                                @else
                                    <form action="/user/{{ $user->id }}/approve-simple" method="POST"
                                        data-confirm="Akun ini akan diaktifkan.">
                                        @csrf
                                        <button type="submit"
                                            class="ak-btn ak-btn-sm bg-emerald-50 text-emerald-700 hover:bg-emerald-100">
                                            <i class="fas fa-user-check"></i> Aktifkan
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="ak-empty">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-users text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Tidak ada akun</p>
                                <p class="mt-1 text-xs text-gray-400">Akun warga akan tampil di sini setelah registrasi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
