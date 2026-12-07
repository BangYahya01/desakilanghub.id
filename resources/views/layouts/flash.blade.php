@php
    $alerts = [];

    if (session('success')) {
        $alerts[] = [
            'tone' => 'emerald',
            'icon' => 'fa-circle-check',
            'title' => 'Berhasil',
            'message' => session('success'),
        ];
    }

    if (session('error')) {
        $alerts[] = [
            'tone' => 'red',
            'icon' => 'fa-circle-exclamation',
            'title' => 'Gagal',
            'message' => session('error'),
        ];
    }

    if (session('deleted')) {
        $alerts[] = [
            'tone' => 'red',
            'icon' => 'fa-trash-can',
            'title' => 'Dihapus',
            'message' => session('deleted'),
        ];
    }

    if ($errors->any()) {
        $alerts[] = [
            'tone' => 'amber',
            'icon' => 'fa-triangle-exclamation',
            'title' => 'Periksa kembali isian Anda',
            'message' => $errors->all(),
        ];
    }
@endphp

@if (! empty($alerts))
    <div class="mb-6 space-y-3">
        @foreach ($alerts as $alert)
            @php
                $tones = [
                    'emerald' => 'border-emerald-200 bg-emerald-50 text-emerald-800 [&_.ak-alert-icon]:text-emerald-600',
                    'red' => 'border-red-200 bg-red-50 text-red-800 [&_.ak-alert-icon]:text-red-500',
                    'amber' => 'border-amber-200 bg-amber-50 text-amber-800 [&_.ak-alert-icon]:text-amber-500',
                ];
            @endphp

            <div class="ak-alert flex items-start gap-3 rounded-xl border px-4 py-3 {{ $tones[$alert['tone']] }}"
                role="alert">
                <i class="fas {{ $alert['icon'] }} ak-alert-icon mt-0.5"></i>
                <div class="min-w-0 flex-1 text-sm">
                    <p class="font-semibold">{{ $alert['title'] }}</p>
                    @if (is_array($alert['message']))
                        <ul class="mt-1 list-inside list-disc space-y-0.5">
                            @foreach ($alert['message'] as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-0.5">{{ $alert['message'] }}</p>
                    @endif
                </div>
                <button type="button" class="ak-alert-close shrink-0 opacity-60 transition-opacity hover:opacity-100"
                    aria-label="Tutup notifikasi">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endforeach
    </div>

    <script>
        document.querySelectorAll('.ak-alert-close').forEach(function (button) {
            button.addEventListener('click', function () {
                button.closest('.ak-alert').remove();
            });
        });
    </script>
@endif
