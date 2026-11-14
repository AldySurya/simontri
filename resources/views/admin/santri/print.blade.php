<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Santri - {{ $santri->nama }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #0f172a;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }

        .screen-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            padding: 20px 16px 0;
        }

        .screen-actions a,
        .screen-actions button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border: 1px solid #047857;
            border-radius: 10px;
            background: #047857;
            color: #fff;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .screen-actions a {
            border-color: #cbd5e1;
            background: #fff;
            color: #334155;
        }

        .sheet {
            max-width: 820px;
            margin: 20px auto 40px;
            padding: 36px;
            border: 1px solid #e2e8f0;
            background: #fff;
            box-shadow: 0 12px 32px -20px rgb(15 23 42 / 35%);
        }

        h1 {
            margin: 0;
            color: #064e3b;
            font-size: 22px;
            text-align: center;
        }

        .subtitle {
            margin: 4px 0 24px;
            color: #64748b;
            text-align: center;
        }

        h2 {
            margin: 24px 0 8px;
            color: #065f46;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            border: 1px solid #94a3b8;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .student-table th {
            width: 30%;
            background: #f8fafc;
            font-weight: 700;
        }

        .parent-table thead th {
            background: #ecfdf5;
            color: #064e3b;
        }

        .parent-table th:first-child {
            width: 22%;
        }

        .printed-at {
            margin-top: 20px;
            color: #64748b;
            font-size: 10px;
            text-align: right;
        }

        @media (max-width: 600px) {
            .sheet {
                margin: 16px;
                padding: 20px;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 14mm;
            }

            body {
                background: #fff;
                font-size: 11px;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .screen-actions {
                display: none !important;
            }

            .sheet {
                max-width: none;
                margin: 0;
                padding: 0;
                border: 0;
                box-shadow: none;
            }

            h2,
            table,
            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="screen-actions">
        <a href="{{ route('admin.santri.show', $santri) }}">Kembali ke Detail</a>
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <main class="sheet">
        <h1>Data Santri</h1>
        <p class="subtitle">Biodata santri dan orang tua / wali</p>

        <h2>Identitas Santri</h2>
        <table class="student-table">
            <tbody>
                <tr><th scope="row">NIS</th><td>{{ $santri->nis }}</td></tr>
                <tr><th scope="row">Nama Santri</th><td>{{ $santri->nama }}</td></tr>
                <tr><th scope="row">Jenis Kelamin</th><td>{{ $santri->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                <tr><th scope="row">Tanggal Lahir</th><td>{{ $santri->tanggal_lahir?->format('d/m/Y') ?? '—' }}</td></tr>
                <tr><th scope="row">Alamat</th><td>{{ $santri->alamat ?: '—' }}</td></tr>
                <tr><th scope="row">Kelas</th><td>{{ $santri->kelas ?: '—' }}</td></tr>
                <tr><th scope="row">Kamar</th><td>{{ $santri->kamar ?: '—' }}</td></tr>
                <tr><th scope="row">Angkatan</th><td>{{ $santri->angkatan ?: '—' }}</td></tr>
                <tr><th scope="row">Status</th><td>{{ ucfirst($santri->status) }}</td></tr>
                <tr><th scope="row">Total Hafalan</th><td>{{ $santri->total_juz }} Juz</td></tr>
            </tbody>
        </table>

        <h2>Data Orang Tua / Wali</h2>
        <table class="parent-table">
            <thead>
                <tr><th scope="col">Peran</th><th scope="col">Nama</th><th scope="col">No. HP</th><th scope="col">Pekerjaan</th></tr>
            </thead>
            <tbody>
                <tr><th scope="row">Utama</th><td>{{ $santri->nama_orangtua ?: '—' }}</td><td>{{ $santri->no_hp_orangtua ?: '—' }}</td><td>{{ $santri->pekerjaan_orangtua ?: '—' }}</td></tr>
                <tr><th scope="row">Kedua (opsional)</th><td>{{ $santri->nama_orangtua_kedua ?: '—' }}</td><td>{{ $santri->no_hp_orangtua_kedua ?: '—' }}</td><td>{{ $santri->pekerjaan_orangtua_kedua ?: '—' }}</td></tr>
            </tbody>
        </table>

        <p class="printed-at">Dicetak pada {{ now()->translatedFormat('d F Y') }}</p>
    </main>
    <script>
        window.addEventListener('load', () => window.print());
    </script>
</body>
</html>
