@extends('layouts.publik')

@section('judul', 'Beranda')
@section('deskripsi', 'Inventaris alat musik studio siap sewa dengan status dan kondisi yang diperbarui teknisi Nada Studio.')

@section('konten')
<section class="hero">
    <div class="bungkus">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7">
                <span class="pita">Koleksi siap sewa</span>
                <h1 class="hero-judul">Alat panggung yang siap <em>berbunyi</em> hari ini.</h1>
                <p class="hero-teks">{{ $ringkasan['siap'] }} unit dari {{ $ringkasan['total'] }} koleksi sedang bebas dipinjam. Cek kondisi, merk, dan tarif harian sebelum datang ke studio.</p>
                <div class="hero-aksi">
                    <a href="{{ route('publik.katalog') }}" class="tbl tbl-utama">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
                        Telusuri katalog
                    </a>
                    <a href="{{ route('publik.tentang') }}" class="tbl tbl-garis">Cara sewa</a>
                </div>

                <div class="jalur-angka mt-5">
                    <div><b>{{ $ringkasan['total'] }}</b><span>Unit alat</span></div>
                    <div><b>{{ $ringkasan['siap'] }}</b><span>Siap sewa</span></div>
                    <div><b>{{ $ringkasan['jenis'] }}</b><span>Jenis</span></div>
                    <div><b>{{ $ringkasan['merk'] }}</b><span>Merk</span></div>
                </div>
            </div>

            <div class="col-lg-5">
                @if ($sorot)
                    <div class="panggung">
                        <img src="{{ $sorot->gambar_url }}" alt="{{ $sorot->nama_alat }}">
                        <div class="lapis"></div>
                        <div class="kartu-atas">
                            <div>
                                <span class="label-kecil">{{ $sorot->jenis }}</span>
                                <strong>{{ $sorot->nama_alat }}</strong>
                                <span>{{ $sorot->merk }} · {{ rupiah($sorot->harga_sewa) }} per hari</span>
                            </div>
                            <a href="{{ $sorot->rute }}" class="lencana-bulat" aria-label="Lihat {{ $sorot->nama_alat }}">Lihat<br>unit</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="bagian-kecil garis-atas">
    <div class="bungkus">
        <div class="kepala-bagian">
            <div>
                <span class="pita">Pilih jenis</span>
                <h2 style="margin-top:14px">Mulai dari kelompok alat yang Anda butuhkan.</h2>
            </div>
        </div>
        <div class="kisi-jenis">
            @foreach ($jenisList as $satu)
                <a href="{{ route('publik.katalog', ['jenis' => $satu]) }}" class="kartu-jenis">
                    <span class="jumlah">{{ $jumlahPerJenis[$satu] ?? 0 }}</span>
                    <b>{{ $satu }}</b>
                    <span>unit tercatat</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="bagian garis-atas">
    <div class="bungkus">
        <div class="kepala-bagian">
            <div>
                <span class="pita">Baru masuk</span>
                <h2 style="margin-top:14px">Tiga unit terakhir yang bebas dibawa.</h2>
                <p>Status berubah otomatis begitu teknisi memindahkan unit ke daftar sewa.</p>
            </div>
            <a href="{{ route('publik.katalog') }}" class="tbl tbl-garis">Lihat semua unit</a>
        </div>

        <div class="kisi-alat">
            @foreach ($unggulan as $alat)
                <article class="kartu-alat">
                    <div class="foto">
                        <img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}" loading="lazy">
                        <span class="tanda {{ $alat->status_nada }}" style="position:absolute;top:12px;left:12px">{{ $alat->status }}</span>
                    </div>
                    <div class="isi">
                        <span class="kode">{{ $alat->kode_alat }} · {{ $alat->jenis }}</span>
                        <h3><a href="{{ $alat->rute }}">{{ $alat->nama_alat }}</a></h3>
                        <span class="label-kecil">{{ $alat->merk }}</span>
                        <div class="kaki">
                            <span class="harga">{{ rupiah($alat->harga_sewa) }} <small>/ hari</small></span>
                            <a href="{{ $alat->rute }}" class="tbl tbl-halus">Detail</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bagian-kecil garis-atas">
    <div class="bungkus">
        <div class="panel" style="overflow:hidden">
            <div class="row g-0">
                <div class="col-lg-7 p-4 p-lg-5">
                    <span class="pita">Alur sewa</span>
                    <h2 style="font-size:clamp(24px,2.6vw,32px);margin:16px 0 22px">Tiga langkah, tanpa daftar akun.</h2>
                    <div class="d-flex flex-column gap-4">
                        <div class="d-flex gap-3">
                            <span class="tanda info">01</span>
                            <div><b>Pilih unit di katalog</b><p class="mb-0" style="color:var(--ink-dim);font-size:14px">Filter berdasarkan jenis dan status ketersediaan.</p></div>
                        </div>
                        <div class="d-flex gap-3">
                            <span class="tanda info">02</span>
                            <div><b>Konfirmasi ke studio</b><p class="mb-0" style="color:var(--ink-dim);font-size:14px">Sebutkan kode alat agar pengecekan lebih cepat.</p></div>
                        </div>
                        <div class="d-flex gap-3">
                            <span class="tanda info">03</span>
                            <div><b>Ambil di Tangerang Selatan</b><p class="mb-0" style="color:var(--ink-dim);font-size:14px">Bawa identitas, unit diserahkan setelah pemeriksaan.</p></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5" style="background:linear-gradient(160deg,#1b1610,#12121a);padding:40px">
                    <span class="label-kecil">Catatan teknisi</span>
                    <p style="font-family:var(--font-head);font-size:24px;line-height:1.28;letter-spacing:-.02em;margin-top:14px">Unit berkondisi rusak tidak pernah masuk daftar sewa sebelum selesai diperbaiki.</p>
                    <a href="{{ route('publik.katalog', ['status' => 'Tersedia']) }}" class="tbl tbl-utama tbl-kecil mt-3">Cek yang tersedia</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection