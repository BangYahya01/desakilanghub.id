@extends('layouts.app')

@section('title', 'Permintaan Akun')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Permintaan Akun</h1>
            <p class="mt-1 text-sm text-gray-500">Tinjau pendaftaran akun baru dari warga desa.</p>
        </div>
        <a href="/account-list" class="ak-btn ak-btn-secondary">
            <i class="fas fa-users"></i> Daftar Akun
        </a>
    </div>

    <div class="ak-card overflow-hidden">
        <div class="ak-card-head">
            <h2 class="ak-card-title">Pendaftar Baru</h2>
            <span class="ak-badge ak-badge-neutral">{{ $users->count() }} permintaan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="ak-table">
                <thead class="ak-table-head">
                    <tr>
                        <th class="ak-th w-14 text-center">No</th>
                        <th class="ak-th">Nama</th>
                        <th class="ak-th">Email</th>
                        <th class="ak-th">Status / Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="ak-row">
                            <td class="ak-td text-center text-gray-500">{{ $loop->iteration }}</td>
                            <td class="ak-td font-semibold text-gray-900">{{ $user->name }}</td>
                            <td class="ak-td text-gray-500">{{ $user->email }}</td>
                            <td class="ak-td">
                                @if ($user->status == 'submitted')
                                    <div class="flex flex-col gap-2">
                                        <form action="/user/{{ $user->id }}/approve-simple" method="POST"
                                            data-confirm="Akun ini akan diaktifkan tanpa menambahkan sebagai penduduk. User tidak akan bisa membuat aduan.">
                                            @csrf
                                            <button type="submit" class="ak-btn ak-btn-primary ak-btn-sm w-full">
                                                <i class="fas fa-check-circle"></i> Setujui Saja
                                            </button>
                                        </form>

                                        <a href="/user/{{ $user->id }}/approve" class="ak-btn ak-btn-warning ak-btn-sm w-full">
                                            <i class="fas fa-user-plus"></i> Setujui &amp; Tambah Penduduk
                                        </a>

                                        <form action="/user/{{ $user->id }}/reject" method="POST"
                                            data-confirm="Akun ini akan ditolak dan tidak bisa login.">
                                            @csrf
                                            <button type="submit"
                                                class="ak-btn ak-btn-sm w-full bg-red-50 text-red-600 hover:bg-red-100">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($user->status == 'approved')
                                    <span class="ak-badge ak-badge-success">Disetujui</span>
                                @elseif ($user->status == 'rejected')
                                    <span class="ak-badge ak-badge-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="ak-empty">
                                <div
                                    class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-50 ring-1 ring-inset ring-gray-100">
                                    <i class="fas fa-user-clock text-lg text-gray-300"></i>
                                </div>
                                <p class="mt-4 font-semibold text-gray-600">Tidak ada permintaan akun</p>
                                <p class="mt-1 text-xs text-gray-400">Pendaftaran warga baru akan tampil di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
