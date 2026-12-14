@extends('layouts.admin')

@section('judul', 'Detail Alat')
@section('keterangan', 'Data lengkap '.$alat->kode_alat.'.')
@section('aksi')
    <a href="{{ route('admin.alat.edit', $alat) }}" class="tbl tbl-utama tbl-kecil">Ubah data</a>
    <a href="{{ route('admin.alat.index') }}" class="tbl tbl-garis tbl-kecil">Kembali</a>
@endsection

@section('konten')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="detail-foto">
            <img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}">
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-kepala">
                <h2>{{ $alat->nama_alat }}</h2>
                <span class="tanda {{ $alat->status_nada }}">{{ $alat->status }}</span>
            </div>
            <div class="panel-isi">
                <table class="tabel-identitas">
                    <tr><th>ID alat</th><td>{{ $alat->kode_alat }}</td></tr>
                    <tr><th>Nama alat</th><td>{{ $alat->nama_alat }}</td></tr>
                    <tr><th>Jenis</th><td>{{ $alat->jenis }}</td></tr>
                    <tr><th>Kondisi</th><td><span class="tanda {{ $alat->kondisi_nada }}">{{ $alat->kondisi }}</span></td></tr>
                    <tr><th>Status</th><td><span class="tanda {{ $alat->status_nada }}">{{ $alat->status }}</span></td></tr>
                    <tr><th>Merk</th><td>{{ $alat->merk }}</td></tr>
                    <tr><th>Harga sewa</th><td>{{ rupiah($alat->harga_sewa) }} per hari</td></tr>
                    <tr><th>Gambar</th><td>{{ $alat->gambar ? 'Sudah diunggah' : 'Belum ada berkas' }}</td></tr>
                    <tr><th>Ditambahkan</th><td>{{ tanggal_id($alat->created_at, 'D MMMM YYYY, HH:mm') }}</td></tr>
                    <tr><th>Diperbarui</th><td>{{ tanggal_id($alat->updated_at, 'D MMMM YYYY, HH:mm') }}</td></tr>
                </table>
            </div>
        </div>

        <div class="d-flex gap-2 flex-wrap mt-4">
            <a href="{{ route('admin.alat.edit', $alat) }}" class="tbl tbl-utama">Ubah data</a>
            <form action="{{ route('admin.alat.destroy', $alat) }}" method="POST" onsubmit="return confirm('Hapus {{ $alat->nama_alat }} dari daftar?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="tbl tbl-bahaya" style="padding:12px 18px;font-size:14px">Hapus alat</button>
            </form>
            <a href="{{ $alat->rute }}" target="_blank" rel="noopener" class="tbl tbl-garis">Lihat di situs</a>
        </div>
    </div>
</div>
@endsection