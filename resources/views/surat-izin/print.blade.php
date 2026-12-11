<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Izin - {{ $suratIzin->santri->nama }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f1f5f9; color: #0f172a; font-family: Arial, Helvetica, sans-serif; font-size: 13px; line-height: 1.6; }
        .actions { display: flex; justify-content: center; gap: 10px; padding: 20px 16px 0; }
        .actions a, .actions button { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 16px; border: 1px solid #047857; border-radius: 10px; background: #047857; color: #fff; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer; }
        .actions a { border-color: #cbd5e1; background: #fff; color: #334155; }
        .sheet { max-width: 800px; min-height: 1050px; margin: 20px auto 40px; padding: 42px 52px; border: 1px solid #e2e8f0; background: #fff; box-shadow: 0 12px 32px -20px rgb(15 23 42 / 35%); }
        .masthead { display: flex; align-items: center; justify-content: center; gap: 18px; padding-bottom: 16px; border-bottom: 3px double #064e3b; text-align: center; }
        .masthead img { width: 72px; height: 72px; object-fit: contain; }
        .masthead h1 { margin: 0; color: #064e3b; font-size: 19px; text-transform: uppercase; }
        .masthead p { margin: 3px 0 0; color: #475569; font-size: 11px; }
        .title { margin: 28px 0 2px; color: #064e3b; font-size: 18px; text-align: center; text-decoration: underline; text-underline-offset: 4px; }
        .number { margin: 0 0 22px; color: #475569; text-align: center; }
        .intro { margin: 0 0 14px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { padding: 8px 10px; border: 1px solid #94a3b8; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
        th { width: 30%; background: #f8fafc; }
        .body-copy { margin-top: 18px; text-align: justify; }
        .signatures { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-top: 54px; text-align: center; }
        .signatures p { margin: 0; }
        .signature-space { height: 76px; }
        .signatures strong { display: inline-block; min-width: 150px; border-bottom: 1px solid #0f172a; }
        .printed-at { margin-top: 34px; color: #64748b; font-size: 10px; text-align: right; }
        @media (max-width: 600px) { .sheet { min-height: 0; margin: 16px; padding: 24px; } .masthead { gap: 10px; } .masthead img { width: 54px; height: 54px; } .masthead h1 { font-size: 15px; } }
        @media print {
            @page { size: A4 portrait; margin: 14mm; }
            body { background: #fff; font-size: 11px; print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .actions { display: none !important; }
            .sheet { max-width: none; min-height: 0; margin: 0; padding: 0; border: 0; box-shadow: none; }
            table, tr, .signatures { break-inside: avoid; page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="actions">
        @if(session()->has('admin_id'))
            <a href="{{ route('admin.surat-izin.show', $suratIzin) }}">Kembali ke Pengajuan</a>
        @else
            <a href="{{ route('wali.surat-izin.index') }}">Kembali ke Riwayat</a>
        @endif
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
    <main class="sheet">
        <header class="masthead">
            <img src="{{ asset('images/logo-pesantren.png') }}" alt="Logo pesantren">
            <div>
                <h1>{{ $setting->nama_pesantren }}</h1>
                <p>{{ $setting->alamat ?: 'Lembaga Pendidikan Pesantren' }}</p>
                @if($setting->telepon)<p>Telepon: {{ $setting->telepon }}</p>@endif
            </div>
        </header>
        <h2 class="title">Surat Izin Keluar Pesantren</h2>
        <p class="number">Nomor Pengajuan: {{ str_pad((string) $suratIzin->id, 5, '0', STR_PAD_LEFT) }}/IZIN/{{ $suratIzin->created_at->format('Y') }}</p>

        <p class="intro">Yang bertanda tangan di bawah ini menerangkan bahwa pengajuan izin keluar pesantren untuk santri berikut telah disetujui:</p>
        <table>
            <tbody>
                <tr><th scope="row">Nama Santri</th><td>{{ $suratIzin->santri->nama }}</td></tr>
                <tr><th scope="row">NIS / Kelas</th><td>{{ $suratIzin->santri->nis }} / {{ $suratIzin->santri->kelas ?: '—' }}</td></tr>
                <tr><th scope="row">Nama Pemohon</th><td>{{ $suratIzin->nama_pemohon }}</td></tr>
                <tr><th scope="row">Nomor HP Pemohon</th><td>{{ $suratIzin->no_hp_pemohon }}</td></tr>
                <tr><th scope="row">Tujuan</th><td>{{ $suratIzin->tujuan }}</td></tr>
                <tr><th scope="row">Alasan</th><td>{{ $suratIzin->alasan }}</td></tr>
                <tr><th scope="row">Waktu Keluar</th><td>{{ $suratIzin->waktu_keluar->translatedFormat('l, d F Y • H:i') }} WIB</td></tr>
                <tr><th scope="row">Perkiraan Kembali</th><td>{{ $suratIzin->waktu_kembali->translatedFormat('l, d F Y • H:i') }} WIB</td></tr>
                <tr><th scope="row">Penjemput</th><td>{{ $suratIzin->nama_penjemput ?: $suratIzin->nama_pemohon }}{{ $suratIzin->no_hp_penjemput ? ' • '.$suratIzin->no_hp_penjemput : '' }}</td></tr>
            </tbody>
        </table>
        <p class="body-copy">Demikian surat izin ini dibuat untuk dipergunakan sebagaimana mestinya. Santri diharapkan kembali ke pesantren sesuai waktu yang telah disepakati.</p>
        <div class="signatures">
            <div><p>Orang Tua / Wali</p><div class="signature-space"></div><strong>{{ $suratIzin->nama_pemohon }}</strong></div>
            <div><p>{{ $setting->nama_pesantren }}, {{ ($suratIzin->ditinjau_pada ?? $suratIzin->created_at)->translatedFormat('d F Y') }}</p><p>Admin / Pengurus</p><div class="signature-space"></div><strong>{{ $suratIzin->reviewer?->nama ?: 'Pengurus Pesantren' }}</strong></div>
        </div>
        <p class="printed-at">Dicetak pada {{ now()->translatedFormat('d F Y, H:i') }}</p>
    </main>
    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
