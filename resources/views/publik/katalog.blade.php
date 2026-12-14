@extends('layouts.publik')

@section('judul', 'Katalog Alat')
@section('deskripsi', 'Seluruh koleksi inventaris alat musik Nada Studio dengan filter jenis dan status.')

@section('konten')
<section class="bagian-kecil" style="padding-top:52px;padding-bottom:0">
    <div class="bungkus">
        <span class="pita">Katalog</span>
        <h1 style="font-size:clamp(30px,4.4vw,50px);margin:16px 0 12px;letter-spacing:-.035em">Semua unit dalam satu daftar.</h1>
        <p style="color:var(--ink-dim);max-width:54ch">Gunakan pencarian untuk nama alat, merk, atau kode. Kosongkan filter bila ingin melihat keseluruhan koleksi.</p>
    </div>
</section>

<section class="bagian-kecil">
    <div class="bungkus">
        <form action="{{ route('publik.katalog') }}" method="GET" class="panel" style="padding:16px;margin-bottom:26px">
            <div class="row g-2 align-items-end">
                <div class="col-lg-4 col-md-6">
                    <label class="rubrik" for="cari">Kata kunci</label>
                    <input id="cari" type="search" name="cari" class="masuk" value="{{ $kata }}" placeholder="Nama alat, merk, atau kode">
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="rubrik" for="jenis">Jenis</label>
                    <select id="jenis" name="jenis" class="masuk">
                        <option value="">Semua jenis</option>
                        @foreach (\App\Models\Alat::JENIS as $pilihan)
                            <option value="{{ $pilihan }}" @selected($jenis === $pilihan)>{{ $pilihan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="rubrik" for="status">Status</label>
                    <select id="status" name="status" class="masuk">
                        <option value="">Semua status</option>
                        @foreach (\App\Models\Alat::STATUS as $pilihan)
                            <option value="{{ $pilihan }}" @selected($status === $pilihan)>{{ $pilihan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-6 d-flex gap-2">
                    <button type="submit" class="tbl tbl-utama tbl-lebar">Terapkan</button>
                    @if (filled($kata) || filled($jenis) || filled($status))
                        <a href="{{ route('publik.katalog') }}" class="tbl tbl-garis" aria-label="Atur ulang filter">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <span class="label-kecil">{{ $daftar->total() }} unit ditemukan</span>
            <span class="label-kecil">Halaman {{ $daftar->currentPage() }} dari {{ $daftar->lastPage() }}</span>
        </div>

        @if ($daftar->isEmpty())
            <div class="panel kosong">
                <div class="ikon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                </div>
                <h3>Tidak ada unit yang cocok</h3>
                <p>Ubah kata kunci atau kosongkan filter jenis dan status untuk melihat seluruh koleksi.</p>
                <a href="{{ route('publik.katalog') }}" class="tbl tbl-garis">Tampilkan semua</a>
            </div>
        @else
            <div class="kisi-alat">
                @foreach ($daftar as $alat)
                    <article class="kartu-alat">
                        <div class="foto">
                            <img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}" loading="lazy">
                            <span class="tanda {{ $alat->status_nada }}" style="position:absolute;top:12px;left:12px">{{ $alat->status }}</span>
                        </div>
                        <div class="isi">
                            <span class="kode">{{ $alat->kode_alat }} · {{ $alat->jenis }}</span>
                            <h3><a href="{{ $alat->rute }}">{{ $alat->nama_alat }}</a></h3>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="tanda redup">{{ $alat->merk }}</span>
                                <span class="tanda {{ $alat->kondisi_nada }}">{{ $alat->kondisi }}</span>
                            </div>
                            <div class="kaki">
                                <span class="harga">{{ rupiah($alat->harga_sewa) }} <small>/ hari</small></span>
                                <a href="{{ $alat->rute }}" class="tbl tbl-halus">Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-5">
                {{ $daftar->links('vendor.pagination.nada') }}
            </div>
        @endif
    </div>
</section>
@endsection