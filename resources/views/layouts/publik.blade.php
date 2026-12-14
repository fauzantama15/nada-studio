<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Nada Studio') · Nada Studio</title>
    <meta name="description" content="@yield('deskripsi', 'Katalog alat musik siap sewa untuk kebutuhan panggung, latihan, dan rekaman.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/nada.css') }}" rel="stylesheet">
</head>
<body>
<a href="#isi" class="sr-only">Lewati ke isi</a>

<header class="nav-nada">
    <div class="bungkus">
        <a href="{{ route('publik.beranda') }}" class="merek" aria-label="Nada Studio, ke beranda">
            <span class="cap">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M9 18V6l10 2v10"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/></svg>
            </span>
            <span>Nada Studio<small>Inventaris Alat Musik Studio</small></span>
        </a>

        <nav class="tautan-nav" aria-label="Navigasi utama">
            <a href="{{ route('publik.beranda') }}" class="{{ request()->routeIs('publik.beranda') ? 'aktif' : '' }}">Beranda</a>
            <a href="{{ route('publik.katalog') }}" class="{{ request()->routeIs('publik.katalog', 'publik.detail') ? 'aktif' : '' }}">Katalog</a>
            <a href="{{ route('publik.tentang') }}" class="{{ request()->routeIs('publik.tentang') ? 'aktif' : '' }}">Tentang</a>
        </nav>

        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('publik.katalog') }}" method="GET" class="d-none d-lg-block" role="search">
                <label for="cari-nav" class="sr-only">Cari alat</label>
                <input id="cari-nav" type="search" name="cari" class="masuk" placeholder="Cari alat atau merk" style="width:190px;padding:9px 13px;font-size:13.5px">
            </form>
            <a href="{{ route('login') }}" class="tbl tbl-garis tbl-kecil">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                Masuk
            </a>
        </div>
    </div>
</header>

<main id="isi">
    @if (session('sukses'))
        <div class="bungkus" style="padding-top:22px">
            <div class="notif" role="status">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M20 6L9 17l-5-5"/></svg>
                {{ session('sukses') }}
            </div>
        </div>
    @endif

    @yield('konten')
</main>

<footer class="kaki-situs">
    <div class="bungkus">
        <div class="atas">
            <div>
                <a href="{{ route('publik.beranda') }}" class="merek">
                    <span class="cap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M9 18V6l10 2v10"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/></svg>
                    </span>
                    <span>Nada Studio</span>
                </a>
                <p>Ruang sewa alat musik untuk latihan rutin, panggung kecil, maupun sesi rekaman. Semua unit dirawat berkala oleh teknisi kami.</p>
            </div>
            <div>
                <h4>Telusuri</h4>
                <ul>
                    <li><a href="{{ route('publik.katalog') }}">Semua unit</a></li>
                    <li><a href="{{ route('publik.katalog', ['status' => 'Tersedia']) }}">Siap dibawa</a></li>
                    <li><a href="{{ route('publik.tentang') }}">Cara sewa</a></li>
                </ul>
            </div>
            <div>
                <h4>Studio</h4>
                <ul>
                    <li>Tangerang Selatan</li>
                    <li>Senin sampai Jumat, 09.00 sampai 20.00</li>
                    <li>nada@studio.test</li>
                </ul>
            </div>
        </div>
        <div class="bawah">
            <span>Nada Studio, sistem inventaris alat musik studio</span>
            <span>Fauzan Tama Filiang · 251011700016</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>