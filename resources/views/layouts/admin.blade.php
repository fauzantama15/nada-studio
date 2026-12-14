<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Panel Pengelolaan') · Nada Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/nada.css') }}" rel="stylesheet">
</head>
<body>
<div class="kerangka">
    <aside class="sisi">
        <div class="kepala">
            <a href="{{ route('admin.beranda') }}" class="merek">
                <span class="cap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M9 18V6l10 2v10"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/></svg>
                </span>
                <span style="font-size:16px">Nada Studio</span>
            </a>
        </div>

        <nav aria-label="Menu pengelolaan">
            <a href="{{ route('admin.beranda') }}" class="{{ request()->routeIs('admin.beranda') ? 'aktif' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                Ringkasan
            </a>
            <a href="{{ route('admin.alat.index') }}" class="{{ request()->routeIs('admin.alat.*') ? 'aktif' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 18V6l10 2v10"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/></svg>
                Data Alat
            </a>
            <a href="{{ route('admin.alat.create') }}" class="{{ request()->routeIs('admin.alat.create') ? 'aktif' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Alat
            </a>
            <a href="{{ route('admin.laporan.pdf') }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6"/><path d="M9 15h6M9 11h2"/></svg>
                Laporan PDF
            </a>
            <a href="{{ route('publik.beranda') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 12l9-9 9 9"/><path d="M5 10v10h14V10"/></svg>
                Lihat Situs
            </a>
        </nav>

        <div class="kaki">
            <div class="profil">
                <span class="bulat">{{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}</span>
                <span>
                    <b>{{ auth()->user()->nama }}</b>
                    <span>{{ '@'.auth()->user()->username }}</span>
                </span>
            </div>
            <form action="{{ route('keluar') }}" method="POST">
                @csrf
                <button type="submit" class="tbl tbl-halus tbl-lebar" style="justify-content:flex-start">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><path d="M16 17l5-5-5-5"/><path d="M21 12H9"/></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="utama">
        <div class="bilah-atas">
            <div>
                <h1>@yield('judul', 'Panel Pengelolaan')</h1>
                <p>@yield('keterangan', 'Kelola data alat musik studio.')</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">@yield('aksi')</div>
        </div>

        <div class="isi-utama">
            @if (session('sukses'))
                <div class="notif" role="status">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M20 6L9 17l-5-5"/></svg>
                    {{ session('sukses') }}
                </div>
            @endif

            @yield('konten')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('skrip')
</body>
</html>