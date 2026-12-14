@extends('layouts.publik')

@section('judul', $alat->nama_alat)
@section('deskripsi', 'Detail '.$alat->nama_alat.' merk '.$alat->merk.' di Nada Studio.')

@section('konten')
<section class="bagian-kecil" style="padding-top:38px">
    <div class="bungkus">
        <nav aria-label="Jejak halaman" style="font-size:13px;color:var(--ink-faint);margin-bottom:26px">
            <a href="{{ route('publik.beranda') }}" style="color:var(--ink-dim)">Beranda</a>
            <span style="margin:0 8px">/</span>
            <a href="{{ route('publik.katalog') }}" style="color:var(--ink-dim)">Katalog</a>
            <span style="margin:0 8px">/</span>
            <span>{{ $alat->nama_alat }}</span>
        </nav>

        <div class="detail-kisi">
            <div class="detail-foto">
                <img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}">
            </div>

            <div>
                <div class="d-flex gap-2 flex-wrap mb-3">
                    <span class="tanda {{ $alat->status_nada }}">{{ $alat->status }}</span>
                    <span class="tanda {{ $alat->kondisi_nada }}">Kondisi {{ $alat->kondisi }}</span>
                </div>
                <h1 style="font-size:clamp(28px,3.4vw,42px);letter-spacing:-.03em">{{ $alat->nama_alat }}</h1>
                <p style="color:var(--ink-dim);margin:14px 0 0">Unit {{ $alat->jenis }} keluaran {{ $alat->merk }} dengan kode inventaris {{ $alat->kode_alat }}.</p>

                <div class="panel mt-4">
                    <div class="panel-isi">
                        <table class="tabel-identitas">
                            <tr><th>ID Alat</th><td>{{ $alat->kode_alat }}</td></tr>
                            <tr><th>Nama alat</th><td>{{ $alat->nama_alat }}</td></tr>
                            <tr><th>Jenis</th><td>{{ $alat->jenis }}</td></tr>
                            <tr><th>Kondisi</th><td>{{ $alat->kondisi }}</td></tr>
                            <tr><th>Status</th><td>{{ $alat->status }}</td></tr>
                            <tr><th>Merk</th><td>{{ $alat->merk }}</td></tr>
                            <tr><th>Tarif harian</th><td>{{ rupiah($alat->harga_sewa) }}</td></tr>
                        </table>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap mt-4">
                    @if ($alat->status === 'Tersedia')
                        <a href="{{ route('publik.tentang') }}" class="tbl tbl-utama">Ajukan sewa</a>
                    @else
                        <span class="tbl tbl-redup" style="cursor:default">Belum bisa disewa</span>
                    @endif
                    <a href="{{ route('publik.katalog') }}" class="tbl tbl-garis">Kembali ke katalog</a>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($serupa->isNotEmpty())
<section class="bagian garis-atas">
    <div class="bungkus">
        <div class="kepala-bagian">
            <div>
                <span class="pita">Satu jenis</span>
                <h2 style="margin-top:14px">Unit lain di kelompok {{ $alat->jenis }}.</h2>
            </div>
            <a href="{{ route('publik.katalog', ['jenis' => $alat->jenis]) }}" class="tbl tbl-garis">Semua {{ $alat->jenis }}</a>
        </div>
        <div class="kisi-alat">
            @foreach ($serupa as $lain)
                <article class="kartu-alat">
                    <div class="foto">
                        <img src="{{ $lain->gambar_url }}" alt="{{ $lain->nama_alat }}" loading="lazy">
                        <span class="tanda {{ $lain->status_nada }}" style="position:absolute;top:12px;left:12px">{{ $lain->status }}</span>
                    </div>
                    <div class="isi">
                        <span class="kode">{{ $lain->kode_alat }} · {{ $lain->merk }}</span>
                        <h3><a href="{{ $lain->rute }}">{{ $lain->nama_alat }}</a></h3>
                        <div class="kaki">
                            <span class="harga">{{ rupiah($lain->harga_sewa) }} <small>/ hari</small></span>
                            <a href="{{ $lain->rute }}" class="tbl tbl-halus">Detail</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection