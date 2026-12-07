<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Pengeluaran Desa — Desa Kilang</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 32px;
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            font-size: 12px;
            color: #111827;
            background: #f8fafc;
        }

        .sheet {
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
        }

        .topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #111827;
        }

        h1 { margin: 0; font-size: 18px; }
        .muted { margin: 4px 0 0; color: #6b7280; font-size: 12px; }

        button {
            padding: 8px 16px;
            border: 0;
            border-radius: 8px;
            background: #059669;
            color: #ffffff;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover { background: #047857; }

        table { width: 100%; border-collapse: collapse; font-size: 11px; }

        th, td {
            border: 1px solid #d1d5db;
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #0f172a;
            color: #ffffff;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        tbody tr:nth-child(even) { background: #f9fafb; }
        .text-right { text-align: right; }
        .empty { text-align: center; color: #6b7280; }
        .footnote { margin-top: 16px; color: #6b7280; font-size: 10px; }

        @media print {
            body { padding: 0; background: #ffffff; }
            .sheet { border: 0; border-radius: 0; padding: 0; max-width: none; }
            .no-print { display: none !important; }
            th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>

<body>
    <div class="sheet">
        <div class="topbar">
            <div>
                <h1>Pengeluaran Desa</h1>
                <p class="muted">Periode: {{ $start ?? '-' }} s/d {{ $end ?? '-' }}</p>
                <p class="muted">Dicetak pada {{ now()->translatedFormat('d F Y H:i') }} WITA</p>
            </div>
            <button type="button" class="no-print" onclick="window.print()">Cetak</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Keperluan</th>
                    <th class="text-right">Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $item->date }}</td>
                        <td>{{ $item->purpose }}</td>
                        <td class="text-right">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                        <td>{{ $item->description ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
            @if ($items->count() > 0)
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total</th>
                        <th class="text-right">Rp {{ number_format($items->sum('amount'), 0, ',', '.') }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            @endif
        </table>

        <p class="footnote">Dokumen ini dihasilkan otomatis oleh sistem informasi Desa Kilang.</p>
    </div>
</body>

</html>
