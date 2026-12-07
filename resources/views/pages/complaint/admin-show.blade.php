@extends('layouts.app')

@section('title', 'Detail Aduan Warga')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Detail Aduan Warga</h1>
            <p class="mt-1 text-sm text-gray-500">Tanggapi aduan dan perbarui status penanganannya.</p>
        </div>
        <a href="/admin/complaint" class="ak-btn ak-btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="ak-card">
            <div class="ak-card-head">
                <h2 class="ak-card-title">Rincian Aduan</h2>
                @php
                    $tone = match ($complaint->status) {
                        'new' => 'ak-badge-warning',
                        'processing' => 'ak-badge-neutral',
                        default => 'ak-badge-success',
                    };
                @endphp
                <span class="ak-badge {{ $tone }}">{{ $complaint->status_label }}</span>
            </div>
            <div class="ak-card-body space-y-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Nama Warga</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $complaint->resident->name ?? 'Tidak Diketahui' }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Judul</p>
                    <p class="mt-1 text-base font-semibold text-gray-900">{{ $complaint->title }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Isi Aduan</p>
                    <p class="mt-1 whitespace-pre-line break-words text-sm leading-relaxed text-gray-600">{{ $complaint->content }}</p>
                </div>

                @if ($complaint->photo_prof)
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Foto Bukti</p>
                        <img src="{{ asset('storage/' . $complaint->photo_prof) }}" alt="Foto bukti"
                            class="mt-2 max-h-72 w-full rounded-xl border border-gray-100 object-contain">
                    </div>
                @endif

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">Tanggal Laporan</p>
                    <p class="mt-1 text-sm text-gray-600">{{ $complaint->report_date_label }}</p>
                </div>

                <form action="/admin/complaint/{{ $complaint->id }}/status" method="POST"
                    class="border-t border-gray-100 pt-5">
                    @csrf
                    <label for="status" class="ak-label">Perbarui Status</label>
                    <div class="flex flex-wrap items-center gap-3">
                        <select id="status" name="status" class="ak-input max-w-xs">
                            <option value="new" {{ $complaint->status == 'new' ? 'selected' : '' }}>Baru</option>
                            <option value="processing" {{ $complaint->status == 'processing' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="completed" {{ $complaint->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        <button type="submit" class="ak-btn ak-btn-warning">Simpan Status</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="ak-card">
            <div class="ak-card-head">
                <h2 class="ak-card-title">Percakapan</h2>
            </div>
            <div class="ak-card-body">
                <div class="max-h-[380px] space-y-3 overflow-y-auto pr-1">
                    @forelse ($complaint->messages as $msg)
                        @php $fromUser = $msg->sender_role === 'User'; @endphp
                        <div class="flex {{ $fromUser ? 'justify-start' : 'justify-end' }}">
                            <div
                                class="max-w-[80%] rounded-2xl px-4 py-2.5 text-sm {{ $fromUser ? 'rounded-bl-md bg-gray-100 text-gray-700' : 'rounded-br-md bg-emerald-50 text-emerald-900' }}">
                                <p class="mb-1 text-[10px] font-semibold uppercase tracking-wide {{ $fromUser ? 'text-gray-400' : 'text-emerald-600' }}">
                                    {{ $msg->sender_role }} · {{ $msg->user->name ?? '' }} ·
                                    {{ $msg->created_at->format('d M Y H:i') }}
                                </p>
                                <p class="whitespace-pre-line break-words">{{ $msg->message }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <i class="fas fa-comments mb-3 text-3xl text-gray-200"></i>
                            <p class="text-sm text-gray-500">Belum ada pesan.</p>
                        </div>
                    @endforelse
                </div>

                <form action="/admin/complaint/{{ $complaint->id }}/message" method="POST"
                    class="mt-5 border-t border-gray-100 pt-5">
                    @csrf
                    <label for="message" class="ak-label">Tulis Balasan</label>
                    <textarea id="message" name="message" rows="3"
                        class="ak-input @error('message') ak-input-error @enderror"
                        placeholder="Tulis balasan...">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="ak-error">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 flex justify-end">
                        <button type="submit" class="ak-btn ak-btn-primary">
                            <i class="fas fa-paper-plane"></i> Kirim
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
