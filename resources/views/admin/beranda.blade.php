@extends('layouts.admin')

@section('judul', 'Ringkasan')
@section('keterangan', 'Kondisi koleksi alat musik hari ini.')
@section('aksi')
    <a href="{{ route('admin.alat.create') }}" class="tbl tbl-utama tbl-kecil">Tambah alat</a>
    <a href="{{ route('admin.laporan.pdf') }}" target="_blank" rel="noopener" class="tbl tbl-garis tbl-kecil">Unduh PDF</a>
@endsection

@section('konten')
<div class="kisi-metrik mb-4">
    <div class="metrik">
        <div class="atas">
            <span class="ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 18V6l10 2v10"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/></svg></span>
        </div>
        <b>{{ $total }}</b><span>Total unit tercatat</span>
    </div>
    <div class="metrik">
        <div class="atas">
            <span class="ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M20 6L9 17l-5-5"/></svg></span>
        </div>
        <b>{{ $siap }}</b><span>Siap disewa</span>
    </div>
    <div class="metrik">
        <div class="atas">
            <span class="ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 12h18M12 3v18"/></svg></span>
        </div>
        <b>{{ $disewakan }}</b><span>Sedang disewakan</span>
    </div>
    <div class="metrik">
        <div class="atas">
            <span class="ikon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3l9 16H3z"/><path d="M12 9v4M12 16.5v.5"/></svg></span>
        </div>
        <b>{{ $perluPerhatian }}</b><span>Perlu perhatian</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-kepala">
                <h2>Sebaran per jenis</h2>
                <span class="label-kecil">{{ $perJenis->count() }} kelompok</span>
            </div>
            <div class="panel-isi">
                @php $puncak = max(1, (int) $perJenis->max('jumlah')); @endphp
                <div class="batang">
                    @foreach ($perJenis as $baris)
                        <div class="baris">
                            <span style="color:var(--ink-dim)">{{ $baris->jenis }}</span>
                            <div class="jalur"><div class="isi-bar" style="width:{{ round($baris->jumlah / $puncak * 100) }}%"></div></div>
                            <span class="nilai">{{ $baris->jumlah }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-kepala"><h2>Status ketersediaan</h2></div>
            <div class="panel-isi d-flex flex-column gap-3">
                @foreach (\App\Models\Alat::STATUS as $satu)
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="tanda {{ ['Tersedia' => 'baik', 'Disewakan' => 'info', 'Diperbaiki' => 'waspada', 'Nonaktif' => 'redup'][$satu] ?? 'redup' }}">{{ $satu }}</span>
                        <b style="font-family:var(--font-head);font-size:18px">{{ $perStatus[$satu] ?? 0 }}</b>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-kepala">
                <h2>Terbaru ditambahkan</h2>
                <a href="{{ route('admin.alat.index') }}" class="tbl tbl-halus">Lihat semua</a>
            </div>
            <div class="papan">
                <table class="data">
                    <thead>
                        <tr><th>Alat</th><th>Jenis</th><th>Status</th><th class="text-end">Tarif</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($terbaru as $alat)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $alat->gambar_url }}" alt="" class="foto-mini">
                                        <div>
                                            <span class="nama">{{ $alat->nama_alat }}</span>
                                            <span class="sub d-block">{{ $alat->kode_alat }} · {{ $alat->merk }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $alat->jenis }}</td>
                                <td><span class="tanda {{ $alat->status_nada }}">{{ $alat->status }}</span></td>
                                <td class="text-end">{{ rupiah($alat->harga_sewa) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-kepala"><h2>Perlu tindakan</h2></div>
            <div class="panel-isi d-flex flex-column gap-3">
                @forelse ($kondisiRawan as $alat)
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <b style="font-size:14px">{{ $alat->nama_alat }}</b>
                            <span class="label-kecil d-block" style="margin-top:4px">{{ $alat->kode_alat }} · {{ $alat->status }}</span>
                        </div>
                        <span class="tanda {{ $alat->kondisi_nada }}">{{ $alat->kondisi }}</span>
                    </div>
                @empty
                    <p style="color:var(--ink-faint);font-size:14px;margin:0">Semua unit berada dalam kondisi baik.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection