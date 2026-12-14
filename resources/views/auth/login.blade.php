<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Pengelola · Nada Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Rubik:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/nada.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-kisi">
    <div class="login-kiri">
        <img src="{{ asset('img/login.jpg') }}" alt="">
        <div class="tirai"></div>
        <div class="isi">
            <a href="{{ route('publik.beranda') }}" class="merek">
                <span class="cap">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M9 18V6l10 2v10"/><circle cx="6.5" cy="18" r="2.5"/><circle cx="16.5" cy="16" r="2.5"/></svg>
                </span>
                <span>Nada Studio<small>Inventaris Alat Musik Studio</small></span>
            </a>
            <div>
                <h2>Catatan inventaris yang rapi dimulai dari sini.</h2>
                <p>Masuk untuk menambah unit, memperbarui kondisi, dan mengunduh laporan bulanan.</p>
            </div>
        </div>
    </div>

    <div class="login-kanan">
        <div class="login-kotak">
            <span class="pita">Panel pengelola</span>
            <h1 style="font-size:32px;letter-spacing:-.03em;margin:16px 0 10px">Masuk ke akun Anda</h1>
            <p style="color:var(--ink-dim);font-size:14.5px;margin-bottom:26px">Gunakan username dan kata sandi yang diberikan pengelola studio.</p>

            @if ($errors->any())
                <div class="notif salah" role="alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.5"/></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="rubrik" for="username">Username <span class="wajib">*</span></label>
                    <input id="username" type="text" name="username" class="masuk @error('username') salah @enderror" value="{{ old('username') }}" autocomplete="username" required autofocus aria-describedby="galat-username">
                    @error('username') <span class="pesan-salah" id="galat-username">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="rubrik" for="password">Kata sandi <span class="wajib">*</span></label>
                    <input id="password" type="password" name="password" class="masuk @error('password') salah @enderror" autocomplete="current-password" required aria-describedby="galat-password">
                    @error('password') <span class="pesan-salah" id="galat-password">{{ $message }}</span> @enderror
                </div>

                <label class="d-flex align-items-center gap-2 mb-4" style="font-size:13.5px;color:var(--ink-dim);cursor:pointer">
                    <input type="checkbox" name="ingat" value="1" style="accent-color:var(--amber)">
                    Tetap masuk di perangkat ini
                </label>

                <button type="submit" class="tbl tbl-utama tbl-lebar">Masuk ke panel</button>
            </form>

            <div class="kotak-info mt-4">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" style="flex:none;margin-top:2px"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.5v.5"/></svg>
                <span>Akun percobaan: <b>admin</b> dengan kata sandi <b>admin123</b>.</span>
            </div>

            <p class="mt-4 mb-0" style="font-size:13.5px;color:var(--ink-faint)">
                <a href="{{ route('publik.beranda') }}" style="color:var(--ink-dim)">Kembali ke halaman publik</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>