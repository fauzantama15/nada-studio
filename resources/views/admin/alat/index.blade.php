@extends('layouts.admin')

@section('judul', 'Data Alat Musik Studio')
@section('keterangan', $daftar->total().' unit sesuai filter yang dipilih.')
@section('aksi')
    <a href="{{ route('admin.alat.create') }}" class="tbl tbl-utama tbl-kecil">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        Tambah
    </a>
    <a href="{{ route('admin.laporan.pdf', request()->only('cari', 'jenis', 'status')) }}" target="_blank" rel="noopener" class="tbl tbl-garis tbl-kecil">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/></svg>
        Export PDF
    </a>
@endsection

@section('konten')
<div class="panel mb-4">
    <div class="panel-isi" style="padding:16px">
        <form action="{{ route('admin.alat.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label class="rubrik" for="cari">Cari</label>
                <input id="cari" type="search" name="cari" class="masuk" value="{{ $kata }}" placeholder="Nama, merk, atau kode alat">
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="rubrik" for="jenis">Jenis</label>
                <select id="jenis" name="jenis" class="masuk">
                    <option value="">Semua jenis</option>
                    @foreach (\App\Models\Alat::JENIS as $pilihan)
                        <option value="{{ $pilihan }}" @selected(request('jenis') === $pilihan)>{{ $pilihan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="rubrik" for="status">Status</label>
                <select id="status" name="status" class="masuk">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Alat::STATUS as $pilihan)
                        <option value="{{ $pilihan }}" @selected(request('status') === $pilihan)>{{ $pilihan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label class="rubrik" for="urut">Urutkan</label>
                <select id="urut" name="urut" class="masuk">
                    <option value="terbaru" @selected($urut === 'terbaru')>Terbaru</option>
                    <option value="nama" @selected($urut === 'nama')>Nama A sampai Z</option>
                    <option value="harga" @selected($urut === 'harga')>Tarif tertinggi</option>
                </select>
            </div>
            <div class="col-lg-1 col-md-6">
                <button type="submit" class="tbl tbl-redup tbl-lebar">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="panel">
    <div class="papan">
        <table class="data">
            <thead>
                <tr>
                    <th style="width:70px">Gambar</th>
                    <th>ID Alat</th>
                    <th>Nama Alat</th>
                    <th>Jenis</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th>Merk</th>
                    <th class="text-end">Tarif</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftar as $alat)
                    <tr>
                        <td><img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}" class="foto-mini"></td>
                        <td><span class="sub" style="letter-spacing:.06em">{{ $alat->kode_alat }}</span></td>
                        <td><span class="nama">{{ $alat->nama_alat }}</span></td>
                        <td>{{ $alat->jenis }}</td>
                        <td><span class="tanda {{ $alat->kondisi_nada }}">{{ $alat->kondisi }}</span></td>
                        <td><span class="tanda {{ $alat->status_nada }}">{{ $alat->status }}</span></td>
                        <td>{{ $alat->merk }}</td>
                        <td class="text-end" style="white-space:nowrap">{{ rupiah($alat->harga_sewa) }}</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('admin.alat.show', $alat) }}" class="tbl tbl-halus" title="Lihat detail">Lihat</a>
                                <a href="{{ route('admin.alat.edit', $alat) }}" class="tbl tbl-halus" title="Ubah data">Ubah</a>
                                <form action="{{ route('admin.alat.destroy', $alat) }}" method="POST" onsubmit="return confirm('Hapus {{ $alat->nama_alat }} dari daftar?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tbl tbl-bahaya">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">
                            <div class="kosong" style="padding:44px 20px">
                                <h3>Belum ada data yang cocok</h3>
                                <p>Coba longgarkan filter atau tambahkan unit baru ke daftar.</p>
                                <a href="{{ route('admin.alat.create') }}" class="tbl tbl-utama tbl-kecil">Tambah alat</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($daftar->hasPages())
        <div class="panel-kepala" style="border-top:1px solid var(--line-soft);border-bottom:0">
            <span class="label-kecil">Menampilkan {{ $daftar->firstItem() }} sampai {{ $daftar->lastItem() }} dari {{ $daftar->total() }}</span>
            {{ $daftar->links('vendor.pagination.nada') }}
        </div>
    @endif
</div>
@endsection