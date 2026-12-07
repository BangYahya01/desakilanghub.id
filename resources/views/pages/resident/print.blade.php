<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Data Penduduk — Desa Kilang</title>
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
            max-width: 1100px;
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

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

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

        .empty { text-align: center; color: #6b7280; }

        .footnote { margin-top: 16px; color: #6b7280; font-size: 10px; }

        @media print {
            body { padding: 0; background: #ffffff; }
            .sheet { border: 0; border-radius: 0; padding: 0; max-width: none; }
            .no-print { display: none !important; }
            th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            tbody tr:nth-child(even) { background: #f3f4f6; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>

<body>
    <div class="sheet">
        <div class="topbar">
            <div>
                <h1>Data Penduduk Desa</h1>
                <p class="muted">
                    Kriteria: Nama/NIK/Alamat: {{ $filters['q'] ?? '-' }} — Jenis Kelamin:
                    {{ $filters['gender'] ?? 'Semua' }} — Status: {{ $filters['status'] ?? 'Semua' }}
                </p>
                <p class="muted">Dicetak pada {{ now()->translatedFormat('d F Y H:i') }} WITA</p>
            </div>
            <button type="button" class="no-print" onclick="window.print()">Cetak</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Tempat, Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>Agama</th>
                    <th>Status Perkawinan</th>
                    <th>Pekerjaan</th>
                    <th>Telepon</th>
                    <th>Status Penduduk</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($resident as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $item->nik }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->gender_label }}</td>
                        <td>{{ $item->birth_place }}, {{ $item->birth_date }}</td>
                        <td>{{ $item->address }}</td>
                        <td>{{ $item->religion ?? '-' }}</td>
                        <td>{{ $item->marital_status_label }}</td>
                        <td>{{ $item->occupation ?? '-' }}</td>
                        <td>{{ $item->phone ?? '-' }}</td>
                        <td>{{ $item->status_label }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="empty">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p class="footnote">Dokumen ini dihasilkan otomatis oleh sistem informasi Desa Kilang.</p>
    </div>
</body>

</html>
