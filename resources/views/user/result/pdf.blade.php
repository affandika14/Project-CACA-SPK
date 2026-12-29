<!DOCTYPE html>
<html>
<head>
    <title>Laporan Ranking - {{ $sesi->nama_usaha ?? 'Usaha' }}</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #444; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .info { font-size: 12px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f2f2f2; padding: 10px; border: 1px solid #ddd; font-size: 12px; }
        td { padding: 10px; border: 1px solid #ddd; text-align: center; font-size: 12px; }
        .rank-1 { background-color: #fff9c4; font-weight: bold; }
        .footer { margin-top: 30px; font-size: 10px; text-align: center; color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Laporan Hasil Rekomendasi Platform Digital Marketing</div>
        <div style="font-size: 14px;">Nama Usaha: {{ $sesi->nama_usaha ?? '-' }}</div>
    </div>

    <div class="info">
        <p><strong>Tanggal Eksekusi:</strong> {{ \Carbon\Carbon::parse($sesi->created_at)->format('d F Y, H:i') }} WIB</p>
        <p><strong>Keterangan:</strong> {{ $sesi->keterangan ?? 'Hasil perhitungan strategi pemasaran' }}</p>
        <p><strong>Dicetak pada:</strong> {{ $date }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="15%">Peringkat</th>
                <th>Platform Alternatif</th>
                <th width="25%">Skor Preferensi (V)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $item)
            <tr class="{{ $item->peringkat == 1 ? 'rank-1' : '' }}">
                <td>{{ $item->peringkat }}</td>
                <td style="text-align: left;">
                    {{ $item->alternatif->nama_alternatif ?? $item->alternatif->nama }}
                </td>
                <td>{{ number_format($item->nilai_preferensi, 6) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        * Dokumen ini dihasilkan secara otomatis oleh sistem pendukung keputusan.
    </div>
</body>
</html>