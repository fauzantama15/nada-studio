@extends('layouts.publik')

@section('judul', 'Tentang Studio')
@section('deskripsi', 'Alur sewa dan ketentuan peminjaman alat musik di Nada Studio.')

@section('konten')
<section class="hero" style="padding-bottom:40px">
    <div class="bungkus">
        <span class="pita">Tentang</span>
        <h1 class="hero-judul" style="max-width:15ch">Studio kecil, <em>perawatan</em> serius.</h1>
        <p class="hero-teks">Kami menyimpan {{ $ringkasan['total'] }} unit alat musik dalam {{ $ringkasan['jenis'] }} jenis. Setiap unit dicatat kondisi dan statusnya, jadi Anda tahu apa yang Anda bawa sebelum sampai di studio.</p>
    </div>
</section>

<section class="bagian-kecil garis-atas">
    <div class="bungkus">
        <div class="jalur-angka">
            <div><b>{{ $ringkasan['total'] }}</b><span>Unit terdaftar</span></div>
            <div><b>{{ $ringkasan['siap'] }}</b><span>Bebas dipinjam</span></div>
            <div><b>{{ $ringkasan['jenis'] }}</b><span>Jenis alat</span></div>
            <div><b>{{ $ringkasan['merk'] }}</b><span>Merk berbeda</span></div>
        </div>
    </div>
</section>

<section class="bagian-kecil garis-atas">
    <div class="bungkus">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="panel h-100">
                    <div class="panel-kepala"><h2>Ketentuan sewa</h2></div>
                    <div class="panel-isi d-flex flex-column gap-4">
                        <div>
                            <b>Tarif dihitung per hari</b>
                            <p class="mb-0" style="color:var(--ink-dim);font-size:14px">Harga yang tertera di katalog adalah sewa satu hari, belum termasuk pengiriman.</p>
                        </div>
                        <div>
                            <b>Identitas asli sebagai jaminan</b>
                            <p class="mb-0" style="color:var(--ink-dim);font-size:14px">Kartu identitas dititipkan selama unit berada di tangan penyewa.</p>
                        </div>
                        <div>
                            <b>Kerusakan di luar pemakaian wajar</b>
                            <p class="mb-0" style="color:var(--ink-dim);font-size:14px">Biaya perbaikan dibebankan kepada penyewa sesuai estimasi teknisi.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="panel h-100">
                    <div class="panel-kepala"><h2>Jam layanan</h2></div>
                    <div class="panel-isi">
                        <table class="tabel-identitas">
                            <tr><th>Senin sampai Jumat</th><td>09.00 sampai 20.00</td></tr>
                            <tr><th>Sabtu</th><td>09.00 sampai 17.00</td></tr>
                            <tr><th>Minggu</th><td>Tutup</td></tr>
                            <tr><th>Lokasi</th><td>Tangerang Selatan</td></tr>
                            <tr><th>Surel</th><td>nada@studio.test</td></tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel mt-4">
            <div class="row g-0">
                <div class="col-lg-8 p-4 p-lg-5">
                    <span class="pita">Siap mulai</span>
                    <h2 style="font-size:clamp(24px,2.8vw,34px);margin:16px 0 12px">Cari unit yang cocok lebih dulu.</h2>
                    <p style="color:var(--ink-dim);margin:0">Katalog diperbarui mengikuti status terbaru dari teknisi. Unit yang sedang diperbaiki tidak muncul sebagai pilihan sewa.</p>
                </div>
                <div class="col-lg-4 p-4 d-flex align-items-center justify-content-lg-end">
                    <a href="{{ route('publik.katalog') }}" class="tbl tbl-utama">Buka katalog</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection