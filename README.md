# Nada Studio

Aplikasi web inventaris alat musik studio sewa. Dibuat dengan Laravel 13, Bootstrap 5, MySQL, dan DomPDF.

Fauzan Tama Filiang, NIM 251011700016, kelas 03SIFE004, Rekayasa Web.

## Fitur

| Kebutuhan | Letak |
| --- | --- |
| Halaman publik tanpa login | `resources/views/publik/`, `PublikController` |
| Login memakai tabel users dengan username | `Auth/LoginController`, `database/migrations/0001_01_01_000000_create_users_table.php` |
| CRUD data alat musik studio | `Admin/AlatController` (index, create, show, store, edit, update, destroy) |
| Kolom wajib sesuai kategori NIM | `database/migrations/2026_12_14_000100_create_alat_table.php` |
| Validasi input | `app/Http/Requests/AlatRequest.php` |
| Export laporan PDF | `Admin/AlatController@pdf`, `resources/views/admin/alat/pdf.blade.php` |
| Halaman admin terkunci | middleware `admin` di `bootstrap/app.php` |

Kolom wajib untuk digit NIM terakhir 6 (Data Alat Musik Studio): ID Alat, Gambar, Nama Alat, Jenis, Kondisi, Status, Merk. Ditambah satu kolom pendukung yaitu harga sewa harian.

## Akun uji

Username `admin`, kata sandi `admin123`. Kredensial tersimpan terenkripsi di tabel users lewat `Hash::make`.

## Cara menjalankan

1. Jalankan MySQL, lalu buat basis data `db_uas_251011700016`.
2. Salin `.env.example` menjadi `.env`, sesuaikan `DB_USERNAME` dan `DB_PASSWORD` bila perlu.
3. Jalankan perintah berikut.

```
php C:/ProgramData/ComposerSetup/bin/composer.phar install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8036
```

4. Buka `http://127.0.0.1:8036`.

Dump basis data ada di `database/db_uas_251011700016.sql` bila ingin memulihkan data lewat phpMyAdmin.

## Pengujian

```
php artisan test
```

Dua belas pengujian dengan 76 asersi mencakup halaman publik, kunci middleware, login benar dan salah, validasi, tambah, ubah, hapus, filter, keluar, dan unduh PDF.

## Alur halaman

| Alamat | Isi |
| --- | --- |
| `/` | Beranda publik, ringkasan, jenis alat, tiga unit siap sewa |
| `/katalog` | Daftar lengkap dengan pencarian, filter jenis dan status |
| `/alat/{kode}` | Detail satu unit |
| `/tentang` | Ketentuan sewa dan jam layanan |
| `/login` | Form masuk pengelola |
| `/admin` | Ringkasan inventaris |
| `/admin/alat` | Tabel data alat dengan aksi lihat, ubah, hapus |
| `/admin/alat/create` | Form tambah alat |
| `/admin/alat/{id}/edit` | Form ubah alat |
| `/admin/laporan/pdf` | Unduh laporan PDF |
