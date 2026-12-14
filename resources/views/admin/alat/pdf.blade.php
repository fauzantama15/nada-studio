<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Alat Musik</title>
    <style>
        @page { margin: 22px 24px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 9.5px; color: #1c1c22; margin: 0; }
        .kepala { border-bottom: 2px solid #b8801f; padding-bottom: 10px; margin-bottom: 14px; }
        .kepala h1 { font-size: 17px; margin: 0 0 3px; letter-spacing: -0.2px; }
        .kepala p { margin: 0; font-size: 9px; color: #5c5a66; }
        .kepala .kanan { float: right; text-align: right; font-size: 8.5px; color: #5c5a66; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #26262f; color: #f6f4ef; font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.6px; text-align: left; padding: 7px 6px; }
        tbody td { padding: 6px 6px; border-bottom: 1px solid #dcdce4; font-size: 9px; vertical-align: top; }
        tbody tr:nth-child(even) td { background: #f6f5f9; }
        .kanan-teks { text-align: right; }
        .ringkas { margin-top: 12px; font-size: 9px; color: #4a4854; }
        .ringkas b { color: #1c1c22; }
        .kosong { text-align: center; padding: 26px; color: #6b6976; }
    </style>
</head>
<body>
    <div class="kepala">
        <div class="kanan">
            Dicetak {{ tanggal_id($dicetak, 'D MMMM YYYY, HH:mm') }}<br>
            Nada Studio · Tangerang Selatan
        </div>
        <h1>Laporan Data Alat Musik Studio</h1>
        <p>Dokumen ini dibuat dari sistem inventaris alat musik Nada Studio.</p>
    </div>

    @if (! empty($filter))
        <p style="font-size:9px;color:#4a4854;margin:0 0 10px">
            Filter aktif:
            @foreach ($filter as $kunci => $nilai)
                <b>{{ $kunci }}</b> = {{ $nilai }}@if (! $loop->last), @endif
            @endforeach
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width:58px">ID Alat</th>
                <th>Nama Alat</th>
                <th style="width:66px">Jenis</th>
                <th style="width:70px">Kondisi</th>
                <th style="width:68px">Status</th>
                <th style="width:64px">Merk</th>
                <th style="width:74px" class="kanan-teks">Harga Sewa</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftar as $alat)
                <tr>
                    <td>{{ $alat->kode_alat }}</td>
                    <td>{{ $alat->nama_alat }}</td>
                    <td>{{ $alat->jenis }}</td>
                    <td>{{ $alat->kondisi }}</td>
                    <td>{{ $alat->status }}</td>
                    <td>{{ $alat->merk }}</td>
                    <td class="kanan-teks">{{ rupiah($alat->harga_sewa) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="kosong">Tidak ada data alat yang cocok dengan filter.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="ringkas">
        Jumlah unit tercatat: <b>{{ $daftar->count() }}</b>.
        Unit berstatus tersedia: <b>{{ $daftar->where('status', 'Tersedia')->count() }}</b>.
        Total tarif harian: <b>{{ rupiah($daftar->sum('harga_sewa')) }}</b>.
    </p>
</body>
</html>